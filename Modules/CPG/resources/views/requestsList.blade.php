@extends('cpg::layouts.master')
@section('title' , 'لیست درخواست های وام')

@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">خانه</a></li>
                        <li class="breadcrumb-item" aria-current="page">لیست درخواست های وام</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title"><h2 class="mb-0">لیست درخواست های وام کاربران</h2></div>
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
                    @if($nonBlockedOrRejected->count() > 0)
                    <table class="table table-hover" id="pc-dt-simple-1">
                        <thead>
                        <tr>
                            <th class="text-center">نام کاربر</th>
                            <th class="text-center">شماره تماس</th>
                            <th class="text-center">کد ملی</th>
                            <th class="text-center">تاریخ درخواست</th>
                            <th class="text-center">تاریخ آخرین اقدام</th>
                            <th class="text-center">مبلغ درخواستی</th>
                            <th class="text-center">وضعیت</th>

                        </tr>
                        </thead>
                        <tbody>
                            @foreach($nonBlockedOrRejected as $request)
                            <tr>
                                <td class="text-center">{{ $request->user->fname . ' ' . $request->user->lname ?? '-' }}</td>
                                <td class="text-center">{{ $request->user->phone ?? '-' }}</td>
                                <td class="text-center">{{ $request->user->national_id ?? '-' }}</td>
                                <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->created_at)->format('Y/m/d') }}</td>
                                <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->updated_at)->format('Y/m/d') }}</td>
                                <td class="text-center"> {{number_format($request->requested_credit)}} ریال</td>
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
                                        <span class="badge bg-light-primary">در انتظار تشکیل پرونده بانک</span>
                                    @elseif($request->step === 4 && $request->bayand_confirm === 'waiting')
                                        <span class="badge bg-light-danger">در انتظار بررسی مدارک توسط بایند</span>
                                    @elseif($request->step === 4 && $request->bayand_confirm === 'rejected' && $request->status !== 'need_to_correct_fields')
                                        <span class="badge bg-light-danger">در انتظار ویرایش مدارک توسط کاربر</span>
                                    @elseif($request->step === 4 && $request->status === 'need_to_correct_fields')
                                        <span class="badge bg-light-primary">در انتظار ویرایش مدارک توسط کاربر</span>
                                    @elseif($request->step === 5 && $request->status === '0')
                                        <span class="badge bg-light-primary">در انتظار اعتبار سنجی ایرانیان بانک</span>
                                    @elseif($request->step === 5 && $request->status === 'loan_filled')
                                        <span class="badge bg-light-warning">در انتظار بررسی مدارک توسط بانک</span>
                                    @elseif($request->status === 'blocked')
                                        <span class="badge bg-light-danger">بلاک شده توسط بانک</span>
                                    @elseif($request->step === 6)
                                        <span class="badge bg-light-primary">در انتظار پرداخت هزینه زیرساخت</span>
                                    @elseif($request->step === 7 && $request->status === 'user_verified')
                                        <span class="badge bg-light-primary">در انتظار ثبت چک</span>
                                    @elseif($request->step === 7 && $request->status === 'cheque_image_need_verification')
                                        <span class="badge bg-light-warning">در انتظار بررسی تصویر چک توسط بانک</span>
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
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                        <div class="text-center" style="padding-top: 30px">
                            <i class="ph-duotone ph-receipt-x f-80 text-danger"></i>
                            <h3 class="mt-4 mb-3" style="color: rgb(220,38,38);">درخواست درجریانی وجود ندارد</h3>
                        </div>
                    @endif
                </div>
                    </div>

                    <div class="tab-pane fade" id="tab-blocked-rejected-pane" role="tabpanel" aria-labelledby="tab-blocked-rejected" tabindex="0">
                        <div class="table-responsive">
                            @if($blockedOrRejected->count() > 0)
                            <table class="table table-hover" id="pc-dt-simple-2">
                                <thead>
                                <tr>
                                    <th class="text-center">نام کاربر</th>
                                    <th class="text-center">شماره تماس</th>
                                    <th class="text-center">کد ملی</th>
                                    <th class="text-center">تاریخ درخواست</th>
                                    <th class="text-center">تاریخ آخرین اقدام</th>
                                    <th class="text-center">مبلغ درخواستی</th>
                                    <th class="text-center">وضعیت</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($blockedOrRejected as $request)
                                    <tr>
                                        <td class="text-center">{{ $request->user->fname . ' ' . $request->user->lname ?? '-' }}</td>
                                        <td class="text-center">{{ $request->user->phone ?? '-' }}</td>
                                        <td class="text-center">{{ $request->user->national_id ?? '-' }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->created_at)->format('Y/m/d') }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->updated_at)->format('Y/m/d') }}</td>
                                        <td class="text-center"> {{number_format($request->requested_credit)}} ریال</td>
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
                                                <span class="badge bg-light-primary">در انتظار تشکیل پرونده بانک</span>
                                            @elseif($request->step === 4 && $request->bayand_confirm === 'waiting')
                                                <span class="badge bg-light-danger">در انتظار بررسی مدارک توسط بایند</span>
                                            @elseif($request->step === 4 && $request->bayand_confirm === 'rejected' && $request->status !== 'need_to_correct_fields')
                                                <span class="badge bg-light-danger">در انتظار ویرایش مدارک توسط کاربر</span>
                                            @elseif($request->step === 4 && $request->status === 'need_to_correct_fields')
                                                <span class="badge bg-light-primary">در انتظار ویرایش مدارک توسط کاربر</span>
                                            @elseif($request->step === 5 && $request->status === '0')
                                                <span class="badge bg-light-primary">در انتظار اعتبار سنجی ایرانیان بانک</span>
                                            @elseif($request->step === 5 && $request->status === 'loan_filled')
                                                <span class="badge bg-light-warning">در انتظار بررسی مدارک توسط بانک</span>
                                            @elseif($request->status === 'blocked')
                                                <span class="badge bg-light-danger">بلاک شده توسط بانک</span>
                                            @elseif($request->step === 6)
                                                <span class="badge bg-light-primary">در انتظار پرداخت هزینه زیرساخت</span>
                                            @elseif($request->step === 7 && $request->status === 'user_verified')
                                                <span class="badge bg-light-primary">در انتظار ثبت چک</span>
                                            @elseif($request->step === 7 && $request->status === 'cheque_image_need_verification')
                                                <span class="badge bg-light-warning">در انتظار بررسی تصویر چک توسط بانک</span>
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
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            @else
                                <div class="text-center" style="padding-top: 30px">
                                    <i class="ph-duotone ph-receipt-x f-80 text-danger"></i>
                                    <h3 class="mt-4 mb-3" style="color: rgb(220,38,38);">درخواست رد شده ای وجود ندارد</h3>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab-admin-rejected-pane" role="tabpanel" aria-labelledby="tab-admin-rejected" tabindex="0">
                        <div class="table-responsive">
                            @if($adminRejected->count() > 0)
                            <table class="table table-hover" id="pc-dt-simple-4">
                                <thead>
                                <tr>
                                    <th class="text-center">نام کاربر</th>
                                    <th class="text-center">شماره تماس</th>
                                    <th class="text-center">کد ملی</th>
                                    <th class="text-center">تاریخ درخواست</th>
                                    <th class="text-center">تاریخ آخرین اقدام</th>
                                    <th class="text-center">مبلغ درخواستی</th>
                                    <th class="text-center">وضعیت</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($adminRejected as $request)
                                    <tr>
                                        <td class="text-center">{{ $request->user->fname . ' ' . $request->user->lname ?? '-' }}</td>
                                        <td class="text-center">{{ $request->user->phone ?? '-' }}</td>
                                        <td class="text-center">{{ $request->user->national_id ?? '-' }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->created_at)->format('Y/m/d') }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->updated_at)->format('Y/m/d') }}</td>
                                        <td class="text-center"> {{number_format($request->requested_credit)}} ریال</td>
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
                                                <span class="badge bg-light-primary">در انتظار تشکیل پرونده بانک</span>
                                            @elseif($request->step === 4 && $request->bayand_confirm === 'waiting')
                                                <span class="badge bg-light-danger">در انتظار بررسی مدارک توسط بایند</span>
                                            @elseif($request->step === 4 && $request->bayand_confirm === 'rejected' && $request->status !== 'need_to_correct_fields')
                                                <span class="badge bg-light-danger">در انتظار ویرایش مدارک توسط کاربر</span>
                                            @elseif($request->step === 4 && $request->status === 'need_to_correct_fields')
                                                <span class="badge bg-light-primary">در انتظار ویرایش مدارک توسط کاربر</span>
                                            @elseif($request->step === 5 && $request->status === '0')
                                                <span class="badge bg-light-primary">در انتظار اعتبار سنجی ایرانیان بانک</span>
                                            @elseif($request->step === 5 && $request->status === 'loan_filled')
                                                <span class="badge bg-light-warning">در انتظار بررسی مدارک توسط بانک</span>
                                            @elseif($request->status === 'blocked')
                                                <span class="badge bg-light-danger">بلاک شده توسط بانک</span>
                                            @elseif($request->step === 6)
                                                <span class="badge bg-light-primary">در انتظار پرداخت هزینه زیرساخت</span>
                                            @elseif($request->step === 7 && $request->status === 'user_verified')
                                                <span class="badge bg-light-primary">در انتظار ثبت چک</span>
                                            @elseif($request->step === 7 && $request->status === 'cheque_image_need_verification')
                                                <span class="badge bg-light-warning">در انتظار بررسی تصویر چک توسط بانک</span>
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
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            @else
                                <div class="text-center" style="padding-top: 30px">
                                    <i class="ph-duotone ph-receipt-x f-80 text-danger"></i>
                                    <h3 class="mt-4 mb-3" style="color: rgb(220,38,38);">درخواست انصرافی وجود ندارد</h3>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab-deleted-pane" role="tabpanel" aria-labelledby="tab-deleted" tabindex="0">
                        <div class="table-responsive">
                            @if($deletedRequests->count() > 0)
                            <table class="table table-hover" id="pc-dt-simple-5">
                                <thead>
                                <tr>
                                    <th class="text-center">نام کاربر</th>
                                    <th class="text-center">شماره تماس</th>
                                    <th class="text-center">کد ملی</th>
                                    <th class="text-center">تاریخ درخواست</th>
                                    <th class="text-center">تاریخ آخرین اقدام</th>
                                    <th class="text-center">مبلغ درخواستی</th>
                                    <th class="text-center">وضعیت</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($deletedRequests as $request)
                                    <tr>
                                        <td class="text-center">{{ $request->user->fname . ' ' . $request->user->lname ?? '-' }}</td>
                                        <td class="text-center">{{ $request->user->phone ?? '-' }}</td>
                                        <td class="text-center">{{ $request->user->national_id ?? '-' }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->created_at)->format('Y/m/d') }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->updated_at)->format('Y/m/d') }}</td>
                                        <td class="text-center"> {{number_format($request->requested_credit)}} ریال</td>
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
                                                <span class="badge bg-light-primary">در انتظار تشکیل پرونده بانک</span>
                                            @elseif($request->step === 4 && $request->bayand_confirm === 'waiting')
                                                <span class="badge bg-light-danger">در انتظار بررسی مدارک توسط بایند</span>
                                            @elseif($request->step === 4 && $request->bayand_confirm === 'rejected' && $request->status !== 'need_to_correct_fields')
                                                <span class="badge bg-light-danger">در انتظار ویرایش مدارک توسط کاربر</span>
                                            @elseif($request->step === 4 && $request->status === 'need_to_correct_fields')
                                                <span class="badge bg-light-primary">در انتظار ویرایش مدارک توسط کاربر</span>
                                            @elseif($request->step === 5 && $request->status === '0')
                                                <span class="badge bg-light-primary">در انتظار اعتبار سنجی ایرانیان بانک</span>
                                            @elseif($request->step === 5 && $request->status === 'loan_filled')
                                                <span class="badge bg-light-warning">در انتظار بررسی مدارک توسط بانک</span>
                                            @elseif($request->status === 'blocked')
                                                <span class="badge bg-light-danger">بلاک شده توسط بانک</span>
                                            @elseif($request->step === 6)
                                                <span class="badge bg-light-primary">در انتظار پرداخت هزینه زیرساخت</span>
                                            @elseif($request->step === 7 && $request->status === 'user_verified')
                                                <span class="badge bg-light-primary">در انتظار ثبت چک</span>
                                            @elseif($request->step === 7 && $request->status === 'cheque_image_need_verification')
                                                <span class="badge bg-light-warning">در انتظار بررسی تصویر چک توسط بانک</span>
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
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            @else
                                <div class="text-center" style="padding-top: 30px">
                                    <i class="ph-duotone ph-receipt-x f-80 text-danger"></i>
                                    <h3 class="mt-4 mb-3" style="color: rgb(220,38,38);">درخواستی حذف شده ای وجود ندارد</h3>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab-paid-pane" role="tabpanel" aria-labelledby="tab-paid" tabindex="0">
                        <div class="table-responsive">
                            @if($paidRequests->count() > 0)
                            <table class="table table-hover" id="pc-dt-simple-3">
                                <thead>
                                <tr>
                                    <th class="text-center">نام کاربر</th>
                                    <th class="text-center">شماره تماس</th>
                                    <th class="text-center">کد ملی</th>
                                    <th class="text-center">تاریخ درخواست</th>
                                    <th class="text-center">تاریخ آخرین اقدام</th>
                                    <th class="text-center">مبلغ درخواستی</th>
                                    <th class="text-center">وضعیت</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($paidRequests as $request)
                                    <tr>
                                        <td class="text-center">{{ $request->user->fname . ' ' . $request->user->lname ?? '-' }}</td>
                                        <td class="text-center">{{ $request->user->phone ?? '-' }}</td>
                                        <td class="text-center">{{ $request->user->national_id ?? '-' }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->created_at)->format('Y/m/d') }}</td>
                                        <td class="text-center">{{ \Morilog\Jalali\Jalalian::fromDateTime($request->updated_at)->format('Y/m/d') }}</td>
                                        <td class="text-center"> {{number_format($request->requested_credit)}} ریال</td>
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
                                                <span class="badge bg-light-primary">در انتظار تشکیل پرونده بانک</span>
                                            @elseif($request->step === 4 && $request->bayand_confirm === 'waiting')
                                                <span class="badge bg-light-danger">در انتظار بررسی مدارک توسط بایند</span>
                                            @elseif($request->step === 4 && $request->bayand_confirm === 'rejected' && $request->status !== 'need_to_correct_fields')
                                                <span class="badge bg-light-danger">در انتظار ویرایش مدارک توسط کاربر</span>
                                            @elseif($request->step === 4 && $request->status === 'need_to_correct_fields')
                                                <span class="badge bg-light-primary">در انتظار ویرایش مدارک توسط کاربر</span>
                                            @elseif($request->step === 5 && $request->status === '0')
                                                <span class="badge bg-light-primary">در انتظار اعتبار سنجی ایرانیان بانک</span>
                                            @elseif($request->step === 5 && $request->status === 'loan_filled')
                                                <span class="badge bg-light-warning">در انتظار بررسی مدارک توسط بانک</span>
                                            @elseif($request->status === 'blocked')
                                                <span class="badge bg-light-danger">بلاک شده توسط بانک</span>
                                            @elseif($request->step === 6)
                                                <span class="badge bg-light-primary">در انتظار پرداخت هزینه زیرساخت</span>
                                            @elseif($request->step === 7 && $request->status === 'user_verified')
                                                <span class="badge bg-light-primary">در انتظار ثبت چک</span>
                                            @elseif($request->step === 7 && $request->status === 'cheque_image_need_verification')
                                                <span class="badge bg-light-warning">در انتظار بررسی تصویر چک توسط بانک</span>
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
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            @else
                                <div class="text-center" style="padding-top: 30px">
                                    <i class="ph-duotone ph-receipt-x f-80 text-danger"></i>
                                    <h3 class="mt-4 mb-3" style="color: rgb(220,38,38);">درخواست پرداخت شده ای وجود ندارد</h3>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <!-- Simple DataTables for Pagination -->
    <script src="{{asset('assets/js/plugins/simple-datatables.js')}}"></script>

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

