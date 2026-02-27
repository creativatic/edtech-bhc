// resources/js/evaluation.js
// Sistema de evaluación con temporizador y validaciones
console.log('EVALUATION JS CARGADO');

class EvaluationController {
    constructor(evaluationId, courseId, questions) {
        this.evaluationId = evaluationId;
        this.courseId = courseId;
        this.questions = questions;
        this.answers = {};
        this.startTime = new Date();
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
        // Validar que todas las preguntas estén respondidas
        if (Object.keys(this.answers).length < this.questions.length) {
            alert('Debes responder todas las preguntas antes de enviar.');
            return;
        }

        // Confirmar envío
        if (!confirm('¿Estás seguro de enviar la evaluación? No podrás cambiar tus respuestas.')) {
            return;
        }

        try {
            const response = await fetch(`/cursos/${this.courseId}/evaluacion/enviar`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    answers: this.answers
                })
            });

            if (!response.ok) {
                throw new Error('Error al enviar evaluación');
            }

            const result = await response.json();
            
            // Redirigir a resultados
            window.location.href = result.redirect || `/cursos/${this.courseId}/evaluacion/resultados`;
            
        } catch (error) {
            console.error('Error:', error);
            alert('Hubo un error al enviar la evaluación. Por favor intenta nuevamente.');
        }
    }
}
