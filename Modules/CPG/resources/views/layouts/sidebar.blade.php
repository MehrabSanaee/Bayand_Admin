<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="/vendors/dashboard" class="b-brand text-primary">
                <!-- ========   Change your logo from here   ============ -->
                <img src="{{asset('assets/images/logo.png')}}" class="img-fluid logo-lg" alt="logo" width="130px">
            </a>
        </div>
        <div class="navbar-content">
            <div class="card pc-user-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 ms-3 me-2"><h6 class="mb-0">{{$sideUser->name}}</h6><small>پذیرنده</small>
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
                <li class="pc-item "><a href="/vendors/dashboard" class="pc-link"><span class="pc-micon"><svg class="pc-icon"><use
                                        xlink:href="#custom-status-up"></use></svg> </span><span
                                class="pc-mtext">داشبورد</span> </a>

                </li>
                <li class="pc-item pc-caption"><label>فاکتور ها</label>
                    <svg class="pc-icon">
                        <use xlink:href="#custom-layer"></use>
                    </svg>
                </li>
                <li class="pc-item pc-hasmenu"><a href="#!" class="pc-link"><span class="pc-micon"><svg class="pc-icon"><use
                                    xlink:href="#custom-document-upload"></use></svg> </span><span
                            class="pc-mtext">فاکتور ها بایند</span> <span
                            class="pc-arrow"><i data-feather="chevron-right"></i></span></a>
                    <ul class="pc-submenu">
                        <li class="pc-item"><a class="pc-link" href="/vendors/addBayandFactor">افزودن فاکتور بایند</a></li>
                        <li class="pc-item"><a class="pc-link" href="/vendors/bayandFactorsList">لیست فاکتورهای بایند</a></li>
                    </ul>
                </li>
                <li class="pc-item pc-hasmenu disabled" style="opacity: 0.5"><a href="#!" class="pc-link disabled"><span class="pc-micon"><svg class="pc-icon"><use
                                    xlink:href="#custom-bag"></use></svg> </span><span
                            class="pc-mtext">فاکتور ها پذیرنده</span> <span
                            class="pc-arrow"><i data-feather="chevron-right"></i></span></a>
                    <ul class="pc-submenu">
                        <li class="pc-item disabled"><a class="pc-link disabled" href="javascript:void(0)">افزودن فاکتور پذیرنده</a></li>
                        <li class="pc-item disabled"><a class="pc-link disabled" href="javascript:void(0)">لیست فاکتورها پذیرنده</a></li>
                    </ul>
                </li>
                <li class="pc-item pc-caption"><label>درخواست های وام</label>
                    <svg class="pc-icon">
                        <use xlink:href="#custom-layer"></use>
                    </svg>
                </li>
                <li class="pc-item">
                    <a href="/vendors/requestsList" class="pc-link disabled">
                        <span class="pc-micon">
                            <svg class="pc-icon">
                                <use xlink:href="#custom-user"></use>
                            </svg>
                        </span>
                        <span class="pc-mtext">درخواست های کاربران</span>
                    </a>

                </li>

               


            </ul>
        </div>
    </div>
</nav>
