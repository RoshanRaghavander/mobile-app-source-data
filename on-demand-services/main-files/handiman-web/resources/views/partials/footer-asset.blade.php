

<!-- jquery -->
<script src="{{ asset('frontend/js/jquery-3.5.1.js') }}"></script>
<!-- bootstrap js -->
<script src="{{ asset('frontend/js/bootstrap.bundle.js') }}"></script>
<!-- swipper js -->
<script src="{{ asset('frontend/js/swiper.js') }}"></script>
<!-- viewport js -->
<script src="{{ asset('frontend/js/viewport.jquery.js') }}"></script>
<!-- odometer js -->
<script src="{{ asset('frontend/js/odometer.js') }}"></script>
<!-- chosen js -->
<script src="{{ asset('frontend/js/chosen.jquery.js') }}"></script>
<!-- smooth scroll js -->
<script src="{{ asset('frontend/js/smoothscroll.js') }}"></script>

<script src="{{ asset('backend/js/select2.js') }}"></script>
<script src="{{ asset('backend/library/popup/jquery.magnific-popup.js') }}"></script>

<!-- apexcharts js -->
<script src="{{ asset('frontend/js/apexcharts.js') }}"></script>
<!-- nice-select js -->
<script src="{{ asset('frontend/js/jquery.nice-select.js') }}"></script>

<script src="{{ asset('backend/js/ckeditor.js') }}"></script>

<!-- file holder js -->
<link rel="stylesheet" href="https://appdevs.cloud/cdn/fileholder/v1.0/css/fileholder-style.css" type="text/css">

<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<!-- main -->
<script src="{{ asset('frontend/js/main.js') }}"></script>

<script>
    $(".langSel").on("change", function() {
       window.location.href = "{{route('index')}}/change/"+$(this).val() ;
   });
</script>


@include('admin.partials.notify')
