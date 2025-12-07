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
                        <div class="page-header-title"><h2 class="mb-0">جزئیات درخواست وام بالون</h2></div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Bayand Confirm docs Modal -->
    <div class="modal fade" id="bayandConfirmModal" tabindex="-1" aria-labelledby="bayandConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bayandConfirmModalLabel">انتخاب مدارک برای تایید</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                         <!-- Right: All docs list -->
                         <div class="col-12 col-lg-6">
                            <div class="border rounded h-100 p-2" style="min-height: 420px;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0">پیش‌نمایش مدارک کاربر</h6>
                                </div>
                                <div class="row g-2" id="allDocsList">
                                    @php
                                        $modalDocs = $request->docs ? $request->docs->sortByDesc('created_at') : collect();
                                    @endphp
                                    @foreach($modalDocs as $doc)
                                        @php
                                            if (!empty($doc->local_file)) {
                                                $murl = Str::startsWith($doc->local_file, ['http://', 'https://'])
                                                    ? $doc->local_file
                                                    : 'https://api.bayand.ir/' . ltrim($doc->local_file, '/');
                                            } else {
                                                $murl = $doc->file ?: null;
                                            }
                                            $mpath = $murl ? parse_url($murl, PHP_URL_PATH) : null;
                                            $misImage = $mpath && preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $mpath);
                                            $misPdf = $mpath && preg_match('/\.(pdf)$/i', $mpath);
                                            $label = __($doc->type);
                                        @endphp

                                        @if($murl && $doc->type != 'national_id_card')
                                        <div class="col-6 col-xl-4">
                                            <div class="card h-100 doc-card" data-url="{{ $murl }}" data-doc-id="{{ $doc->id }}" data-doc-type="{{ $doc->type }}" draggable="true" style="cursor: grab;">
                                                <div class="card-body p-2 d-flex flex-column align-items-center text-center doc-select">
                                                    @if($misImage)
                                                        <img src="{{ $murl }}" class="img-fluid rounded mb-2" style="height: 120px; object-fit: contain; width: 100%;" alt="doc">
                                                    @elseif($misPdf)
                                                        <div class="ratio ratio-16x9 w-100 mb-2" style="height: 120px;">
                                                            <iframe src="{{ $murl }}#toolbar=0" title="PDF" style="border:0; width:100%; height:100%"></iframe>
                                                        </div>
                                                    @else
                                                        <i class="ph-duotone ph-file f-32 text-muted mb-2"></i>
                                                    @endif
                                                    @if($doc->type == 'income_account_print')
                                                    <small class="text-truncate w-100">مدارک درآمدی</small>
                                                    @elseif($doc->type == 'income_cheque')
                                                    <small class="text-truncate w-100">پرینت گردش حساب</small>
                                                    @elseif($doc->type == 'national_id_card')
                                                    <small class="text-truncate w-100">کارت ملی</small>
                                                    @elseif($doc->type == 'occupation_proof')
                                                    <small class="text-truncate w-100">سایر مدارک</small>
                                                    @else
                                                    <small class="text-truncate w-100">{{ $label }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    @endforeach
                                    @if(($modalDocs ?? collect())->count() === 0)
                                        <div class="col-12">
                                            <div class="text-center text-muted py-4">
                                                <i class="ph-duotone ph-warning f-32"></i>
                                                <p class="mb-0 mt-2">مدرکی برای نمایش وجود ندارد.</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- Left: Selected previews (categorized) -->
                        <div class="col-12 col-lg-6">
                            <div class="border rounded h-100 p-2" style="min-height: 420px;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0">مدارک انتخاب شده</h6>
                                    <button type="button" class="btn btn-sm btn-light" id="clearSelectedDocs">پاک کردن همه</button>
                                </div>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <h6 class="mb-2">مدارک درآمدی</h6>
                                        <div id="selectedDocs-income_account_print" class="row g-2 drop-zone" data-accept="income_account_print" style="min-height: 80px; border: 1px dashed #ddd; border-radius: .25rem; padding: .5rem; margin-top: 10px;"></div>
                                    </div>
                                    <div class="col-12">
                                        <h6 class="mb-2">پرینت گردش حساب</h6>
        							<div id="selectedDocs-income_cheque" class="row g-2 drop-zone" data-accept="income_cheque" style="min-height: 80px; border: 1px dashed #ddd; border-radius: .25rem; padding: .5rem; margin-top: 10px;"></div>
                                    </div>
                                    <div class="col-12">
                                        <h6 class="mb-2">سایر مدارک</h6>
                                        <div id="selectedDocs-occupation_proof" class="row g-2 drop-zone" data-accept="occupation_proof other" style="min-height: 80px; border: 1px dashed #ddd; border-radius: .25rem; padding: .5rem; margin-top: 10px;"></div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">بستن</button>
                    <button type="button" class="btn btn-primary" id="confirmSelectedDocs">تایید</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Amount Modal -->
    <div class="modal fade" id="editAmountModal" tabindex="-1" aria-labelledby="editAmountModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAmountModalLabel">اصلاح مبلغ و مدت بازپرداخت</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editAmountForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="amount" class="form-label">مبلغ درخواستی (ریال)</label>
                            <input type="range" class="form-range" id="amount" name="amount"
                                   min="10000000" max="850000000" step="10000000"
                                   value="{{ $request->requested_credit }}">
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">10 میلیون</small>
                                <span id="amountValue" class="badge bg-primary">{{ number_format($request->requested_credit) }}</span>
                                <small class="text-muted">85 میلیون</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="period" class="form-label">مدت بازپرداخت (ماه)</label>
                            <input type="range" class="form-range" id="period" name="period"
                                   min="6" max="18" step="1"
                                   value="{{ $request->payback_period }}">
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">۶ ماه</small>
                                <span id="periodValue" class="badge bg-primary">{{ $request->payback_period }} ماه</span>
                                <small class="text-muted">18 ماه</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                        <button type="submit" class="btn btn-primary">ثبت تغییرات</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div id="basicwizard" class="form-wizard row justify-content-end">
                <div class="col-12">
                    <div class="row">
                        <div class="col-8">
                            <div class="card">
                                <div class="card-body p-3">
                                    <ul class="nav nav-pills nav-justified">
                                        <li class="nav-item" data-target-form="#contactDetailForm">
                                            <a href="#contactDetail" data-bs-toggle="tab" data-toggle="tab" class="nav-link active">
                                                <i class="ph-duotone ph-user-circle"></i>
                                                <span class="d-none d-sm-inline">اطلاعات درخواست</span>
                                            </a>
                                        </li>
                                        <li class="nav-item" data-target-form="#followDetail">
                                            <a href="#followDetail" data-bs-toggle="tab" data-toggle="tab" class="nav-link icon-btn">
                                                <i class="ph-duotone ph-fingerprint"></i>
                                                <span class="d-none d-sm-inline">پیگیری ها</span>
                                            </a>
                                        </li>

                                        <li class="nav-item" data-target-form="#logsDetailForm">
                                            <a href="#logsDetail" data-bs-toggle="tab" data-toggle="tab" class="nav-link icon-btn">
                                                <i class="ph-duotone ph-list-checks"></i>
                                                <span class="d-none d-sm-inline">لاگ ها</span>
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="d-print-none card mb-3">
                                <div class="card-body p-3">
                                    <ul class="actionBar list-inline ms-auto mb-0 d-flex flex-wrap" style="justify-content: space-between;">
                                        <li class="list-inline-item align-bottom">
                                            <a href="/users/details/{{$request->user->id}}" class="avtar avtar-s btn-link-secondary" data-bs-toggle="tooltip"
                                            title="اطلاعات کاربر">
                                                <i class="ph-duotone ph-user f-22"></i>
                                            </a>
                                        </li>
                                        <li class="list-inline-item align-bottom">
                                            <a href="/balon/requests/{{$request->id}}/download-validation" class="avtar avtar-s btn-link-secondary" data-bs-toggle="tooltip"
                                            title="دانلود فایل اعتبارسنجی">
                                                <i class="ph-duotone ph-download f-22"></i>
                                            </a>
                                        </li>
                                        @if($request->admin_reject != 1)
                                        <li class="list-inline-item align-bottom">
                                            <a href="#" class="avtar avtar-s btn-link-secondary admin-reject-btn" data-request-id="{{ $request->id }}" data-bs-toggle="tooltip" title="انصراف کاربر">
                                                <i class="ti ti-user-x f-18"></i>
                                            </a>
                                        </li>
                                        @endif

                                        @if(isset($request->need_correction) && is_array($request->need_correction) && count($request->need_correction) === 1 && in_array('amount', $request->need_correction))
                                            <li class="list-inline-item align-bottom">
                                                <a href="#" class="avtar avtar-s btn-link-secondary" id="editAmount" data-bs-toggle="tooltip" title="اصلاح مبلغ">
                                                    <i class="ph-duotone ph-currency-dollar f-22"></i>
                                                </a>
                                            </li>
                                        @else
                                            <li class="list-inline-item align-bottom">
                                                <a href="#" class="avtar avtar-s btn-link-secondary bayand-confirm-btn" data-bs-toggle="tooltip" title="تایید درخواست">
                                                    <i class="ph-duotone ph-check-circle f-22"></i>
                                                </a>
                                            </li>
                                            <li class="list-inline-item align-bottom">
                                                <a href="#" class="avtar avtar-s btn-link-secondary bayand-reject-btn" data-bs-toggle="tooltip" title="رد درخواست">
                                                    <i class="ph-duotone ph-x-circle f-22"></i>
                                                </a>
                                            </li>
                                        @endif
                                        <li class="list-inline-item align-bottom">
                                            <a href="#" class="avtar avtar-s btn-link-secondary block-request-btn" data-request-id="{{ $request->id }}" data-bs-toggle="tooltip" title="بلاک درخواست">
                                                <i class="ph-duotone ph-prohibit f-22"></i>
                                            </a>
                                        </li>


                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <div class="tab-content">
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
                                                                        <span class="badge bg-light-warning rounded-pill ms-2">مرحله {{ $request->step }}</span>
                                                                    </div>
                                                                    <div class="d-flex align-items-center mb-2">
                                                                        <span>تایید اولیه بایند: </span>
                                                                        @if($request->bayand_confirm == 'confirmed')
                                                                        <span class="badge bg-light-success rounded-pill ms-2">تایید شده</span>
                                                                        @elseif($request->bayand_confirm == 'rejected')
                                                                        <span class="badge bg-light-danger rounded-pill ms-2">رد شده</span>
                                                                        @else
                                                                        <span class="badge bg-light-warning rounded-pill ms-2">بررسی نشده</span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="d-flex align-items-center mb-2">
                                                                        <span>وضعیت درخواست دربالون: </span>
                                                                        <span class="badge bg-light-viber rounded-pill ms-2">{{ $request->status == 0 ? 'نامشخص' : $request->status}}</span>
                                                                    </div>

                                                                    <div class="d-flex align-items-center mb-2">
                                                                        <span>شناسه uuid در بالون: </span>
                                                                        <span class="ms-2">{{ $request->uuid ?? '-' }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6 text-sm-end">

                                                                    <h6><span class="text-muted f-w-400">تاریخ امروز:</span>{{ jdate()->format('Y/m/d') }}</h6>
                                                                    <h6><span class="text-muted f-w-400">تاریخ ایجاد درخواست:</span>{{ jdate($request->created_at)->format('Y/m/d') }}</h6>
                                                                    <h6><span class="text-muted f-w-400">تاریخ آخرین تغییرات:</span>{{ jdate($request->updated_at)->format('Y/m/d') }}</h6>
                                                                    <h6><span class="text-muted f-w-400">پذیرنده وام:</span>{{ $request->shop->name ?? 'انتخاب نشده' }}</h6>

                                                                </div>
                                                            </div>
                                                        </div>
                                                        @if($request->reason)
                                                        <div class="col-sm-12">
                                                            <div class="border rounded p-3 border-danger">
                                                                <h6>دلیل رد درخواست بالون:</h6>
                                                                <div class="row">
                                                                    <div class="col-12"><p class="mb-2 text-danger">{{ $request->reason }}</p></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        @if($request->bayand_confirm == 'rejected' && !empty($request->bayand_reason))
                                                        <div class="col-sm-12">
                                                            <div class="border rounded p-3 border-danger">
                                                                <h6>علت رد درخواست بایند:</h6>
                                                                <div class="row">
                                                                    <div class="col-12"><p class="mb-2 text-danger">{{ $request->bayand_reason }}</p></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        @if($request->admin_reject == 1 && $request->admin_reject_reason)
                                                        <div class="col-sm-12">
                                                            <div class="border rounded p-3 border-danger">
                                                                <h6>دلیل انصراف کاربر:</h6>
                                                                <div class="row">
                                                                    <div class="col-12 "><p class="mb-2 text-danger">{{ $request->admin_reject_reason }}</p></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        <div class="col-sm-6">
                                                            <div class="border rounded p-3">
                                                                <h6>اطلاعات کاربر درخواست کننده:</h6>
                                                                <div class="row">
                                                                    <div class="col-6"><p class="mb-2">نام: <b>{{ $request->user->fname }}</b></p></div>
                                                                    <div class="col-6"><p class="mb-2">کد ملی: <b>{{ $request->user->national_id }}</b></p></div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6"><p class="mb-2">نام خانوادگی: <b>{{ $request->user->lname }}</b></p></div>
                                                                    <div class="col-6"><p class="mb-2" >شماره تماس: <b> {{ $request->user->phone }}</b></p></div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-6"><p class="mb-2">محل سکونت: <span><b>{{ $request->residency_type == 'rental' ? 'استیجاری' : 'ملکی' }}</b></span></p></div>
                                                                    <div class="col-6">
                                                                        <p class="mb-2">تلفن ثابت
                                                                            <span><b>{{ $request->home_phone }}</b></span>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6"><p class="mb-2">نوع شغل: <span><b>{{ $request->occupation_type == 'employee' ? 'کارمند' : 'آزاد' }}</b></span></p></div>
                                                                    <div class="col-6">
                                                                        <p class="mb-2">عنوان شغلی:
                                                                            <span><b>{{ $request->occupation_title }}</b></span>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="border rounded p-3">
                                                                <h6>اطلاعات درآمدی و درخواست:</h6>
                                                                @if($request->userValidation)
                                                                <div class="row">
                                                                    <div class="col-6"><p class="mb-2">رتبه اعتباری: <b>{{ $request->userValidation->rank  }}</b></p></div>
                                                                    <div class="col-6">
                                                                        <p class="mb-2">امتیاز اعتباری: <b>{{ $request->userValidation->score  }}</b></p>
                                                                    </div>
                                                                </div>
                                                                @endif
                                                                <div class="row">
                                                                    <div class="col-6"><p class="mb-2">هزینه های ماهانه: <b>{{ number_format($request->monthly_cost) }} ریال</b></p></div>
                                                                    <div class="col-6">
                                                                        <p class="mb-2">اقساط ماهانه: <b>{{ number_format($request->monthly_installments) }} ریال</b></p>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6"><p class="mb-2">درآمد ماهیانه: <b>{{ number_format($request->income_amount) }} ریال</b></p></div>
                                                                    <div class="col-6"><p class="mb-2">توان بازپرداخت: <b>{{ number_format($request->validation_cost_pay) }} ریال</b></p></div>

                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6"><p class="mb-2">مبلغ درخواستی: <span>{{ number_format($request->requested_credit) }} ریال</span></p></div>
                                                                    <div class="col-6">
                                                                        <p class="mb-2">مدت بازپرداخت:
                                                                            <span>{{ $request->payback_period }} ماهه</span>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        @if($request->docs && $request->docs->count() > 0)
                                                            <div class="row g-3">
                                                                @php
                                                                    $docs = $request->docs ? $request->docs->sortByDesc('created_at') : collect();
                                                                @endphp
                                                                @foreach($docs as $doc)
                                                                    <div class="col-md-6 col-lg-4">
                                                                        <div class="card h-100">
                                                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                                                @if($doc->type == 'occupation_proof')
                                                                                    <span class="badge bg-light-primary">سایر مدارک</span>
                                                                                @elseif($doc->type == 'income_cheque')
                                                                                    <span class="badge bg-light-primary">پرینت گردش حساب</span>
                                                                                @elseif($doc->type == 'income_account_print')
                                                                                    <span class="badge bg-light-primary">مدارک درآمدی</span>
                                                                                @elseif($doc->type == 'national_id_card')
                                                                                    <span class="badge bg-light-primary">کارت ملی</span>
                                                                                @else
                                                                                    <span class="badge bg-light-primary">{{ __($doc->type) }}</span>
                                                                                @endif
                                                                                <small class="text-muted">{{ jdate($doc->created_at)->format('Y/m/d H:i') }}</small>
                                                                            </div>
                                                                            <div class="card-body p-2">
                                                                                @php
                                                                                    // Prefer local_file (which may live on external domain like api.bayand.ir)
                                                                                    if (!empty($doc->local_file)) {
                                                                                        $url = Str::startsWith($doc->local_file, ['http://', 'https://'])
                                                                                            ? $doc->local_file
                                                                                            : 'https://api.bayand.ir/' . ltrim($doc->local_file, '/');
                                                                                    } else {
                                                                                        $url = $doc->file ?: null;
                                                                                    }
                                                                                    $path = $url ? parse_url($url, PHP_URL_PATH) : null;
                                                                                    $isImage = $path && preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $path);
                                                                                    $isPdf = $path && preg_match('/\.(pdf)$/i', $path);
                                                                                @endphp
                                                                                @if($url)
                                                                                    @if($isImage)
                                                                                        <a href="{{ $url }}" target="_blank" class="d-block">
                                                                                            <img src="{{ $url }}" alt="document" class="img-fluid rounded" style="max-height: 220px; object-fit: contain; width: 100%;">
                                                                                        </a>
                                                                                    @elseif($isPdf)
                                                                                        <div class="ratio ratio-16x9 mb-2" style="height: 320px;">
                                                                                            <iframe src="{{ $url }}#toolbar=1" title="PDF preview" style="border: 0; width: 100%; height: 100%"></iframe>
                                                                                        </div>
                                                                                    @else
                                                                                        <div class="text-center py-3">
                                                                                            <i class="ph-duotone ph-file f-46 text-muted"></i>
                                                                                            <p class="mb-0 mt-2">پیش نمایش در دسترس نیست</p>
                                                                                        </div>
                                                                                    @endif

                                                                                @else
                                                                                    <div class="text-center py-4">
                                                                                        <i class="ph-duotone ph-warning f-32 text-warning"></i>
                                                                                        <p class="mb-0 mt-2">فایلی برای نمایش موجود نیست</p>
                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                            <div class="card-footer d-flex justify-content-between align-items-center">
                                                                            <div class="d-flex gap-2 mt-2">
                                                                                        @if($url)
                                                                                            <a href="{{ $url }}" target="_blank" class="btn btn-primary btn-sm">
                                                                                                <i class="ph-duotone ph-eye me-2"></i> مشاهده
                                                                                            </a>
                                                                                            <a href="{{ $url }}" download class="btn btn-outline-secondary btn-sm">
                                                                                                <i class="ph-duotone ph-download-simple me-2"></i> دانلود
                                                                                            </a>
                                                                                        @endif
                                                                                    </div>
                                                                                @if($doc->uuid)
                                                                                    <span class="badge bg-light-success">ثبت در بالون</span>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <div class="row d-flex justify-content-center">
                                                                <div class="col-lg-6">
                                                                    <div class="text-center">
                                                                        <i class="ph-duotone ph-lock f-80 text-danger"></i>
                                                                        <h3 class="mt-4 mb-3" style="color: rgb(220,38,38);">مدارک توسط کاربر بارگذاری نشده است</h3>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif


                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Follow Tab -->
                                <div class="tab-pane" id="followDetail">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5 class="card-title mb-0">ثبت پیگیری جدید</h5>
                                                </div>
                                                <div class="card-body">
                                                    @if(session('success'))
                                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                                            <i class="ph-duotone ph-check-circle me-2"></i>
                                                            {{ session('success') }}
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                        </div>
                                                    @endif

                                                    @if($errors->any())
                                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                            <i class="ph-duotone ph-warning-circle me-2"></i>
                                                            <ul class="mb-0">
                                                                @foreach($errors->all() as $error)
                                                                    <li>{{ $error }}</li>
                                                                @endforeach
                                                            </ul>
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                        </div>
                                                    @endif

                                                    <form id="followForm" method="POST" action="{{ route('balon.requests.follow', $request->id) }}">
                                                        @csrf
                                                        <div class="row g-3">
                                                            <div class="col-md-12">
                                                                <label for="follower" class="form-label">پیگیری کننده <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control @error('follower') is-invalid @enderror" id="follower" name="follower" placeholder="نام پیگیری کننده را وارد کنید" value="{{ auth()->user()->name ?? '' }}" required>
                                                                @error('follower')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="col-md-12">
                                                                <label for="note" class="form-label">توضیحات <span class="text-danger">*</span></label>
                                                                <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note" rows="3" placeholder="توضیحات پیگیری را وارد کنید" required></textarea>
                                                                @error('note')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="d-flex gap-2">
                                                                    <button type="submit" class="btn btn-primary">
                                                                        <i class="ph-duotone ph-plus me-2"></i>
                                                                        ثبت پیگیری
                                                                    </button>
                                                                    <button type="reset" class="btn btn-outline-secondary">
                                                                        <i class="ph-duotone ph-arrow-clockwise me-2"></i>
                                                                        پاک کردن
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5 class="card-title mb-0">
                                                        لیست پیگیری های ثبت شده
                                                        @if($request->follows && $request->follows->count() > 0)
                                                            <span class="badge bg-primary ms-2">{{ $request->follows->count() }}</span>
                                                        @endif
                                                    </h5>
                                                </div>
                                                <div class="card-body">
                                                    @if($request->follows && $request->follows->count() > 0)
                                                        <div class="table-responsive">
                                                            <table class="table table-hover">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th class="text-center" style="width: 150px;">تاریخ و زمان</th>
                                                                        <th class="text-center" style="width: 200px;">پیگیری کننده</th>
                                                                        <th>توضیحات</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($request->follows->sortByDesc('created_at') as $follow)
                                                                        <tr>
                                                                            <td class="text-center">
                                                                                <div class="d-flex flex-column align-items-center">
                                                                                    <small class="text-muted">{{ jdate($follow->created_at)->format('Y/m/d') }}</small>
                                                                                    <small class="text-muted">{{ jdate($follow->created_at)->format('H:i') }}</small>
                                                                                </div>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <span class="badge bg-light-primary fs-6">{{ $follow->follower }}</span>
                                                                            </td>
                                                                            <td>
                                                                                <div class="p-2 bg-light rounded">
                                                                                    {{ $follow->note }}
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @else
                                                        <div class="text-center py-4">
                                                            <i class="ph-duotone ph-fingerprint f-80 text-muted"></i>
                                                            <h5 class="mt-3 mb-2 text-muted">هیچ پیگیری ثبت نشده است</h5>
                                                            <p class="text-muted">برای شروع، پیگیری جدیدی در فرم بالا ثبت کنید.</p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-4">
                                    </div>
                                </div>

                                <!-- Logs Tab -->
                                <div class="tab-pane" id="logsDetail">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5 class="card-title mb-0">
                                                        <i class="ph-duotone ph-list-checks me-2"></i>
                                                        لاگ دلیل ها
                                                    </h5>
                                                </div>

                                                <div class="card-body"  style="padding: 0;">
                                                    @if($request->logs && $request->logs->count() > 0)
                                                        <div class="table-responsive">
                                                            <table class="table table-hover">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th class="text-center" style="width: 150px;">تاریخ و زمان</th>
                                                                        <th>دلیل</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($request->logs->sortByDesc('created_at') as $log)
                                                                        <tr>
                                                                            <td class="text-center">
                                                                                <div class="d-flex flex-column align-items-center">
                                                                                    <small class="text-muted">{{ jdate($log->created_at->setTimezone('Asia/Tehran'))->format('Y/m/d') }}</small>
                                                                                    <small class="text-muted">{{ jdate($log->created_at->setTimezone('Asia/Tehran'))->format('H:i') }}</small>
                                                                                </div>
                                                                            </td>

                                                                            <td>
                                                                                <div class="p-2 bg-light rounded">
                                                                                    @if(isset($log->reason))
                                                                                        {{ $log->reason }}
                                                                                    @elseif(isset($log->description))
                                                                                        {{ $log->description }}
                                                                                    @elseif(isset($log->note))
                                                                                        {{ $log->note }}
                                                                                    @else
                                                                                        لاگ دلیل ثبت شده
                                                                                    @endif
                                                                                </div>
                                                                            </td>

                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @else
                                                        <div class="text-center py-4">
                                                            <i class="ph-duotone ph-list-checks f-80 text-muted"></i>
                                                            <h5 class="mt-3 mb-2 text-muted">هیچ لاگ دلیلی ثبت نشده است</h5>
                                                            <p class="text-muted">لاگ های دلیل در این قسمت نمایش داده می شوند.</p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5 class="card-title mb-0">
                                                        <i class="ph-duotone ph-messenger-logo me-2"></i>
                                                        پیامک های دریافتی
                                                    </h5>
                                                </div>
                                                <div class="card-body" style="padding: 0;">
                                                    @if($request->smsLogs && $request->smsLogs->count() > 0)
                                                        <div class="table-responsive">
                                                            <table class="table table-hover">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th class="text-center" style="width: 150px;">تاریخ و زمان</th>
                                                                        <th>متن پیامک</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($request->smsLogs->sortByDesc('created_at') as $sms)
                                                                        <tr>

                                                                            <td class="text-center">
                                                                                <div class="d-flex flex-column align-items-center">
                                                                                    <small class="text-muted">{{ jdate($sms->created_at->setTimezone('Asia/Tehran'))->format('Y/m/d') }}</small>
                                                                                    <small class="text-muted">{{ jdate($sms->created_at->setTimezone('Asia/Tehran'))->format('H:i') }}</small>
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div class="p-2 bg-light rounded">
                                                                                    @if(isset($sms->message))
                                                                                        {{ $sms->message }}
                                                                                    @elseif(isset($sms->content))
                                                                                        {{ $sms->content }}
                                                                                    @elseif(isset($sms->text))
                                                                                        {{ $sms->text }}
                                                                                    @else
                                                                                        متن پیامک موجود نیست
                                                                                    @endif
                                                                                </div>
                                                                            </td>

                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @else
                                                        <div class="text-center py-4">
                                                            <i class="ph-duotone ph-chat-circle f-80 text-muted"></i>
                                                            <h5 class="mt-3 mb-2 text-muted">هیچ پیامکی دریافت نشده است</h5>
                                                            <p class="text-muted">پیامک های دریافتی در این قسمت نمایش داده می شوند.</p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Reject Modal -->
    <div class="modal fade" id="adminRejectModal" tabindex="-1" aria-labelledby="adminRejectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning" id="adminRejectModalLabel">انصراف کاربر</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="adminRejectForm">
                    @csrf
                    <div class="modal-body">
                        <p class="mb-3">آیا از انصراف کاربر از این درخواست اطمینان دارید؟</p>
                        <div class="mb-3">
                            <label for="admin_reject_reason" class="form-label">دلیل انصراف <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="admin_reject_reason" name="admin_reject_reason" rows="4" placeholder="دلیل انصراف کاربر را وارد کنید..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="ph-duotone ph-user-x me-2"></i>
                            ثبت انصراف کاربر
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bayand Reject Modal: انتخاب موارد رد و دلیل -->
    <div class="modal fade" id="bayandRejectModal" tabindex="-1" aria-labelledby="bayandRejectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger" id="bayandRejectModalLabel">رد درخواست - انتخاب موارد و دلیل</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="bayandRejectForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12 col-lg-6">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="mb-3">انتخاب موارد رد</h6>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="rej_residency_type" name="reject_fields[residency_type]" value="{{ $request->residency_type }}">
                                        <label class="form-check-label" for="rej_residency_type">نوع سکونت: <span class="text-muted">{{ $request->residency_type == 'rental' ? 'استیجاری' : 'ملکی' }}</span></label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="rej_home_phone" name="reject_fields[home_phone]" value="{{ str_replace('-', '', $request->home_phone) }}">
                                        <label class="form-check-label" for="rej_home_phone">تلفن ثابت: <span class="text-muted">{{ str_replace('-', '', $request->home_phone) }}</span></label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="rej_income_amount" name="reject_fields[income_amount]" value="{{ $request->income_amount }}">
                                        <label class="form-check-label" for="rej_income_amount">درآمد ماهیانه: <span class="text-muted">{{ number_format($request->income_amount) }}</span></label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="rej_occupation_type" name="reject_fields[occupation_type]" value="{{ $request->occupation_type }}">
                                        <label class="form-check-label" for="rej_occupation_type">نوع شغل: <span class="text-muted">{{ $request->occupation_type == 'employee' ? 'کارمند' : 'آزاد' }}</span></label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="rej_occupation_title" name="reject_fields[occupation_title]" value="{{ $request->occupation_title }}">
                                        <label class="form-check-label" for="rej_occupation_title">عنوان شغلی: <span class="text-muted">{{ $request->occupation_title }}</span></label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="rej_monthly_cost" name="reject_fields[monthly_cost]" value="{{ $request->monthly_cost }}">
                                        <label class="form-check-label" for="rej_monthly_cost">هزینه های ماهانه: <span class="text-muted">{{ number_format($request->monthly_cost) }}</span></label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="rej_monthly_installments" name="reject_fields[monthly_installments]" value="{{ $request->monthly_installments }}">
                                        <label class="form-check-label" for="rej_monthly_installments">اقساط ماهانه: <span class="text-muted">{{ number_format($request->monthly_installments) }}</span></label>
                                    </div>

                                    @php
                                        $incomeAccountDoc = optional(($request->docs ?? collect())->firstWhere('type', 'income_account_print'));
                                        $incomeChequeDoc = optional(($request->docs ?? collect())->firstWhere('type', 'income_cheque'));
                                        $occupationProofDoc = optional(($request->docs ?? collect())->firstWhere('type', 'occupation_proof'));
                                    @endphp

                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="rej_income_account_print" name="reject_fields[income_account_print]" value="{{ $incomeAccountDoc->uuid ?? '' }}" @if(!($incomeAccountDoc->uuid ?? null)) disabled @endif>
                                        <label class="form-check-label" for="rej_income_account_print">مدارک درآمدی </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="rej_income_cheque" name="reject_fields[income_cheque]" value="{{ $incomeChequeDoc->uuid ?? '' }}" @if(!($incomeChequeDoc->uuid ?? null)) disabled @endif>
                                        <label class="form-check-label" for="rej_income_cheque">پرینت گردش حساب </label>
                                    </div>
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="checkbox" id="rej_occupation_proof" name="reject_fields[occupation_proof]" value="{{ $occupationProofDoc->uuid ?? '' }}" @if(!($occupationProofDoc->uuid ?? null)) disabled @endif>
                                        <label class="form-check-label" for="rej_occupation_proof">سایر مدارک </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="mb-3">علت رد درخواست</h6>
                                    <div class="mb-3">
                                        <label for="reject_reason" class="form-label">علت رد <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="reject_reason" name="reject_reason" rows="6" placeholder="علت رد درخواست را وارد کنید..." required></textarea>
                                    </div>
                                    <div class="alert alert-info mb-0">
                                        در صورت نیاز گزینه‌های مرتبط را تیک بزنید تا همراه با علت رد ثبت شوند.
                                    </div>
                                    <div id="bayandRejectError" class="mt-2 text-danger" style="display: none;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">بستن</button>
                        <button type="submit" class="btn btn-danger" id="submitBayandReject">رد درخواست</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Block Request Modal -->
    <div class="modal fade" id="blockRequestModal" tabindex="-1" aria-labelledby="blockRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger" id="blockRequestModalLabel">بلاک درخواست</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="blockRequestForm">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="ph-duotone ph-warning f-20 me-2"></i>
                            با بلاک کردن این درخواست، دیگر قابل بررسی نخواهد بود.
                        </div>
                        <div class="mb-3">
                            <label for="block_reason" class="form-label">دلیل بلاک <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="block_reason" name="block_reason" rows="4" placeholder="دلیل بلاک درخواست را وارد کنید..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                        <button type="submit" class="btn btn-danger" id="submitBlockRequest">
                            <i class="ph-duotone ph-prohibit me-2"></i>بلاک درخواست
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('customJS')
    <script src="{{asset('assets/js/plugins/wizard.min.js')}}"></script>
    <script src="{{asset('assets/js/plugins/bootstrap-switch-button.min.js')}}"></script>
    <script>
        // Handle tracking form submission
        $(document).ready(function() {

            // Admin Reject Modal Functions
            let currentRequestId = null;

            function openAdminRejectModal(requestId) {
                currentRequestId = requestId;
                const modal = document.getElementById('adminRejectModal');

                if (modal) {
                    // Clear previous input
                    document.getElementById('admin_reject_reason').value = '';

                    // Use Bootstrap modal API if available
                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        try {
                            const bsModal = new bootstrap.Modal(modal);
                            bsModal.show();
                        } catch (error) {
                            console.error('Error showing Bootstrap modal:', error);
                        }
                    } else {
                        try {
                            // Fallback for manual modal handling
                            modal.classList.add('show');
                            modal.style.display = 'block';
                            modal.setAttribute('aria-hidden', 'false');
                            modal.setAttribute('aria-modal', 'true');
                            document.body.classList.add('modal-open');

                            // Add backdrop
                            const backdrop = document.createElement('div');
                            backdrop.className = 'modal-backdrop fade show';
                            backdrop.id = 'adminRejectModalBackdrop';
                            document.body.appendChild(backdrop);
                        } catch (error) {
                            console.error('Error showing manual modal:', error);
                        }
                    }
                } else {
                    console.error('Modal element not found!');
                }
            }

            function closeAdminRejectModal() {
                const modal = document.getElementById('adminRejectModal');
                if (modal) {
                    // Use Bootstrap modal API if available
                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        const bsModal = bootstrap.Modal.getInstance(modal);
                        if (bsModal) {
                            bsModal.hide();
                        }
                    } else {
                        // Fallback for manual modal handling
                        modal.classList.remove('show');
                        modal.style.display = 'none';
                        modal.setAttribute('aria-hidden', 'true');
                        modal.removeAttribute('aria-modal');
                        document.body.classList.remove('modal-open');

                        // Remove backdrop
                        const backdrop = document.getElementById('adminRejectModalBackdrop');
                        if (backdrop) {
                            backdrop.remove();
                        }
                    }
                }
            }

            // Make functions globally accessible
            window.openAdminRejectModal = openAdminRejectModal;
            window.closeAdminRejectModal = closeAdminRejectModal;

            // Handle admin reject button click
            $(document).on('click', '.admin-reject-btn', function(e) {
                e.preventDefault();
                const requestId = $(this).data('request-id');
                openAdminRejectModal(requestId);
            });

            $('#followForm').on('submit', function(e) {
                e.preventDefault();

                const form = $(this);
                const submitBtn = form.find('button[type="submit"]');
                const originalText = submitBtn.html();

                // Disable submit button and show loading
                submitBtn.prop('disabled', true).html('<i class="ph-duotone ph-spinner ph-spin me-2"></i>در حال ثبت...');

                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: form.serialize(),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        if (response.success) {
                            // Show success message
                            Swal.fire({
                                icon: 'success',
                                title: 'موفقیت',
                                text: response.message,
                                confirmButtonText: 'باشه'
                            }).then(() => {
                                // Reload page to show new tracking
                                location.reload();
                            });
                        } else {
                            // Show error message
                            Swal.fire({
                                icon: 'error',
                                title: 'خطا',
                                text: response.message,
                                confirmButtonText: 'باشه'
                            });
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'خطا در ثبت پیگیری';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'خطا',
                            text: errorMessage,
                            confirmButtonText: 'باشه'
                        });
                    },
                    complete: function() {
                        // Re-enable submit button
                        submitBtn.prop('disabled', false).html(originalText);
                    }
                });
            });

            // Handle admin reject form submission using event delegation
            document.addEventListener('submit', function(e) {
                // Check if this is the admin reject form
                if (e.target && e.target.id === 'adminRejectForm') {
                    e.preventDefault();

                    if (!currentRequestId) {
                        alert('خطا: شناسه درخواست یافت نشد');
                        return;
                    }

                    const form = e.target;
                    const submitBtn = form.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;

                    // Disable submit button and show loading
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="ph-duotone ph-spinner ph-spin me-2"></i>در حال ثبت...';

                    // Create FormData (includes CSRF token from @csrf directive)
                    const formData = new FormData(form);

                    fetch(`/balon/requests/${currentRequestId}/admin-reject`, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Close the modal first
                            closeAdminRejectModal();

                            // Show success message
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'موفقیت',
                                    text: data.message,
                                    confirmButtonText: 'باشه'
                                }).then(() => {
                                    // Reload page to show updated data
                                    location.reload();
                                });
                            } else {
                                alert('موفقیت: ' + data.message);
                                location.reload();
                            }
                        } else {
                            // Show error message
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'خطا',
                                    text: data.message,
                                    confirmButtonText: 'باشه'
                                });
                            } else {
                                alert('خطا: ' + data.message);
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        let errorMessage = 'خطا در ثبت انصراف کاربر';

                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطا',
                                text: errorMessage,
                                confirmButtonText: 'باشه'
                            });
                        } else {
                            alert('خطا: ' + errorMessage);
                        }
                    })
                    .finally(() => {
                        // Re-enable submit button
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    });
                }
            });

            // Bayand Confirm Modal logic
            function openBayandConfirmModal() {
                const modalEl = document.getElementById('bayandConfirmModal');
                if (!modalEl) return;
                const selected = document.getElementById('selectedDocs');
                const emptyState = document.getElementById('selectedDocsEmpty');
                if (selected) selected.innerHTML = '';
                if (emptyState) emptyState.style.display = '';
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    const bsModal = new bootstrap.Modal(modalEl);
                    bsModal.show();
                } else {
                    modalEl.classList.add('show');
                    modalEl.style.display = 'block';
                }
            }

            // open on click
            $(document).on('click', '.bayand-confirm-btn', function(e) {
                e.preventDefault();
                openBayandConfirmModal();
            });

            // click-to-add disabled by request; use drag & drop only
            $(document).off('click', '.doc-card .doc-select');

            // remove selected
            $(document).on('click', '[data-remove-selected]', function() {
                const wrapper = $(this).closest('[data-selected-id]');
                wrapper.remove();
                const selected = $('#selectedDocs');
                if (selected.children().length === 0) {
                    $('#selectedDocsEmpty').show();
                }
            });

            // clear all
            $(document).on('click', '#clearSelectedDocs', function() {
                $('#selectedDocs').empty();
                $('#selectedDocsEmpty').show();
            });

            // confirm button - upload selected files
            $(document).on('click', '#confirmSelectedDocs', function() {
                const selectedDocs = $('[id^="selectedDocs-"] [data-selected-id]');
                const selectedIds = selectedDocs.map(function(){ return $(this).data('selected-id'); }).get();

                if (selectedIds.length === 0) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'هشدار',
                            text: 'لطفاً حداقل یک مدرک انتخاب کنید.',
                            confirmButtonText: 'باشه'
                        });
                    } else {
                        alert('لطفاً حداقل یک مدرک انتخاب کنید.');
                    }
                    return;
                }

                // Show loading state
                const confirmBtn = $(this);
                const originalText = confirmBtn.html();
                confirmBtn.prop('disabled', true).html('<i class="ph-duotone ph-spinner ph-spin me-2"></i>در حال آپلود...');

                // Collect file data from selected documents
                const filesToUpload = [];
                selectedDocs.each(function() {
                    const docId = $(this).data('selected-id');
                    const docType = $(this).data('doc-type');
                    const docCard = $(`[data-doc-id="${docId}"]`);
                    const docUrl = docCard.data('url');

                    if (docUrl) {
                        filesToUpload.push({
                            id: docId,
                            type: docType,
                            url: docUrl
                        });
                    }
                });

                // Upload files one by one
                uploadFilesSequentially(filesToUpload, 0, confirmBtn, originalText);
            });

            // Function to upload files sequentially
            function uploadFilesSequentially(files, index, confirmBtn, originalText) {
                if (index >= files.length) {
                    // All files uploaded successfully - now call admin-create-request API
                    callAdminCreateRequest(confirmBtn, originalText);
                    return;
                }

                const file = files[index];
                uploadSingleFile(file, function(success) {
                    if (success) {
                        // Upload next file
                        uploadFilesSequentially(files, index + 1, confirmBtn, originalText);
                    } else {
                        // Error occurred, stop and show error
                        confirmBtn.prop('disabled', false).html(originalText);
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطا',
                                text: 'خطا در آپلود فایل‌ها. لطفاً دوباره تلاش کنید.',
                                confirmButtonText: 'باشه'
                            });
                        } else {
                            alert('خطا در آپلود فایل‌ها. لطفاً دوباره تلاش کنید.');
                        }
                    }
                });
            }

            // Function to call admin-create-request API
                function callAdminCreateRequest(confirmBtn, originalText) {
                // Update button text to show API call progress
                confirmBtn.html('<i class="ph-duotone ph-spinner ph-spin me-2"></i>در حال ایجاد پرونده...');

                // Prepare data for API call
                const formData = new FormData();
                formData.append('user_id', '{{ $request->user->id }}');
                formData.append('balon_request_id', '{{ $request->id }}');

                // Determine API endpoint based on request status
                @php
                    $url = $request->status === 'need_to_correct_fields'
                        ? 'https://api.bayand.ir/api/balon/admin-update-request'
                        : 'https://api.bayand.ir/api/balon/admin-create-request';
                @endphp

                // Call the appropriate API
                fetch('{{ $url }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Close the document selection modal first
                        closeModal();
                        // Show success modal
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'موفقیت',
                                text: 'پرونده با موفقیت ایجاد شد',
                                confirmButtonText: 'باشه'
                            }).then(() => {
                                // Reload page to show updated data
                                location.reload();
                            });
                        } else {
                            alert('پرونده با موفقیت ایجاد شد');
                            location.reload();
                        }
                    } else {
                        // Close the document selection modal first
                        closeModal();
                        // Show error message
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطا',
                                text: data.message || 'خطا در ایجاد پرونده',
                                confirmButtonText: 'باشه'
                            });
                        } else {
                            alert('خطا: ' + (data.message || 'خطا در ایجاد پرونده'));
                        }
                    }
                })
                .catch(error => {
                    console.error('API call error:', error);
                    // Close the document selection modal first
                    closeModal();
                    // Show error message
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطا',
                            text: 'خطا در ارتباط با سرور',
                            confirmButtonText: 'باشه'
                        });
                    } else {
                        alert('خطا در ارتباط با سرور');
                    }
                })
                .finally(() => {
                    // Re-enable submit button
                    confirmBtn.prop('disabled', false).html(originalText);
                });
            }

            // Function to upload a single file
            function uploadSingleFile(file, callback) {
                // Create FormData with the file URL instead of fetching the file
                const formData = new FormData();
                formData.append('file_url', file.url);
                formData.append('type', file.type);
                formData.append('user_id', '{{ $request->user->id }}');
                formData.append('balon_request_id', '{{ $request->id }}');

                // Upload to API - let the server handle the file fetching
                fetch('https://api.bayand.ir/api/balon/admin-upload-file', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        callback(true);
                    } else {
                        console.error('Upload error:', data.message);
                        callback(false);
                    }
                })
                .catch(error => {
                    console.error('Upload error:', error);
                    callback(false);
                });
            }

            // Helper function to get file extension from URL
            function getFileExtension(url) {
                const path = url.split('/').pop();
                const extension = path.split('.').pop();
                return extension || 'jpg'; // default to jpg if no extension found
            }

            // Function to close modal
            function closeModal() {
                const modalEl = document.getElementById('bayandConfirmModal');
                if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    const inst = bootstrap.Modal.getInstance(modalEl);
                    if (inst) inst.hide();
                } else if (modalEl) {
                    modalEl.classList.remove('show');
                    modalEl.style.display = 'none';
                }
            }

            // helper: resolve zone id by type
            function resolveZoneId(type) {
                if (type === 'income_account_print') return 'selectedDocs-income_account_print';
                if (type === 'income_cheque') return 'selectedDocs-income_cheque';
                return 'selectedDocs-occupation_proof';
            }

            // Drag & Drop for doc cards
            document.addEventListener('dragstart', function (e) {
                const card = e.target.closest && e.target.closest('.doc-card');
                if (!card) return;
                e.dataTransfer.effectAllowed = 'copy';
                e.dataTransfer.setData('application/doc-id', card.getAttribute('data-doc-id'));
                e.dataTransfer.setData('application/doc-url', card.getAttribute('data-url'));
                e.dataTransfer.setData('application/doc-type', card.getAttribute('data-doc-type'));
            });

            // allow drop
            $(document).on('dragover', '.drop-zone', function(e){
                e.preventDefault();
                $(this).addClass('border-primary');
            });
            $(document).on('dragleave', '.drop-zone', function(){
                $(this).removeClass('border-primary');
            });
            $(document).on('drop', '.drop-zone', function(e){
                e.preventDefault();
                const $zone = $(this);
                $zone.removeClass('border-primary');
                const docId = e.originalEvent.dataTransfer.getData('application/doc-id');
                const url = e.originalEvent.dataTransfer.getData('application/doc-url');
                const type = e.originalEvent.dataTransfer.getData('application/doc-type');
                if (!docId || !url) return;
                if ($zone.find('[data-selected-id="' + docId + '"]').length > 0) return;
                const isImg = /\.(jpg|jpeg|png|gif|webp)$/i.test(url);
                const thumb = isImg
                    ? '<img src="' + url + '" class="img-fluid rounded" style="height:100px;object-fit:contain;width:100%;" />'
                    : '<div class="ratio ratio-16x9 w-100" style="height:100px;"><iframe src="' + url + '#toolbar=0" style="border:0;width:100%;height:100%"></iframe></div>';
                const item = (
                    '<div class="col-6 col-xl-4" data-selected-id="' + docId + '" data-doc-type="' + (type || '') + '">' +
                        '<div class="position-relative border rounded p-1 selected-item" draggable="true" style="cursor: grab;">' +
                            '<button type="button" class="btn btn-sm btn-danger position-absolute" style="top:4px;right:4px; line-height: 1;" data-remove-selected>×</button>' +
                            thumb +
                        '</div>' +
                    '</div>'
                );
                $zone.append(item);
                $('#selectedDocsEmpty').hide();
            });

            // enable dragging selected items back to right list
            document.addEventListener('dragstart', function (e) {
                const sel = e.target.closest && e.target.closest('[data-selected-id] .selected-item');
                if (!sel) return;
                const wrapper = sel.closest('[data-selected-id]');
                const sid = wrapper && wrapper.getAttribute('data-selected-id');
                const stype = wrapper && wrapper.getAttribute('data-doc-type');
                let url = '';
                const img = sel.querySelector('img');
                const iframe = sel.querySelector('iframe');
                if (img) url = img.getAttribute('src');
                else if (iframe) url = iframe.getAttribute('src');
                if (!sid) return;
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('application/selected-id', sid);
                e.dataTransfer.setData('application/doc-url', url || '');
                e.dataTransfer.setData('application/doc-type', stype || '');
            });

            // Right list as drop target: remove from left when dropped here
            $(document).on('dragover', '#allDocsList', function(e){
                e.preventDefault();
                $(this).addClass('border-primary');
            });
            $(document).on('dragleave', '#allDocsList', function(){
                $(this).removeClass('border-primary');
            });
            $(document).on('drop', '#allDocsList', function(e){
                e.preventDefault();
                $(this).removeClass('border-primary');
                const selectedId = e.originalEvent.dataTransfer.getData('application/selected-id');
                if (selectedId) {
                    const el = $('[data-selected-id="' + selectedId + '"]');
                    el.remove();
                    const anyLeft = $('[id^="selectedDocs-"] [data-selected-id]').length > 0;
                    if (!anyLeft) $('#selectedDocsEmpty').show();
                }
            });

            // clear all
            $(document).on('click', '#clearSelectedDocs', function() {
                $('[id^="selectedDocs-"]').empty();
                $('#selectedDocsEmpty').show();
            });

            // Bayand Reject Modal: open handler
            $(document).on('click', '.bayand-reject-btn', function(e) {
                e.preventDefault();
                const modalEl = document.getElementById('bayandRejectModal');
                if (!modalEl) return;
                // reset form
                const form = document.getElementById('bayandRejectForm');
                if (form) form.reset();
                // clear inline error
                const err = document.getElementById('bayandRejectError');
                if (err) { err.style.display = 'none'; err.textContent = ''; }
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    const bsModal = new bootstrap.Modal(modalEl);
                    bsModal.show();
                } else {
                    modalEl.classList.add('show');
                    modalEl.style.display = 'block';
                }
            });

            // Bayand Reject Modal: submit (UI only for now)
            document.addEventListener('submit', function(e) {
                if (e.target && e.target.id === 'bayandRejectForm') {
                    e.preventDefault();
                    const form = e.target;
                    const submitBtn = document.getElementById('submitBayandReject');
                    const originalText = submitBtn ? submitBtn.innerHTML : '';
                    const err = document.getElementById('bayandRejectError');
                    if (err) { err.style.display = 'none'; err.textContent = ''; }
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="ph-duotone ph-spinner ph-spin me-2"></i>در حال ثبت...';
                    }
					// Collect and validate
					const data = new FormData(form);
					const reason = (data.get('reject_reason') || '').toString().trim();
					const selectedCount = form.querySelectorAll('input[name^="reject_fields[\"]:checked').length;

					if (selectedCount === 0) {
                        if (err) { err.textContent = 'لطفاً یک مورد را برای رد درخواست انتخاب کنید.'; err.style.display = ''; }
						if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = originalText; }
						return;
					}

					if (!reason) {
                        if (err) { err.textContent = 'لطفاً علت رد درخواست را وارد کنید.'; err.style.display = ''; }
						if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = originalText; }
						return;
					}

					// Passed validation (no preview requested); keep modal open for now
					// Submit to need-correction endpoint
					const payload = new FormData();
					payload.append('_token', $('meta[name="csrf-token"]').attr('content'));
					payload.append('reject_reason', reason);
					// append fields as array
					const fields = {};
					form.querySelectorAll('input[name^="reject_fields[\"]:checked').forEach(function(el){
						const name = el.getAttribute('name');
						const key = name.substring('reject_fields['.length, name.length - 1);
						fields[key] = el.value;
					});
					Object.keys(fields).forEach(function(k){ payload.append('reject_fields['+k+']', fields[k]); });

					// resolve CSRF token
					const csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).getAttribute ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';
					if (csrfToken && !payload.has('_token')) { payload.append('_token', csrfToken); }
					fetch('/balon/requests/{{ $request->id }}/need-correction', {
						method: 'POST',
						body: payload,
						headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken || '' },
						credentials: 'same-origin'
					})
					.then(r => r.json())
					.then(function(data){
						if (data && data.success) {
							// close modal
							const modalEl = document.getElementById('bayandRejectModal');
							if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
								const inst = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
								inst.hide();
							} else if (modalEl) { modalEl.classList.remove('show'); modalEl.style.display = 'none'; }
							if (typeof Swal !== 'undefined') {
								Swal.fire({ icon: 'success', title: 'موفقیت', text: data.message || 'ثبت شد', confirmButtonText: 'باشه' }).then(() => location.reload());
							} else { alert(data.message || 'ثبت شد'); location.reload(); }
						} else {
							if (err) { err.textContent = (data && data.message) ? data.message : 'خطا در ثبت رد درخواست'; err.style.display = ''; }
						}
					})
					.catch(function(){ if (err) { err.textContent = 'خطا در ارتباط با سرور'; err.style.display = ''; } })
					.finally(function(){ if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = originalText; } });
                }
            });

        });

        // Edit Amount Modal
        $(document).on('click', '#editAmount', function(e) {
            e.preventDefault();
            const modal = new bootstrap.Modal(document.getElementById('editAmountModal'));
            modal.show();
        });

        // Block Request Modal Functions
        $(document).on('click', '.block-request-btn', function(e) {
            e.preventDefault();
            const requestId = $(this).data('request-id');
            const modal = new bootstrap.Modal(document.getElementById('blockRequestModal'));
            
            // Store request ID in modal for later use
            $('#blockRequestModal').data('request-id', requestId);
            
            // Clear previous input
            $('#block_reason').val('');
            
            modal.show();
        });

        // Handle block request form submission
        $('#blockRequestForm').on('submit', function(e) {
            e.preventDefault();
            
            const form = $(this);
            const submitBtn = $('#submitBlockRequest');
            const originalText = submitBtn.html();
            const requestId = $('#blockRequestModal').data('request-id');
            const blockReason = $('#block_reason').val().trim();
            
            if (!blockReason) {
                alert('لطفاً دلیل بلاک را وارد کنید.');
                return;
            }
            
            // Disable submit button and show loading
            submitBtn.prop('disabled', true).html('<i class="ph-duotone ph-spinner ph-spin me-2"></i>در حال ثبت...');
            
            // Send AJAX request
            $.ajax({
                url: '/balon/block-request/' + requestId,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    blockReason: blockReason
                },
                success: function(response) {
                    if (response.success) {
                        // Close modal
                        const modal = bootstrap.Modal.getInstance(document.getElementById('blockRequestModal'));
                        modal.hide();
                        
                        // Show success message
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'موفقیت',
                                text: response.message || 'درخواست با موفقیت بلاک شد',
                                confirmButtonText: 'باشه'
                            }).then(() => {
                                // Reload page to show updated status
                                location.reload();
                            });
                        } else {
                            alert(response.message || 'درخواست با موفقیت بلاک شد');
                            location.reload();
                        }
                    } else {
                        // Show error message
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطا',
                                text: response.message || 'خطا در بلاک کردن درخواست',
                                confirmButtonText: 'باشه'
                            });
                        } else {
                            alert(response.message || 'خطا در بلاک کردن درخواست');
                        }
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'خطا در ارتباط با سرور';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطا',
                            text: errorMessage,
                            confirmButtonText: 'باشه'
                        });
                    } else {
                        alert(errorMessage);
                    }
                },
                complete: function() {
                    // Re-enable submit button
                    submitBtn.prop('disabled', false).html(originalText);
                }
            });
        });

        // Define number_format function for JavaScript
        function number_format(number) {
            // Convert to string and remove any non-digit characters
            number = number.toString().replace(/[^0-9]/g, '');

            // Add thousand separators
            return number.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        // Update amount display with multiple event handlers
        function updateAmountDisplay() {
            const amount = $('#amount').val();
            $('#amountValue').text(number_format(amount));
        }

        function updatePeriodDisplay() {
            const period = $('#period').val();
            $('#periodValue').text(period + ' ماه');
        }

        // Multiple event listeners for better compatibility
        $('#amount').on('input change', updateAmountDisplay);
        $('#period').on('input change', updatePeriodDisplay);

        // Mouse events for desktop
        $('#amount').on('mousemove', function() {
            if ($(this).is(':active')) {
                updateAmountDisplay();
            }
        });

        $('#period').on('mousemove', function() {
            if ($(this).is(':active')) {
                updatePeriodDisplay();
            }
        });

        // Touch events for mobile
        $('#amount').on('touchmove touchend', updateAmountDisplay);
        $('#period').on('touchmove touchend', updatePeriodDisplay);

        // Ensure values update when modal is shown
        $('#editAmountModal').on('shown.bs.modal', function() {
            updateAmountDisplay();
            updatePeriodDisplay();
        });

        // Also update values periodically as a fallback
        setInterval(function() {
            if ($('#editAmountModal').hasClass('show')) {
                updateAmountDisplay();
                updatePeriodDisplay();
            }
        }, 100);

        // Handle form submission
        $('#editAmountForm').on('submit', function(e) {
            e.preventDefault();
            const form = $(this);
            const submitBtn = form.find('button[type="submit"]');
            const originalText = submitBtn.html();

            submitBtn.prop('disabled', true).html('<i class="ph-duotone ph-spinner ph-spin me-2"></i>در حال ثبت...');

            $.ajax({
                url: '/balon/requests/{{ $request->id }}/edit-amount',
                method: 'POST',
                data: form.serialize(),
                success: function(response) {
                    console.log(response);
                    if (response.success) {
                        // Update button text to show API call progress
                        submitBtn.html('<i class="ph-duotone ph-spinner ph-spin me-2"></i> در حال ویرایش مبلغ ...');

                        // Prepare data for API call
                        const formData = new FormData();
                        formData.append('user_id', '{{ $request->user->id }}');
                        formData.append('balon_request_id', '{{ $request->id }}');

                        // Determine API endpoint based on request status
                        @php
                            $url = 'https://api.bayand.ir/api/balon/admin-update-request';
                        @endphp

                        // Call the appropriate API
                        fetch('{{ $url }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success') {
                                // Show success modal
                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'موفقیت',
                                        text: 'پرونده با موفقیت ایجاد شد',
                                        confirmButtonText: 'باشه'
                                    }).then(() => {
                                        // Reload page to show updated data
                                        location.reload();
                                    });
                                } else {
                                    alert('پرونده با موفقیت ایجاد شد');
                                    location.reload();
                                }
                            } else {
                                // Show error message
                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'خطا',
                                        text: data.message || 'خطا در ایجاد پرونده',
                                        confirmButtonText: 'باشه'
                                    });
                                } else {
                                    alert('خطا: ' + (data.message || 'خطا در ایجاد پرونده'));
                                }
                            }
                        })
                        .catch(error => {
                            console.error('API call error:', error);
                            // Show error message
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'خطا',
                                    text: 'خطا در ارتباط با سرور',
                                    confirmButtonText: 'باشه'
                                });
                            } else {
                                alert('خطا در ارتباط با سرور');
                            }
                        })
                        .finally(() => {
                            // Re-enable submit button
                            submitBtn.prop('disabled', false).html(originalText);
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطا',
                            text: response.message,
                            confirmButtonText: 'باشه'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطا',
                        text: 'خطا در ثبت اطلاعات',
                        confirmButtonText: 'باشه'
                    });
                },
                complete: function() {
                    submitBtn.prop('disabled', false).html(originalText);
                }
            });
        });

    </script>
@endsection