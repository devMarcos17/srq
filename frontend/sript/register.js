const API_URLS = {
    local: 'http://127.0.0.1:8000/api',
    production: 'https://srq.onrender.com/api'
};

const isLocal = ['localhost', '127.0.0.1', ''].includes(window.location.hostname);
const API_BASE_URL = isLocal ? API_URLS.local : API_URLS.production;

async function register() {
    const form = document.getElementById('formRegister');
    if (!form) {
        return;
    }

    form.addEventListener('submit', async event => {
        event.preventDefault();

        const formData = new FormData(form);

        try {
            const response = await fetch(`${API_BASE_URL}/auth/register`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json'
                },
                mode: 'cors',
                body: formData
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Falha ao cadastrar o usuário');
            }

            console.log(data);
            alert('Cadastrado com sucesso!');
            window.location.href = '../pages/login.html';
        } catch (error) {
            console.error(error);
            alert(error.message || 'Falha ao cadastrar o usuário');
        }
    });
}

register();