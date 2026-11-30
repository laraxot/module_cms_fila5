{{--
  Contratto Filament 5.x: notifications, Filament scripts, then theme JS.
--}}
@livewire('notifications')
@filamentScripts
@vite(['resources/js/app.js'], 'themes/'.$pubTheme)

@stack('scripts')
@yield('scripts')
