    <script src="{{ asset("/assets/vendors/jquery/jquery-3.7.1.min.js") }}"></script>
    <script src="{{ asset("/assets/vendors/bootstrap/js/bootstrap.bundle.min.js") }}"></script>
    <script src="{{ asset("/assets/vendors/bootstrap-select/bootstrap-select.min.js") }}"></script>
    <script src="{{ asset("/assets/vendors/jarallax/jarallax.min.js") }}"></script>
    <script src="{{ asset("/assets/vendors/jquery-ui/jquery-ui.js") }}"></script>
    <script src="{{ asset("/assets/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js") }}"></script>
    <script src="{{ asset("/assets/vendors/jquery-appear/jquery.appear.min.js") }}"></script>
    <script src="{{ asset("/assets/vendors/jquery-circle-progress/jquery.circle-progress.min.js") }}"></script>
    <script src="{{ asset("/assets/vendors/jquery-magnific-popup/jquery.magnific-popup.min.js") }}"></script>
    <script src="{{ asset("/assets/vendors/jquery-validate/jquery.validate.min.js") }}"></script>
    <script src="{{ asset("/assets/vendors/imagesloaded/imagesloaded.min.js") }}"></script>
    <script src="{{ asset("/assets/vendors/wnumb/wNumb.min.js") }}"></script>
    <script src="{{ asset("/assets/vendors/owl-carousel/js/owl.carousel.min.js") }}"></script>
    <script src="{{ asset("/assets/vendors/wow/wow.js") }}"></script>
    <script src="{{ asset("/assets/vendors/isotope/isotope.js") }}"></script>
    <script src="{{ asset("/assets/vendors/countdown/countdown.min.js") }}"></script>

    <!-- template js -->
    <script src="{{ asset("/assets/js/transwide.js") }}"></script>

    @stack('scripts')

    <link rel="stylesheet" href="{{ asset('/assets/css/chatbot.css') }}?v=20261202c">
    <x-chatbot />
    <script src="{{ asset('/assets/js/chatbot.js') }}?v=20261202c"></script>
    <script src="{{ asset('/assets/js/chatbot-quote-form.js') }}?v=20261202c"></script>
    <script src="{{ asset('/assets/js/chatbot-help-choose.js') }}?v=20261201"></script>
    @stack('scripts')




