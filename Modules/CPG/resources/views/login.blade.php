<!doctype html>
<html lang="en"><!-- [Head] start -->
<head><title>Bayand | ورود</title><!-- [Meta] -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=0,minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <link rel="icon" href="{{asset('assets/images/favicon-1.svg')}}" type="image/x-icon"><!-- [Font] Family -->
    <link rel="stylesheet" href="{{asset('assets/fonts/inter/inter-1.css')}}" id="main-font-link">
    <!-- [phosphor Icons] https://phosphoricons.com/ -->
    <link rel="stylesheet" href="{{asset('assets/fonts/phosphor/duotone/style-1.css')}}">
    <!-- [Tabler Icons] https://tablericons.com -->
    <link rel="stylesheet" href="{{asset('assets/fonts/tabler-icons.min-1.css')}}">
    <!-- [Feather Icons] https://feathericons.com -->
    <link rel="stylesheet" href="{{asset('assets/fonts/feather-1.css')}}">
    <!-- [Font Awesome Icons] https://fontawesome.com/icons -->
    <link rel="stylesheet" href="{{asset('assets/fonts/fontawesome-1.css')}}">
    <!-- [Material Icons] https://fonts.google.com/icons -->
    <link rel="stylesheet" href="{{asset('assets/fonts/material-1.css')}}"><!-- [Template CSS Files] -->
    <link rel="stylesheet" href="{{asset('assets/css/style-1.css')}}" id="main-style-link">
    <script src="{{asset('assets/js/tech-stack-1.js')}}"></script>
    <link rel="stylesheet" href="{{asset('assets/css/style-preset-1.css')}}">
</head><!-- [Head] end --><!-- [Body] Start -->
<body data-pc-preset="preset-1" data-pc-sidebar-caption="true" data-pc-layout="vertical" data-pc-direction="ltr"
      data-pc-theme_contrast="" data-pc-theme="light"><!-- [ Pre-loader ] start -->
<div class="loader-bg">
    <div class="loader-track">
        <div class="loader-fill"></div>
    </div>
</div><!-- [ Pre-loader ] End -->
<div class="auth-main">
    <div class="auth-wrapper v1">
        <div class="auth-form">
            <div class="card my-5">
                <div class="card-body">
                    <div class="text-center">
                        <a href="#">
                            <img src="{{asset('assets/images/logo.png')}}" class="mb-5" width="120px" alt="img">
                        </a>
                    </div>
                    <form action="{{route('vendors.loginSubmit')}}" method="POST">
                        @csrf
                        <h4 class="text-center mb-3">ورود پذیرندگان</h4>
                        @if (session()->has('message'))
                            <div dir="rtl" class="alert alert-danger">
                                <span class="text-danger">{{session()->get('message')}}</span>
                            </div>
                        @endif
                        @if(session()->has('success'))
                            <div class="toast-container position-absolute p-3" id="toastPlacement" style="left:0">
                                <div class="toast show fade">

                                    <div class="toast-header bg-success" style="color: white;"> <strong class="me-auto">بایند</strong> <small>الان</small></div>
                                    <div class="toast-body bg-light-success">{{session()->get('success')}}</div>
                                </div>
                            </div>
                        @endif
                        <div class="mb-3" dir="rtl" ><input type="text" class="form-control" id="floatingInput" name="username"
                                                            placeholder="نام کاربری"></div>
                        <div class="mb-3" dir="rtl" ><input type="password" class="form-control" id="floatingInput1" name="password"
                                                            placeholder="رمز عبور"></div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary">ورود</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div><!-- [ Main Content ] end --><!-- Required Js -->
<script src="{{asset('assets/js/plugins/popper.min-1.js')}}"></script>
<script src="{{asset('assets/js/plugins/simplebar.min-1.js')}}"></script>
<script src="{{asset('assets/js/plugins/bootstrap.min-1.js')}}"></script>
<script src="{{asset('assets/js/fonts/custom-font-1.js')}}"></script>
<script src="{{asset('assets/js/pcoded-1.js')}}"></script>
<script src="{{asset('assets/js/plugins/feather.min-1.js')}}"></script>
<script>layout_change('light');</script>
<script>change_box_container('false');</script>
<script>layout_caption_change('true');</script>
<script>layout_rtl_change('false');</script>
<script>preset_change('preset-1');</script>
<script>main_layout_change('vertical');</script>
</body>
</html>
