@extends('dashboard::layouts.master')
@section('title' , 'لیست وام ها')
@section('breadcrumb')
{{-- if session has success message--}}
@if(session()->has('success'))
<div class="toast-container position-absolute p-3" id="toastPlacement" style="left:0">
    <div class="toast show fade">

        <div class="toast-header bg-success" style="color: white;"> <strong class="me-auto">بایند</strong> <small>الان</small></div>
        <div class="toast-body bg-light-success">{{session()->get('success')}}</div>
   </div>
</div>
@endif
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">خانه</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">فروشگاه ها</a></li>
                        <li class="breadcrumb-item" aria-current="page">لیست فروشگاه ها</li>
                    </ul>
                </div>
                <div class="col-md-12" style="position: relative;">
                    <div class="page-header-title"><h2 class="mb-0">لیست فروشگاه ها</h2></div>
                    <button class="btn btn-outline-primary"
                            style="position: absolute; left: 40px; display: flex; top: 0;"
                            data-bs-toggle="modal"
                            data-bs-target="#addVendor">
                        <i class="ti ti-plus m-r-10"></i>
                        افزودن فروشگاه
                    </button>
                </div>

                <div class="modal fade add_loan" id="addVendor" tabindex="-1" role="dialog"
                     aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title h4" id="myLargeModalLabel">افزودن فروشگاه جدید</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                            </div>
                            <form enctype="multipart/form-data" action="/vendors/add" method="POST">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="vendorName">نام فروشگاه</label>
                                            <input type="text" class="form-control" name="name" id="vendorName"
                                                   placeholder="فروشگاه بایند" required="">
                                            <div class="invalid-feedback">وارد کردن نام فروشگاه ضروری می باشد</div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="vendorType">نوع فروشگاه</label>
                                            <select id="vendorType" name="type" class="form-select">
                                                <option value="online" selected="selected">آنلاین</option>
                                                <option value="offline">حضوری</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="category">دسته بندی فروشگاه</label>
                                            <select id="category" name="category" class="form-select">
                                                @foreach($categories as $cat)
                                                <option value="{{$cat->id}}">{{$cat->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <div><label class="form-label">نوع شخصیت فروشگاه</label>
                                                <div class="row mb-2">
                                                    <div class="col-lg-6">
                                                        <div class="border card p-3" style="margin-bottom: 0;">
                                                            <div class="form-check">
                                                                <input type="radio" name="shopCharacter"
                                                                       value="real"
                                                                       checked
                                                                       class="form-check-input input-primary"
                                                                       id="realCheckbox"> <label
                                                                        class="form-check-label d-block"
                                                                        for="realCheckbox"><span><span
                                                                                class=" mb-2"><strong
                                                                                    class="float-end"></strong>حقیقی</span> | <span
                                                                                class="f-12 text-muted">بدون نیاز به معرفی نماینده قانونی</span></span></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="border card p-3" style="margin-bottom: 0;">
                                                            <div class="form-check"><input type="radio" name="shopCharacter"
                                                                                           value="legal"
                                                                                           class="form-check-input input-primary"
                                                                                           id="legalCheckbox"> <label
                                                                        class="form-check-label d-block"
                                                                        for="legalCheckbox"><span><span
                                                                                class=" mb-2">حقوقی</span> | <span
                                                                                class="f-12 text-muted">نیازمند معرفی نماینده قانونی</span></span></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row real">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="vendorPhone">شماره تماس فروشگاه</label>
                                            <input dir="ltr" type="text" class="form-control" name="phone" id="vendorPhone"
                                                   placeholder="021-88008800" required="">
                                            <div class="invalid-feedback">وارد کردن شماره تماس فروشگاه ضروری می باشد</div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="vendorEmail">ایمیل فروشگاه</label>
                                            <input dir="ltr" type="text" class="form-control" name="email" id="vendorEmail"
                                                   placeholder="info@bayand.ir" required="">
                                            <div class="invalid-feedback">وارد کردن ایمیل فروشگاه ضروری می باشد</div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="vendorWebsite">وبسایت فروشگاه</label>
                                            <input dir="ltr" type="text" class="form-control" name="website" id="vendorWebsite"
                                                   placeholder="bayand.ir" required="">
                                            <div class="invalid-feedback">وارد کردن وبسایت فروشگاه ضروری می باشد</div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="vendorCommission">میزان کمیسیون وام بالون(%)</label>
                                            <input dir="ltr" type="number" step="0.01" min="0" max="100" class="form-control" name="commission" id="vendorCommission"
                                                   placeholder="مثلاً 2 یا 2.5">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="vendorReagent">نام معرف (اختیاری)</label>
                                            <input type="text" class="form-control" name="reagent" id="vendorReagent"
                                                   placeholder="نام معرف را وارد کنید">
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label class="form-label" for="vendorAddress">آدرس فروشگاه</label>
                                            <input type="text" class="form-control" name="address" id="vendorAddress"
                                                   placeholder="تهران - خیابان ...." required="">
                                            <div class="invalid-feedback">وارد کردن آدرس فروشگاه ضروری می باشد</div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="vendorLogo">بنر فروشگاه (اختیاری)</label>
                                            <div class="input-group">
                                                <input type="file" id="vendorLogo" name="banner"
                                                       placeholder="فایل تصویر بنر فروشگاه" class="form-control"
                                                       aria-label="file example">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="vendorLogo">لوگو فروشگاه (اختیاری)</label>
                                            <div class="input-group">
                                                <input type="file" id="vendorLogo" name="logo"
                                                       placeholder="فایل تصویر لوگو فروشگاه" class="form-control"
                                                       aria-label="file example">
                                            </div>
                                        </div>

                                      

                                    </div>
                                    <div class="row legal" style="display: none;">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="agentName">نام و نام خانوادگی نماینده فروشگاه</label>
                                            <input type="text" class="form-control" name="agentName" id="agentName"
                                                   placeholder="رضا رضایی" >
                                            <div class="invalid-feedback">وارد کردن نام و نام خانوادگی نماینده فروشگاه ضروری می باشد</div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="agentPhone">شماره تماس نماینده فروشگاه</label>
                                            <input dir="ltr" type="text" class="form-control" name="agentPhone" id="agentPhone"
                                                   placeholder="0912-1234567" >
                                            <div class="invalid-feedback">وارد کردن شماره تماس نماینده فروشگاه ضروری می باشد</div>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="agentDegree">سمت نماینده فروشگاه</label>
                                            <input type="text" class="form-control" name="agentDegree" id="agentDegree"
                                                   placeholder="مدیر فروش" >
                                            <div class="invalid-feedback">وارد کردن سمت نماینده فروشگاه ضروری می باشد</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <label class="form-label" for="vendorDescription">توضیحات فروشگاه</label>
                                            <textarea class="form-control" name="description" id="vendorDescription"
                                                      placeholder="معرفی مختصر فروشگاه" required=""></textarea>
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
                <div class="modal fade add_loan" id="editVendor" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title h4" id="myLargeModalLabel">ویرایش فروشگاه</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                            </div>
                            <form enctype="multipart/form-data" action="{{ route('vendors.editVendor') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" id="editVendorId">
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="vendorName">نام فروشگاه</label>
                                            <input type="text" class="form-control" name="name" id="editVendorName"
                                                   placeholder="فروشگاه بایند" required="">
                                            <div class="invalid-feedback">وارد کردن نام فروشگاه ضروری می باشد</div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="vendorType">نوع فروشگاه</label>
                                            <select id="editVendorType" name="type" class="form-select">
                                                <option value="online" selected="selected">آنلاین</option>
                                                <option value="offline">حضوری</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="category">دسته بندی فروشگاه</label>
                                            <select id="editCategory" name="category" class="form-select">
                                                @foreach($categories as $cat)
                                                    <option value="{{$cat->id}}">{{$cat->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <div><label class="form-label">نوع شخصیت فروشگاه</label>
                                                <div class="row mb-2">
                                                    <div class="col-lg-6">
                                                        <div class="border card p-3" style="margin-bottom: 0;">
                                                            <div class="form-check">
                                                                <input type="radio" name="editShopCharacter"
                                                                       value="real"
                                                                       checked
                                                                       class="form-check-input input-primary"
                                                                       id="editRealCheckbox"> <label
                                                                    class="form-check-label d-block"
                                                                    for="editRealCheckbox"><span><span
                                                                            class=" mb-2"><strong
                                                                                class="float-end"></strong>حقیقی</span> | <span
                                                                            class="f-12 text-muted">بدون نیاز به معرفی نماینده قانونی</span></span></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="border card p-3" style="margin-bottom: 0;">
                                                            <div class="form-check"><input type="radio" name="editShopCharacter"
                                                                                           value="legal"
                                                                                           class="form-check-input input-primary"
                                                                                           id="editLegalCheckbox"> <label
                                                                    class="form-check-label d-block"
                                                                    for="editLegalCheckbox"><span><span
                                                                            class=" mb-2">حقوقی</span> | <span
                                                                            class="f-12 text-muted">نیازمند معرفی نماینده قانونی</span></span></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row real">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="vendorPhone">شماره تماس فروشگاه</label>
                                            <input dir="ltr" type="text" class="form-control" name="phone" id="editVendorPhone"
                                                   placeholder="021-88008800" required="">
                                            <div class="invalid-feedback">وارد کردن شماره تماس فروشگاه ضروری می باشد</div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="vendorEmail">ایمیل فروشگاه</label>
                                            <input dir="ltr" type="text" class="form-control" name="email" id="editVendorEmail"
                                                   placeholder="info@bayand.ir" required="">
                                            <div class="invalid-feedback">وارد کردن ایمیل فروشگاه ضروری می باشد</div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="vendorWebsite">وبسایت فروشگاه</label>
                                            <input dir="ltr" type="text" class="form-control" name="website" id="editVendorWebsite"
                                                   placeholder="bayand.ir" required="">
                                            <div class="invalid-feedback">وارد کردن وبسایت فروشگاه ضروری می باشد</div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="editVendorCommission">میزان کمیسیون (%)</label>
                                            <input dir="ltr" type="number" step="0.01" min="0" max="100" class="form-control" name="commission" id="editVendorCommission"
                                                   placeholder="مثلاً 2 یا 2.5">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="editVendorReagent">نام معرف (اختیاری)</label>
                                            <input type="text" class="form-control" name="reagent" id="editVendorReagent"
                                                   placeholder="نام معرف را وارد کنید">
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label class="form-label" for="vendorAddress">آدرس فروشگاه</label>
                                            <input type="text" class="form-control" name="address" id="editVendorAddress"
                                                   placeholder="تهران - خیابان ...." required="">
                                            <div class="invalid-feedback">وارد کردن آدرس فروشگاه ضروری می باشد</div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="vendorLogo">بنر فروشگاه (اختیاری)</label>
                                            <div class="input-group">
                                                <input type="file" id="editVendorBanner" name="banner"
                                                       placeholder="فایل تصویر بنر فروشگاه" class="form-control"
                                                       aria-label="file example">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="vendorLogo">لوگو فروشگاه (اختیاری)</label>
                                            <div class="input-group">
                                                <input type="file" id="editVendorLogo" name="logo"
                                                       placeholder="فایل تصویر لوگو فروشگاه" class="form-control"
                                                       aria-label="file example">
                                            </div>
                                        </div>

                                        

                                    </div>
                                    <div class="row editLegal" id="editLegal" style="display: none;">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="agentName">نام و نام خانوادگی نماینده فروشگاه</label>
                                            <input type="text" class="form-control" name="agentName" id="editAgentName"
                                                   placeholder="رضا رضایی" >
                                            <div class="invalid-feedback">وارد کردن نام و نام خانوادگی نماینده فروشگاه ضروری می باشد</div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="agentPhone">شماره تماس نماینده فروشگاه</label>
                                            <input dir="ltr" type="text" class="form-control" name="agentPhone" id="editAgentPhone"
                                                   placeholder="0912-1234567" >
                                            <div class="invalid-feedback">وارد کردن شماره تماس نماینده فروشگاه ضروری می باشد</div>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label" for="agentDegree">سمت نماینده فروشگاه</label>
                                            <input type="text" class="form-control" name="agentDegree" id="editAgentDegree"
                                                   placeholder="مدیر فروش" >
                                            <div class="invalid-feedback">وارد کردن سمت نماینده فروشگاه ضروری می باشد</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <label class="form-label" for="vendorDescription">توضیحات فروشگاه</label>
                                            <textarea class="form-control" name="description" id="editVendorDescription"
                                                      placeholder="معرفی مختصر فروشگاه" required=""></textarea>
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


            </div>
        </div>
    </div>

@endsection
@section('content')
    <div class="row"><!-- [ sample-page ] start -->
        <div class="col-sm-12">
            <div class="ecom-wrapper">
                <div class="offcanvas-xxl offcanvas-start ecom-offcanvas" tabindex="-1" id="offcanvas_mail_filter">
                    <div class="offcanvas-body p-0 sticky-xxl-top">
                        <div id="ecom-filter" class="show collapse collapse-horizontal">
                            <div class="ecom-filter">
                                <div class="card">
                                    <div class="card-header d-flex align-items-center justify-content-between"><h5>
                                            فیلتر</h5><a href="#" class="avtar avtar-s btn-link-danger btn-pc-default"
                                                         data-bs-dismiss="offcanvas"
                                                         data-bs-target="#offcanvas_mail_filter"><i
                                                    class="ti ti-x f-20"></i></a>
                                    </div>
                                    <div class="scroll-block" style="height: 100%;">
                                        <div class="card-body">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item px-0 py-2"><a
                                                            class="btn border-0 px-0 text-start w-100"
                                                            data-bs-toggle="collapse" href="#filtercollapse1">
                                                        <div class="float-end"><i class="ti ti-chevron-down"></i></div>
                                                        نوع فروشگاه</a>
                                                    <div class="collapse show" id="filtercollapse1">
                                                        <div class="py-3">
                                                            <div class="form-check my-2"><input
                                                                        class="form-check-input" type="checkbox"
                                                                        id="typeFilter1" checked value="all"> <label
                                                                        class="form-check-label"
                                                                        for="typeFilter1">همه</label>
                                                            </div>
                                                            <div class="form-check my-2"><input
                                                                        class="form-check-input" type="checkbox"
                                                                        id="typeFilter2" value="offline"> <label
                                                                        class="form-check-label"
                                                                        for="typeFilter2">حضوری</label>
                                                            </div>
                                                            <div class="form-check my-2"><input
                                                                        class="form-check-input" type="checkbox"
                                                                        id="typeFilter3" value="online"> <label
                                                                        class="form-check-label" for="typeFilter3">آنلاین</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="list-group-item px-0 py-2"><a
                                                            class="btn border-0 px-0 text-start w-100"
                                                            data-bs-toggle="collapse" href="#filtercollapse2">
                                                        <div class="float-end"><i class="ti ti-chevron-down"></i></div>
                                                        دسته بندی ها</a>
                                                    <div class="collapse show" id="filtercollapse2">
                                                        <div class="py-3">
                                                            <div class="form-check my-2"><input
                                                                        class="form-check-input" type="radio"
                                                                        name="categoryFilter"
                                                                        id="categoryFilterAll" checked value="all">
                                                                <label
                                                                        class="form-check-label"
                                                                        for="categoryFilterAll">همه</label>
                                                            </div>
                                                            @foreach($categories as $cat)
                                                                <div class="form-check my-2">
                                                                    <input class="form-check-input"
                                                                           type="radio"
                                                                           name="categoryFilter"
                                                                           id="categoryFilter{{$cat->id}}"
                                                                           value="{{$cat->name}}">
                                                                    <label class="form-check-label"
                                                                           for="categoryFilter{{$cat->id}}">{{$cat->name}}</label>
                                                                </div>
                                                            @endforeach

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
                <div class="ecom-content" style="width: 100%;">
                    <div class="card">
                        <div class="card-body p-3">
                            <div class="d-sm-flex align-items-center">

                                <ul class="list-inline me-auto my-1">

                                    <li class="list-inline-item align-bottom">
                                        <a href="#"
                                           class="d-inline-flex d-xxl-none btn btn-link-secondary align-items-center"
                                           data-bs-toggle="offcanvas" data-bs-target="#offcanvas_mail_filter">
                                            <i class="ti ti-filter f-16"></i>
                                            فیلتر

                                        </a>

                                        <a href="#"
                                           class="d-none d-xxl-inline-flex btn btn-link-secondary align-items-center"
                                           data-bs-toggle="collapse" data-bs-target="#ecom-filter"><i
                                                    class="ti ti-filter f-16"></i> فیلتر</a>

                                    </li>
                                </ul>
                                <ul class="list-inline ms-auto my-1">
                                    <li class="list-inline-item">
                                        <div class="form-search"><i class="ti ti-search"></i>
                                            <input type="search"
                                                   id="vendorsSearch"
                                                   class="form-control"
                                                   placeholder="جستجو فروشگاه">
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @foreach($vendors as $vendor)
                            <div class="col-sm-6 col-xl-4 vendor-card" data-status="{{ $vendor->type }}">
                                <div class="card product-card">
                                    <div class="card-img-top" style="width: 100%; max-height: 300px;">
                                        <a href="#">
                                            @if($vendor->banner)
                                                <img style="width: 100%;" src="{{$vendor->banner}}" alt="image" class="img-prod img-fluid">
                                            @else
                                                <img style="width: 100%;" src="{{asset('assets/images/application/shopIcon.png')}}"
                                                     alt="image" class="img-prod img-fluid">
                                            @endif
                                        </a>
                                        <div class="card-body position-absolute end-0 top-0 p-10">
                                            @if($vendor->type === 'offline')
                                                <span class="badge bg-light-danger">حضوری</span>
                                            @else
                                                <span class="badge bg-light-primary">آنلاین</span>
                                            @endif
                                        </div>
                                        <div class="btn-prod-cart card-body position-absolute end-0 bottom-0">
                                            <a href='/vendors/loans/{{$vendor->id}}'>
                                            <div class="btn btn-warning" data-bs-toggle="tooltip"
                                                 data-bs-placement="top" title="تخصیص وام">
                                                <svg class="pc-icon">
                                                    <use xlink:href="#custom-setting-outline"></use>
                                                </svg>
                                            </div>
                                            </a>
                                        </div>
                                        <div class="btn-prod-cart card-body position-absolute bottom-0" style="left: 50px;">
                                            <a href='#'>
                                                <div class="btn btn-info edit-vendor-btn"  data-bs-toggle="modal"
                                                     data-bs-target="#editVendor" data-vendor-id="{{$vendor->id}}">
                                                    <svg class="pc-icon">
                                                        <use xlink:href="#custom-refresh-2"></use>
                                                    </svg>
                                                </div>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="card-body"><p class="prod-content mb-0 text-muted vendorCat">{{$vendor->category->name}}</p>
                                        <div class="d-flex align-items-center justify-content-between mt-2">
                                            <a href='/vendors/details/{{$vendor->id}}'><h4 class="mb-0 text-truncate vendorName"><b>{{$vendor->name}}</b></h4></a>
                                            @if($vendor->status === 1)
                                                <div class="prod-color"><span class="bg-success"
                                                                              data-bs-toggle="tooltip"
                                                                              data-bs-placement="top"
                                                                              title="وضعیت: فعال"></span></div>
                                            @else
                                                <div class="prod-color"><span class="bg-danger" data-bs-toggle="tooltip"
                                                                              data-bs-placement="top"
                                                                              title="وضعیت: غیرفعال"></span></div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div id="no-results" style="display: none; text-align: center; margin-top: 20px;">
                            <p>موردی یافت نشد.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- [ sample-page ] end --></div>
@endsection

@section('customJS')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('vendorsSearch');
            const vendorCards = document.querySelectorAll('.vendor-card');

            searchInput.addEventListener('keyup', function () {
                const query = searchInput.value.toLowerCase();
                let found = false;

                vendorCards.forEach(card => {
                    const vendorName = card.querySelector('.vendorName').textContent.toLowerCase();
                    const vendorCat = card.querySelector('.vendorCat').textContent.toLowerCase();
                    if (vendorName.includes(query) || vendorCat.includes(query)) {
                        card.style.display = '';
                        found = true;
                    } else {
                        card.style.display = 'none';
                    }
                });

                if (!found) {
                    // اگر هیچ فروشگاهی پیدا نشد، می‌توانید یک پیام خطا نمایش دهید
                    document.getElementById('no-results').style.display = '';
                } else {
                    document.getElementById('no-results').style.display = 'none';
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeFilter1 = document.getElementById('typeFilter1');
            const typeFilter2 = document.getElementById('typeFilter2');
            const typeFilter3 = document.getElementById('typeFilter3');
            const vendorCards = document.querySelectorAll('.vendor-card');

            function filterVendors() {
                const showAll = typeFilter1.checked;
                const showOffline = typeFilter2.checked;
                const showOnline = typeFilter3.checked;

                vendorCards.forEach(card => {
                    const status = card.getAttribute('data-status');
                    if (showAll || (showOffline && status === 'offline') || (showOnline && status === 'online')) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }

            typeFilter1.addEventListener('change', function () {
                if (this.checked) {
                    typeFilter2.checked = false;
                    typeFilter3.checked = false;
                }
                filterVendors();
            });

            typeFilter2.addEventListener('change', function () {
                if (this.checked) {
                    typeFilter1.checked = false;
                }
                filterVendors();
            });

            typeFilter3.addEventListener('change', function () {
                if (this.checked) {
                    typeFilter1.checked = false;
                }
                filterVendors();
            });

            filterVendors(); // اجرای اولیه فیلتر برای حالت اولیه
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const categoryFilters = document.querySelectorAll('input[name="categoryFilter"]');
            const vendorCards = document.querySelectorAll('.vendor-card');
            const noResultsMessage = document.getElementById('no-results');

            function filterVendorsByCategory() {
                let selectedCategory = null;
                let found = false;
                categoryFilters.forEach(filter => {
                    if (filter.checked) {
                        selectedCategory = filter.value;
                    }
                });

                vendorCards.forEach(card => {
                    const vendorCategory = card.querySelector('.vendorCat').textContent;
                    if (selectedCategory === 'all' || vendorCategory === selectedCategory) {
                        card.style.display = '';
                        found = true;
                    } else {
                        card.style.display = 'none';
                    }
                });
                if (!found) {
                    noResultsMessage.style.display = '';
                } else {
                    noResultsMessage.style.display = 'none';
                }
            }

            categoryFilters.forEach(filter => {
                filter.addEventListener('change', filterVendorsByCategory);
            });

            filterVendorsByCategory(); // اجرای اولیه فیلتر برای حالت اولیه
        });

    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var legalCheckbox = document.getElementById('legalCheckbox');
            var realCheckbox = document.getElementById('realCheckbox');
            var legalDiv = document.querySelector('.legal');

            legalCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    legalDiv.style.display = 'flex';
                }
            });

            realCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    legalDiv.style.display = 'none';
                }
            });


            document.querySelectorAll('.edit-vendor-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const vendorId = this.getAttribute('data-vendor-id');
                    fetch(`/vendors/get/${vendorId}`)
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('editVendorId').value = data.id;
                            document.getElementById('editVendorName').value = data.name;
                            document.getElementById('editVendorType').value = data.type;
                            document.getElementById('editCategory').value = data.category_id;
                            document.getElementById('editVendorPhone').value = data.phone;
                            document.getElementById('editVendorEmail').value = data.email;
                            document.getElementById('editVendorWebsite').value = data.website;
                            document.getElementById('editVendorCommission').value = data.commission ?? '';
                            document.getElementById('editVendorReagent').value = data.reagent ?? '';
                            document.getElementById('editVendorAddress').value = data.address;
                            document.getElementById('editVendorDescription').value = data.information;
                            if(data.representative_name){
                                // Checked editLegalCheckbox
                                document.getElementById('editLegalCheckbox').checked = true;
                                document.getElementById('editLegal').style.display = 'flex';
                                document.getElementById('editAgentName').value = data.representative_name;
                                document.getElementById('editAgentPhone').value = data.representative_phone;
                                document.getElementById('editAgentDegree').value = data.representative_degree;
                            }

                        })
                        .catch();
                });
            });

            var editLegalCheckbox = document.getElementById('editLegalCheckbox');
            var editRealCheckbox = document.getElementById('editRealCheckbox');
            var editLegalDiv = document.querySelector('.editLegal');

            editLegalCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    editLegalDiv.style.display = 'flex';
                }
            });

            editRealCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    editLegalDiv.style.display = 'none';
                    document.getElementById('editAgentName').value = null;
                    document.getElementById('editAgentPhone').value = null;
                    document.getElementById('editAgentDegree').value = null;
                }
            });

        });
    </script>
@endsection
