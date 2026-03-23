

    <!-- Footer -->
<footer class="text-light section-dark m-2 mt-0 rounded-1">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-12">
                    <div class="d-lg-flex align-items-center justify-content-between text-center">
                        <div>
                            <h3 class="fs-20">Address</h3>
                            742 Evergreen Terrace<br>
                            Brooklyn, NY 11201
                        </div>
                        <div>
                            <img src="images/logo-white.webp" class="w-150px" alt=""><br>
                            <div class="social-icons mb-sm-20 mt-4">
                                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                                <a href="#"><i class="fa-brands fa-youtube"></i></a>
                            </div>

                        </div>
                        <div>
                            <h3 class="fs-20">Contact Us</h3>
                            T. +929 333 9296<br>
                            M. contact@rivora.com
                        </div>
                    </div>
                </div>                    
            </div>
        </div>
        <div class="subfooter">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        Copyright 2026 - Rivora by Designesia
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Javascript Files
    ================================================== -->
    <script src="{{ url('templete/js/vendors.js') }}"></script>
    <script src="{{ url('templete/js/designesia.js') }}"></script>

    <!-- swiper slider -->
    <script src="{{ url('templete/js/swiper.js') }}"></script>
    <script src="{{ url('templete/js/custom-swiper-1.js') }}"></script>

    <!-- form -->
    <script src="{{ url('templete/js/moment.js') }}"></script>
    <script src="{{ url('templete/js/daterangepicker.js') }}"></script>
    <script src="{{ url('templete/js/custom-datepicker.js') }}"></script>

    <div id="buy-now" class="show-on-scroll">
        <a class="btn-buy" href="https://themeforest.net/item/rivora-hotel-booking-html-template/61368522" target="_blank">Buy on <img src="demo/envato.svg" class="" alt=""></a>
    </div>

    @stack('scripts')
</body>
</html>