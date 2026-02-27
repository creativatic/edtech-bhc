// resources/js/video-player.js
// Sistema de control de reproducción de video con restricciones estrictas

class VideoProgressController {
    constructor(videoId, videoDuration, initialProgress = 0) {
        this.videoId = videoId;
        this.videoDuration = videoDuration;
        this.segundosVistos = initialProgress;
        this.ultimaPosicion = initialProgress;
        this.maxPositionReached = initialProgress;
        this.completado = false;
        this.lastSaveTime = 0;
        this.saveInterval = 20; // segundos
        this.completionThreshold = 0.95; // 95%
        
        this.player = document.getElementById('video-player');
        this.progressBar = document.getElementById('progress-bar');
        this.progressText = document.getElementById('progress-text');
        this.currentTimeDisplay = document.getElementById('current-time');
        this.completionAlert = document.getElementById('completion-alert');
        
        this.csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.updateUI();
    }

    setupEventListeners() {
        // Prevenir adelanto del video
        this.player.addEventListener('seeking', (e) => {
            const targetTime = this.player.currentTime;
            
            // Permitir retroceder, pero no adelantar más allá de lo ya visto
            if (targetTime > this.maxPositionReached + 2) {
                console.warn('Intento de adelantar video bloqueado');
                this.player.currentTime = this.maxPositionReached;
                this.showWarning('No puedes adelantar el video. Debes verlo completo.');
                return false;
            }
        });

        // Actualizar progreso
        this.player.addEventListener('timeupdate', () => {
            this.handleTimeUpdate();
        });

        // Detectar pausa/play para guardar progreso
        this.player.addEventListener('pause', () => {
            this.saveProgress();
        });

        // Guardar progreso al salir de la página
        window.addEventListener('beforeunload', () => {
            this.saveProgress();
        });

        // Prevenir manipulación de controles
        this.player.addEventListener('contextmenu', (e) => {
            e.preventDefault();
            return false;
        });

        // Detectar cambios de velocidad (opcional: bloquear)
        this.player.addEventListener('ratechange', () => {
            if (this.player.playbackRate !== 1.0) {
                console.warn('Cambio de velocidad detectado');
                // Opcional: forzar velocidad normal
                // this.player.playbackRate = 1.0;
            }
        });
    }

    handleTimeUpdate() {
        const currentTime = Math.floor(this.player.currentTime);
        
        // Actualizar máxima posición alcanzada
        if (currentTime > this.maxPositionReached) {
            this.maxPositionReached = currentTime;
        }

        // Actualizar estado
        this.segundosVistos = currentTime;
        this.ultimaPosicion = this.player.currentTime;

        // Actualizar UI
        this.updateUI();

        // Guardar progreso cada X segundos
        if (currentTime - this.lastSaveTime >= this.saveInterval) {
            this.saveProgress();
            this.lastSaveTime = currentTime;
        }

        // Verificar si se completó
        this.checkCompletion();
    }

    updateUI() {
        const percentage = (this.segundosVistos / this.videoDuration) * 100;
        
        if (this.progressBar) {
            this.progressBar.style.width = percentage + '%';
        }
        
        if (this.progressText) {
            this.progressText.textContent = Math.round(percentage) + '%';
        }
        
        if (this.currentTimeDisplay) {
            this.currentTimeDisplay.textContent = this.formatTime(this.segundosVistos) + 
                ' / ' + this.formatTime(this.videoDuration);
        }
    }

    checkCompletion() {
        const percentage = (this.segundosVistos / this.videoDuration);
        
        if (percentage >= this.completionThreshold && !this.completado) {
            this.markAsCompleted();
        }
    }

    markAsCompleted() {
        this.completado = true;
        console.log('✓ Video completado');
        
        // Mostrar mensaje de completado
        if (this.completionAlert) {
            this.completionAlert.classList.remove('hidden');
        }

        // Habilitar botón de siguiente video
        const nextButton = document.getElementById('next-video-btn');
        if (nextButton) {
            nextButton.disabled = false;
            nextButton.classList.remove('opacity-50', 'cursor-not-allowed');
        }

        // Guardar progreso inmediatamente
        this.saveProgress();
    }

    async saveProgress() {
        const data = {
            segundos_vistos: this.segundosVistos,
            ultima_posicion: this.ultimaPosicion,
        };

        try {
            const response = await fetch(`/videos/${this.videoId}/progress`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(data)
            });

            if (!response.ok) {
                throw new Error('Error al guardar progreso');
            }

            const result = await response.json();
            
            if (result.success) {
                console.log('Progreso guardado:', result.porcentaje + '%');
                
                // Si el servidor indica que está completado
                if (result.completado && !this.completado) {
                    this.markAsCompleted();
                }
            }
        } catch (error) {
            console.error('Error guardando progreso:', error);
            // No mostrar error al usuario para no interrumpir la experiencia
        }
    }

    showWarning(message) {
        // Crear overlay temporal
        const overlay = document.createElement('div');
        overlay.className = 'fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50';
        overlay.innerHTML = `
            <div class="bg-white rounded-lg p-8 max-w-md text-center">
                <div class="text-6xl mb-4">⚠️</div>
                <h3 class="text-xl font-bold mb-2">Video Bloqueado</h3>
                <p class="text-gray-600">${message}</p>
            </div>
        `;
        
        document.body.appendChild(overlay);
        
        setTimeout(() => {
            overlay.remove();
        }, 2000);
    }

    formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }

    // Método para limpiar recursos
    destroy() {
        this.saveProgress();
        // Aquí podrías remover event listeners si es necesario
    }
}