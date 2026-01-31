@extends('dashboard::layouts.master')
@section('title' , 'مجدودیت دسترسی')
@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">خانه</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">حسابداری</a></li>
                        <li class="breadcrumb-item" aria-current="page">محدودیت دسترسی</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title"><h2 class="mb-0">ورود به بخش مالی</h2></div>

                </div>

            </div>
        </div>
    </div>

@endsection
@section('content')
    <div class="auth-main">
        <div class="auth-wrapper v2" style="min-height: auto;">
            <div class="auth-form">
                <div class="card my-5">
                    <div class="card-body">

                        <form action="{{route('finance.access.submit')}}" method="POST">
                            @csrf
                            <h6 class="text-center mb-3">جهت دسترسی به این بخش رمز عبور مخصوص را وارد کنید</h6>
                            @if ($errors->any())
                                <div dir="rtl" class="alert alert-danger">
                                    @if ($errors->has('deactive'))
                                        <span class="text-danger">{{ $errors->first('deactive') }}</span>
                                    @else
                                        <span class="text-danger"> رمز عبور وارد شده صحیح نمی باشد</span>
                                    @endif
                                </div>
                            @endif

                            <div class="mb-3" dir="rtl" ><input type="password" class="form-control" id="floatingInput1" name="financePassword"
                                                                placeholder="رمز عبور"></div>
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary">ورود</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- [ Main Content ] end --><!-- Required Js -->

@endsection