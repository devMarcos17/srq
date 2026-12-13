async function logout() {
    const token = 'Bearer ' + sessionStorage.getItem('session');
    try {
        const response = await fetch('http://127.0.0.1:8000/api/auth/logout', {
            method: 'POST',
            headers: {
                'Authorization': token,
                'Accept': 'application/json',
            },
            mode: 'cors'
        });
        const data = await response.json();

        if (!response.ok) {
            throw new Error('Error ao sair');
        }
        window.location.href = '../pages/login.html';
    } catch (error) {
        console.log(error);
    }
}
logout();