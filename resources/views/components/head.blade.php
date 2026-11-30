{{--
  Contratto Filament 5.x: @filamentStyles precedes the theme CSS.
  Public pages may still contain Filament/Livewire components.
--}}
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @head
    <style>[x-cloak] { display: none !important; }</style>
    <script>
        if (typeof Storage !== 'undefined' && localStorage.getItem('dark_mode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @filamentStyles
    @vite(['resources/css/app.css'], 'themes/'.$pubTheme)
</head>
