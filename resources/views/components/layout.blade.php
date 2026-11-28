<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>{{ config('app.name') }}</title>
</head>

<body class="bg-emerald-100">
    {{-- Header  --}}
    <x-header />

    <main class="py-10 p-4">
        {{ $slot }}
    </main>

    {{-- Footer  --}}
    <x-footer />
</body>

</html>
