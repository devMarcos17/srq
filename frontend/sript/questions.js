const API_URLS = {
    local: 'http://127.0.0.1:8000/api',
    production: 'https://srq.onrender.com/api'
};

const isLocal = ['localhost', '127.0.0.1', ''].includes(window.location.hostname);
const API_BASE_URL = isLocal ? API_URLS.local : API_URLS.production;

async function questions() {
    const form = document.getElementById('formQuestions');
    if (!form) {
        return;
    }

    form.addEventListener('submit', async event => {
        event.preventDefault();

        const formData = new FormData(form);
        const token = sessionStorage.getItem('session');

        const headers = {
            'Accept': 'application/json'
        };

        if (token) {
            headers['Authorization'] = `Bearer ${token}`;
        }

        try {
            const response = await fetch(`${API_BASE_URL}/patient/create`, {
                method: 'POST',
                headers: headers,
                mode: 'cors',
                body: formData
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Erro ao registrar formulário');
            }

            alert('Formulário registrado!');
        } catch (error) {
            console.error(error);
            alert(error.message || 'Erro ao registrar formulário');
        }
    });
}

questions();