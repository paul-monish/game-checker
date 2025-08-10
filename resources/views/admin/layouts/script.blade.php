<script src="{{ asset('public/admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('public/admin/assets/libs/metismenujs/metismenujs.min.js') }}"></script>
<script src="{{ asset('public/admin/assets/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('public/admin/assets/libs/feather-icons/feather.min.js') }}"></script>

<script src="{{ asset('public/admin/assets/libs/apexcharts/apexcharts.min.js') }}"></script>

<script src="{{ asset('public/admin/assets/js/pages/chartjs.js') }}"></script>

<script src="{{ asset('public/admin/assets/js/app.js') }}"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<!-- calendar css link -->
<script src="{{ asset('public/admin/assets/libs/fullcalendar/main.min.js') }}"></script>
<script src="{{ asset('public/admin/assets/js/pages/calendar.init.js') }}"></script>

<script src="{{ asset('public/admin/assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
<script src="{{ asset('public/admin/assets/js/pages/ecommerce-choices.init.js') }}"></script>
<script src="{{ asset('public/admin/assets/libs/dropzone/min/dropzone.min.js') }}"></script>
<script src="{{ asset('public/admin/assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
    $(document).ready(function() {
        $('.news-content').owlCarousel({
            loop: true,
            margin: 10,
            responsiveClass: true,
            dots: false,
            nav: false,
            infinite: true,
            autoplay: true,
            responsive: {
                0: {
                    items: 1,
                    nav: false
                },
                600: {
                    items: 8,
                    nav: false
                },
                1000: {
                    items: 12,
                    nav: false,
                    loop: false
                }
            }
        })

    });
</script>
<script>
    $(document).ready(function() {
        $('#sub-btn').click(function() {
            $('#web-form').submit();
        })
    })
</script>
@stack('js')
