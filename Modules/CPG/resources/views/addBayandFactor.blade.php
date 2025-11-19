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
                        <li class="breadcrumb-item" aria-current="page">افزودن فاکتور بایند</li>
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
                        <form id="factorForm" action="/vendors/createBayandFactor" method="post" enctype="multipart/form-data">
                            @csrf
                            <h5 class="mb-2">2. اطلاعات مشتری:</h5>
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                        <tr>

                                            <th>کدملی کاربر<span class="text-danger">*</span></th>
                                            <th>شماره موبایل<span class="text-danger">*</span></th>
                                            <th class="text-center">استعلام<span class="text-danger">*</span></th>


                                            <th class="text-center">وضعیت</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr class="userData">

                                            <td><input type="text" class="form-control" name="national_code" maxlength="10"
                                                       placeholder="کدملی کاربر">
                                                <div class="invalid-feedback">وارد کردن کدملی کاربر ضروری می باشد</div>
                                            </td>
                                            <td><input type="text" class="form-control" name="phone" maxlength="11"
                                                       placeholder="شماره موبایل کاربر">
                                                <div class="invalid-feedback">وارد کردن شماره تماس کاربر ضروری می باشد</div>
                                            </td>
                                          
                                            <td class="text-center">
                                                <button type="submit" id="inquiryButton" class="btn btn-outline-primary">
                                                    استعلام کاربر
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
                                                <p class="text-warning">کاربری با این مشخصات در سیستم موجود نیست.</p>
                                            </td>
                                        </tr>
                                        <tr class="userInfoDetails" style="display: none;">
                                            <td colspan="5">
                                                <div class="alert alert-warning">
                                                    <h6 class="mb-2">اطلاعات کاربر:</h6>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <strong>نام و نام خانوادگی:</strong> <span class="userFullName"></span>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <strong>اعتبار باقیمانده:</strong> <span class="userAvailableCredit"></span> ریال
                                                        </div>
                                                    </div>
                                                </div>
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

                                            <th>مبلغ پرداختی از بایند (ریال)<span class="text-danger">*</span></th>
                                            <th>مبلغ کل فاکتور (ریال)<span class="text-danger">*</span></th>
                                            <th>بابت<span class="text-danger">*</span></th>
                                            <th>فایل فاکتور<span class="text-danger">*</span></th>
                                            <th class="text-center">افزودن</th>
                                        </tr>
                                        </thead>
                                        <tbody id="factorRows">
                                        <tr>
                                            <td>
                                                <input  type="text" name="factors[0][pay_amount]" id="pay_amount" class="form-control pay_amount" placeholder="کل مبلغ پرداختی توسط کاربر">
                                                <div class="invalid-feedback">وارد کردن مبلغ قابل پرداخت از بایند ضروری می باشد</div>

                                            </td>
                                            <td>
                                                <input  type="text" name="factors[0][credit_amount]" id="credit_amount" class="form-control credit_amount" placeholder="کل مبلغ وام دریافتی توسط کاربر" disabled>
                                                <div class="invalid-feedback">وارد کردن مبلغ کل فاکتور ضروری می باشد</div>

                                            </td>
                                            <td>
                                                <input  type="text" class="form-control about" id="about" name="factors[0][about]" 
                                                       placeholder="بابت فاکتور" disabled>
                                                <div class="invalid-feedback">وارد کردن بابت ضروری می باشد</div>
                                            </td>
                                            <td>
                                                <input type="file" name="factors[0][file]" id="file" class="form-control file" placeholder="فایل فاکتور">
                                                <div class="invalid-feedback">وارد کردن فایل فاکتور ضروری می باشد</div>
                                            </td>
                                            <td class="text-center">
                                            <button type="submit" form="factorForm" id="saveFactorButton" class="saveFactorButton btn btn-outline-success" disabled>ذخیره فاکتور</button>
                                            </td>
                                        </tr>

                                       
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <input type="hidden" name="factor_num" value="{{$factor_num}}">
                        </form>
                      

                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        .userRegister , .userAlert, .userInfoDetails{
            display: none;
        }
        
        /* Style for read-only pay_amount field */
        .pay_amount[readonly] {
            background-color: #f8f9fa !important;
            cursor: not-allowed;
            opacity: 0.8;
        }
        
        .bg-light-secondary {
            background-color: #e9ecef !important;
        }
        
        /* Style for disabled fields */
        .form-control:disabled {
            background-color: #e9ecef !important;
            cursor: not-allowed;
            opacity: 0.6;
        }
        
        /* Style for disabled button */
        .btn:disabled {
            cursor: not-allowed;
            opacity: 0.6;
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
                url: '/vendors/userRegisterCheck',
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
                    $('.userInfoDetails').css('display', 'none');
                    // Reset fields to disabled state when starting new inquiry
                    $('#credit_amount, #about, #saveFactorButton').prop('disabled', true);
                },
                success: function (response) {
                    $('.userInfoDetails').css('display', 'none');
                    
                    if(response['userExists'] === 'oderPhone'){
                        $('.apiStatus').text('ثبت نام شده با شماره دیگر');
                        $('.userAlert').css('display' , 'table-row');
                        $('.userAlert td span').text('کاربر با شماره تماس دیگری ثبت نام کرده است. از آن شماره جهت ایجاد فاکتور استفاده نمایید.');
                        // Disable fields when user exists with different phone
                        $('#credit_amount, #about, #saveFactorButton').prop('disabled', true);
                    } else if(response['userExists'] === 'yes'){
                        // Check if user has available credit
                        var availableCredit = response['userCredit'] || 0;
                        
                        // Display user information regardless of credit status
                        if(response['userName']) {
                            $('.userFullName').text(response['userName']);
                            $('.userAvailableCredit').text(availableCredit.toLocaleString());
                            $('#pay_amount').val(availableCredit.toLocaleString());
                            // Make the pay_amount field read-only when automatically populated
                            $('#pay_amount').prop('readonly', true).addClass('bg-light-secondary');
                            $('.userInfoDetails').css('display', 'table-row');
                        }
                        
                        if(availableCredit <= 0) {
                            $('.apiStatus').text('بدون اعتبار').removeClass('bg-light-warning').addClass('bg-light-danger');
                            $('.userAlert').css('display' , 'table-row');
                            $('.userAlert td span').text('کاربر دارای اعتبار نزد فروشگاه شما نمی باشد. امکان ایجاد فاکتور وجود ندارد.');
                            // Keep fields disabled when no credit
                            $('#credit_amount, #about, #saveFactorButton').prop('disabled', true);
                        } else {
                            $('.apiStatus').text('ثبت نام شده').removeClass('bg-light-warning').addClass('bg-light-success');
                            // Enable fields when user has credit
                            $('#credit_amount, #about, #saveFactorButton').prop('disabled', false);
                        }
                    } else {
                        //Show name & brith date fields
                        $('.apiStatus').text('ثبت نام نشده').removeClass('bg-light-warning').addClass('bg-light-danger');
                        $('.userAlert').css('display' , 'table-row');
                        $('.userAlert td span').text('کاربری با این مشخصات در سیستم موجود نیست.');
                        // Disable fields when user is not registered
                        $('#credit_amount, #about, #saveFactorButton').prop('disabled', true);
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

    $(document).on('input', '.credit_amount', function(event) {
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
            $('.credit_amount').each(function() {
                var creditValue = $(this).val().replace(/,/g, '');
                $(this).val(creditValue);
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
                    <input type="text" data-jdp data-jdp-min-date="today" name="factors[${rowCount}][about]" class="form-control about" placeholder="تاریخ سر رسید پرداخت">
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
