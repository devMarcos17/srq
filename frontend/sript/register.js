async function register() {
    const form = document.getElementById('formRegister');
    form.addEventListener('submit', async event => {
        event.preventDefault();

        const formData = new FormData(form);

        try {
            const response = await fetch('http://127.0.0.1:8000/api/auth/register', {
                method: 'POST',
                mode: 'cors',
                body: formData
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error('Falha ao cadastrar o usuario');
            }

            console.log(data);
            alert('Cadastrado com sucesso!');
        } catch (error) {
            console.log(error);
        }

    });
}
register();