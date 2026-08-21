


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Home RTL || Elite Wave 360 || Professional Transportation & Logistics')</title>
    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset("/assets/images/favicons/apple-touch-icon.png") }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset("/assets/images/favicons/favicon-32x32.png") }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset("/assets/images/favicons/favicon-16x16.png") }}" />
    <link rel="manifest" href="{{ asset("/assets/images/favicons/site.webmanifest") }}" />
    <meta name="description" content="EliteWave 360 is a professional transportation and logistics platform specially designed for transportation, logistics, cargo, transport, delivery services, cargo services, moving companies, shipment, storage services, and all other business and transport cargo websites." />

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/assets/vendors/bootstrap/css/bootstrap.min.css") }}" />
    <link rel="stylesheet" href="{{ asset("/assets/vendors/bootstrap-select/bootstrap-select.min.css") }}" />
    <link rel="stylesheet" href="{{ asset("/assets/vendors/animate/animate.min.css") }}" />
    <link rel="stylesheet" href="{{ asset("/assets/vendors/jquery-ui/jquery-ui.css") }}" />
    <link rel="stylesheet" href="{{ asset("/assets/vendors/fontawesome/css/all.min.css") }}" />
    <link rel="stylesheet" href="{{ asset("/assets/vendors/transwide-icons/style.css") }}" />
    <link rel="stylesheet" href="{{ asset("/assets/vendors/jarallax/jarallax.css") }}" />
    <link rel="stylesheet" href="{{ asset("/assets/vendors/jquery-magnific-popup/jquery.magnific-popup.css") }}" />
    <link rel="stylesheet" href="{{ asset("/assets/vendors/owl-carousel/css/owl.carousel.min.css") }}" />
    <link rel="stylesheet" href="{{ asset("/assets/vendors/owl-carousel/css/owl.theme.default.min.css") }}" />

    <!-- template styles -->
    <link rel="stylesheet" href="{{ asset("/assets/css/transwide-rtl.css") }}" />
    <link rel="stylesheet" href="{{ asset("/assets/css/transwide-custom-rtl.css") }}" />
    <link rel="stylesheet" href="{{ asset("/assets/vendors/transwide-toolbar/css/transwide-toolbar.css") }}">

    {{-- Optional dynamic CSS --}}
    <?php echo (isset($css) ? $css   : '')?>

</head>


