@extends('cpg::layouts.master')
@section('title' , 'داشبورد')

@section('content')
    <div class="row" style="padding-left: 0">
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-1">{{$requestsCount['all']}}</h3>
                            <p class="text-muted mb-0">کل درخواست های ثبت شده</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-database text-primary f-36"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-1">{{$requestsCount['rejected']}}</h3>
                            <p class="text-muted mb-0">درخواست های رد شده</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-forbid text-danger f-36"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-1">{{$requestsCount['paid']}}</h3>
                            <p class="text-muted mb-0">درخواست های پرداخت شده</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-circle-check text-success f-36"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6" style="padding-left: 0">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-1">{{$requestsCount['pending']}}</h3>
                            <p class="text-muted mb-0">درخواست های درجریان</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-eye text-primary-dark f-36"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6 col-md-12">
            <div class="card table-card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5>آخرین درخواست های وام</h5>
                    <a href="/vendors/requestsList" class="link-primary">مشاهده همه</a>
                </div>
                <div class="card-body">
                    @if($requests->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless mb-0">
                                <thead>
                                <tr>
                                    <th>نام و نام خانوادگی کاربر</th>
                                    <th>شماره تماس</th>
                                    <th>تاریخ اخرین اقدام</th>
                                    <th class="text-end">وضعیت</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($requests as $request)
                                    <tr>
                                        <td>{{$request->user->fname}} {{$request->user->lname}}</td>
                                        <td>{{$request->user->phone}}</td>
                                        <td>{{$request->jalaliCreate}}</td>
                                        <td class="text-end">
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
                                                <span class="badge bg-light-danger">نیازمند ویرایش توسط کاربر</span>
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
                        </div>
                    @else
                        <div class="text-center" style="padding-top: 30px">
                            <i class="ph-duotone ph-receipt-x f-80 text-danger"></i>
                            <h3 class="mt-4 mb-3" style="color: rgb(220,38,38);">درخواستی از سمت شما ثبت نشده است</h3>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-md-12">
            <div class="card table-card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5>آخرین فاکتور های ثبت شده</h5>
                    <a href="/vendors/bayandFactorsList" class="link-primary">مشاهده همه</a>
                </div>
                <div class="card-body">
                    @if($factors->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-borderless mb-0">
                            <thead>
                            <tr>
                                <th>نام و نام خانوادگی کاربر</th>
                                <th>مبلغ فاکتور</th>
                                <th>تاریخ ثبت فاکتور</th>
                                <th class="text-end">وضعیت تسویه</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($factors as $settlement)
                                <tr>
                                    <td>{{$settlement->user->fname}} {{$settlement->user->lname}}</td>
                                    <td>{{$settlement->factor_amount}}</td>
                                    <td>{{$settlement->date}}</td>
                                    <td class="text-end">
                                        @if($settlement->settlement_status === 'not_settlement')
                                            <span class="badge bg-light-danger">درخواست نشده</span>
                                        @elseif($settlement->settlement_status === 'pending')
                                            <span class="badge bg-light-warning">درانتظار تسویه</span>
                                        @else
                                            <span class="badge bg-light-success">تسویه شده</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                        <div class="text-center">
                            <i class="ph-duotone ph-receipt-x f-80 text-danger"></i>
                            <h3 class="mt-4 mb-3" style="color: rgb(220,38,38);">فاکتوری از سمت شما ثبت نشده است</h3>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

@endsection