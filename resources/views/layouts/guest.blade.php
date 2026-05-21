<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Admin Dashboard QA Demo') }}</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <div class="container min-vh-100 d-flex align-items-center justify-content-center">
            <div class="card shadow-sm border-0" style="max-width: 440px; width: 100%;">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1">Admin Dashboard QA Demo</h1>
                    <p class="text-muted mb-4">Masuk untuk mulai demo pengujian.</p>
                {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
