const app = Vue.createApp({
    data() {
        return {
            firstname: "",
            lastname: "",
            email: "",
            password: ""
        }
    },
    methods: {
        register() {
            axios.post('http://127.0.0.1:8000/api/register', {
                email: this.email,
                password: this.password
            })
            .then((result) => {
                alert('Compte crée avec succès !');
                
            }).catch((err) => {
                alert("Erreur lors de l'inscription, veuillez vérifier vos informations");
            });
        }
    },
}).mount('#app');


