{{-- Colors, font, animations and scripts shared by the public and admin layouts. --}}
<link rel="icon" href="/images/muser-mark.svg?v=3" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.bunny.net">
<link rel="stylesheet" href="https://fonts.bunny.net/css?family=nunito:400,600,700,800&display=swap">
<link rel="stylesheet" href="/css/muser.css?v={{ filemtime(public_path('css/muser.css')) }}">
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: { sans: ['Nunito', 'Segoe UI', 'sans-serif'] },
                colors: {
                    night: '#0f0d1a', panel: '#1a1730', raised: '#242040', deep: '#080711',
                    gold: { DEFAULT: '#e8b647', dark: '#d4a235' },
                    slate: { 100: '#f5f3ff', 200: '#e6e2f5', 300: '#cfc9e6', 400: '#aaa4c6', 500: '#958fb3', 600: '#5b5580', 700: '#3f3a5e' },
                },
            },
        },
    };
</script>
<script src="/js/muser.js?v={{ filemtime(public_path('js/muser.js')) }}" defer></script>
