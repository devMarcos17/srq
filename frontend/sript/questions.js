//formQuestions

async function questions() {
    const form = document.getElementById('formQuestions');
    form.addEventListener('submit', async event => {
        event.preventDefault();

        const formData = new FormData(form);

        try {
            const response = await fetch('http://127.0.0.1:8000/api/patient/create', {
                method: 'POST',
                mode: 'cors',
                body: formData
            });

            const data = await response.json();
            if (!response.ok) {
                throw new Error('Error ao registrar formulario');
            }

            alert('Formulário registrado!');
        } catch (error) {
            console.log(error);
        }
    });
}
questions();