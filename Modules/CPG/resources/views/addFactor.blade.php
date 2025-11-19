@extends('cpg::layouts.master')
@section('title' , 'افزودن فاکتور')
@section('customCss')
    <link rel="stylesheet" href="{{asset('assets/css/jalalidatepicker.min.css')}}" />
@endsection
@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">خانه</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">فاکتور ها</a></li>
                        <li class="breadcrumb-item" aria-current="page">افزودن فاکتور</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title"><h2 class="mb-0">افزودن فاکتور جدید</h2></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        @if(session()->has('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif
                        <h5 class="mb-2">1. اطلاعات فاکتور:</h5>
                        <div class="col-sm-6 col-xl-4">
                            <div class="mb-3 mb-0">
                                <label class="form-label">نام پذیرنده</label>
                                <input type="text" class="form-control" disabled placeholder="#xxxx"
                                       value="{{$vendor}}">
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-4">
                            <div class="mb-3 mb-0">
                                <label class="form-label">شماره فاکتور</label>
                                <input type="text" class="form-control" disabled value="{{$factor_num}}"
                                       placeholder="#xxxx">
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-4">
                            <div class="mb-3 mb-0"><label class="form-label">تاریخ و ساعت ایجاد</label>
                                <input type="text" class="form-control" disabled value="{{$now}}" placeholder="#xxxx">
                            </div>
                        </div>
                        <form id="factorForm" action="/vendors/createFactor" method="post">
                            @csrf
                            <h5 class="mb-2">2. اطلاعات مشتری:</h5>
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                        <tr>

                                            <th>کدملی کاربر<span class="text-danger">*</span></th>
                                            <th>شماره موبایل<span class="text-danger">*</span></th>
                                            <th>تاریخ تولد کاربر<span class="text-danger">*</span></th>
                                            <th class="text-center">استعلام<span class="text-danger">*</span></th>


                                            <th class="text-center">وضعیت</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr class="userData">

                                            <td><input type="text" class="form-control" name="national_code"
                                                       placeholder="کدملی کاربر">
                                                <div class="invalid-feedback">وارد کردن کدملی کاربر ضروری می باشد</div>
                                            </td>
                                            <td><input type="text" class="form-control" name="phone"
                                                       placeholder="شماره موبایل کاربر">
                                                <div class="invalid-feedback">وارد کردن شماره تماس کاربر ضروری می باشد</div>
                                            </td>
                                            <td>
                                                <input type="text" id="brith_date" data-jdp data-jdp-max-date="today"  class="form-control" name="brith"
                                                       placeholder="تاریخ تولد کاربر">
                                                <div class="invalid-feedback">وارد کردن تاریخ تولد کاربر ضروری می باشد</div>
                                            </td>
                                            <td class="text-center">
                                                <button type="submit" id="inquiryButton" class="btn btn-outline-primary">
                                                    استعلام کدملی
                                                </button>
                                            </td>
                                            <td class="text-center"><span  class="apiStatus badge f-14 bg-light-danger">بررسی نشده</span>
                                            </td>
                                        </tr>
                                        <tr class="userAlert">
                                            <td colspan="5">
                                                <span class="text-danger"> کاربر با این کد ملی قبلا با شماره تماس دیگری ثبت نام کرده است. از آن شماره جهت ایجاد فاکتور استفاده نمایید</span>
                                            </td>
                                        </tr>
                                        <tr class="userRegister">
                                            <td colspan="5">
                                                <span>نام و نام خانوادگی کاربر: </span> <span class="fullName"></span>
                                                <p class="text-warning">کاربری با این مشخصات در سیستم موجود نبود پس به طور خودکار حساب کاربری برای کاربر ایجاد شد.</p>

                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>

                            <h5 class="mb-2">3. اطلاعات فاکتور:</h5>
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                        <tr>

                                            <th>مبلغ قابل پرداخت (ریال)<span class="text-danger">*</span></th>
                                            <th>تاریخ سررسید<span class="text-danger">*</span></th>
                                            <th class="text-center">افزودن</th>
                                        </tr>
                                        </thead>
                                        <tbody id="factorRows">
                                        <tr>
                                            <td>
                                                <input type="text" disabled name="factors[0][pay_amount]" id="pay_amount" class="form-control pay_amount" placeholder="کل مبلغ پرداختی توسط کاربر">
                                                <div class="invalid-feedback">وارد کردن مبلغ قابل پرداخت ضروری می باشد</div>

                                            </td>
                                            <td>
                                                <input type="text" disabled data-jdp data-jdp-min-date="today" class="form-control due_date" id="due_date" name="factors[0][due_date]"
                                                       placeholder="تاریخ سر رسید پرداخت">
                                                <div class="invalid-feedback">وارد کردن تاریخ سر رسید ضروری می باشد</div>
                                            </td>

                                        </tr>

                                        <tr>
                                            <td>
                                                <input type="text" disabled name="factors[1][pay_amount]" id="pay_amount" class="form-control pay_amount" placeholder="کل مبلغ پرداختی توسط کاربر">
                                                <div class="invalid-feedback">وارد کردن مبلغ قابل پرداخت ضروری می باشد</div>

                                            </td>
                                            <td>
                                                <input type="text" disabled data-jdp data-jdp-min-date="today" class="form-control due_date" id="due_date" name="factors[1][due_date]"
                                                       placeholder="تاریخ سر رسید پرداخت">
                                                <div class="invalid-feedback">وارد کردن تاریخ سر رسید ضروری می باشد</div>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" id="addFactor" disabled class="addFactor btn btn-primary add-row">افزودن فاکتور جدید</button>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <input type="hidden" name="factor_num" value="{{$factor_num}}">
                        </form>
                        <div class="col-12 d-flex justify-content-start">
                            <button type="submit" disabled form="factorForm" id="saveFactorButton" class="saveFactorButton btn btn-outline-success">ذخیره فاکتور</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        .userRegister , .userAlert{
            display: none;
        }
    </style>
@endsection

@section('customJS')
    <script type="text/javascript" src="{{asset('assets/js/jalalidatepicker.min.js')}}"></script>
<script>
$(document).ready(function() {
    jalaliDatepicker.startWatch({
        minDate: "attr",
        maxDate: "attr"
    });

    var csrfToken = '{{ csrf_token() }}';
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrfToken
        }
    });
    $('#inquiryButton').click(function(event) {
        event.preventDefault();
        var nationalId = $('input[name="national_code"]').val();
        var mobileNumber = $('input[name="phone"]').val();
        var brithDate = $('input[name="brith"]').val();
        if(nationalId !== '' || mobileNumber !== '') {
            $('.userData .invalid-feedback').css('display', 'none');
            $.ajax({
                url: '/vendors/shahkarAPI',
                type: 'POST',
                contentType: 'application/json;charset=UTF-8',
                data: JSON.stringify({
                    "national_code": nationalId,
                    "phone": mobileNumber,
                    "brith": brithDate
                }),
                beforeSend: function() {
                    $('.apiStatus').text('در حال پردازش - صبور باشید').removeClass('bg-light-danger').addClass('bg-light-warning');
                    $('.userAlert').css('display' , 'none');
                    $('.userRegister').css('display', 'none');
                },
                success: function (response) {
                    console.log(response);
                    if(response['isMatched'] === true){
                        if(response['userExists'] === 'oderPhone'){
                            $('.apiStatus').text('تطابق - ثبت نام شده با شماره دیگر');
                            $('.userAlert').css('display' , 'table-row');
                        } else if(response['userExists'] === 'yes'){
                            $('.apiStatus').text('تطابق - ثبت نام شده').removeClass('bg-light-warning').addClass('bg-light-success');
                            $('.pay_amount').prop('disabled', false);
                            $('.due_date').prop('disabled', false);
                            $('.addFactor').prop('disabled', false);
                            $('.saveFactorButton').prop('disabled', false);
                        } else {
                            //Show name & brith date fields
                            $('.apiStatus').text('تطابق - ثبت نام نشده');
                            if (response['userName'] === 'notMatch'){
                                $('.userAlert').css('display' , 'table-row');
                                $('.userAlert td span').text('کد ملی و تاریخ تولد کاربر مطابقت ندارد. پس از اصلاح دوباره تلاش نمایید');
                            } else {
                                $('.userRegister').css('display', 'table-row');
                                $('.fullName').text(response['userName']);

                                $('.pay_amount').prop('disabled', false);
                                $('.due_date').prop('disabled', false);
                                $('.addFactor').prop('disabled', false);
                                $('.saveFactorButton').prop('disabled', false);
                            }

                        }

                    } else{
                        $('.apiStatus').text('عدم تطابق').removeClass('bg-light-warning').addClass('bg-light-danger');
                    }
                },
                error: function (error) {
                    console.error('Error:', error);
                }
            });
        } else {
           $('.userData .invalid-feedback').css('display', 'block');
        }
        });

    $(document).on('input', '.pay_amount', function(event) {
        var value = $(this).val().replace(/,/g, '');
        $(this).val(value.replace(/\B(?=(\d{3})+(?!\d))/g, ','));
    });

    $(document).on('click', '#saveFactorButton' , function(event) {
        event.preventDefault();
        if(validateHiddenFields()){
            //remove ',' from $('#pay_amount').val()
            $('.pay_amount').each(function() {
                var value = $(this).val().replace(/,/g, '');
                $(this).val(value);
            });
            $('#factorForm').submit();
        }
    });

    function validateHiddenFields() {
        var isValid = true;

        $('#factorForm input').each(function() {
            if ($(this).is(':visible') && $(this).val() === '') {
                $(this).next('.invalid-feedback').css('display', 'block');
                isValid = false;
            } else {
                $(this).next('.invalid-feedback').css('display', 'none');
            }
        });

        return isValid;
    }

    $(document).on('click', '.add-row', function() {
        var rowCount = $('#factorRows tr').length;
        var tableRow = `            <tr>
                <td>
                    <input type="text" name="factors[${rowCount}][pay_amount]" class="form-control pay_amount" placeholder="کل مبلغ پرداختی توسط کاربر">
                    <div class="invalid-feedback">وارد کردن مبلغ قابل پرداخت ضروری می باشد</div>
                </td>
                <td>
                    <input type="text" data-jdp data-jdp-min-date="today" name="factors[${rowCount}][due_date]" class="form-control due_date" placeholder="تاریخ سر رسید پرداخت">
                    <div class="invalid-feedback">وارد کردن تاریخ سر رسید ضروری می باشد</div>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger remove-row">حذف سطر</button>
                </td>
            </tr>
        `;
        var tableBody = $(this).closest('table').find('tbody');
        tableBody.append(tableRow);
    });


    // تابع حذف سطر
    $(document).on('click', '.remove-row', function() {
        $(this).closest('tr').remove();
    });
});
</script>
@endsection
