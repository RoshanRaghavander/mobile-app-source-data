  <!-- favicon -->
  <link rel="shortcut icon" href="{{ get_fav($basic_settings) }}" type="image/x-icon">  <!-- fontawesome css link -->
  <link rel="stylesheet" href="{{ asset('frontend/css/fontawesome-all.css') }}">
  <!-- line-awesome-icon css -->
  <link rel="stylesheet" href="{{ asset('frontend/css/line-awesome.css') }}">
  <!-- bootstrap css link -->
  <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.css') }}">
  <!-- swipper css link -->
  <link rel="stylesheet" href="{{ asset('frontend/css/swiper.css') }}">
  <!-- animate css link -->
  <link rel="stylesheet" href="{{ asset('frontend/css/animate.css') }}">
  <link rel="stylesheet" href="{{ asset('backend/css/select2.css') }}">
  <!-- odometer css -->
  <link rel="stylesheet" href="{{ asset('frontend/css/odometer.css') }}">
  <!-- chosen css -->
  <link rel="stylesheet" href="{{ asset('frontend/css/chosen.css') }}">

  <link rel="stylesheet" href="{{ asset('backend/library/popup/magnific-popup.css') }}">

  <!-- main style css link -->
  <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
<!-- file holder css -->
<link rel="stylesheet" href="https://appdevs.cloud/cdn/fileholder/v1.0/css/fileholder-style.css" type="text/css">

<!-- lightcase css links -->
<link rel="stylesheet" href="{{ asset('frontend/css/lightcase.css') }}">
<!-- odometer css link -->

<!-- nice select css -->
<link rel="stylesheet" href="{{ asset('frontend/css/nice-select.css') }}">

@php
    $base_color = @$basic_settings->base_color ?? '#0489BC';
    $secondary_color = @$basic_settings->secondary_color ?? '#222222';
@endphp

<style>
    :root {
        --primary-color: {{ $base_color }};
        --secondary-color: {{ $secondary_color }};
    }


</style>
