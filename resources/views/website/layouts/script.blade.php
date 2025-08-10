<script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
<script src="{{asset('public/website/js/jquery-3.3.1.min.js')}}"></script>
<script src="{{asset('public/website/js/jquery.fancybox.min.js')}}"></script>
<script src="{{asset('public/website/js/popper-min.js')}}"></script>
<script src="{{asset('public/website/js/bootstrap.min.js')}}"></script>
<script src="{{asset('public/website/js/owl.carousel.min.js')}}"></script>
<script src="{{asset('public/website/js/custom.js')}}"></script>
{{--<script src="{{asset('public/website/js/checkers.js')}}"></script>--}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Toaster JS-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": false,
        "progressBar": true,
        "positionClass": "toast-bottom-full-width",
        "preventDuplicates": 1,
        "preventOpenDuplicates": true,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut",
        "maxOpened": 1,
        "autoDismiss": true
    }
    

    $(document).ready(function () {
        @if(Session::has('success'))
            toastr["success"](' {{ Session::get('success') }}');
        @endif
            @if(Session::has('added'))
            toastr["success"](' {{ Session::get('added') }}');
        @endif
            @if(Session::has('failed'))
            toastr["error"]('{{ Session::get('failed') }}');
        @endif
            @if(Session::has('out_of_stock'))
            toastr["error"]('{{ Session::get('out_of_stock') }}');
        @endif
            @if(Session::has('already_exist'))
            toastr["error"]('{{ Session::get('already_exist') }}');
        @endif
            @if(Session::has('checkFalse'))
            toastr["error"]('{{ Session::get('checkFalse') }}');
        @endif
            @if(Session::has('checkUserRole'))
            toastr["error"]('{{ Session::get('checkUserRole') }}');
        @endif
            @if(Session::has('error'))
            toastr["error"]('{{ Session::get('error') }}');
        @endif
    });
</script>
@stack('script')
