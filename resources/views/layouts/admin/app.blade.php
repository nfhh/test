<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? config('app.name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles

        <script src="https://fastly.jsdelivr.net/npm/tinymce/tinymce.min.js" referrerpolicy="origin"></script>
    </head>
    <body>
        {{ $slot }}

{{--        这允许 Livewire 为您的插件提供某些配置，以便您的应用程序能够正常运行。--}}
        @livewireScriptConfig
    </body>
</html>
