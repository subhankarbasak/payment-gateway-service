// resources/js/theme.js
document.addEventListener('alpine:init', () => {
    Alpine.data('theme', () => ({
        darkMode: localStorage.getItem('darkMode') === 'true',
        init() {
            this.$watch('darkMode', value => {
                localStorage.setItem('darkMode', value);
                document.documentElement.classList.toggle('dark', value);
            });
        },
    }));
});