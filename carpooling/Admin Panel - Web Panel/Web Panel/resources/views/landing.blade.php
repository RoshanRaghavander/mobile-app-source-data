@extends('layouts.app')
<link rel="stylesheet" href="{{ asset('css/landing.css') }}">
@section('content')

<div class="landingUi" id="landingUi"></div>
@endsection
<script>
  setTimeout(() => {
            
       
        $('.owl-carousel').owlCarousel({
            items: 1,
            center: true,
            loop: true,
            nav: false,
            responsiveClass: true,
            dots: false,
            responsive: {
                0: {
                    items: 1,
                    nav: true,
                    loop: true,
                },
                600: {
                    items: 3,
                    nav: false,
                    loop: true,
                },
                1000: {
                    items: 4,
                    nav: true,
                    loop: true,
                    margin: 20
                }
            }
        })
 }, 5000);
</script>


