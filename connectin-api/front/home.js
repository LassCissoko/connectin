const API = 'http://127.0.0.1:8000/api';

const app = Vue.createApp({
    data() {
        return {
            user: {},
            posts: [],
            newPost: '',
            newPostFile: null,
            newPostPreview: null,
            searchQuery: '',
            sortBy: 'recent',
            currentPage: 1,
            pagination: null,
            loading: false,
            searchTimer: null,
            toast: { show: false, message: '', type: 'success' },
        };
    },

    mounted() {
        const token = localStorage.getItem('user_token');
        if (!token) { window.location.href = 'login.html'; return; }
        this.fetchUser();
        this.fetchPosts(1);
    },

    methods: {
        /* ── helpers ────────────────────────────────────── */

        headers() {
            return { Authorization: `Bearer ${localStorage.getItem('user_token')}` };
        },

        notify(message, type = 'success') {
            this.toast = { show: true, message, type };
            setTimeout(() => { this.toast.show = false; }, 3000);
        },

        formatDate(dateStr) {
            if (!dateStr) return '';
            return new Date(dateStr).toLocaleDateString('fr-FR', {
                day: 'numeric', month: 'short', year: 'numeric',
                hour: '2-digit', minute: '2-digit',
            });
        },

        /* ── utilisateur ────────────────────────────────── */

        async fetchUser() {
            try {
                const res = await axios.get(`${API}/user`, { headers: this.headers() });
                this.user = res.data;
            } catch {
                localStorage.removeItem('user_token');
                window.location.href = 'login.html';
            }
        },

        logout() {
            axios.post(`${API}/logout`, {}, { headers: this.headers() }).finally(() => {
                localStorage.removeItem('user_token');
                window.location.href = 'login.html';
            });
        },

        /* ── posts ──────────────────────────────────────── */

        async fetchPosts(page = 1) {
            this.loading = true;
            try {
                const params = { page, sort: this.sortBy };
                if (this.searchQuery.trim()) params.search = this.searchQuery.trim();

                const res = await axios.get(`${API}/posts`, {
                    headers: this.headers(),
                    params,
                });

                this.pagination = res.data;
                this.currentPage = res.data.current_page;

                this.posts = res.data.data.map(p => ({
                    ...p,
                    showComments: false,
                    comments: [],
                    newComment: '',
                    editing: false,
                    editContent: p.content,
                    commentsLoaded: false,
                }));
            } catch {
                this.notify('Erreur lors du chargement des posts.', 'error');
            } finally {
                this.loading = false;
            }
        },

        setSort(sort) {
            this.sortBy = sort;
            this.fetchPosts(1);
        },

        debouncedSearch() {
            clearTimeout(this.searchTimer);
            this.searchTimer = setTimeout(() => this.fetchPosts(1), 400);
        },

        handleImageSelect(e) {
            const file = e.target.files[0];
            if (!file) return;
            this.newPostFile = file;
            this.newPostPreview = URL.createObjectURL(file);
        },

        removeImage() {
            this.newPostFile = null;
            this.newPostPreview = null;
        },

        async createPost() {
            if (!this.newPost.trim()) return;

            const formData = new FormData();
            formData.append('content', this.newPost.trim());
            if (this.newPostFile) formData.append('image', this.newPostFile);

            try {
                const res = await axios.post(`${API}/posts`, formData, {
                    headers: {
                        ...this.headers(),
                        'Content-Type': 'multipart/form-data',
                    },
                });
                const post = {
                    ...res.data.post,
                    showComments: false,
                    comments: [],
                    newComment: '',
                    editing: false,
                    editContent: res.data.post.content,
                    commentsLoaded: false,
                };
                this.posts.unshift(post);
                this.newPost = '';
                this.removeImage();
                this.notify('Post publié !');
            } catch (err) {
                const msg = err.response?.data?.errors?.content?.[0] || 'Erreur lors de la publication.';
                this.notify(msg, 'error');
            }
        },

        async updatePost(post) {
            try {
                const res = await axios.post(`${API}/posts/${post.id}`, {
                    content: post.editContent,
                    _method: 'PUT',
                }, { headers: this.headers() });
                post.content = post.editContent;
                post.editing = false;
                this.notify('Post modifié !');
            } catch {
                this.notify('Erreur lors de la modification.', 'error');
            }
        },

        async deletePost(post) {
            if (!confirm('Supprimer ce post définitivement ?')) return;
            try {
                await axios.delete(`${API}/posts/${post.id}`, { headers: this.headers() });
                this.posts = this.posts.filter(p => p.id !== post.id);
                this.notify('Post supprimé.');
            } catch {
                this.notify('Erreur lors de la suppression.', 'error');
            }
        },

        /* ── likes ──────────────────────────────────────── */

        async toggleLike(post) {
            try {
                const res = await axios.post(`${API}/posts/${post.id}/like`, {}, { headers: this.headers() });
                if (res.data.liked) {
                    post.user_liked = true;
                    post.likes_count++;
                } else {
                    post.user_liked = false;
                    post.likes_count--;
                }
            } catch {
                this.notify('Erreur lors du like.', 'error');
            }
        },

        /* ── commentaires ───────────────────────────────── */

        async toggleComments(post) {
            post.showComments = !post.showComments;
            if (post.showComments && !post.commentsLoaded) {
                await this.fetchComments(post);
            }
        },

        async fetchComments(post) {
            try {
                const res = await axios.get(`${API}/posts/${post.id}/comments`, { headers: this.headers() });
                post.comments = res.data.map(c => ({
                    ...c,
                    editing: false,
                    editContent: c.content,
                }));
                post.commentsLoaded = true;
            } catch {
                this.notify('Erreur lors du chargement des commentaires.', 'error');
            }
        },

        async addComment(post) {
            if (!post.newComment?.trim()) return;
            try {
                const res = await axios.post(
                    `${API}/posts/${post.id}/comments`,
                    { content: post.newComment.trim() },
                    { headers: this.headers() }
                );
                post.comments.push({ ...res.data, editing: false, editContent: res.data.content });
                post.newComment = '';
                post.comments_count++;
            } catch {
                this.notify('Erreur lors de l\'ajout du commentaire.', 'error');
            }
        },

        async updateComment(post, comment) {
            try {
                await axios.put(
                    `${API}/comments/${comment.id}`,
                    { content: comment.editContent },
                    { headers: this.headers() }
                );
                comment.content = comment.editContent;
                comment.editing = false;
                this.notify('Commentaire modifié !');
            } catch {
                this.notify('Erreur lors de la modification du commentaire.', 'error');
            }
        },

        async deleteComment(post, comment) {
            if (!confirm('Supprimer ce commentaire ?')) return;
            try {
                await axios.delete(`${API}/comments/${comment.id}`, { headers: this.headers() });
                post.comments = post.comments.filter(c => c.id !== comment.id);
                post.comments_count--;
                this.notify('Commentaire supprimé.');
            } catch {
                this.notify('Erreur lors de la suppression du commentaire.', 'error');
            }
        },
    },
}).mount('#app');
