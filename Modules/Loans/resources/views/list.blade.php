@extends('dashboard::layouts.master')
@section('title' , 'لیست وام ها')
@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">خانه</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">وام ها</a></li>
                        <li class="breadcrumb-item" aria-current="page">لیست وام ها</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title"><h2 class="mb-0">لیست وام ها</h2></div>
                    <a href="#"
                       style="float: left;"
                       class="btn btn-primary d-inline-flex align-items-center gap-2"
                       data-bs-toggle="modal"
                       data-bs-target=".add_loan"><i
                            class="ti ti-plus f-18"></i> افزودن وام</a>
                </div>

            </div>
        </div>
    </div>

@endsection
@section('content')
    {{-- Add loans modal --}}
    <div class="modal fade add_loan" id="add_loan" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h4" id="myLargeModalLabel">افزودن وام جدید</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form enctype="multipart/form-data" class="needs-validation" novalidate="" action="/loans/create" method="POST">
                    @csrf
                    <div class="modal-body">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label" for="loanName">نام وام</label>
                                    <input type="text" class="form-control" name="name" id="loanName" placeholder="وام مهربانی بانک" required="">
                                    <div class="invalid-feedback">وارد کردن نام وام ضروری می باشد</div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label" for="loanType">نوع وام</label>
                                    <select id="loanType" name="type" class="form-select">
                                        <option value="BL" selected="selected">وام بانکی</option>
                                        <option value="VL">وام پذیرنده</option>
                                        <option value="CL">وام خرید بدون بهره</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label" for="loanCreditLimit">حداکثر اعتبار قابل پرداخت (ریال)</label>
                                    <input type="text" class="form-control" name="credit_limit" id="loanCreditLimit" placeholder="111,200,000 ریال" required="">
                                    <div class="invalid-feedback">وارد کردن حداکثر اعتبار قابل پرداخت الزامی می باشد.</div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label" for="loanCreditMin">حداقل اعتبار قابل پرداخت (ریال)</label>
                                    <input type="text" class="form-control" name="credit_min" id="loanCreditMin" placeholder="111,200,000 ریال" required="">
                                    <div class="invalid-feedback">وارد کردن حداکثر اعتبار قابل پرداخت الزامی می باشد.</div>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-md-3 mb-2">
                                    <label class="form-label" for="loanInfrastructureCost">هزینه زیرساخت (درصد)</label>
                                    <input type="text" class="form-control" name="infrastructure_cost" id="loanInfrastructureCost" placeholder="5 درصد" required="">
                                    <div class="invalid-feedback">وارد کردن هزینه زیرساخت الزامی می باشد.</div>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="form-label" for="loanInterestRate">سود سالانه</label>
                                    <input type="text" class="form-control" name="interest_rate" id="loanInterestRate" placeholder="23 درصد" required="">
                                    <div class="invalid-feedback">وارد کردن سود سالانه الزامی می باشد.</div>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="form-label" for="validation_cost">هزینه اعتبارسنجی</label>
                                    <input type="text" class="form-control" name="validation_cost" id="validation_cost" placeholder="100,000,000 ریال" required="">
                                    <div class="invalid-feedback" >وارد کردن سود سالانه الزامی می باشد.</div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label" for="loanLogo">لوگو وام (اختیاری)</label>
                                    <div class="input-group">
                                        <input type="file" id="loanLogo" name="logo" placeholder="فایل تصویر لوگو وام" class="form-control" aria-label="file example">
                                    </div>
                                </div>


                            </div>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label" for="loanPaybackPeriod"> ماه های بازپرداخت</label>
                                    <div class="row">
                                        <div class="col-md-3 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="3" name="payback_period[]" id="payback_period_3">
                                                <label class="form-check-label" for="payback_period_3">3 ماهه</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="6" name="payback_period[]" id="payback_period_6">
                                                <label class="form-check-label" for="payback_period_6">6 ماهه</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="9" name="payback_period[]" id="payback_period_9">
                                                <label class="form-check-label" for="payback_period_9">9 ماهه</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="12" name="payback_period[]" id="payback_period_12">
                                                <label class="form-check-label" for="payback_period_12">12 ماهه</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="18" name="payback_period[]" id="payback_period_18">
                                                <label class="form-check-label" for="payback_period_18">18 ماهه</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="24" name="payback_period[]" id="payback_period_24">
                                                <label class="form-check-label" for="payback_period_24">24 ماهه</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="30" name="payback_period[]" id="payback_period_30">
                                                <label class="form-check-label" for="payback_period_30">30 ماهه</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="36" name="payback_period[]" id="payback_period_36">
                                                <label class="form-check-label" for="payback_period_36">36 ماهه</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="invalid-feedback">انتخاب حداقل یک دوره بازپرداخت الزامی می باشد.</div>
                                </div>
                                

                            </div>
                            <div class="row" style="display: flex; align-items: center;">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label" for="loanRequiredAuthLevel">حداقل سطح احراز موردنیاز</label>
                                        <select id="loanRequiredAuthLevel" name="required_auth_level" class="form-select">
                                            <option value="0">سطح 0</option>
                                            <option value="1" selected="selected">سطح 1</option>
                                            <option value="2">سطح 2</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label" for="loanMinCreditRating">حداقل سطح اعتبارسنجی موردنیاز</label>
                                        <select id="loanMinCreditRating" name="min_credit_rating" class="form-select">
                                            <option selected="selected" value="A">سطح A</option>
                                            <option value="B">سطح B</option>
                                            <option value="C">سطح C</option>
                                        </select>
                                    </div>

                            <div class="col-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" name="required_income_docs" id="loanRequiredIncomeDocs" >
                                    <label class="form-check-label" for="loanRequiredIncomeDocs">نیازمند بارگذاری مدارک درآمدی</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" name="status" id="loanStatus" >
                                    <label class="form-check-label" for="loanStatus">وضعیت وام فعال باشد</label>
                                </div>
                            </div>


                            <div class="col-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" name="without_validation" id="without_validation" >
                                    <label class="form-check-label" for="without_validation">قابل دریافت بدون رتبه اعتباری</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" name="required_income_data" id="required_income_data" >
                                    <label class="form-check-label" for="required_income_data">ضرورت ورود اطلاعات درآمدی</label>
                                </div>
                            </div>

                            </div>
                        <div class="row mt-3">
                            
                        </div>



                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">
                            ذخیره
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            خروج
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- edit loans modal --}}
    <div class="modal fade edit_loan" id="edit_loan" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h4" id="myLargeModalLabel">ویرایش وام</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form enctype="multipart/form-data" class="needs-validation" novalidate="" action="" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="loanName">نام وام</label>
                                <input type="text" class="form-control" name="name" id="loanName" placeholder="وام مهربانی بانک" required="">
                                <div class="invalid-feedback">وارد کردن نام وام ضروری می باشد</div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="loanType">نوع وام</label>
                                <select id="loanType" name="type" class="form-select">
                                    <option value="BL" selected="selected">وام بانکی</option>
                                    <option value="VL">وام پذیرنده</option>
                                    <option value="CL">وام خرید بدون بهره</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="loanCreditLimit">حداکثر اعتبار قابل پرداخت (ریال)</label>
                                <input type="text" class="form-control" name="credit_limit" id="loanCreditLimit" placeholder="111,200,000 ریال" required="">
                                <div class="invalid-feedback">وارد کردن حداکثر اعتبار قابل پرداخت الزامی می باشد.</div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="loanCreditMin">حداقل اعتبار قابل پرداخت (ریال)</label>
                                <input type="text" class="form-control" name="credit_min" id="loanCreditMin" placeholder="111,200,000 ریال" required="">
                                <div class="invalid-feedback">وارد کردن حداکثر اعتبار قابل پرداخت الزامی می باشد.</div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <label class="form-label" for="loanInfrastructureCost">هزینه زیرساخت (درصد)</label>
                                <input type="text" class="form-control" name="infrastructure_cost" id="loanInfrastructureCost" placeholder="5 درصد" required="">
                                <div class="invalid-feedback">وارد کردن هزینه زیرساخت الزامی می باشد.</div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label" for="loanInterestRate">سود سالانه</label>
                                <input type="text" class="form-control" name="interest_rate" id="loanInterestRate" placeholder="23 درصد" required="">
                                <div class="invalid-feedback">وارد کردن سود سالانه الزامی می باشد.</div>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label" for="validation_cost">هزینه اعتبارسنجی</label>
                                <input type="text" class="form-control" name="validation_cost" id="validation_cost" placeholder="100,000,000 ریال" required="">
                                <div class="invalid-feedback" >وارد کردن سود سالانه الزامی می باشد.</div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="loanLogo">لوگو وام (اختیاری)</label>
                                <div class="input-group">
                                    <input type="file" id="loanLogo" name="logo" placeholder="فایل تصویر لوگو وام" class="form-control" aria-label="file example">
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="loanPaybackPeriod">حداکثر ماه های بازپرداخت</label>
                                <input type="text" class="form-control" name="payback_period" id="loanPaybackPeriod" placeholder="18 ماه" required="">
                                <div class="invalid-feedback">وارد کردن حداکثر ماه های بازپرداخت الزامی می باشد.</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="loanRequiredAuthLevel">حداقل سطح احراز موردنیاز</label>
                                <select id="loanRequiredAuthLevel" name="required_auth_level" class="form-select">
                                    <option value="0">سطح 0</option>
                                    <option value="1" selected="selected">سطح 1</option>
                                    <option value="2">سطح 2</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="loanMinCreditRating">حداقل سطح اعتبارسنجی موردنیاز</label>
                                <select id="loanMinCreditRating" name="min_credit_rating" class="form-select">
                                    <option selected="selected" value="A">سطح A</option>
                                    <option value="B">سطح B</option>
                                    <option value="C">سطح C</option>
                                </select>
                            </div>

                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" name="required_income_docs" id="loanRequiredIncomeDocs" >
                                    <label class="form-check-label" for="loanRequiredIncomeDocs">نیازمند بارگذاری مدارک درآمدی</label>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" name="status" id="loanStatus" >
                                    <label class="form-check-label" for="loanStatus">وضعیت وام فعال باشد</label>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" name="without_validation" id="without_validation" >
                                    <label class="form-check-label" for="without_validation">قابل دریافت بدون رتبه اعتباری</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" name="required_income_data" id="required_income_data" >
                                    <label class="form-check-label" for="required_income_data">ضرورت ورود اطلاعات درآمدی</label>
                                </div>
                            </div>
                        </div>



                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">
                            ذخیره
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            خروج
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- Loans Data--}}
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <ul class="nav nav-tabs invoice-tab border-bottom mb-0" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="analytics-tab-1" data-bs-toggle="tab"
                                data-bs-target="#analytics-tab-1-pane" type="button" role="tab"
                                aria-controls="analytics-tab-1-pane" aria-selected="true">
                            <span class="d-flex align-items-center gap-2">همه وام ها
                                <span class="avtar rounded-circle bg-light-primary">{{count($loans)}}</span>
                            </span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="analytics-tab-2" data-bs-toggle="tab"
                                data-bs-target="#analytics-tab-2-pane" type="button" role="tab"
                                aria-controls="analytics-tab-2-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2">وام ها فعال
                                <span class="avtar rounded-circle bg-light-success">{{$loans->where('status', 1)->count()}}</span>
                            </span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="analytics-tab-3" data-bs-toggle="tab"
                                data-bs-target="#analytics-tab-3-pane" type="button" role="tab"
                                aria-controls="analytics-tab-3-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2">وام های غیرفعال
                                <span class="avtar rounded-circle bg-light-danger">{{$loans->where('status', 0)->count()}}</span>
                            </span>
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="analytics-tab-1-pane" role="tabpanel"
                         aria-labelledby="analytics-tab-1" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover" id="pc-dt-simple-1">
                                <thead>
                                <tr>
                                    <th class="text-center">شناسه</th>
                                    <th>نام و تصویر</th>
                                    <th class="text-center">تاریخ ایجاد</th>
                                    <th class="text-center">نوع</th>
                                    <th class="text-center">حداکثر اعتبار</th>
                                    <th class="text-center">دوره بازپرداخت</th>
                                    <th class="text-center">سود سالانه</th>
                                    <th class="text-center">هزینه زیر ساخت</th>
                                    <th class="text-center">وضعیت</th>
                                    <th class="text-center">عملیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($loans as $loan)
                                    <tr>
                                        <td class="text-center">{{$loan->id}}</td>
                                        <td>
                                            <div class="row align-items-center">
                                                <div class="col-auto pe-0" style="padding-right: 0;"><img
                                                        src="../assets/images/user/avatar-5-1.jpg" alt="user-image"
                                                        class="wid-40 hei-40 rounded-circle"></div>
                                                <div class="col"><h6 class="mb-1"><span
                                                            class="text-truncate w-100">{{$loan->name}}</span>
                                                    </h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">{{$loan->created_at_date}}</td>
                                        @if($loan->type === 'VL')
                                            <td class="text-center">پذیرنده</td>
                                        @elseif ($loan->type === 'BL')
                                            <td class="text-center">بانکی</td>
                                        @else
                                            <td class="text-center">بدون بهره</td>
                                        @endif
                                        <td class="text-center">{{$loan->credit_limit}} ریال</td>
                                        <td class="text-center">{{$loan->payback_period}} ماهه</td>
                                        <td class="text-center">{{$loan->interest_rate}} درصد</td>
                                        <td class="text-center">{{$loan->Infrastructure_cost}} درصد</td>
                                        <td class="text-center">
                                            @if($loan->status === 1)
                                                <span class="badge bg-light-success">فعال</span>
                                            @else
                                                <span class="badge bg-light-danger">غیر فعال</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <ul class="list-inline mb-0">
                                                <li class="list-inline-item">
                                                    <a data-bs-toggle="modal" data-bs-target="#deleteModal" data-bs-whatever="{{$loan->id}}"
                                                       class="avtar avtar-s btn-link-danger btn-pc-default">
                                                        <i class="ti ti-trash f-20"></i>
                                                    </a>
                                                </li>

                                                <li class="list-inline-item">
                                                    <a data-bs-toggle="modal" id="edit_loan_btn" data-bs-target="#edit_loan" data-loan-id="{{$loan->id}}"
                                                       class="avtar avtar-s btn-link-warning btn-pc-default">
                                                        <i class="ti ti-edit f-20"></i>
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
                    <div class="tab-pane fade" id="analytics-tab-2-pane" role="tabpanel"
                         aria-labelledby="analytics-tab-2" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover" id="pc-dt-simple-2">
                                <thead>
                                <tr>
                                    <th class="text-center">شناسه</th>
                                    <th>نام و تصویر</th>
                                    <th class="text-center">تاریخ ایجاد</th>
                                    <th class="text-center">نوع</th>
                                    <th class="text-center">حداکثر اعتبار</th>
                                    <th class="text-center">دوره بازپرداخت</th>
                                    <th class="text-center">سود سالانه</th>
                                    <th class="text-center">هزینه زیر ساخت</th>
                                    <th class="text-center">وضعیت</th>
                                    <th class="text-end">عملیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($loans as $loan)
                                    @if($loan->status === 1)
                                        <tr>
                                            <td class="text-center">{{$loan->id}}</td>
                                            <td>
                                                <div class="row align-items-center">
                                                    <div class="col-auto pe-0" style="padding-right: 0;"><img
                                                            src="../assets/images/user/avatar-5-1.jpg" alt="user-image"
                                                            class="wid-40 hei-40 rounded-circle"></div>
                                                    <div class="col"><h6 class="mb-1"><span
                                                                class="text-truncate w-100">{{$loan->name}}</span>
                                                        </h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">{{$loan->created_at_date}}</td>
                                            @if($loan->type === 'VL')
                                                <td class="text-center">پذیرنده</td>
                                            @elseif ($loan->type === 'BL')
                                                <td class="text-center">بانکی</td>
                                            @else
                                                <td class="text-center">بدون بهره</td>
                                            @endif
                                            <td class="text-center">{{$loan->credit_limit}} ریال</td>
                                            <td class="text-center">{{$loan->payback_period}} ماهه</td>
                                            <td class="text-center">{{$loan->interest_rate}} درصد</td>
                                            <td class="text-center">{{$loan->Infrastructure_cost}} درصد</td>
                                            <td class="text-center">
                                                @if($loan->status === 1)
                                                    <span class="badge bg-light-success">فعال</span>
                                                @else
                                                    <span class="badge bg-light-danger">غیر فعال</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item">
                                                        <a href="#" style="width: 15px;"
                                                           class="avtar avtar-s btn-link-danger btn-pc-default">
                                                            <i class="ti ti-trash f-20"></i>
                                                        </a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a data-bs-toggle="modal" id="edit_loan_btn" data-bs-target="#edit_loan" data-loan-id="{{$loan->id}}"
                                                           class="avtar avtar-s btn-link-warning btn-pc-default">
                                                            <i class="ti ti-edit f-20"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="analytics-tab-3-pane" role="tabpanel"
                         aria-labelledby="analytics-tab-3" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover" id="pc-dt-simple-2">
                                <thead>
                                <tr>
                                    <th class="text-center">شناسه</th>
                                    <th>نام و تصویر</th>
                                    <th class="text-center">تاریخ ایجاد</th>
                                    <th class="text-center">نوع</th>
                                    <th class="text-center">حداکثر اعتبار</th>
                                    <th class="text-center">دوره بازپرداخت</th>
                                    <th class="text-center">سود سالانه</th>
                                    <th class="text-center">هزینه زیر ساخت</th>
                                    <th class="text-center">وضعیت</th>
                                    <th class="text-end">عملیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($loans as $loan)
                                    @if($loan->status === 0)
                                        <tr>
                                            <td class="text-center">{{$loan->id}}</td>
                                            <td>
                                                <div class="row align-items-center">
                                                    <div class="col-auto pe-0" style="padding-right: 0;"><img
                                                            src="../assets/images/user/avatar-5-1.jpg" alt="user-image"
                                                            class="wid-40 hei-40 rounded-circle"></div>
                                                    <div class="col"><h6 class="mb-1"><span
                                                                class="text-truncate w-100">{{$loan->name}}</span>
                                                        </h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">{{$loan->created_at_date}}</td>
                                            @if($loan->type === 'VL')
                                                <td class="text-center">پذیرنده</td>
                                            @elseif ($loan->type === 'BL')
                                                <td class="text-center">بانکی</td>
                                            @else
                                                <td class="text-center">بدون بهره</td>
                                            @endif
                                            <td class="text-center">{{$loan->credit_limit}} ریال</td>
                                            <td class="text-center">{{$loan->payback_period}} ماهه</td>
                                            <td class="text-center">{{$loan->interest_rate}} درصد</td>
                                            <td class="text-center">{{$loan->Infrastructure_cost}} درصد</td>
                                            <td class="text-center">
                                                @if($loan->status === 1)
                                                    <span class="badge bg-light-success">فعال</span>
                                                @else
                                                    <span class="badge bg-light-danger">غیر فعال</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <ul class="list-inline mb-0">

                                                    <li class="list-inline-item">
                                                        <a href="#" style="width: 15px;"
                                                           class="avtar avtar-s btn-link-danger btn-pc-default">
                                                            <i class="ti ti-trash f-20"></i>
                                                        </a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a data-bs-toggle="modal" id="edit_loan_btn" data-bs-target="#edit_loan" data-loan-id="{{$loan->id}}"
                                                           class="avtar avtar-s btn-link-warning btn-pc-default">
                                                            <i class="ti ti-edit f-20"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Remove loan modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">حذف وام</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/loans/delete" method="POST">
                    @csrf
                <div class="modal-body">
                    <p class="f-16">آیا از حذف وام مطمئن هستید؟</p>
                    <span class="bg-light-danger">در صورت تایید، اطلاعات حذف شده غیرقابل برگشت می باشد.</span>
                    <input name="loanId" type="hidden" class="form-control" id="loan_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-danger">حذف وام</button>
                </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('customJS')
    <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min-1.js"></script>
    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (function () {
            'use strict';
            window.addEventListener(
                'load',
                function () {
                    // Fetch all the forms we want to apply custom Bootstrap validation styles to
                    var forms = document.getElementsByClassName('needs-validation');
                    // Loop over them and prevent submission
                    var validation = Array.prototype.filter.call(forms, function (form) {
                        form.addEventListener(
                            'submit',
                            function (event) {
                                if (form.checkValidity() === false) {
                                    event.preventDefault();
                                    event.stopPropagation();
                                }
                                form.classList.add('was-validated');
                            },
                            false
                        );
                    });
                },
                false
            );
        })();

        var deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var recipient = button.getAttribute('data-bs-whatever');
            var modalBodyInput = deleteModal.querySelector('.modal-body input');
            modalBodyInput.value = recipient;
        });

        document.addEventListener('DOMContentLoaded', function () {
            // Function to format number with commas
            function formatNumberWithCommas(input) {
                // Remove existing commas
                let value = input.value.replace(/,/g, '');
                // Format with commas
                input.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            // Function to remove commas before form submission
            function removeCommasFromInput(input) {
                input.value = input.value.replace(/,/g, '');
            }

            // Select input fields
            const loanCreditLimitInput = document.getElementById('loanCreditLimit');
            const validationCostInput = document.getElementById('validation_cost');

            // Add event listeners for formatting on input
            loanCreditLimitInput.addEventListener('input', function () {
                formatNumberWithCommas(this);
            });

            validationCostInput.addEventListener('input', function () {
                formatNumberWithCommas(this);
            });

            // Add event listener for form submission to clean up inputs
            document.querySelector('form.needs-validation').addEventListener('submit', function () {
                removeCommasFromInput(loanCreditLimitInput);
                removeCommasFromInput(validationCostInput);
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            var editButtons = document.querySelectorAll('#edit_loan_btn');
            editButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    var loanId = this.getAttribute('data-loan-id');
                    // Update the form action to include the loan ID
                    document.querySelector('#edit_loan form').action = '/loans/edit/' + loanId;
                    fetch('/loans/details/' + loanId )
                        .then(response => response.json())
                        .then(data => {
                            document.querySelector('#edit_loan input[name="name"]').value = data.name;
                            document.querySelector('#edit_loan select[name="type"]').value = data.type;
                            document.querySelector('#edit_loan input[name="credit_limit"]').value = data.credit_limit;
                            document.querySelector('#edit_loan input[name="credit_min"]').value = data.credit_minimum;
                            document.querySelector('#edit_loan input[name="infrastructure_cost"]').value = data.Infrastructure_cost;
                            document.querySelector('#edit_loan input[name="interest_rate"]').value = data.interest_rate;
                            document.querySelector('#edit_loan input[name="validation_cost"]').value = data.validation_cost;
                            document.querySelector('#edit_loan input[name="payback_period"]').value = data.payback_period;
                            document.querySelector('#edit_loan select[name="required_auth_level"]').value = data.required_auth_level;
                            document.querySelector('#edit_loan select[name="min_credit_rating"]').value = data.min_credit_rating;
                            document.querySelector('#edit_loan input[name="required_income_docs"]').checked = data.required_income_docs === 1;
                            document.querySelector('#edit_loan input[name="required_income_data"]').checked = data.required_income_data === 1;
                            document.querySelector('#edit_loan input[name="status"]').checked = data.status === 1;
                            document.querySelector('#edit_loan input[name="without_validation"]').checked = data.without_validation === 1;


                        })
                        .catch(error => console.error('Error:', error));
                });
            });
        });
    </script>
@endsection
