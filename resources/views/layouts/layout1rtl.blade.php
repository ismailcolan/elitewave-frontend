<!DOCTYPE html>
<html lang="en">

<x-head-rtl css='{!! isset($css) ? $css : "" !!}'/>
<body <?php echo (isset($bodyClass) ? 'class="' . $bodyClass . ' custom-cursor"' : 'class="custom-cursor"'); ?>>
    
    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <div class="page-wrapper">
        
        <x-headerStyleOne/>


    @yield('content')
    

    <x-loader/>

   <x-scripts-rtl/>

</body>

</html>