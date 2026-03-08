const app = Vue.createApp({
    data() {
        return {
            user: {
                firstname: "",
                lastname: "",
            },
            newPost: "",
            posts: []
        }
    },
    mounted() {
        const token = localStorage.getItem('user_token');
        if (!token) {
            window.location.href = "login.html";
            return;
        }

        // Afficher le message de bienvenue
        axios.get('http://127.0.0.1:8000/api/user', {
            headers: { Authorization: `Bearer ${token}` }
        })
        .then(response => {
            this.user = response.data;
            console.log("ID de l'utilisateur connecté :", this.user.id);
        })
        .catch(error => alert('Erreur profil', error));
        
        this.fetchPosts();
    },
    
    methods: {
        createPost() {
            const token = localStorage.getItem('user_token');
            axios.post('http://127.0.0.1:8000/api/posts',
            {content: this.newPost},
            {headers: { Authorization: `Bearer ${token}` }}
            )
            .then((response) => {
                this.posts.unshift(response.data.post);
                this.newPost = "";
            }).catch((err) => {
                alert('Vous ne pouvez pas publier une publication vide', err)
            });
        },
        deletePost(post) {
            const token = localStorage.getItem('user_token');
            axios.delete(`http://127.0.0.1:8000/api/posts/${post.id}`, {
                headers: { Authorization: `Bearer ${token}`}
            })
            .then(response => {
                this.posts = this.posts.filter(p => p.id !== post.id);
            })
            .catch((err) => {
                alert("Erreur lors de la supression du poste", err);
            })
        },
        fetchPosts() {
            const token = localStorage.getItem('user_token');
            axios.get('http://127.0.0.1:8000/api/posts', {
                headers: { Authorization: `Bearer ${token}` }
            })
            .then(response => {
                this.posts = response.data;
                console.log("Structure des posts :", this.posts)
            })
            .catch(err => console.error("Erreur chargement posts", err));
        },
        logout() {
            localStorage.removeItem('user_token');
            window.location.href = "login.html";
        }
    },
}).mount("#app")