@extends('dashboard::layouts.master')
@section('title' , 'جزئیات درخواست')
@section('customCss')
    <link rel="stylesheet" href="{{asset('assets/css/style-preset-1.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/plugins/bootstrap-switch-button.min.css')}}">
@endsection
@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">خانه</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">وام ها</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">لیست درخواست های وام</a></li>
                        <li class="breadcrumb-item" aria-current="page">جزئیات درخواست</li>
                    </ul>
                </div>
                <div class="row" style="justify-content: space-between;">
                    <div class="col-06" style="width: auto;">
                        <div class="page-header-title"><h2 class="mb-0">جزئیات درخواست وام</h2></div>
                    </div>
                    <div class="col-6 text-right">
                        <p class="text-muted mb-4">در این قسمت میتوانید جزئیات درخواست وام کاربر، مدارک آپلود شده، مدارک اعتبار سنجی و ... را مشاهده کرده و در بخش تایید اطلاعات در صورت وجود شرایط تایید، میتوانید درخواست کاربر را تایید یا عدم تایید کنید</p>
                    </div>
                </div>


            </div>
        </div>
    </div>

@endsection
@section('content')
    <div class="row"><!-- [ sample-page ] start -->
        <div class="col-sm-12">
            <div id="basicwizard" class="form-wizard row justify-content-end">
                <div class="col-12">
                    <div class="row">
                        <div class="col-9">
                            <div class="card">
                                <div class="card-body p-3">
                                    <ul class="nav nav-pills nav-justified">
                                        <li class="nav-item" data-target-form="#contactDetailForm">
                                            <a href="#contactDetail" data-bs-toggle="tab" data-toggle="tab" class="nav-link active">
                                                <i class="ph-duotone ph-user-circle"></i>
                                                <span class="d-none d-sm-inline">اطلاعات درخواست</span>
                                            </a>
                                        </li><!-- end nav item -->
                                        <li class="nav-item" data-target-form="#educationDetailForm"><a
                                                href="#educationDetail" data-bs-toggle="tab" data-toggle="tab"
                                                class="nav-link icon-btn"><i class="ph-duotone ph-files"></i> <span
                                                    class="d-none d-sm-inline">مدارک آپلود شده</span></a></li>
                                        <!-- end nav item -->
                                        <li class="nav-item"><a href="#finish" data-bs-toggle="tab" data-toggle="tab"
                                                                class="nav-link icon-btn"><i
                                                    class="ph-duotone ph-check-circle"></i> <span class="d-none d-sm-inline">تایید اطلاعات</span></a>
                                        </li><!-- end nav item -->
                                        <li class="nav-item"><a href="#note" data-bs-toggle="tab" data-toggle="tab"
                                                                class="nav-link icon-btn">
                                                <i class="ph-duotone ph-pen-nib"></i> <span class="d-none d-sm-inline">توضیحات</span></a>
                                        </li><!-- end nav item -->
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="d-print-none card mb-3">
                                <div class="card-body p-3">
                                    <ul class="list-inline ms-auto mb-0 d-flex flex-wrap" style="justify-content: space-between;">


                                        <li class="list-inline-item align-bottom"><a href="#"
                                                                                          class="avtar avtar-s btn-link-secondary"><i
                                                    class="ph-duotone ph-download-simple f-22"></i></a></li>
                                        <li class="list-inline-item align-bottom"><a href="#"
                                                                                          class="avtar avtar-s btn-link-secondary"><i
                                                    class="ph-duotone ph-printer f-22"></i></a></li>
                                        <li class="list-inline-item align-bottom"><a href="#"
                                                                                          class="avtar avtar-s btn-link-secondary"><i
                                                    class="ph-duotone ph-paper-plane-tilt f-22"></i></a></li>
                                        <li class="list-inline-item align-bottom"><a href="#"
                                                                                          class="avtar avtar-s btn-link-secondary"><i
                                                    class="ph-duotone ph-share-network f-22"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--Alert tooltip-->
                    @if(session()->has('success'))
                        <div class="toast-container position-absolute p-3" id="toastPlacement" style="left:0">
                            <div class="toast show fade">

                                <div class="toast-header bg-success" style="color: white;"> <strong class="me-auto">بایند</strong> <small>الان</small></div>
                                <div class="toast-body bg-light-success">{{session()->get('success')}}</div>
                            </div>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-body">
                            <div class="tab-content">
                                <!-- START: Define your tab pans here -->
                                <div class="tab-pane show active" id="contactDetail">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="row g-3">
                                                        <div class="col-12">
                                                            <div class="row align-items-center g-3">
                                                                <div class="col-sm-6">
                                                                    <div class="d-flex align-items-center mb-2">
                                                                        <span>وضعیت فعلی درخواست: </span>
                                                                        @if($request->confirmation_status === 0)
                                                                        <span class="badge bg-light-warning rounded-pill ms-2">نیازمند بررسی </span>
                                                                        @elseif($request->confirmation_status === 1)
                                                                        <span class="badge bg-light-success rounded-pill ms-2">تایید شده</span>
                                                                        @elseif($request->confirmation_status === 2)
                                                                        <span class="badge bg-light-danger rounded-pill ms-2">رد شده</span>
                                                                        @endif
                                                                    </div>

                                                                    @if($request->confirmation_status === 2)
                                                                    <div    class="d-flex align-items-center mb-2">
                                                                        <span>علت رد درخواست: </span>
                                                                        <span class="badge bg-light-danger rounded-pill ms-2">{{$request->reject_reason}}</span>
                                                                    </div>
                                                                    @endif
                                                                    <div class="d-flex align-items-center mb-2">
                                                                        <span>مرحله فعلی درخواست: </span>
                                                                        <span class="badge bg-light-viber rounded-pill ms-2">مرحله {{$request->current_step}}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6 text-sm-end">
                                                                    <h6><span class="text-muted f-w-400">تاریخ امروز:</span>{{$request->today}}</h6>
                                                                    <h6><span class="text-muted f-w-400">تاریخ ایجاد درخواست:</span> {{$request->request_date}}</h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="border rounded p-3"><h6 >اطلاعات کاربر درخواست کننده:</h6>
                                                                <div class="row">
                                                                    <div class="col-6"><p class="mb-2">نام: <b>{{$request->user->fname}} </b></p></div>
                                                                    <div class="col-6"><p class="mb-2">کد ملی: <b>{{$request->user->national_id}}</b></p></div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6"><p class="mb-2">نام خانوادگی: <b>{{$request->user->lname}}</b></p></div>
                                                                    <div class="col-6"><p class="mb-2">شماره تماس: <b>{{$request->user->phone}}</b></p></div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6"><p class="mb-2">سطح احراز هویت: <span class="badge bg-light-success">سطح {{$request->user->auth_level}}</span></p></div>
                                                                    <div class="col-6">
                                                                        <p class="mb-2">همگام سازی API:
                                                                            @if($request->user->api_sync === 1)
                                                                            <span class="badge bg-light-success">بله</span>
                                                                            @else
                                                                                <span class="badge bg-light-danger">خیر</span>
                                                                            @endif
                                                                        </p>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="border rounded p-3">
                                                                <h6>اطلاعات وام درخواستی:</h6>
                                                                <div class="row">
                                                                    <div class="col-6"><p class="mb-2">نام وام: <b>{{ $request->loan->name }}</b></p></div>
                                                                    <div class="col-6">
                                                                        <p class="mb-2">نوع وام:
                                                                            <b>
                                                                                @if($request->loan->type === 'VL')
                                                                                    وام پذیرنده
                                                                                @elseif($request->loan->type === 'BL')
                                                                                    وام بانکی
                                                                                @elseif($request->loan->type === 'CL')
                                                                                    اعتبار خرید بدون بهره
                                                                                @endif
                                                                            </b>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6"><p class="mb-2">رتبه اعتباری لازم: <b>{{ $request->loan->min_credit_rating }}</b></p></div>
                                                                    <div class="col-6"><p class="mb-2">سود سالانه: <b>{{ $request->loan->interest_rate }} درصد</b></p></div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6"><p class="mb-2">سطح احراز مورد نیاز: <span class="badge bg-light-success">سطح {{ $request->loan->required_auth_level }}</span></p></div>
                                                                    <div class="col-6">
                                                                        <p class="mb-2">نیازمند مدارک درآمدی:
                                                                            <span class="badge bg-light-success">
                                                                                @if($request->loan->required_income_docs === 1)
                                                                                    بله
                                                                                @else
                                                                                    خیر
                                                                                @endif
                                                                            </span>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="card">
                                                                <div class="card-header"><h5>اطلاعات درخواست کاربر</h5></div>
                                                                <div class="card-body">
                                                                    <ul class="list-group list-group-flush">
                                                                        <li class="list-group-item px-0 pt-0">
                                                                            <div class="row">
                                                                                <div class="col-md-2">
                                                                                    <div class="flex-shrink-0">
                                                                                        <div class="avtar avtar-s border bg-light-primary" style="width: 70px;"><span>مرحله 1</span></div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-10">
                                                                                    <div class="row">
                                                                                        <div class="col-md-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">تاریخ ایجاد درخواست: </p><h6 class="mb-0">{{$request->request_date}}</h6></div>
                                                                                        <div class="col-md-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">مبلغ درخواستی: </p><h6 class="mb-0">{{$request->request_amount}} ریال</h6></div>
                                                                                        <div class="col-md-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">دوره بازپرداخت: </p><h6 class="mb-0">{{$request->payback_time}} ماهه</h6></div>
                                                                                        <div class="col-md-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">هزینه زیر ساخت: </p><h6 class="mb-0">{{$request->loan->Infrastructure_cost}} ریال</h6></div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <li class="list-group-item px-0">
                                                                            <div class="row">
                                                                                <div class="col-2 d-flex align-items-center">
                                                                                    <div class="flex-shrink-0">
                                                                                        <div class="avtar avtar-s border bg-light-primary" style="width: 70px;"><span>مرحله 2</span></div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-10 position-relative" >
                                                                                    @if(!$request->user_validation_id)
                                                                                        <div class="lookScreen" style="display: flex; flex-direction: column; align-items: center; justify-content: center; width: calc(100% - 1.5rem);height: calc(100% + 20px);position: absolute;background: rgb(178 178 178 / 20%);backdrop-filter: blur(3px);border-radius: 10px;margin-top: -10px;">
                                                                                            <svg class="mb-2" width="64px" height="64px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M9 16C9 16.5523 8.55228 17 8 17C7.44772 17 7 16.5523 7 16C7 15.4477 7.44772 15 8 15C8.55228 15 9 15.4477 9 16Z" fill="#dc2626"></path> <path d="M13 16C13 16.5523 12.5523 17 12 17C11.4477 17 11 16.5523 11 16C11 15.4477 11.4477 15 12 15C12.5523 15 13 15.4477 13 16Z" fill="#dc2626"></path> <path d="M17 16C17 16.5523 16.5523 17 16 17C15.4477 17 15 16.5523 15 16C15 15.4477 15.4477 15 16 15C16.5523 15 17 15.4477 17 16Z" fill="#dc2626"></path> <path d="M6 10V8C6 7.65929 6.0284 7.32521 6.08296 7M18 10V8C18 4.68629 15.3137 2 12 2C10.208 2 8.59942 2.78563 7.5 4.03126" stroke="#dc2626" stroke-width="1.5" stroke-linecap="round"></path> <path d="M11 22H8C5.17157 22 3.75736 22 2.87868 21.1213C2 20.2426 2 18.8284 2 16C2 13.1716 2 11.7574 2.87868 10.8787C3.75736 10 5.17157 10 8 10H16C18.8284 10 20.2426 10 21.1213 10.8787C22 11.7574 22 13.1716 22 16C22 18.8284 22 20.2426 21.1213 21.1213C20.2426 22 18.8284 22 16 22H15" stroke="#dc2626" stroke-width="1.5" stroke-linecap="round"></path> </g></svg>
                                                                                            <span class="badge bg-light-danger" style="font-size: 14px;">اعتبار سنجی توسط کاربر انجام نشده است</span>
                                                                                        </div>
                                                                                        <div class="row">
                                                                                                <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">وضعیت اعتبار سنجی: </p><h6 class="mb-0 badge bg-light-success">اعتبار سنجی شده</h6></div>
                                                                                                <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">رتبه اعتباری: </p><h6 class="mb-0">رتبه A</h6></div>
                                                                                                <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">کد OTP: </p><h6 class="mb-0">12333</h6></div>
                                                                                                <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">فایل اعتبار سنجی: </p><button class="mb-0 badge bg-light-primary">دریافت فایل</button></div>
                                                                                            </div>
                                                                                        <div class="row mt-3">
                                                                                                <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">کل تسهبلات دریافتی: </p><h6 class="mb-0">1,000,000,000 ریال</h6></div>
                                                                                                <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">مقدار باقیمانده: </p><h6 class="mb-0">12,000,000 ریال</h6></div>
                                                                                                <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">اقساط ماهانه: </p><h6 class="mb-0">7,000,000 ریال</h6></div>
                                                                                                <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">تاریخ اتمام: </p><h6 class="mb-0">1403/12/12</h6></div>
                                                                                            </div>
                                                                                    @else
                                                                                        <div class="row">
                                                                                            <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">وضعیت اعتبار سنجی: </p><h6 class="mb-0 badge bg-light-success">اعتبار سنجی شده</h6></div>
                                                                                            <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">رتبه اعتباری: </p><h6 class="mb-0">رتبه {{$request->userValidation->rank}}</h6></div>
                                                                                            <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">کد OTP: </p><h6 class="mb-0">{{$request->userValidation->code}}</h6></div>
                                                                                            <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">فایل اعتبار سنجی: </p><button class="mb-0 badge bg-light-primary">دریافت فایل</button></div>
                                                                                        </div>
                                                                                        <div class="row mt-3">
                                                                                            <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">کل تسهبلات دریافتی: </p><h6 class="mb-0">{{$request->userValidation->facility_total}} ریال</h6></div>
                                                                                            <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">مقدار باقیمانده: </p><h6 class="mb-0">{{$request->userValidation->remaining_debt}} ریال</h6></div>
                                                                                            <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">اقساط ماهانه: </p><h6 class="mb-0">{{$request->userValidation->monthly_debt}} ریال</h6></div>
                                                                                            <div class="col-3" style="display: flex; flex-direction: column; justify-content: center; align-items: center;"><p class="mb-1 text-muted">تاریخ اتمام: </p><h6 class="mb-0">{{$request->userValidation->finish_date}}</h6></div>
                                                                                        </div>
                                                                                    @endif


                                                                                </div>
                                                                            </div>
                                                                        </li>

                                                                    </ul>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end contact detail tab pane -->
                                <div class="tab-pane" id="educationDetail">
                                    @if($request->loanRequestDocs->isEmpty())
                                        <div class="row d-flex justify-content-center">
                                            <div class="col-lg-6">
                                                <div class="text-center"><i
                                                        class="ph-duotone ph-lock f-80 text-danger"></i>
                                                    <h3 class="mt-4 mb-3" style="color: rgb(220,38,38);">مدارک توسط کاربر باگذاری نشده است</h3>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                    <div class="row">
                                        @foreach($request->loanRequestDocs as $doc)
                                        <div class="col-sm-6 col-lg-4 col-xxl-3">
                                            <div class="card border">
                                                <div class="card-body p-2">
                                                    <div class="position-relative"><img
                                                            src="https://api.bayand.ir/{{$doc->path}}" alt="img"
                                                            class="img-fluid w-100">

                                                    </div>
                                                    <ul class="list-group list-group-flush my-2">

                                                        <li class="list-group-item px-0 py-2">
                                                            <div class="d-flex align-items-center">
                                                                <div class="flex-grow-1 me-2"><p class="mb-0">تاریخ بارگذاری</p></div>
                                                                <div class="flex-shrink-0"><p class="text-muted mb-0">
                                                                        {{$doc->created_at_jalali}}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </li>

                                                        <li class="list-group-item px-0 py-2">
                                                            <div class="d-flex align-items-center">
                                                                <div class="flex-grow-1 me-2"><p class="mb-0">نوع فایل</p></div>
                                                                <div class="flex-shrink-0"><p class="text-muted mb-0">
                                                                        @if($doc->type == 'checkFront')
                                                                            <p class="mb-0">روی چک</p>
                                                                        @elseif($doc->type == 'checkBack')
                                                                            <p class="mb-0">پشت چک</p>
                                                                        @elseif($doc->type == 'incomeDoc')
                                                                        <p class="mb-0">مدارک درآمدی</p>
                                                                        @endif
                                                                </div>
                                                            </div>
                                                        </li>

                                                    </ul>
{{--                                                    Download file when click on btn--}}
                                                    <a href="http://api.bayand.ir/{{$doc->path}}" download class="btn btn-sm btn-outline-primary mb-2" >دانلود فایل</a>
                                                    <button class="btn btn-sm btn-outline-primary mb-2" data-lightbox="https://api.bayand.ir/{{$doc->path}}">مشاهده فایل</button>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach

                                    </div>
                                    <div class="modal fade modal-lightbox post-modal-lightbox" id="lightboxModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                <div class="modal-body"><img src="../assets/images/user/avatar-5-1.jpg" alt="images"
                                                                             class="modal-image w-100 img-fluid"></div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <div class="tab-pane" id="finish">
                                    <div class="row">
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="card">
                                                <div class="card-body d-flex align-items-center justify-content-sm-between">
                                                    <div>
                                                        <p style="margin-bottom: 4px;">رتبه اعتباری کاربر با شرایط دریافت وام تطابق دارد؟</p>
                                                        @if($request->confirmDate->sync_rank)
                                                            <p class="mb-0" style="font-size: 12px;">تاریخ تایید: <b>{{$request->confirmDate->sync_rank}}</b></p>
                                                        @endif
                                                    </div>
                                                    <input type="checkbox"
                                                           name="sync_rank"
                                                           @checked($request->confirmDate->sync_rank)
                                                           @disabled($request->confirmDate->sync_rank)
                                                           data-toggle="switchbutton"
                                                           data-onlabel="بله" data-offlabel="خیر" data-onstyle="success"
                                                           data-offstyle="danger">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="card">
                                                <div class="card-body d-flex align-items-center justify-content-sm-between">
                                                    <div>
                                                        <p style="margin-bottom: 4px;">کاربر اعتبار سنجی شده است؟</p>
                                                        @if($request->confirmDate->user_validation)
                                                            <p class="mb-0" style="font-size: 12px;">تاریخ تایید: <b>{{$request->confirmDate->user_validation}}</b></p>
                                                        @endif
                                                    </div>
                                                    <input type="checkbox"
                                                           name="user_validation"
                                                           @checked($request->confirmDate->user_validation)
                                                           @disabled($request->confirmDate->user_validation)
                                                           data-toggle="switchbutton"
                                                           data-onlabel="بله" data-offlabel="خیر" data-onstyle="success"
                                                           data-offstyle="danger">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="card">
                                                <div class="card-body d-flex align-items-center justify-content-sm-between">
                                                    <div>
                                                        <p style="margin-bottom: 4px;">کاربر احراز هویت سطح {{$request->loan->auth_level}} شده است؟</p>
                                                        @if($request->confirmDate->auth_level)
                                                            <p class="mb-0" style="font-size: 12px;">تاریخ تایید: <b>{{$request->confirmDate->auth_level}}</b></p>
                                                        @endif
                                                    </div>
                                                    <input type="checkbox"
                                                           name="auth_level"
                                                           @checked($request->confirmDate->auth_level)
                                                           @disabled($request->confirmDate->auth_level)
                                                           data-toggle="switchbutton"
                                                           data-onlabel="بله" data-offlabel="خیر" data-onstyle="success"
                                                           data-offstyle="danger">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="card">
                                                <div class="card-body d-flex align-items-center justify-content-sm-between">

                                                    <div>
                                                        <p style="margin-bottom: 4px;">تصویر چک صیادی و دیگر ضمانت نامه های دریافت شده است؟</p>
                                                        @if($request->confirmDate->upload_docs)
                                                            <p class="mb-0" style="font-size: 12px;">تاریخ تایید: <b>{{$request->confirmDate->upload_docs}}</b></p>
                                                        @endif
                                                    </div>
                                                    <input type="checkbox"
                                                           name="upload_docs"
                                                           @checked($request->confirmDate->upload_docs)
                                                           @disabled($request->confirmDate->upload_docs)
                                                           data-toggle="switchbutton"
                                                           data-onlabel="بله" data-offlabel="خیر" data-onstyle="success"
                                                           data-offstyle="danger">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="card">
                                                <div class="card-body d-flex align-items-center justify-content-sm-between">
                                                    <div>
                                                        <p style="margin-bottom: 4px;">چک صیادی ثبت بانکی شده است؟</p>
                                                        @if($request->confirmDate->register_check)
                                                            <p class="mb-0" style="font-size: 12px;">تاریخ تایید: <b>{{$request->confirmDate->register_check}}</b></p>
                                                        @endif
                                                    </div>
                                                    <input type="checkbox"
                                                           name="register_check"
                                                           @checked($request->confirmDate->register_check)
                                                           @disabled($request->confirmDate->register_check)
                                                           data-toggle="switchbutton"
                                                           data-onlabel="بله" data-offlabel="خیر" data-onstyle="success"
                                                           data-offstyle="danger">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="card">
                                                <div class="card-body d-flex align-items-center justify-content-sm-between">
                                                    <div>
                                                        <p style="margin-bottom: 4px;">اصل چک صیادی توسط لندتک دریافت شده است؟</p>
                                                        @if($request->confirmDate->receive_check)
                                                            <p class="mb-0" style="font-size: 12px;">تاریخ تایید: <b>{{$request->confirmDate->receive_check}}</b></p>
                                                        @endif
                                                    </div>
                                                    <input type="checkbox"
                                                           name="receive_check"
                                                           @checked($request->confirmDate->receive_check)
                                                           @disabled($request->confirmDate->receive_check)
                                                           data-toggle="switchbutton"
                                                           data-onlabel="بله" data-offlabel="خیر" data-onstyle="success"
                                                           data-offstyle="danger">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="card">
                                                <div class="card-body d-flex align-items-center justify-content-sm-between">
                                                    <div>
                                                        <p style="margin-bottom: 4px;">کاربر مراحل دریافت وام رابه اتمام رسانده است؟</p>
                                                        @if($request->confirmDate->complete_steps)
                                                            <p class="mb-0" style="font-size: 12px;">تاریخ تایید: <b>{{$request->confirmDate->complete_steps}}</b></p>
                                                        @endif
                                                    </div>
                                                    <input type="checkbox"
                                                           name="complete_steps"
                                                           @checked($request->confirmDate->complete_steps)
                                                           @disabled($request->confirmDate->complete_steps)
                                                           data-toggle="switchbutton"
                                                           data-onlabel="بله" data-offlabel="خیر" data-onstyle="success"
                                                           data-offstyle="danger">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-sm-12">
                                            <div class="card">
                                                <div class="card-body d-flex align-items-center justify-content-sm-between">
                                                    <div>
                                                        <p style="margin-bottom: 4px;">قرارداد امضا شده توسط لندتک دریافت شده است؟</p>
                                                        @if($request->confirmDate->receive_contract)
                                                            <p class="mb-0" style="font-size: 12px;">تاریخ تایید: <b>{{$request->confirmDate->receive_contract}}</b></p>
                                                        @endif
                                                    </div>
                                                    <input type="checkbox"
                                                           name="receive_contract"
                                                           @checked($request->confirmDate->receive_contract)
                                                           @disabled($request->confirmDate->receive_contract)
                                                           data-toggle="switchbutton"
                                                           data-onlabel="بله" data-offlabel="خیر" data-onstyle="success"
                                                           data-offstyle="danger">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                          <div class="row">
                                              @if($request->confirmation_status == '0')
                                                  <div class="col-6 d-flex justify-content-end">
                                                      <button id="acceptRequest"
                                                              data-bs-toggle="modal"
                                                              data-bs-target="#acceptModal"
                                                              class="btn btn-outline-success" @disabled($request->confirmDate->status === 'notCompleted')>
                                                          تخصیص اعتبار
                                                      </button>


                                                    {{-- Accept request modal--}}
                                                      <div class="modal fade modal-animate" id="acceptModal" tabindex="-1" aria-hidden="true">
                                                          <div class="modal-dialog">
                                                              <div class="modal-content">
                                                                  <div class="modal-header">
                                                                      <h5 class="modal-title">تایید نهایی درخواست وام</h5>
                                                                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                  </div>
                                                                  <div class="modal-body">
                                                                      <p>آیا از تایید نهایی درخواست وام کاربر و اختصاص اعتبار به کاربر اطمینان دارید؟</p>
                                                                  </div>
                                                                  <div class="modal-footer">
                                                                      <form action="/loans/request/finalConfirm" method="post">
                                                                          @csrf
                                                                          <input type="hidden" name="requestID" value="{{$request->id}}">
                                                                          <input type="hidden" name="status" value="1">
                                                                          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">انصراف
                                                                          </button>
                                                                          <button type="submit" class="btn btn-success shadow-2">تایید نهایی</button>
                                                                      </form>

                                                                  </div>
                                                              </div>
                                                          </div>
                                                      </div>

                                                      {{-- Reject request modal --}}
                                                      <div class="modal fade modal-animate" id="rejectModal" tabindex="-1" aria-hidden="true">
                                                          <div class="modal-dialog">
                                                              <div class="modal-content">
                                                                  <div class="modal-header">
                                                                      <h5 class="modal-title">عدم تایید درخواست وام</h5>
                                                                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                  </div>
                                                                  <form action="/loans/request/reject" method="post">
                                                                      @csrf
                                                                  <div class="modal-body">
                                                                      <h5>آیا از عدم تایید درخواست وام کاربر اطمینان دارید؟</h5>
                                                                      <div class="mt-3">
                                                                          <label for="validationTextarea" class="form-label">دلیل عدم تایید درخواست را شرح دهید</label>
                                                                          <textarea class="form-control is-invalid" id="validationTextarea" name="reject_reason" placeholder="دلیل عدم تایید" required=""></textarea>
                                                                          <div class="invalid-feedback">وارد کردن دلیل عدم تایید الزامی میباشد. دلیل  عدم تایید برای کاربر پیامک می شود</div>
                                                                      </div>

                                                                      <div class="mt-3">
                                                                          <label for="validationTextarea" class="form-label">بازگشت دادن کاربر به مرحله: </label>
                                                                          <select class="form-select" name="back_to_step" aria-label="Default select example">
                                                                              <option value="0" selected>انتخاب مرحله</option>
                                                                              <option value="2">مرحله اعتبار سنجی</option>
                                                                              <option value="4">مرحله بارگذاری مدارک</option>
                                                                              <option value="5">مرحله تایید ثبت چک</option>
                                                                          </select>
                                                                      </div>
                                                                  </div>
                                                                  <div class="modal-footer">

                                                                          <input type="hidden" name="requestID" value="{{$request->id}}">
                                                                          <input type="hidden" name="status" value="2">
                                                                          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">انصراف
                                                                          </button>
                                                                          <button type="submit" class="btn btn-success shadow-2">ذخیره</button>

                                                                  </div>
                                                                  </form>
                                                              </div>
                                                          </div>
                                                      </div>

                                                  </div>
                                                  <div class="col-6 d-flex justify-content-start">
                                                      <button class="btn btn-outline-danger"
                                                              style="margin-left: 5px;"
                                                              data-bs-toggle="modal"
                                                              data-bs-target="#rejectModal">
                                                          عدم تایید درخواست وام
                                                      </button>
                                                      <button class="btn btn-primary save-btn">ذخیره و تایید وام</button>
                                                  </div>
                                              @endif
                                          </div>

                                        </div>

                                      </div>
                                </div>
                                <div class="tab-pane" id="note">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="card">
                                                <div class="card-body border-bottom py-4">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-12"><h4 class="d-inline-block mb-0">ثبت یادداشت مربوط به درخواست وام</h4></div>
                                                    </div>
                                                </div>

                                                    <div class="border-bottom card-body">
                                                        @if($notes)
                                                            @foreach($notes as $note)
                                                            <div class="col mt-2" style="padding: 10px; background: gainsboro; border-radius: 15px;">
                                                                <div class="row">
                                                                    <div class="col" >
                                                                            <p class="text-muted"><td>{{\Morilog\Jalali\Jalalian::fromDateTime($note->created_at)->format('Y-m-d h:i a')}}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="">
                                                                    {{$note->note}}
                                                                </div>
                                                            </div>

                                                            @endforeach
                                                        @endif
                                                    </div>

                                                    </div>

                                                <div class="card-body">
                                                    <div class="container">
                                                        <form action="/loans/request/note/create" method="post">
                                                            @csrf
                                                            <div class="mb-3"><label class="form-label" for="note">یادداشت</label>
                                                                <textarea rows="5" name="note" class="form-control" id="note"
                                                                          placeholder="یادداشت خود را وارد نمایید"></textarea>
                                                            </div>

                                                            <input type="hidden" name="request_id" value="{{$request->id}}">
                                                            <div class="text-end mt-4">
                                                                <button type="submit" class="btn btn-primary">ارسال پاسخ</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="d-none wizard justify-content-between flex-wrap gap-2 mt-3">
                                    <div class="first"><a href="javascript:void(0);"
                                                          class="btn btn-secondary">First</a></div>
                                    <div class="d-flex">
                                        <div class="previous me-2"><a href="javascript:void(0);"
                                                                      class="btn btn-secondary">Back To Previous</a>
                                        </div>
                                        <div class="next"><a href="javascript:void(0);" class="btn btn-secondary">Next
                                                Step</a></div>
                                    </div>
                                    <div class="last"><a href="javascript:void(0);"
                                                         class="btn btn-secondary">Finish</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customJS')
    {{--    Wizard Form scripts    --}}
    <script src="{{asset('assets/js/plugins/wizard.min.js')}}"></script>
    <script src="{{asset('assets/js/plugins/bootstrap-switch-button.min.js')}}"></script>

    <script>
        new Wizard('#basicwizard', {
            validate: false,
            progress: true
        });
    </script>
    <script>
        var lightboxModal = new bootstrap.Modal(document.getElementById('lightboxModal'));
        var elem = document.querySelectorAll('[data-lightbox]');
        for (var j = 0; j < elem.length; j++) {
            elem[j].addEventListener('click', function () {
                var images_path = event.target;
                if (images_path.tagName == 'DIV') {
                    images_path = images_path.parentNode;
                }
                if (images_path.tagName == 'I') {
                    images_path = images_path.parentNode.parentNode;
                }
                var recipient = images_path.getAttribute('data-lightbox');
                var image = document.querySelector('.modal-image');
                image.setAttribute('src', recipient);
                lightboxModal.show();
            });
        }

        function removeClassByPrefix(node, prefix) {
            for (let i = 0; i < node.classList.length; i++) {
                let value = node.classList[i];
                if (value.startsWith(prefix)) {
                    node.classList.remove(value);
                }
            }
        }

    </script>
    {{--Save date of confirm loan request data--}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelector('.save-btn').addEventListener('click', function () {
                var selectedCheckboxes = document.querySelectorAll('input[type="checkbox"]:checked:not(:disabled)');

                var checkboxData = [];
                selectedCheckboxes.forEach(function (checkbox) {
                    checkboxData.push(checkbox.name);
                });
                const itemId = '{{ $request->id }}';

                fetch('/loans/request/confirmData', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        fieldNames: checkboxData,
                        requestID: itemId
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Success');
                        //Reload Page
                        let url = window.location.href;
                        if (url.indexOf('?') > -1){
                            url += '&tab=confirmation'
                        } else {
                            url += '?tab=confirmation'
                        }
                        window.location.href = url;
                    })
                    .catch((error) => {
                        console.error('Error:', error);
                    });
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');

            if (tab === 'confirmation') {
                document.querySelector('a[href="#finish"]').click();
            }
        });

        {{-- Final accept or reject request--}}
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelector('.save-btn').addEventListener('click', function () {

            });
        });
    </script>


@endsection

