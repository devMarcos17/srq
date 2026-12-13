(() => {
    const SRQ_API_URLS = {
        local: 'http://127.0.0.1:8000/api',
        production: 'https://srq.onrender.com/api'
    };

    const srqIsLocal = ['localhost', '127.0.0.1', ''].includes(window.location.hostname);
    const BASE_URL = typeof API_BASE_URL !== 'undefined'
        ? API_BASE_URL
        : (srqIsLocal ? SRQ_API_URLS.local : SRQ_API_URLS.production);

    const PERGUNTAS_SRQ = {
        q1_headaches: '1. Tem dores de cabeça frequentes?',
        q2_poor_appetite: '2. Tem falta de apetite?',
        q3_sleeps_badly: '3. Dorme mal?',
        q4_easily_frightened: '4. Assusta-se com facilidade?',
        q5_hands_tremble: '5. Tem tremores de mão?',
        q6_nervous_tense_worried: '6. Sente-se nervoso(a), tenso(a) ou preocupado(a)?',
        q7_poor_digestion: '7. Tem má digestão?',
        q8_trouble_thinking_clearly: '8. Tem dificuldade de pensar com clareza?',
        q9_feels_sad: '9. Tem se sentido triste ultimamente?',
        q10_cries_more: '10. Tem chorado mais do que de costume?',
        q11_difficulty_enjoying_activities: '11. Dificuldades para realizar atividades diárias?',
        q12_difficulty_making_decisions: '12. Dificuldade para tomar decisões?',
        q13_difficulty_at_work: '13. Dificuldades no serviço?',
        q14_unable_useful_role: '14. Incapaz de desempenhar papel útil na vida?',
        q15_lost_interest: '15. Tem perdido o interesse pelas coisas?',
        q16_feels_worthless: '16. Sente-se uma pessoa inútil, sem préstimo?',
        q17_suicidal_thoughts: '17. Tem tido ideia de acabar com a vida?',
        q18_constantly_tired: '18. Sente-se cansado(a) o tempo todo?',
        q19_tires_easily: '19. Cansa-se com facilidade?',
        q20_stomach_discomfort: '20. Sensações desagradáveis no estômago?'
    };

    const LABELS_STATS = {
        total: 'Total de pacientes',
        altered: 'Alterados',
        normal: 'Normais'
    };

    function getAuthHeaders(includeJson = true) {
        const token = sessionStorage.getItem('session');
        const headers = {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
        };
        if (includeJson) {
            headers['Content-Type'] = 'application/json';
        }
        return headers;
    }

    function normalizarPacientes(data) {
        const raw = data?.patients ?? data?.data ?? data;

        if (Array.isArray(raw)) return raw;
        if (Array.isArray(raw?.data)) return raw.data;
        if (raw && typeof raw === 'object') {
            if ('name' in raw) return [raw];
            return Object.values(raw);
        }
        return [];
    }

    function renderDashboard(data) {
        const container = document.getElementById('dashboardStats');
        if (!container) return;

        const stats = data?.stats ?? data ?? {};
        const entries = Object.entries(stats);

        if (entries.length === 0) {
            container.innerHTML = '<p>Nenhuma estatística disponível.</p>';
            return;
        }

        const itens = entries.map(([chave, valor]) => {
            const label = LABELS_STATS[chave] || chave;
            if (typeof valor === 'object' && valor !== null) {
                return `<li><strong>${label}:</strong> ${JSON.stringify(valor)}</li>`;
            }
            return `<li><strong>${label}:</strong> ${valor}</li>`;
        }).join('');

        container.innerHTML = `<ul>${itens}</ul>`;
    }

    async function loadDashboard() {
        const container = document.getElementById('dashboardStats');
        if (!container) return;

        try {
            const response = await fetch(`${BASE_URL}/patient/dashboard`, {
                method: 'GET',
                headers: getAuthHeaders(false),
                mode: 'cors'
            });

            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Erro ao carregar dashboard');
            }

            renderDashboard(data);
        } catch (error) {
            console.error(error);
            container.innerHTML = `<p>${error.message}</p>`;
        }
    }

    function bindDashboardButton() {
        const btn = document.getElementById('btnLoadDashboard');
        if (!btn) return;
        btn.addEventListener('click', loadDashboard);
    }

    function mostrarResultado(data) {
        const container = document.getElementById('resultado');
        if (!container) return;

        const patients = normalizarPacientes(data);

        if (patients.length === 0) {
            container.innerHTML = '<p>Nenhum paciente encontrado.</p>';
            return;
        }

        container.innerHTML = patients.map(patient => {
            const peso = Number(patient.weight);
            const altura = Number(patient.height);
            let imc = 'N/A';

            if (peso > 0 && altura > 0) {
                const alturaEmMetros = altura > 3 ? altura / 100 : altura;
                imc = (peso / (alturaEmMetros * alturaEmMetros)).toFixed(2);
            }

            const respostasPositivas = Object.entries(PERGUNTAS_SRQ)
                .filter(([chave]) => Boolean(patient[chave]))
                .map(([, texto]) => `<li>${texto} — <strong>Sim</strong></li>`)
                .join('');

            const totalSim = Object.keys(PERGUNTAS_SRQ).filter(chave => Boolean(patient[chave])).length;
            const statusTexto = patient.status === 'altered' ? 'Alterado' : 'Normal';

            return `
                <fieldset>
                    <legend><strong>${patient.name}</strong> (${statusTexto})</legend>
                    <p><strong>Idade:</strong> ${patient.age} anos | <strong>CPF:</strong> ${patient.cpf}</p>
                    <p><strong>E-mail:</strong> ${patient.email} | <strong>Telefone:</strong> ${patient.phone}</p>
                    <p><strong>Empresa:</strong> ${patient.company_name} | <strong>Cargo:</strong> ${patient.job_title}</p>
                    <p><strong>Peso:</strong> ${patient.weight} kg | <strong>Altura:</strong> ${patient.height} | <strong>IMC:</strong> ${imc}</p>
                    <p><strong>Pontuação SRQ-20:</strong> ${totalSim}/20 respostas "Sim"</p>
                    <details>
                        <summary>Ver perguntas respondidas com "Sim" (${totalSim})</summary>
                        <ul>
                            ${respostasPositivas || '<li>Nenhuma resposta positiva.</li>'}
                        </ul>
                    </details>
                </fieldset>
                <br>
            `;
        }).join('');
    }

    async function fetchPatientsByStatus(status) {
        const container = document.getElementById('resultado');
        try {
            const response = await fetch(`${BASE_URL}/patient/filter`, {
                method: 'POST',
                headers: getAuthHeaders(true),
                mode: 'cors',
                body: JSON.stringify({ status })
            });

            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Erro ao filtrar pacientes');
            }

            mostrarResultado(data);
        } catch (error) {
            console.error(error);
            if (container) container.innerHTML = `<p>${error.message}</p>`;
        }
    }

    async function downloadPdf(endpoint, filename) {
        const container = document.getElementById('resultado');
        try {
            const response = await fetch(`${BASE_URL}/patient${endpoint}`, {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${sessionStorage.getItem('session')}`,
                    'Accept': 'application/pdf, application/json'
                },
                mode: 'cors'
            });

            if (!response.ok) {
                const rawText = await response.text();
                let detalhes = rawText;

                try {
                    const parsed = JSON.parse(rawText);
                    detalhes = parsed.message || JSON.stringify(parsed.errors || parsed);
                } catch (_) {}

                console.error(`Erro PDF [${response.status}] em ${endpoint}:`, rawText);
                throw new Error(`HTTP ${response.status}: ${detalhes || 'Erro ao baixar PDF'}`);
            }

            const blob = await response.blob();
            const url = window.URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            link.remove();
            window.URL.revokeObjectURL(url);
        } catch (error) {
            console.error(error);
            if (container) {
                container.innerHTML = `<p><strong>Falha ao baixar PDF:</strong> ${error.message}</p>`;
            }
        }
    }

    function filterPatient() {
        const btnNormal = document.getElementById('btnFilterNormal');
        const btnAltered = document.getElementById('btnFilterAltered');
        const btnPdfNormal = document.getElementById('btnPdfNormal');
        const btnPdfAltered = document.getElementById('btnPdfAltered');
        const btnPdfTotal = document.getElementById('btnPdfTotal');

        if (btnNormal) {
            btnNormal.addEventListener('click', () => fetchPatientsByStatus('normal'));
        }
        if (btnAltered) {
            btnAltered.addEventListener('click', () => fetchPatientsByStatus('altered'));
        }
        if (btnPdfNormal) {
            btnPdfNormal.addEventListener('click', () => downloadPdf('/normal', 'pacientes-normal.pdf'));
        }
        if (btnPdfAltered) {
            btnPdfAltered.addEventListener('click', () => downloadPdf('/altered', 'pacientes-alterado.pdf'));
        }
        if (btnPdfTotal) {
            btnPdfTotal.addEventListener('click', () => downloadPdf('/total', 'pacientes-total.pdf'));
        }
    }

    async function filterByQuestion() {
        const btn = document.getElementById('btnFilterByQuestion');
        if (!btn) return;

        btn.addEventListener('click', async () => {
            const question = document.getElementById('selectQuestion').value;
            const value = document.getElementById('selectQuestionValue').value === 'true';

            try {
                const response = await fetch(`${BASE_URL}/patient/filterByQuestion`, {
                    method: 'POST',
                    headers: getAuthHeaders(true),
                    mode: 'cors',
                    body: JSON.stringify({ question, value })
                });

                const data = await response.json();
                if (!response.ok) {
                    throw new Error(data.message || 'Erro ao filtrar por pergunta');
                }

                mostrarResultado(data);
            } catch (error) {
                console.error(error);
                document.getElementById('resultado').innerHTML = `<p>${error.message}</p>`;
            }
        });
    }

    bindDashboardButton();
    loadDashboard();
    filterPatient();
    filterByQuestion();
})();