<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <!-- Scripts -->
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        $(document).ready(function() {
            $('#slideTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true,
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan MENU data',
                    zeroRecords: 'Tidak ada data ditemukan',
                    info: 'Menampilkan START - END dari TOTAL data',
                    infoEmpty: 'Tidak ada data tersedia',
                    paginate: {
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                }
            });
        });
    </script>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main class="flex">
            @include('layouts.sidemenu')
            <div class="flex-1">
                {{ $slot }}
            </div>
        </main>
        <div style="color: white; text-align: center; padding: 16px;" class="bg-gray-800">
            <footer class="text-lg font-semibold">
                <p>&copy; {{ date('Y') }} Aplikasi Anda. All rights reserved.</p>
            </footer>
        </div>
    </div>
</body>

</html>
