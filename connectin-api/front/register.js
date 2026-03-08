const app = Vue.createApp({
    data() {
        return {
            firstname: "",
            lastname: "",
            email: "",
            password: "",
            password_confirmation: "",
            currentPage: 'register'
        }
    },
    methods: {
        register() {
            axios.post('http://127.0.0.1:8000/api/register', {
                firstname: this.firstname,
                lastname: this.lastname,
                email: this.email,
                password: this.password,
                password_confirmation: this.password_confirmation
            })
            .then((result) => {
                alert('Compte crée avec succès !');
                localStorage.setItem("user_token", result.data.token);
                window.location.href = "home.html";
                
            }).catch((err) => {
                alert(JSON.stringify(err.response.data.errors));
            });
        }
    },
}).mount('#app');


