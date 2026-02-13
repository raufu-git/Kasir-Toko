<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}{{ isset($title) ? '|' . $title : '' }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="/adminlte/dist/css/adminlte.min.css?v=3.2.0">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    @stack('styles')
</head>
<body class="hold-transition sidebar-mini sidebar-collapse">
    <div class="wrapper">
        @include('layouts.navbar')
        @include('layouts.sidebar')
        <div class="content-wrapper">
            @hasSection('title-content')
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>
                                @yield('title-content')
                            </h1>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            <section class="content">
                @yield('content')
            </section>
        </div>
        @include('layouts.footer')
    </div>
    @stack('modals')
    <script src="/adminlte/plugins/jquery/jquery.min.js"></script>
    <script src="/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/adminlte/dist/js/adminlte.min.js?v=3.2.0"></script>
    <script src="/adminlte/plugins/chart.js/Chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
    @if(session('alerts'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let alerts = @json(session('alerts'));

        // Tambahan validasi nomor telepon global
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const telInput = form.querySelector('[name="nomor_tlp"]');
                if (telInput) {
                    const telValue = telInput.value.trim();
                    const telPattern = /^\+?[0-9]{9,15}$/;

                    if (!telPattern.test(telValue)) {
                        e.preventDefault();
                        alerts.push({
                            type: 'error',
                            message: 'Format nomor telepon salah! Gunakan angka saja (boleh diawali +) dengan panjang 9–14 digit.',
                            duration: 4000
                        });
                    }
                }
            });
        });

            //SweetAlert2 Queue
            let delay = 0;
            alerts.forEach(alert => {
                setTimeout(() => {
                    Swal.fire({
                        icon: alert.type,
                        title: alert.message,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: alert.duration || 3000,
                        timerProgressBar: true
                    });
                }, delay);
                delay += (alert.duration || 3000) + 500; // jeda antar alert
            });
        });
    </script>
    @endif
</body>
</html>