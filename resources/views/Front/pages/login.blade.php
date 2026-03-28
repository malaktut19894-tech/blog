<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Index - Blogy Bootstrap Template</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="{{asset('Front/assets/img/favicon.png')}}" rel="icon">
    <link href="{{asset('Front/assets/img/apple-touch-icon.png')}}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{asset('Front/assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('Front/assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
    <link href="{{asset('Front/assets/vendor/aos/aos.css')}}" rel="stylesheet">
    <link href="{{asset('Front/assets/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">
    <link href="{{asset('Front/assets/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{asset('Front/assets/css/main.css')}}" rel="stylesheet">

    <!-- =======================================================
    * Template Name: Blogy
    * Template URL: https://bootstrapmade.com/blogy-bootstrap-blog-template/
    * Updated: Feb 22 2025 with Bootstrap v5.3.3
    * Author: BootstrapMade.com
    * License: https://bootstrapmade.com/license/
    ======================================================== -->
</head>
<body>
<div class="card card-warning card-outline mb-4"> <!--begin::Header-->
    <div class="card-header">
        <div class="card-title">login Form</div>
    </div> <!--end::Header--> <!--begin::Form-->
    <form action="{{route('do_login')}}" method="post"> <!--begin::Body-->
        @csrf
        <div class="card-body">
            <div class="row mb-3"> <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
                <div class="col-sm-10"> <input type="email" class="form-control" id="inputEmail3" name="email"> </div>
            </div>
            <div class="row mb-3"> <label for="inputPassword3" class="col-sm-2 col-form-label">Password</label>
                <div class="col-sm-10"> <input type="password" class="form-control" id="inputPassword3" name="password"> </div>
            </div>

        <div class="card-footer"> <button type="submit" class="btn btn-warning">Sign in</button>
            <a href="{{route('home')}}" class="btn btn-secondary float-end"> Cancel </a>
            <!--end::Footer-->

    </form>
    <!--end::Form-->
       </div>
    <div >
        <a href="{{route('register')}}" class="btn btn-primary">
            Register
        </a>
    </div>
</div>
@if(session('error'))
<div class="alert alert-danger">
   {{session('error')}}
</div>
@endif


<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="{{asset('Front/assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('Front/assets/vendor/php-email-form/validate.js')}}"></script>
<script src="{{asset('Front/assets/vendor/aos/aos.js')}}"></script>
<script src="{{asset('Front/assets/vendor/swiper/swiper-bundle.min.js')}}"></script>
<script src="{{asset('Front/assets/vendor/purecounter/purecounter_vanilla.js')}}"></script>
<script src="{{asset('Front/assets/vendor/glightbox/js/glightbox.min.js')}}"></script>

<!-- Main JS File -->
<script src="{{asset('Front/assets/js/main.js')}}"></script>

</body>

</html>
