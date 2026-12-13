const API_URLS = {
    local: 'http://127.0.0.1:8000/api',
    production: 'https://srq.onrender.com/api'
};

const isLocal = ['localhost', '127.0.0.1', ''].includes(window.location.hostname);

const API_BASE_URL = isLocal ? API_URLS.local : API_URLS.production;

async function login() {
    const form = document.getElementById('formLogin');
    if (!form) return;

    form.addEventListener('submit', async event => {
        event.preventDefault();

        const formData = new FormData(form);

        try {
            const response = await fetch(`${API_BASE_URL}/auth/login`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();

            console.log('Status:', response.status);
            console.log('Resposta:', data);

            if (response.ok) {
                sessionStorage.setItem('session', data.access_token);
                if (data.role) {
                    sessionStorage.setItem('role', data.role);
                }

                alert('Autenticado com sucesso!');
                window.location.href = '../pages/index.html';
            } else {
                alert(data.message || JSON.stringify(data.errors));
            }
        } catch (error) {
            console.error('Erro:', error);
            alert('Erro ao conectar com o servidor.');
        }
    });
}

login();