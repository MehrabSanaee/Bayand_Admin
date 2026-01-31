<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="/" class="b-brand text-primary">
                <!-- ========   Change your logo from here   ============ -->
                <img src="{{asset('assets/images/logo.png')}}" class="img-fluid logo-lg" alt="logo" width="130px">
            </a>
        </div>
        <div class="navbar-content">
            <div class="card pc-user-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <img src="{{asset('assets/images/user/avatar-1-1.jpg')}}" alt="user-image"
                                 class="user-avtar wid-45 rounded-circle">
                        </div>
                        <div class="flex-grow-1 ms-3 me-2"><h6
                                    class="mb-0">{{ $sideUser->fname }} {{ $sideUser->lname }}</h6><small>ادمین</small>
                        </div>
                        <a class="btn btn-icon btn-link-secondary avtar" data-bs-toggle="collapse"
                           href="#pc_sidebar_userlink">
                            <svg class="pc-icon">
                                <use xlink:href="#custom-sort-outline"></use>
                            </svg>
                        </a></div>
                    <div class="collapse pc-user-links" id="pc_sidebar_userlink">
                        <div class="pt-3"><a href="#!"><i class="ti ti-user"></i> <span>پروفایل کاربری</span> </a><a
                                    href="#!"><i class="ti ti-settings"></i> <span>تنظیمات</span> </a><a href="#!">
                                <i class="ti ti-power"></i> <span>خروج</span></a></div>
                    </div>
                </div>
            </div>
            <ul class="pc-navbar">
                @if(\Illuminate\Support\Facades\Auth::user()->hasRole('admin'))
                    <li class="pc-item "><a href="/" class="pc-link"><span class="pc-micon"><svg class="pc-icon"><use
                                            xlink:href="#custom-status-up"></use></svg> </span><span
                                    class="pc-mtext">داشبورد</span> </a>

                    </li>
                    <li class="pc-item pc-caption"><label>درخواست ها</label></li>

                    <li class="pc-item"><a href="/balon/requests" class="pc-link">
                            <span class="pc-micon">
                                <svg class="pc-icon"><use xlink:href="#custom-notification-status"></use></svg>
                            </span>
                            <span class="pc-mtext">درخواست های وام بالون</span>

                        </a>
                    </li>
                    <li class="pc-item"><a href="/users/authRequest" class="pc-link">
                            <span class="pc-micon">
                                <svg class="pc-icon"><use xlink:href="#custom-security-safe"></use></svg>
                            </span>
                            <span class="pc-mtext">درخواست های احراز هویت</span>

                        </a>
                    </li>

                    <li class="pc-item"><a href="/vendors/createRequest" class="pc-link">
                            <span class="pc-micon">
                                <svg class="pc-icon"><use xlink:href="#custom-document-upload"></use></svg>
                            </span>
                            <span class="pc-mtext">درخواست های ثبت فروشگاه</span>

                        </a>
                    </li>

                    <li class="pc-item"><a href="/vendors/settRequestList" class="pc-link">
                            <span class="pc-micon">
                                <svg class="pc-icon"><use xlink:href="#custom-dollar-square"></use></svg>
                            </span>
                            <span class="pc-mtext">درخواست های تسویه</span>
                            @if($pendingSettlementsCount > 0)
                                <span class="pc-badge badge bg-danger">{{ $pendingSettlementsCount }}</span>
                            @endif
                        </a>
                    </li>


                    <li class="pc-item pc-caption"><label>مدیریت</label>
                        <svg class="pc-icon">
                            <use xlink:href="#custom-layer"></use>
                        </svg>
                    </li>
                    <li class="pc-item pc-hasmenu"><a href="#!" class="pc-link"><span class="pc-micon"><svg class="pc-icon"><use
                                            xlink:href="#custom-user"></use></svg> </span><span
                                    class="pc-mtext">کاربران</span> <span
                                    class="pc-arrow"><i data-feather="chevron-right"></i></span></a>
                        <ul class="pc-submenu">
                            <li class="pc-item"><a class="pc-link" href="/users">لیست کاربران</a></li>
                            <li class="pc-item"><a class="pc-link" href="/users/phoneChangeLog"> تغیرات شماره کاربران</a>
                            </li>

                        </ul>
                    </li>
                    <li class="pc-item pc-hasmenu"><a href="#!" class="pc-link"><span class="pc-micon"><svg class="pc-icon"><use
                                            xlink:href="#custom-dollar-square"></use></svg> </span><span
                                    class="pc-mtext">وام ها</span> <span
                                    class="pc-arrow"><i data-feather="chevron-right"></i></span></a>
                        <ul class="pc-submenu">
                            <li class="pc-item"><a class="pc-link" href="/loans">لیست وام ها</a></li>
                            <li class="pc-item"><a class="pc-link" href="#">گزارشات</a></li>
                            <li class="pc-item"><a class="pc-link" href="/loans/userLoans">وام های کاربران</a></li>
                            <li class="pc-item"><a class="pc-link" href="/loans/requests">درخواست های وام</a></li>
                        </ul>
                    </li>
                    <li class="pc-item pc-hasmenu"><a href="#!" class="pc-link"><span class="pc-micon"><svg class="pc-icon"><use
                                            xlink:href="#custom-bag"></use></svg> </span><span
                                    class="pc-mtext">فروشگاه ها</span> <span
                                    class="pc-arrow"><i data-feather="chevron-right"></i></span></a>
                        <ul class="pc-submenu">
                            <li class="pc-item"><a class="pc-link" href="/vendors">لیست فروشگاه ها</a></li>
                            <li class="pc-item"><a class="pc-link" href="/vendors/category">دسته بندی فروشگاه ها</a></li>
                            <li class="pc-item"><a class="pc-link" href="/vendors/factors">لیست فاکتور های بایند</a></li>
                        </ul>
                    </li>


                    <li class="pc-item"><a href="/support" class="pc-link">
                            <span class="pc-micon">
                                <svg class="pc-icon"><use xlink:href="#custom-notification-status"></use></svg>
                            </span>
                            <span class="pc-mtext">لیست تیکت ها</span>
                            @if($pendingTicketsCount > 0)
                                <span class="pc-badge badge bg-danger">{{ $pendingTicketsCount }}</span>
                            @endif

                        </a>
                    </li>
                @endif
                <li class="pc-item pc-caption"><label>حسابداری</label>
                    <svg class="pc-icon">
                        <use xlink:href="#custom-layer"></use>
                    </svg>
                </li>
                    <li class="pc-item ">
                        <a href="{{route('finance.report.vendors')}}" class="pc-link"><span class="pc-micon"><svg class="pc-icon"><use xlink:href="#custom-bag"></use></svg> </span>
                            <span class="pc-mtext">کارمزد پذیرندگان</span>
                        </a>
                    </li>
                    <li class="pc-item ">
                        <a href="{{route('finance.report.users')}}" class="pc-link"><span class="pc-micon"><svg class="pc-icon"><use xlink:href="#custom-user"></use></svg> </span>
                            <span class="pc-mtext">کارمزد متقاضیان</span>
                        </a>
                    </li>

                @if(\Illuminate\Support\Facades\Auth::user()->hasRole('admin'))
                <li class="pc-item pc-caption"><label>پنل ادمین</label>
                    <svg class="pc-icon">
                        <use xlink:href="#custom-layer"></use>
                    </svg>
                </li>

                    <li class="pc-item pc-hasmenu"><a href="#!" class="pc-link"><span class="pc-micon"><svg class="pc-icon"><use
                                            xlink:href="#custom-user-add"></use></svg> </span><span
                                    class="pc-mtext">کاربران ادمین</span> <span
                                    class="pc-arrow"><i data-feather="chevron-right"></i></span></a>
                        <ul class="pc-submenu">
                            <li class="pc-item"><a class="pc-link" href="membership-dashboard.html">افزودن کاربران</a></li>
                            <li class="pc-item"><a class="pc-link" href="membership-list.html">مدیریت دسترسی ها</a></li>
                            <li class="pc-item"><a class="pc-link" href="membership-list.html">گزارشات ورود به سیستم</a>
                            </li>
                        </ul>
                    </li>
                    @endif

            </ul>
        </div>
    </div>
</nav>
