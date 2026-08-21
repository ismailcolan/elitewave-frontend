<!DOCTYPE html>
<html lang="en">

<x-head css='{!! isset($css) ? $css : "" !!}'/>
<body <?php echo (isset($bodyClass) ? 'class="' . $bodyClass . ' custom-cursor"' : 'class="custom-cursor"'); ?>>
    
    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <div class="page-wrapper">
        
        <x-headerStyleOne/>

    <section class="page-header">
        <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/main-slider-bg-4-3.jpg);"></div><!-- /.page-header__bg -->
        <div class="container">
            <div class="page-header__content">
                <h2 class="page-header__title">{{ $title }}</h2>
                <ul class="transwide-breadcrumb list-unstyled">
                    <li><a href="{{ url("/") }}">Home</a></li>
                    <li><span>{{ $subtitle }}</span></li>
                </ul><!-- /.transwide-breadcrumb list-unstyled -->
            </div><!-- /.page-header__content -->
        </div><!-- /.container -->
    </section><!-- /.page-header -->

    @yield('content')
    

    <x-loader/>

   <x-scripts/>

</body>

</html>