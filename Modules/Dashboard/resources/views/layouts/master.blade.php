<!doctype html>
<html lang="ar">
<head>
    <title> بایند | @yield('title')</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=0,minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{asset('assets/images/favicon-1.svg')}}" type="image/x-icon">
    <link rel="stylesheet" href="{{asset('assets/css/plugins/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/fonts/inter/inter-1.css')}}" id="main-font-link">
    <link rel="stylesheet" href="{{asset('assets/fonts/phosphor/duotone/style-1.css')}}">
    <link rel="stylesheet" href="{{asset('assets/fonts/tabler-icons.min-1.css')}}">
    <link rel="stylesheet" href="{{asset('assets/fonts/feather-1.css')}}">
    <link rel="stylesheet" href="{{asset('assets/fonts/fontawesome-1.css')}}">
    <link rel="stylesheet" href="{{asset('assets/fonts/material-1.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style-1.css')}}" id="main-style-link">
    <script src="{{asset('assets/js/tech-stack-1.js')}}"></script>
    <link rel="stylesheet" href="{{asset('assets/css/style-preset-1.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/uikit.css')}}">
    @yield('customCss')
</head>
<body data-pc-preset="preset-1" data-pc-sidebar-caption="true" data-pc-layout="vertical" data-pc-direction=""
      data-pc-theme_contrast="" data-pc-theme="light">
<!-- [ Pre-loader ] -->
<div class="loader-bg">
    <div class="loader-track">
        <div class="loader-fill"></div>
    </div>
</div>
{{-- [ sidebar ] --}}
@include('dashboard::layouts.sidebar')
<header class="pc-header">
    @include('dashboard::layouts.header')
</header>

<!-- [ Header ] end --><!-- [ Main Content ] start -->
<div class="pc-container">
    <div class="pc-content">
        @yield('breadcrumb')
        <div class="row">
            @yield('content')
        </div>
    </div>
</div>
<footer class="pc-footer">
    <div class="footer-wrapper container-fluid">
        <div class="row">
            <div class="col my-1"><p class="m-0">طراحی و توسعه توسط M.S. | <a
                        href="https://themeforest.net/user/phoenixcoded" target="_blank">Unix Team</a></p></div>
            <div class="col-auto my-1">
                <ul class="list-inline footer-link mb-0">
                    <li class="list-inline-item"><a href="#">درباره ما</a></li>
                    <li class="list-inline-item"><a href="#" target="_blank">تماس با ما</a>
                    </li>
                    <li class="list-inline-item"><a href="#"
                                                    target="_blank">پشتیبانی</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
<!-- Required Js -->
<script src="{{asset('assets/js/plugins/popper.min-1.js')}}"></script>
<script src="{{asset('assets/js/plugins/simplebar.min-1.js')}}"></script>
<script src="{{asset('assets/js/plugins/bootstrap.min-1.js')}}"></script>
<script src="{{asset('assets/js/fonts/custom-font-1.js')}}"></script>
<script src="{{asset('assets/js/pcoded-1.js')}}"></script>
<script src="{{asset('assets/js/plugins/feather.min-1.js')}}"></script>
<script src="{{asset('assets/js/jquery-3.7.1.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/sweetalert2.all.min.js')}}"></script>
<script>layout_change('light');</script>
<script>change_box_container('false');</script>
<script>layout_caption_change('true');</script>
<script>layout_rtl_change('true');</script>
<script>preset_change('preset-1');</script>
<script>main_layout_change('vertical');</script>
@yield('customJS')
{{--Search scipt--}}
<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        var input, filter, table, tr, td, i, j, txtValue, match, noDataMessage;
        input = document.getElementById('searchInput');
        filter = input.value.toLowerCase();
        table = document.getElementById('pc-dt-simple-1');
        tr = table.getElementsByTagName('tr');
        noDataMessage = document.getElementById('noDataMessage');
        let hasVisibleRows = false;

        for (i = 1; i < tr.length; i++) {
            tr[i].style.display = 'none';
            td = tr[i].getElementsByTagName('td');
            match = false;
            for (j = 0; j < td.length; j++) {
                if (td[j]) {
                    txtValue = td[j].textContent || td[j].innerText;
                    if (txtValue.toLowerCase().indexOf(filter) > -1) {
                        match = true;
                        break;
                    }
                }
            }
            if (match) {
                tr[i].style.display = '';
                hasVisibleRows = true;
            }
        }

        if (!hasVisibleRows) {
            if (!noDataMessage) {
                noDataMessage = document.createElement('div');
                noDataMessage.id = 'noDataMessage';
                noDataMessage.className = 'text-center mt-3';
                noDataMessage.textContent = 'موردی یافت نشد!!';
                table.parentNode.appendChild(noDataMessage);
            }
        } else {
            if (noDataMessage) {
                noDataMessage.remove();
            }
        }
    });
</script>
</body><!-- [Body] end -->
</html>
