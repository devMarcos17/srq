const API_URLS = {
    local: 'http://127.0.0.1:8000/api',
    production: 'https://srq.onrender.com/api'
};

const isLocal = ['localhost', '127.0.0.1', ''].includes(window.location.hostname);

const API_BASE_URL = isLocal ? API_URLS.local : API_URLS.production;

function renderUserInfo(data) {
    const container = document.getElementById('userInfo');
    if (!container) {
        return;
    }

    const user = data.user ? data.user : data;

    if (!user || typeof user !== 'object') {
        container.innerHTML = '<p>Não foi possível ler os dados do usuário.</p>';
        return;
    }

    const name = user.name ? user.name : 'Não informado';
    const email = user.email ? user.email : 'Não informado';
    const role = user.role ? user.role : 'Não informado';
    const id = user.id ? user.id : '-';

    container.innerHTML = `
        <p>
            <strong>Usuário:</strong> ${name} |
            <strong>E-mail:</strong> ${email} |
            <strong>Perfil:</strong> ${role} |
            <strong>ID:</strong> ${id}
        </p>
    `;
}

async function me() {
    const token = 'Bearer ' + sessionStorage.getItem('session');
    const container = document.getElementById('userInfo');

    try {
        const response = await fetch(`${API_BASE_URL}/auth/me`, {
            method: 'POST',
            headers: {
                'Authorization': token,
                'Accept': 'application/json',
            },
            mode: 'cors'
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Erro ao exibir seus dados');
        }

        console.log(data);
        renderUserInfo(data);
    } catch (error) {
        console.log(error);
        if (container) {
            container.innerHTML = `<p>Erro ao carregar dados do usuário: ${error.message}</p>`;
        }
    }
}

me();