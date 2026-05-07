<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="{{ config('ppid.default_meta.description') }}">
        <meta name="theme-color" content="#067ac1">
        <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 120 120'%3E%3Crect width='120' height='120' rx='28' fill='%23067ac1'/%3E%3Cpath d='M28 80V28h28c18 0 30 8 30 24 0 11-7 18-17 21l19 19H73L58 75H44v17H28Zm16-30h11c9 0 15-4 15-11s-6-11-15-11H44v22Z' fill='white'/%3E%3C/svg%3E">
        <title>{{ config('ppid.default_meta.title') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-brand-mist text-slate-900 antialiased">
        <div id="app"></div>
    </body>
</html>
