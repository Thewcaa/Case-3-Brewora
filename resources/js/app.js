// Brewora uses Livewire's bundled Alpine.js instance for reactive UI helpers.
document.addEventListener('alpine:init', () => {
    window.Alpine.data('breworaToast', () => ({
        toasts: [],
        init() {
            window.addEventListener('toast', (event) => {
                const detail = Array.isArray(event.detail) ? event.detail[0] : event.detail;
                this.push(detail);
            });
        },
        push(payload) {
            if (!payload || !payload.message) return;
            const id = Date.now() + Math.random();
            const type = payload.type || 'success';
            this.toasts.push({ id, message: payload.message, type });
            setTimeout(() => this.dismiss(id), 4500);
        },
        dismiss(id) {
            this.toasts = this.toasts.filter((item) => item.id !== id);
        },
    }));
});
