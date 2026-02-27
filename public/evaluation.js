// resources/js/evaluation.js
// Sistema de evaluación con temporizador y validaciones
alert('OJO EVALUATION JS CARGADO');
console.log('EVALUATION JS CARGADO');

class EvaluationController {
    constructor(evaluationId, courseId, questions, submitUrl) {
        this.evaluationId = evaluationId;
        this.courseId = courseId;
        this.questions = questions;
        this.submitUrl = submitUrl;
        this.answers = {};
        this.csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        this.init();
    }

    init() {
        this.setupEventListeners();
        this.updateProgress();
        this.startAutoSave();
    }

    setupEventListeners() {
        // Capturar respuestas
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', (e) => {
                const questionId = e.target.dataset.questionId;
                const answer = parseInt(e.target.value);

                this.answers[questionId] = answer;
                this.updateProgress();
            });
        });

        // Enviar evaluación
        const submitBtn = document.getElementById('submit-evaluation');
        if (submitBtn) {
            submitBtn.addEventListener('click', () => {
                this.submitEvaluation();
            });
        }

        // Prevenir salida accidental
        window.addEventListener('beforeunload', (e) => {
            if (Object.keys(this.answers).length > 0 && Object.keys(this.answers).length < this.questions.length) {
                e.preventDefault();
                e.returnValue = '¿Estás seguro de que quieres salir? Tu progreso no se guardará.';
            }
        });
    }

    updateProgress() {
        const answered = Object.keys(this.answers).length;
        const total = this.questions.length;
        const percentage = (answered / total) * 100;

        const progressBar = document.getElementById('evaluation-progress-bar');
        const progressText = document.getElementById('evaluation-progress-text');
        
        if (progressBar) {
            progressBar.style.width = percentage + '%';
        }
        
        if (progressText) {
            progressText.textContent = `${answered} de ${total} preguntas respondidas`;
        }

        // Habilitar botón de enviar solo si todas están respondidas
        const submitBtn = document.getElementById('submit-evaluation');
        if (submitBtn) {
            submitBtn.disabled = answered < total;
        }
        console.log({
            answered,
            total,
            answers: this.answers,
            questions: this.questions
        });

    }

    startAutoSave() {
        // Guardar respuestas cada 30 segundos (opcional)
        setInterval(() => {
            if (Object.keys(this.answers).length > 0) {
                this.saveProgress();
            }
        }, 30000);
    }

    async saveProgress() {
        // Implementar si quieres guardar progreso parcial
        console.log('Guardando progreso parcial:', this.answers);
    }

    async submitEvaluation() {
        if (Object.keys(this.answers).length < this.questions.length) {
            alert('Debes responder todas las preguntas antes de enviar.');
            return;
        }

        if (!confirm('¿Estás seguro de enviar la evaluación?')) {
            return;
        }

        try {
            const formData = new FormData();
            formData.append('_token', this.csrfToken);

            Object.entries(this.answers).forEach(([questionId, answer]) => {
                formData.append(`answers[${questionId}]`, answer);
            });

            const response = await fetch(this.submitUrl, {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                throw new Error('Error HTTP');
            }

            const result = await response.json();

            window.location.href = result.redirect;
        } catch (error) {
            console.error(error);
            alert('Hubo un error al enviar la evaluación. Por favor intenta nuevamente.');
        }
    }

}