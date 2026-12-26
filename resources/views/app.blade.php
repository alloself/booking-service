<!doctype html>
<html lang="{{ app()->getLocale() }}" @if (config('booking.is_public_demo')) data-public-demo @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if (config('booking.is_public_demo'))
        <meta name="robots" content="noindex">
    @endif
    <title>{{ __('app.title') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite('resources/spa/app/main.ts')
</head>
<body>
    <div id="app"></div>
</body>
</html>
