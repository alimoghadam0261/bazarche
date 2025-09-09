<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Page Title' }}</title>


    @vite([
'resources/css/app.css',
'resources/js/app.js',
])

    @livewireStyles
</head>
<body dir="rtl">
@livewire('componets.public.topmenu')
{{ $slot }}


@livewireScripts
</body>
</html>
