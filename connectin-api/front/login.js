const app = Vue.createApp({
    data() {
        return {
            email: "",
            password: ""
        }
    },
    methods: {
  
        login() {
            axios.post('http://127.0.0.1:8000/api/login', {
                email: this.email,
                password: this.password
            })
            .then((result) => {
                localStorage.setItem('user_token', result.data.access_token);
                alert('Connexion réussie')
                window.location.href = "home.html";
            }).catch((err) => {
                alert("Veuillez vérifiez vos informations de connexion");
            });
        }
    }
}).mount('#app');
