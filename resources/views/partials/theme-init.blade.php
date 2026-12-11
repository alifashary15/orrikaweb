{{-- Pasang tema sebelum halaman digambar (mencegah kilatan terang). Default: terang; ikut pilihan yang tersimpan. --}}
<meta name="color-scheme" content="light dark">
<script>
    (function () {
        try {
            var t = localStorage.getItem('orrika-theme');
            document.documentElement.setAttribute('data-theme', t === 'dark' ? 'dark' : 'light');
        } catch (e) {
            document.documentElement.setAttribute('data-theme', 'light');
        }
    })();
</script>
