const app = Vue.createApp({
    data() {
        return {
            
            user: {
                firstname: "",
                lastname: "",
                email: ""
            },
            
            passwordData: {
                current_password: "",
                password: "",
                password_confirmation: ""
            }
        }
    },
    mounted() {
        const token = localStorage.getItem('user_token');
        if (!token) {
            window.location.href = "login.html";
            return;
        }

        
        this.fetchUser(token);
    },
    methods: {
        fetchUser(token) {
            axios.get('http://127.0.0.1:8000/api/user', {
                headers: { Authorization: `Bearer ${token}` }
            })
            .then(response => {
                this.user = response.data;
            })
            .catch(err => console.error("Erreur chargement profil", err));
        },

        updateProfile() {
            const token = localStorage.getItem('user_token');
            axios.put('http://127.0.0.1:8000/api/user', this.user, {
                headers: { Authorization: `Bearer ${token}` }
            })
            .then(response => {
                alert("Profil mis à jour !");
            })
            .catch(err => {
                alert("Erreur lors de la mise à jour");
                console.error(err);
            });
        },

        updatePassword() {
            const token = localStorage.getItem('user_token');
            axios.put('http://127.0.0.1:8000/api/password', this.passwordData, {
                headers: { Authorization: `Bearer ${token}` }
            })
            .then(response => {
                alert("Mot de passe modifié avec succès !");
                
                this.passwordData = { current_password: "", password: "", password_confirmation: "" };
            })
            .catch(err => {
                alert("Erreur : " + (err.response?.data?.message || "Échec de la modification"));
            });
        },
        
        logout() {
            localStorage.removeItem('user_token');
            window.location.href = "login.html";
        }
    }
}).mount("#app");