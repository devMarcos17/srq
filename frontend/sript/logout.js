async function logout() {
    const token = 'Bearer ' + sessionStorage.getItem('session');
    try {
        const response = await fetch(`${API_BASE_URL}/auth/logout`, {
            method: 'POST',
            headers: {
                'Authorization': token,
                'Accept': 'application/json',
            },
            mode: 'cors'
        });
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Erro ao sair');
        }

        sessionStorage.removeItem('session');
        sessionStorage.removeItem('role');
        window.location.href = '../pages/login.html';
    } catch (error) {
        console.log(error);
    }
}

logout();