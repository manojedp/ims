<script>
    (() => {
        const storedTheme = localStorage.getItem('ims-theme');
        const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        document.documentElement.setAttribute('data-bs-theme', storedTheme || systemTheme);
    })();
</script>
