<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Spin the Wheel - Get Love')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">


    @yield('styles')
</head>

<body>

    {{-- Navbar --}}
    @include('navbar')

    {{-- Customize Modal (Global) --}}
    @include('customize-modal')

    {{-- Main Content Wrapper for proper spacing --}}
    <div class="main-content-wrapper">
        @yield('content')
    </div>

    {{-- Footer --}}
    @include('footer')

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
     <script src="{{ asset('js/app.js') }}" defer></script>




    @yield('scripts')

</body>

</html>
