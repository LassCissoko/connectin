const API = 'http://127.0.0.1:8000/api';

const app = Vue.createApp({
    data() {
        return {
            user: { firstname: '', lastname: '', email: '', avatar_url: null },
            passwordData: {
                current_password: '',
                new_password: '',
                new_password_confirmation: '',
            },
            showDeleteModal: false,
            deleteOption: 'keep',
            toast: { show: false, message: '', type: 'success' },
        };
    },

    mounted() {
        const token = localStorage.getItem('user_token');
        if (!token) { window.location.href = 'login.html'; return; }
        this.fetchUser();
    },

    methods: {
        headers() {
            return { Authorization: `Bearer ${localStorage.getItem('user_token')}` };
        },

        notify(message, type = 'success') {
            this.toast = { show: true, message, type };
            setTimeout(() => { this.toast.show = false; }, 3500);
        },

        async fetchUser() {
            try {
                const res = await axios.get(`${API}/user`, { headers: this.headers() });
                this.user = res.data;
            } catch {
                localStorage.removeItem('user_token');
                window.location.href = 'login.html';
            }
        },

        async updateProfile() {
            try {
                const res = await axios.put(`${API}/user`, {
                    firstname: this.user.firstname,
                    lastname: this.user.lastname,
                    email: this.user.email,
                }, { headers: this.headers() });
                this.user = { ...this.user, ...res.data.user };
                this.notify('Profil mis à jour !');
            } catch (err) {
                const msg = err.response?.data?.message || 'Erreur lors de la mise à jour.';
                this.notify(msg, 'error');
            }
        },

        async uploadAvatar(e) {
            const file = e.target.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('avatar', file);

            try {
                const res = await axios.post(`${API}/user/avatar`, formData, {
                    headers: {
                        ...this.headers(),
                        'Content-Type': 'multipart/form-data',
                    },
                });
                this.user.avatar_url = res.data.avatar_url;
                this.notify('Photo de profil mise à jour !');
            } catch (err) {
                const msg = err.response?.data?.message || 'Erreur lors de l\'upload.';
                this.notify(msg, 'error');
            }
        },

        async updatePassword() {
            if (!this.passwordData.current_password || !this.passwordData.new_password) {
                this.notify('Veuillez remplir tous les champs.', 'error');
                return;
            }
            try {
                await axios.put(`${API}/user/password`, this.passwordData, { headers: this.headers() });
                this.notify('Mot de passe modifié avec succès !');
                this.passwordData = { current_password: '', new_password: '', new_password_confirmation: '' };
            } catch (err) {
                const msg = err.response?.data?.message || 'Erreur lors de la modification.';
                this.notify(msg, 'error');
            }
        },

        async deleteAccount() {
            try {
                await axios.delete(`${API}/user`, {
                    headers: this.headers(),
                    data: { keep_content: this.deleteOption === 'keep' },
                });
                localStorage.removeItem('user_token');
                window.location.href = 'index.html';
            } catch {
                this.notify('Erreur lors de la suppression du compte.', 'error');
            }
        },

        logout() {
            axios.post(`${API}/logout`, {}, { headers: this.headers() }).finally(() => {
                localStorage.removeItem('user_token');
                window.location.href = 'login.html';
            });
        },
    },
}).mount('#app');
