<!DOCTYPE html>
<html lang="en">

<x-head css='{!! isset($css) ? $css : "" !!}'/>
<body <?php echo (isset($bodyClass) ? 'class="' . $bodyClass . ' custom-cursor boxed-wrapper"' : 'class="custom-cursor boxed-wrapper"'); ?>>
    
    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <div class="page-wrapper">
        
        <x-headerStyleOne/>


    @yield('content')
    

    <x-loader/>

   <x-scripts/>

</body>

</html>