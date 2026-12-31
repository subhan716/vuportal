{{-- Runs before the page is painted, so that a dark page never flashes white. Without a choice, the panel is light. --}}
<script>
    try {
        document.documentElement.dataset.theme = localStorage.getItem('admin-theme') === 'dark' ? 'dark' : 'light';
    } catch {}
</script>
