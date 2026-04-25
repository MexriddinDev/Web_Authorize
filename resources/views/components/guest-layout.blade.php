<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - {{ $title ?? 'Kirish' }}</title>

    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap">

    <!-- Vite (CSS + JS) -->
    @vite(['resources/css/app.css'])

    @stack('styles')
</head>
<body class="font-sans antialiased bg-[var(--sand)] text-[var(--ink)]">

{{ $slot }}

@stack('scripts')

<!-- Agar kerak bo'lsa global scriptlar -->
<script>
    // Umumiy yordamchi funksiyalar (agar kerak bo'lsa)
    function eye(id) {
        const input = document.getElementById(id);
        if (input) {
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    }
</script>
</body>
</html>
