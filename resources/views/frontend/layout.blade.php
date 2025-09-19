<!DOCTYPE html>
<html lang="en">
<head>
        
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Index - Yummy Bootstrap Template</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="{{ asset('frontend_assets/design_assets/assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('frontend_assets/design_assets/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Amatic+SC:wght@400;700&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('frontend_assets/design_assets/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend_assets/design_assets/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend_assets/design_assets/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend_assets/design_assets/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend_assets/design_assets/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('frontend_assets/design_assets/assets/css/main.css') }}" rel="stylesheet">

    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="{{ asset('frontend_assets/css/styles.css') }}" rel="stylesheet" />

</head>
    <body>
        <!-- Navigation-->
        @include('frontend.parts.nav')
        @yield('content')
        <!-- Footer-->
        @include('frontend.parts.footer')
        <!-- JQuery core JS-->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="{{ asset('frontend_assets/js/scripts.js') }}"></script>
        <!-- Cart Custom JS-->
        <script src="{{ asset('frontend_assets/js/carts.js') }}"></script>
        <!-- Vendor JS Files -->
        <script src="{{ asset('frontend_assets/design_assets/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('frontend_assets/design_assets/assets/vendor/php-email-form/validate.js') }}"></script>
        <script src="{{ asset('frontend_assets/design_assets/assets/vendor/aos/aos.js') }}"></script>
        <script src="{{ asset('frontend_assets/design_assets/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
        <script src="{{ asset('frontend_assets/design_assets/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
        <script src="{{ asset('frontend_assets/design_assets/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
        <!-- Main JS File -->
        <script src="{{ asset('frontend_assets/design_assets/assets/js/main.js') }}"></script>
        @yield('script')
    </body>
</html>