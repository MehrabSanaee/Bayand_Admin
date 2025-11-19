<div class="header-wrapper"><!-- [Mobile Media Block] start -->
    <div class="me-auto pc-mob-drp">
        <ul class="list-unstyled"><!-- ======= Menu collapse Icon ===== -->
            <li class="pc-h-item pc-sidebar-collapse"><a href="#" class="pc-head-link ms-0" id="sidebar-hide"><i  class="ti ti-menu-2"></i></a></li>
            <li class="pc-h-item pc-sidebar-popup"><a href="#" class="pc-head-link ms-0" id="mobile-collapse"><i  class="ti ti-menu-2"></i></a></li>
            
        </ul>
    </div>
    <!-- [Mobile Media Block end] -->
    <div class="ms-auto">
        <ul class="list-unstyled">
            <li class="dropdown pc-h-item">
                <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                    <svg class="pc-icon">
                        <use xlink:href="#custom-sun-1"></use>
                    </svg>
                </a>
                <div class="dropdown-menu dropdown-menu-end pc-h-dropdown"><a href="#!" class="dropdown-item"  onclick="layout_change('dark')">
                        <svg class="pc-icon">
                            <use xlink:href="#custom-moon"></use>
                        </svg>
                        <span>تاریک</span> </a><a href="#!" class="dropdown-item" onclick="layout_change('light')">
                        <svg class="pc-icon">
                            <use xlink:href="#custom-sun-1"></use>
                        </svg>
                        <span>روشن</span> </a><a href="#!" class="dropdown-item" onclick="layout_change_default()">
                        <svg class="pc-icon">
                            <use xlink:href="#custom-setting-2"></use>
                        </svg>
                        <span>پیش فرض</span></a></div>
            </li>

            <li class="pc-h-item">
                <a class="pc-head-link arrow-none me-0" href="{{ route('logout') }}">
                    <svg class="pc-icon">
                        <use xlink:href="#custom-logout"></use>
                    </svg>
                </a>
            </li>



          
        </ul>
    </div>
</div>
