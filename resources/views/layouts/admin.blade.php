<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Admin</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                margin: 0;
                padding: 0;
                font-family: 'Figtree', sans-serif;
                background: #f9fafb;
            }

            .admin-wrapper {
                display: flex;
                min-height: 100vh;
            }

            .admin-content {
                flex: 1;
                margin-left: 260px;
                transition: margin-left 0.3s ease;
            }

            .admin-header {
                background: white;
                padding: 16px 24px;
                border-bottom: 1px solid #e5e7eb;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .admin-header h1 {
                font-size: 24px;
                font-weight: 600;
                color: #1f2937;
                margin: 0;
            }

            .admin-main {
                padding: 24px;
            }

            @media (max-width: 768px) {
                .admin-content {
                    margin-left: 80px;
                }
            }

            @media (max-width: 640px) {
                .admin-content {
                    margin-left: 0;
                }
            }
        </style>
    </head>
    <body>
        <div class="admin-wrapper">
            <!-- Sidebar -->
            @include('layouts.admin-sidebar')

            <!-- Main Content -->
            <div class="admin-content">
                <!-- Page Heading -->
                @if (isset($header))
                    <div class="admin-header">
                        {{ $header }}
                    </div>
                @endif

                <!-- Page Content -->
                <main class="admin-main">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
