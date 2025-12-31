@extends('dashboard::layouts.master')
@section('title' , 'لیست درخواست های وام')
@section('customCss')
    <link rel="stylesheet" href="{{asset('assets/css/jalalidatepicker.min.css')}}" />
@endsection
@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">خانه</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">وام ها</a></li>
                        <li class="breadcrumb-item" aria-current="page">لیست درخواست های وام بالون</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title"><h2 class="mb-0">لیست درخواست های وام بالون</h2></div>
                </div>

            </div>
        </div>
    </div>

@endsection
@section('content')
    {{--User Loans Data--}}
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <!-- Filters Section -->
                <form method="GET" action="{{ route('balon.requests') }}" id="filterForm">
                    <div class="row mb-3">
                        <div class="col-md-2">
                            <label for="from_date" class="form-label">از تاریخ:</label>
                            <input type="text" id="from_date" name="from_date" class="form-control" data-jdp placeholder="از تاریخ" value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="to_date" class="form-label">تا تاریخ:</label>
                            <input type="text" id="to_date" name="to_date" class="form-control" data-jdp placeholder="تا تاریخ" value="{{ request('to_date') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label">وضعیت:</label>
                            <select id="status" name="status" class="form-select">
                                <option value="">همه وضعیت ها</option>
                                <option value="در انتظار اعتبار سنجی بایند" {{ request('status') == 'در انتظار اعتبار سنجی بایند' ? 'selected' : '' }}>در انتظار اعتبار سنجی بایند</option>
                                <option value="رد شده از اعتبار سنجی بایند" {{ request('status') == 'رد شده از اعتبار سنجی بایند' ? 'selected' : '' }}>رد شده از اعتبار سنجی بایند</option>
                                <option value="در انتظار تکمیل مبلغ درخواستی" {{ request('status') == 'در انتظار تکمیل مبلغ درخواستی' ? 'selected' : '' }}>در انتظار تکمیل مبلغ درخواستی</option>
                                <option value="در انتظار ویرایش مبلغ یا مدت زمان توسط کاربر" {{ request('status') == 'در انتظار ویرایش مبلغ یا مدت زمان توسط کاربر' ? 'selected' : '' }}>در انتظار ویرایش مبلغ یا مدت زمان توسط کاربر</option>
                                <option value="در انتظار تشکیل پرونده بالون" {{ request('status') == 'در انتظار تشکیل پرونده بالون' ? 'selected' : '' }}>در انتظار تشکیل پرونده بالون</option>
                                <option value="در انتظار ویرایش مدارک توسط کاربر" {{ request('status') == 'در انتظار ویرایش مدارک توسط کاربر' ? 'selected' : '' }}>در انتظار ویرایش مدارک توسط کاربر</option>
                                <option value="در انتظار اعتبار سنجی ایرانیان بالون" {{ request('status') == 'در انتظار اعتبار سنجی ایرانیان بالون' ? 'selected' : '' }}>در انتظار اعتبار سنجی ایرانیان بالون</option>
                                <option value="در انتظار بررسی مدارک توسط بالون" {{ request('status') == 'در انتظار بررسی مدارک توسط بالون' ? 'selected' : '' }}>در انتظار بررسی مدارک توسط بالون</option>
                                <option value="بلاک شده توسط بالون" {{ request('status') == 'بلاک شده توسط بالون' ? 'selected' : '' }}>بلاک شده توسط بالون</option>
                                <option value="در انتظار پرداخت هزینه زیرساخت" {{ request('status') == 'در انتظار پرداخت هزینه زیرساخت' ? 'selected' : '' }}>در انتظار پرداخت هزینه زیرساخت</option>
                                <option value="در انتظار ثبت چک" {{ request('status') == 'در انتظار ثبت چک' ? 'selected' : '' }}>در انتظار ثبت چک</option>
                                <option value="در انتظار بررسی تصویر چک توسط بالون" {{ request('status') == 'در انتظار بررسی تصویر چک توسط بالون' ? 'selected' : '' }}>در انتظار بررسی تصویر چک توسط بالون</option>
                                <option value="در انتظار ویرایش چک توسط کاربر" {{ request('status') == 'در انتظار ویرایش چک توسط کاربر' ? 'selected' : '' }}>در انتظار ویرایش چک توسط کاربر</option>
                                <option value="در انتظار تایید قرارداد توسط کاربر" {{ request('status') == 'در انتظار تایید قرارداد توسط کاربر' ? 'selected' : '' }}>در انتظار تایید قرارداد توسط کاربر</option>
                                <option value="در انتظار تحویل فیزیکی چک" {{ request('status') == 'در انتظار تحویل فیزیکی چک' ? 'selected' : '' }}>در انتظار تحویل فیزیکی چک</option>
                                <option value="پرداخت شده" {{ request('status') == 'پرداخت شده' ? 'selected' : '' }}>پرداخت شده</option>
                                <option value="نامشخص" {{ request('status') == 'نامشخص' ? 'selected' : '' }}>نامشخص</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="vendor" class="form-label">پذیرنده:</label>
                            <select id="vendor" name="vendor" class="form-select">
                                <option value="">همه پذیرنده ها</option>
                                @foreach($vendors as $vendor)
                                    <option value="{{ $vendor->id }}" {{ request('vendor') == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="search" class="form-label">جستجو:</label>
                            <input type="text" id="search" name="search" class="form-control" placeholder="جستجو در تمام فیلدها..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">اعمال فیلتر</button>
                            <a href="{{ route('balon.requests') }}" class="btn btn-secondary">پاک کردن</a>
                        </div>
                    </div>
                </form>

                @php
                    $blockedOrRejected = $requests->filter(function($req) {
                        return ($req->status === 'blocked')
                            || ($req->step === 2 && $req->status === 'validation_us_reject');
                    });
                    $adminRejected = $requests->filter(function($req) {
                        return $req->admin_reject == 1;
                    });
                    $nonBlockedOrRejected = $requests->reject(function($req) {
                        return ($req->status === 'blocked')
                            || ($req->step === 2 && $req->status === 'validation_us_reject')
                            || ($req->step === 8 && $req->status === 'loan_paid')
                            || $req->admin_reject == 1;
                    });
                    $paidRequests = $requests->filter(function($req) {
                        return ($req->step === 8 && $req->status === 'loan_paid');
                    });
                    $deletedRequests = $requests->filter(function($req) {
                        return isset($req->deleted) && (int)$req->deleted === 1;
                    });
                @endphp
                <ul class="nav nav-tabs invoice-tab border-bottom mb-3" id="balonTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-all" data-bs-toggle="tab" data-bs-target="#tab-all-pane" type="button" role="tab" aria-controls="tab-all-pane" aria-selected="true">
                            <span class="d-flex align-items-center gap-2">درخواست های در جریان</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-blocked-rejected" data-bs-toggle="tab" data-bs-target="#tab-blocked-rejected-pane" type="button" role="tab" aria-controls="tab-blocked-rejected-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2">بلاک/رد شده
                                <span class="avtar rounded-circle bg-light-danger">{{ $blockedOrRejected->count() }}</span>
                            </span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-admin-rejected" data-bs-toggle="tab" data-bs-target="#tab-admin-rejected-pane" type="button" role="tab" aria-controls="tab-admin-rejected-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2">انصراف کاربر
                                <span class="avtar rounded-circle bg-light-warning">{{ $adminRejected->count() }}</span>
                            </span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-deleted" data-bs-toggle="tab" data-bs-target="#tab-deleted-pane" type="button" role="tab" aria-controls="tab-deleted-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2">حذف شده
                                <span class="avtar rounded-circle bg-light-secondary">{{ $deletedRequests->count() }}</span>
                            </span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-paid" data-bs-toggle="tab" data-bs-target="#tab-paid-pane" type="button" role="tab" aria-controls="tab-paid-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2">پرداخت شده
                                <span class="avtar rounded-circle bg-light-success">{{ $paidRequests->count() }}</span>
                            </span>
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="balonTabsContent">
                    <div class="tab-pane fade show active" id="tab-all-pane" role="tabpanel" aria-labelledby="tab-all" tabindex="0">
                <div class="table-responsive">
                    <table class="table table-hover" id="pc-dt-simple-1">
                        <thead>
                        <tr>
                            <th class="text-center">نام کاربر</th>
                            <th class="text-center">شماره تماس</th>
                            <th class="text-center">کد ملی</th>
                            <th class="text-center">تاریخ درخواست</th>
                            <th class="text-center">تاریخ آخرین اقدام</th>
                            <th class="text-center">قدم فعلی</th>
                            <th class="text-center">پیگیری</th>
                            <th class="text-center">پذیرنده</th>
                            <th class="text-center">وضعیت در بالون</th>
                            <th class="text-center">جزئیات</th>
                        </tr>
                        </thead>
                        <tbody> 
                            @foreach($nonBlockedOrRejected as $request)
                            <tr>
                                <td class="text-center">{{ $request->user->fname . ' ' . $request->user->lname ?? '-' }}</td>
                                <td class="text-center" style="direction: ltr;">{{ $request->user->phone ? chunk_split($request->user->phone, 4, ' ') : '-' }}</td>
                                <td class="text-center">{{ $request->user->national_id ?? '-' }}</td>
                                <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->created_at)->format('Y/m/d') }}</td>
                                <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->updated_at)->format('Y/m/d') }}</td>
                                <td class="text-center">
                                    @if($request->step === 2 && $request->status === '0')
                                    <span class="badge bg-light-warning">در انتظار اعتبار سنجی بایند</span>
                                    @elseif($request->step === 2 && $request->status === 'validation_us_reject')
                                        <span class="badge bg-light-danger">رد شده از اعتبار سنجی بایند</span>
                                    @elseif($request->step === 3 && $request->status === '0' )
                                        <span class="badge bg-light-primary">در انتظار تکمیل مبلغ درخواستی</span>
                                    @elseif($request->step === 3 && $request->status === 'need_to_correct_fields')
                                        <span class="badge bg-light-primary">در انتظار ویرایش مبلغ یا مدت زمان توسط کاربر</span>
                                    @elseif($request->step === 4 && $request->status === '0' && $request->bayand_confirm === 'not_reviewed')
                                        <span class="badge bg-light-primary">در انتظار تشکیل پرونده بالون</span>
                                    @elseif($request->step === 4 && $request->bayand_confirm === 'waiting')
                                        <span class="badge bg-light-danger">در انتظار بررسی مدارک توسط بایند</span>
                                    @elseif($request->step === 4 && $request->bayand_confirm === 'rejected' && $request->status !== 'need_to_correct_fields')
                                        <span class="badge bg-light-danger">رد شده توسط بایند</span>
                                    @elseif($request->step === 4 && $request->status === 'need_to_correct_fields')
                                        <span class="badge bg-light-primary">در انتظار ویرایش مدارک توسط کاربر</span>
                                    @elseif($request->step === 5 && ($request->status === '0'))
                                        <span class="badge bg-light-primary">در انتظار اعتبار سنجی ایرانیان بالون</span>
                                    @elseif($request->step === 5 && ($request->status === 'created'))
                                        <span class="badge bg-light-primary">در انتظار اعتبار سنجی ایرانیان بالون</span>
                                    @elseif($request->step === 5 && $request->status === 'loan_filled')
                                        <span class="badge bg-light-warning">در انتظار بررسی مدارک توسط بالون</span>
                                    @elseif($request->status === 'blocked')
                                        <span class="badge bg-light-danger">بلاک شده توسط بالون</span>
                                    @elseif($request->step === 6)
                                        <span class="badge bg-light-primary">در انتظار پرداخت هزینه زیرساخت</span>
                                    @elseif($request->step === 7 && $request->status === 'user_verified')
                                        <span class="badge bg-light-primary">در انتظار ثبت چک</span>
                                    @elseif($request->step === 7 && $request->status === 'cheque_image_need_verification')
                                        <span class="badge bg-light-warning">در انتظار بررسی تصویر چک توسط بالون</span>
                                    @elseif($request->step === 7 && $request->status === 'cheque_need_correction')
                                        <span class="badge bg-light-primary">در انتظار ویرایش چک توسط کاربر</span>
                                    @elseif($request->step === 8 && $request->status === 'cheque_uploaded')
                                        <span class="badge bg-light-primary">در انتظار تایید قرارداد توسط کاربر</span>
                                    @elseif($request->step === 8 && $request->status === 'cheque_verified')
                                        <span class="badge bg-light-primary">در انتظار تحویل فیزیکی چک</span>
                                    @elseif($request->step === 8 && $request->status === 'loan_paid')
                                        <span class="badge bg-light-success">پرداخت شده</span>
                                    @else 
                                        <span class="badge bg-light-secondary">نامشخص</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($request->follow == true )
                                        <span class="badge bg-light-success">پیگیری شده</span><br>
                                        <span class="badge bg-light-primary">{{\Morilog\Jalali\Jalalian::fromDateTime($request->followDate)->format('Y/m/d')}}</span>
                                    @else
                                    <span class="badge bg-light-warning">پیگیری نشده</span>
                                    @endif
                                </td>
                                
                                <td class="text-center">{{ $request->shop->name ?? '--' }}</td>
                                <td class="text-center">{{ $request->status == 0 ? '--' : $request->status }}</td>
                                <td class="text-center">
                                    <ul class="list-inline me-auto mb-0">
                                        <li class="list-inline-item align-bottom" data-bs-toggle="tooltip"
                                            title="نمایش"><a href="{{ route('balon.requests.show', $request->id) }}"
                                                            class="avtar avtar-xs btn-link-secondary btn-pc-default"><i
                                                                    class="ti ti-eye f-18"></i></a></li>
                                        @if($request->admin_reject != 1)
                                        <li class="list-inline-item align-bottom" data-bs-toggle="tooltip"
                                            title="انصراف کاربر"><a href="#" onclick="openAdminRejectModal({{ $request->id }})"
                                                            class="avtar avtar-xs btn-link-warning btn-pc-default"><i
                                                                    class="ti ti-user-x f-18"></i></a></li>
                                        @endif
                                    </ul>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                    </div>

                    <div class="tab-pane fade" id="tab-blocked-rejected-pane" role="tabpanel" aria-labelledby="tab-blocked-rejected" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover" id="pc-dt-simple-2">
                                <thead>
                                <tr>
                                    <th class="text-center">نام کاربر</th>
                                    <th class="text-center">شماره تماس</th>
                                    <th class="text-center">کد ملی</th>
                                    <th class="text-center">تاریخ درخواست</th>
                                    <th class="text-center">تاریخ آخرین اقدام</th>
                                    <th class="text-center">قدم فعلی</th>
                                    <th class="text-center">پیگیری</th>
                                    <th class="text-center">پذیرنده</th>
                                    <th class="text-center">وضعیت در بالون</th>
                                    <th class="text-center">جزئیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($blockedOrRejected as $request)
                                    <tr>
                                        <td class="text-center">{{ $request->user->fname . ' ' . $request->user->lname ?? '-' }}</td>
                                        <td class="text-center" style="direction: ltr;">{{ $request->user->phone ?? '-' }}</td>
                                        <td class="text-center">{{ $request->user->national_id ?? '-' }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->created_at)->format('Y/m/d') }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->updated_at)->format('Y/m/d') }}</td>

                                        <td class="text-center">
                                            @if($request->step === 2 && $request->status === 'validation_us_reject')
                                                <span class="badge bg-light-danger">رد شده از اعتبار سنجی بایند</span>
                                            @elseif($request->status === 'blocked')
                                                <span class="badge bg-light-danger">بلاک شده توسط بالون</span>
                                            @else
                                                <span class="badge bg-light-secondary">نامشخص</span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            @if($request->follow == true )
                                                <span class="badge bg-light-success">پیگیری شده</span>
                                            @else
                                                <span class="badge bg-light-warning">پیگیری نشده</span>
                                            @endif
                                        </td>

                                        <td class="text-center">{{ $request->shop->name ?? '--' }}</td>
                                        <td class="text-center">{{ $request->status == 0 ? '--' : $request->status }}</td>
                                        <td class="text-center">
                                            <ul class="list-inline me-auto mb-0">
                                                <li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="نمایش">
                                                    <a href="{{ route('balon.requests.show', $request->id) }}" class="avtar avtar-xs btn-link-secondary btn-pc-default">
                                                        <i class="ti ti-eye f-18"></i>
                                                    </a>
                                                </li>
                                                @if($request->admin_reject != 1)
                                                <li class="list-inline-item align-bottom" data-bs-toggle="tooltip"
                                                    title="انصراف کاربر"><a href="#" onclick="openAdminRejectModal({{ $request->id }})"
                                                                    class="avtar avtar-xs btn-link-warning btn-pc-default"><i
                                                                            class="ti ti-user-x f-18"></i></a></li>
                                                @endif
                                            </ul>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab-admin-rejected-pane" role="tabpanel" aria-labelledby="tab-admin-rejected" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover" id="pc-dt-simple-4">
                                <thead>
                                <tr>
                                    <th class="text-center">نام کاربر</th>
                                    <th class="text-center">شماره تماس</th>
                                    <th class="text-center">کد ملی</th>
                                    <th class="text-center">تاریخ درخواست</th>
                                    <th class="text-center">تاریخ آخرین اقدام</th>
                                    <th class="text-center">قدم فعلی</th>
                                    <th class="text-center">پیگیری</th>
                                    <th class="text-center">پذیرنده</th>
                                    <th class="text-center">وضعیت در بالون</th>
                                    <th class="text-center">جزئیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($adminRejected as $request)
                                    <tr>
                                        <td class="text-center">{{ $request->user->fname . ' ' . $request->user->lname ?? '-' }}</td>
                                        <td class="text-center" style="direction: ltr;">{{ $request->user->phone ?? '-' }}</td>
                                        <td class="text-center">{{ $request->user->national_id ?? '-' }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->created_at)->format('Y/m/d') }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->updated_at)->format('Y/m/d') }}</td>

                                        <td class="text-center">
                                            @if($request->step === 2 && $request->status === '0')
                                            <span class="badge bg-light-warning">در انتظار اعتبار سنجی بایند</span>
                                            @elseif($request->step === 2 && $request->status === 'validation_us_reject')
                                                <span class="badge bg-light-danger">رد شده از اعتبار سنجی بایند</span>
                                            @elseif($request->step === 3 && $request->status === '0')
                                                <span class="badge bg-light-primary">در انتظار تکمیل مبلغ درخواستی</span>
                                            @elseif($request->step === 3 && $request->status === 'need_to_correct_fields')
                                                <span class="badge bg-light-primary">در انتظار ویرایش مبلغ یا مدت زمان توسط کاربر</span>
                                            @elseif($request->step === 4 && $request->status === '0' && $request->bayand_confirm === 'not_reviewed')
                                                <span class="badge bg-light-primary">در انتظار تشکیل پرونده بالون</span>
                                            @elseif($request->step === 4 && $request->bayand_confirm === 'waiting')
                                                <span class="badge bg-light-danger">در انتظار بررسی مدارک توسط بایند</span>
                                            @elseif($request->step === 4 && $request->bayand_confirm === 'rejected' && $request->status !== 'need_to_correct_fields')
                                                <span class="badge bg-light-danger">رد شده توسط بایند</span>
                                            @elseif($request->step === 4 && $request->status === 'need_to_correct_fields')
                                                <span class="badge bg-light-primary">در انتظار ویرایش مدارک توسط کاربر</span>
                                            @elseif($request->step === 5 && $request->status === '0')
                                                <span class="badge bg-light-primary">در انتظار اعتبار سنجی ایرانیان بالون</span>
                                            @elseif($request->step === 5 && $request->status === 'loan_filled')
                                                <span class="badge bg-light-warning">در انتظار بررسی مدارک توسط بالون</span>
                                            @elseif( $request->status === 'blocked')
                                                <span class="badge bg-light-danger">بلاک شده توسط بالون</span>
                                            @elseif($request->step === 6)
                                                <span class="badge bg-light-primary">در انتظار پرداخت هزینه زیرساخت</span>
                                            @elseif($request->step === 7 && $request->status === 'user_verified')
                                                <span class="badge bg-light-primary">در انتظار ثبت چک</span>
                                            @elseif($request->step === 7 && $request->status === 'cheque_image_need_verification')
                                                <span class="badge bg-light-warning">در انتظار بررسی تصویر چک توسط بالون</span>
                                            @elseif($request->step === 7 && $request->status === 'cheque_need_correction')
                                                <span class="badge bg-light-primary">در انتظار ویرایش چک توسط کاربر</span>
                                            @elseif($request->step === 8 && $request->status === 'cheque_uploaded')
                                                <span class="badge bg-light-primary">در انتظار تایید قرارداد توسط کاربر</span>
                                            @elseif($request->step === 8 && $request->status === 'cheque_verified')
                                                <span class="badge bg-light-primary">در انتظار تحویل فیزیکی چک</span>
                                            @elseif($request->step === 8 && $request->status === 'loan_paid')
                                                <span class="badge bg-light-success">پرداخت شده</span>
                                            @else 
                                                <span class="badge bg-light-secondary">نامشخص</span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            @if($request->follow == true )
                                                <span class="badge bg-light-success">پیگیری شده</span>
                                            @else
                                                <span class="badge bg-light-warning">پیگیری نشده</span>
                                            @endif
                                        </td>

                                        <td class="text-center">{{ $request->shop->name ?? '--' }}</td>
                                        <td class="text-center">{{ $request->status == 0 ? '--' : $request->status }}</td>
                                        <td class="text-center">
                                            <ul class="list-inline me-auto mb-0">
                                                <li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="نمایش">
                                                    <a href="{{ route('balon.requests.show', $request->id) }}" class="avtar avtar-xs btn-link-secondary btn-pc-default">
                                                        <i class="ti ti-eye f-18"></i>
                                                    </a>
                                                </li>
                                                @if($request->admin_reject != 1)
                                                <li class="list-inline-item align-bottom" data-bs-toggle="tooltip"
                                                    title="انصراف کاربر"><a href="#" onclick="openAdminRejectModal({{ $request->id }})"
                                                                    class="avtar avtar-xs btn-link-warning btn-pc-default"><i
                                                                            class="ti ti-user-x f-18"></i></a></li>
                                                @endif
                                            </ul>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab-deleted-pane" role="tabpanel" aria-labelledby="tab-deleted" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover" id="pc-dt-simple-5">
                                <thead>
                                <tr>
                                    <th class="text-center">نام کاربر</th>
                                    <th class="text-center">شماره تماس</th>
                                    <th class="text-center">کد ملی</th>
                                    <th class="text-center">تاریخ درخواست</th>
                                    <th class="text-center">تاریخ آخرین اقدام</th>
                                    <th class="text-center">قدم فعلی</th>
                                    <th class="text-center">پیگیری</th>
                                    <th class="text-center">پذیرنده</th>
                                    <th class="text-center">وضعیت در بالون</th>
                                    <th class="text-center">جزئیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($deletedRequests as $request)
                                    <tr>
                                        <td class="text-center">{{ $request->user->fname . ' ' . $request->user->lname ?? '-' }}</td>
                                        <td class="text-center" style="direction: ltr;">{{ $request->user->phone ?? '-' }}</td>
                                        <td class="text-center">{{ $request->user->national_id ?? '-' }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->created_at)->format('Y/m/d') }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->updated_at)->format('Y/m/d') }}</td>

                                        <td class="text-center">
                                            <span class="badge bg-light-secondary">حذف شده</span>
                                        </td>

                                        <td class="text-center">
                                            @if($request->follow == true )
                                                <span class="badge bg-light-success">پیگیری شده</span>
                                            @else
                                                <span class="badge bg-light-warning">پیگیری نشده</span>
                                            @endif
                                        </td>

                                        <td class="text-center">{{ $request->shop->name ?? '--' }}</td>
                                        <td class="text-center">{{ $request->status == 0 ? '--' : $request->status }}</td>
                                        <td class="text-center">
                                            <ul class="list-inline me-auto mb-0">
                                                <li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="نمایش">
                                                    <a href="{{ route('balon.requests.show', $request->id) }}" class="avtar avtar-xs btn-link-secondary btn-pc-default">
                                                        <i class="ti ti-eye f-18"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab-paid-pane" role="tabpanel" aria-labelledby="tab-paid" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover" id="pc-dt-simple-3">
                                <thead>
                                <tr>
                                    <th class="text-center">نام کاربر</th>
                                    <th class="text-center">شماره تماس</th>
                                    <th class="text-center">کد ملی</th>
                                    <th class="text-center">تاریخ درخواست</th>
                                    <th class="text-center">تاریخ آخرین اقدام</th>
                                    <th class="text-center">قدم فعلی</th>
                                    <th class="text-center">پیگیری</th>
                                    <th class="text-center">پذیرنده</th>
                                    <th class="text-center">وضعیت در بالون</th>
                                    <th class="text-center">جزئیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($paidRequests as $request)
                                    <tr>
                                        <td class="text-center">{{ $request->user->fname . ' ' . $request->user->lname ?? '-' }}</td>
                                        <td class="text-center" style="direction: ltr;">{{ $request->user->phone ?? '-' }}</td>
                                        <td class="text-center">{{ $request->user->national_id ?? '-' }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->created_at)->format('Y/m/d') }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->updated_at)->format('Y/m/d') }}</td>

                                        <td class="text-center">
                                            <span class="badge bg-light-success">پرداخت شده</span>
                                        </td>

                                        <td class="text-center">
                                            @if($request->follow == true )
                                                <span class="badge bg-light-success">پیگیری شده</span>
                                            @else
                                                <span class="badge bg-light-warning">پیگیری نشده</span>
                                            @endif
                                        </td>

                                        <td class="text-center">{{ $request->shop->name ?? '--' }}</td>
                                        <td class="text-center">{{ $request->status == 0 ? '--' : $request->status }}</td>
                                        <td class="text-center">
                                            <ul class="list-inline me-auto mb-0">
                                                <li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="نمایش">
                                                    <a href="{{ route('balon.requests.show', $request->id) }}" class="avtar avtar-xs btn-link-secondary btn-pc-default">
                                                        <i class="ti ti-eye f-18"></i>
                                                    </a>
                                                </li>
                                                @if($request->admin_reject != 1)
                                                <li class="list-inline-item align-bottom" data-bs-toggle="tooltip"
                                                    title="انصراف کاربر"><a href="#" onclick="openAdminRejectModal({{ $request->id }})"
                                                                    class="avtar avtar-xs btn-link-warning btn-pc-default"><i
                                                                            class="ti ti-user-x f-18"></i></a></li>
                                                @endif
                                            </ul>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">تایید حذف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>آیا از حذف این درخواست اطمینان دارید؟</p>
                    <p class="text-muted">این عملیات غیرقابل بازگشت است.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="button" class="btn btn-danger" onclick="deleteRequest()">حذف</button>
                </div>
            </div>
        </div>
    </div>

    <!-- UUID Error Modal -->
    <div class="modal fade" id="uuidErrorModal" tabindex="-1" aria-labelledby="uuidErrorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger" id="uuidErrorModalLabel">خطا</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>این درخواست دارای UUID است و قابل حذف نمی باشد.</p>
                    <p class="text-muted">درخواست هایی که دارای UUID هستند در سیستم بالون ثبت شده و حذف آنها امکان پذیر نیست.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">متوجه شدم</button>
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
                    <button type="button" class="btn-close" onclick="closeAdminRejectModal()" data-bs-dismiss="modal" aria-label="Close"></button>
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
                        <button type="button" class="btn btn-secondary" onclick="closeAdminRejectModal()">انصراف</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="ph-duotone ph-user-x me-2"></i>
                            ثبت انصراف کاربر
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Persian Datepicker -->
    <script src="{{asset('assets/js/jalalidatepicker.min.js')}}"></script>
    
    <!-- Simple DataTables for Pagination -->
    <script src="{{asset('assets/js/plugins/simple-datatables.js')}}"></script>
    <script>
        let dataTable = new simpleDatatables.DataTable('#pc-dt-simple-1', {
            sortable: false,
            perPage: 40
        });
        let dataTable2 = new simpleDatatables.DataTable('#pc-dt-simple-2', {
            sortable: false,
            perPage: 40
        });
        let dataTable3 = new simpleDatatables.DataTable('#pc-dt-simple-3', {
            sortable: false,
            perPage: 40
        });
        let dataTable4 = new simpleDatatables.DataTable('#pc-dt-simple-4', {
            sortable: false,
            perPage: 40
        });
        let dataTable5 = new simpleDatatables.DataTable('#pc-dt-simple-5', {
            sortable: false,
            perPage: 40
        });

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
                    const bsModal = new bootstrap.Modal(modal);
                    bsModal.show();
                } else {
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
                }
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

    </script>
    
    <!-- Initialize Persian Datepicker -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Persian Datepicker
            jalaliDatepicker.startWatch({
                minDate: "attr",
                maxDate: "attr",
                format: "YYYY/MM/DD",
                showGregorianDate: false,
                persianDigit: false,
                autoClose: true,
                showTimeInput: false
            });
        });
    </script>

    <style>
        .datatable-top {
            display: none !important;
        }
        
        /* Persian Datepicker Custom Styles */
        .jalalidatepicker {
            z-index: 9999 !important;
            direction: rtl !important;
            font-family: 'Vazir', 'Tahoma', sans-serif !important;
        }
        
        .jalalidatepicker table {
            border-collapse: collapse;
            width: 100%;
        }
        
        .jalalidatepicker th,
        .jalalidatepicker td {
            padding: 8px;
            text-align: center;
            border: 1px solid #ddd;
        }
        
        .jalalidatepicker th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .jalalidatepicker td:hover {
            background-color: #e9ecef;
            cursor: pointer;
        }
        
        .jalalidatepicker .selected {
            background-color: #007bff !important;
            color: white !important;
        }
        
        .jalalidatepicker .today {
            background-color: #28a745 !important;
            color: white !important;
        }
        
        /* Ensure datepicker appears above other elements */
        .jalalidatepicker-container {
            position: absolute !important;
            z-index: 9999 !important;
        }
    </style>

    <!-- Admin Reject Form Handler -->
    <script>
        // Handle admin reject form submission using event delegation
        document.addEventListener('DOMContentLoaded', function() {
            // Use event delegation to handle form submission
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
        });
    </script>

@endsection