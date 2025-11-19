@extends('dashboard::layouts.master')
@section('title' , 'جزئیات کاربر')


@section('content')

    <div class="col-sm-12">
        <div class="card">
            <div class="card-body py-0">
                <ul class="nav nav-tabs profile-tabs" id="myTab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" id="profile-tab-1" data-bs-toggle="tab"
                                            href="#profile-1" role="tab" aria-selected="true"><i
                                class="ti ti-user me-2"></i>اطلاعات کاربری</a></li>
                    <li class="nav-item"><a class="nav-link" id="profile-tab-2" data-bs-toggle="tab"
                                            href="#profile-2" role="tab" aria-selected="true"><i
                                class="ti ti-coin me-2"></i>تراکنش های ریالی</a></li>
                    <li class="nav-item"><a class="nav-link" id="profile-tab-3" data-bs-toggle="tab"
                                            href="#profile-3" role="tab" aria-selected="true"><i
                                class="ti ti-credit-card me-2"></i>تراکنش های اعتباری</a></li>
                    <li class="nav-item"><a class="nav-link" id="profile-tab-4" data-bs-toggle="tab"
                                            href="#profile-4" role="tab" aria-selected="true"><i
                                class="ti ti-id me-2"></i>وام ها</a></li>
                    <li class="nav-item"><a class="nav-link" id="profile-tab-6" data-bs-toggle="tab"
                                            href="#profile-6" role="tab" aria-selected="true"><i
                                class="ti ti-list me-2"></i>اقساط</a></li>
                    <li class="nav-item"><a class="nav-link" id="profile-tab-7" data-bs-toggle="tab"
                                            href="#profile-7" role="tab" aria-selected="true"><i
                                class="ti ti-key me-2"></i>کدهای یکبار مصرف</a></li>
                </ul>
            </div>
        </div>
        <div class="tab-content">
            <div class="tab-pane show active" id="profile-1" role="tabpanel" aria-labelledby="profile-tab-1">
                <div class="row">
                    <div class="col-lg-4 col-xxl-3">
                        <div class="card">
                            <div class="card-body position-relative pb-1">
                                <div class="position-absolute end-0 top-0 p-3"><span class="badge {{ $user->auth_level == 1 ? 'bg-light-warning' : ($user->auth_level == 2 ? 'bg-light-success' : ($user->auth_level == 0 ? 'bg-light-danger' : '')) }}">
                                     سطح احراز هویت:   {{$user->auth_level}}
                                </span>
                                </div>
                                <div class="text-center mt-3">
                                    <div class="chat-avtar d-inline-flex mx-auto"><img
                                            class="rounded-circle img-fluid wid-70"
                                            src="{{asset('assets/images/user/avatar-2-1.jpg')}}" alt="User image"></div>
                                    <h5 class="mb-0">{{$user->fname}} {{$user->lname}}</h5>
                                    <p class="text-muted text-sm">{{$user->roles->first()->name === 'admin' ? "ادمین" : "کاربر"}}</p>
                                    <hr class="my-3 border border-secondary-subtle">
                                    <div class="row g-3">
                                        <div class="col-4"><h5 class="mb-0">گواهی ثنا</h5><small class="mt-2 badge  {{$user->sanaDoc ? "bg-light-success" : "bg-light-danger"}}">{{$user->sanaDoc    ? "دارد" : "ندارد"}}</small>
                                        </div>
                                        <div class="col-4 border border-top-0 border-bottom-0"><h5 class="mb-0">
                                                کارت ملی</h5><small class="mt-2 badge  {{$user->nationalDoc1 ? "bg-light-success" : "bg-light-danger"}}">{{$user->nationalDoc1 ? "دارد" : "ندارد"}}</small></div>
                                        <div class="col-4"><h5 class="mb-0">API</h5><small class="mt-2 badge  {{$user->api_sync === 1 ? "bg-light-success" : "bg-light-danger"}}">{{$user->api_sync === 1 ? "گرفته شده" : "گرفته نشده"}}</small>
                                        </div>
                                    </div>
                                    <hr class="my-3 border border-secondary-subtle">
                                    <div class="d-inline-flex align-items-center justify-content-end w-100 mb-3">
                                        <i class="ti ti-phone me-2" style="margin-top: -6px; font-size: 20px;"></i>
                                        <p class="mb-0" dir="ltr">{{ preg_replace('/(\d{4})/', '$1 ', $user->phone)}}
                                        </p></div>
                                    <div class="d-inline-flex align-items-center justify-content-end w-100 mb-3">
                                        <i class="ph-duotone ph-user-focus me-2" style="margin-top: -6px; font-size: 20px;"></i>
                                        <p class="mb-0" dir="ltr">{{ $user->national_id }}
                                        </p></div>
                                    <div class="d-inline-flex align-items-center justify-content-end w-100 mb-3">
                                        <i class="ph-duotone ph-cake me-2"  style="margin-top: -6px; font-size: 20px;"></i>
                                        <p class="mb-0">{{$user->brith_date}}</p></div>
                                    <div class="row">
                                        <div class="col-6 p-0">
                                            <form action="/users/loginAsUser" method="POST">
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                                <button style="padding: 7px;" type="submit" class="btn btn-outline-primary">ورود به عنوان کاربر</button>
                                            </form>
                                        </div>
                                        <div class="col-6 p-0">
                                            <button style="padding: 7px;" @disabled($user->api_sync == 1) type="button" class="btn btn-outline-success">همگام سازی API</button>
                                        </div>
                                    </div>
                                    <hr class="my-3 border border-secondary-subtle">
                                    <div style="text-align: right;" class="row align-items-center mb-3">
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted">تاریخ ثبت نام</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1 text-end">{{$user->register_date}}</p>
                                        </div>
                                    </div>
                                    <div style="text-align: right;" class="row align-items-center mb-3">
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted">آخرین ورود</p>
                                        </div>
                                        <div class="col-md-6">
                                            @if($user->lastLoginDate)
                                                <p class="mb-1 text-end">{{$user->lastLoginDate}}</p>
                                            @else
                                                <p class="mb-1 text-end">--</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div style="text-align: right;" class="row align-items-center mb-3">
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted">آخرین کد otp</p>
                                        </div>
                                        <div class="col-md-6">

                                            @if($user->lastOtp !== null)
                                            <p class="mb-1 text-end">{{$user->lastOtp->last_otp}}</p>
                                            @else
                                                <p class="mb-1 text-end">--</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div style="text-align: right;" class="row align-items-center mb-3">
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted">وضعیت</p>
                                        </div>
                                        <div class="col-md-6 text-end">
                                            @if($user->UserValidation !== null)
                                            @if($user->UserValidation->confirm === 1)
                                            <span class="badge bg-light-success">تایید شده</span>
                                                @elseif($user->UserValidation->confirm === 2)
                                                <span class="badge bg-light-danger">تایید نشده</span>
                                            @else
                                                <span class="badge bg-light-warning">بررسی نشده</span>
                                            @endif
                                            @else
                                                <span class="badge bg-light-danger">اعتبار سنجی نشده</span>
                                            @endif
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-8 col-xxl-9">

                        <div class="row">

                            <div class="col-lg-9 col-sm-12">
                                <div class="card">
                                    <div class="card-header"><h5>اطلاعات هویتی</h5></div>
                                    <div class="card-body">
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item px-0 pt-0">
                                                <div class="row">
                                                    <div class="col-md-3"><p class="mb-1 text-muted">نام و نام خانوادگی</p>
                                                        <p class="mb-0">{{$user->fname}} {{$user->lname}}</p></div>
                                                    <div class="col-md-3"><p class="mb-1 text-muted">نام پدر</p>
                                                        <p class="mb-0">{{ $user->dad_name }}</p></div>
                                                    <div class="col-md-3"><p class="mb-1 text-muted">استان</p>
                                                        <p class="mb-0">
                                                            @if($user->UserAddress)
                                                                {{$user->UserAddress->province}}
                                                            @else
                                                                --
                                                            @endif
                                                        </p></div>
                                                    <div class="col-md-3"><p class="mb-1 text-muted">شهر</p>
                                                        <p class="mb-0">
                                                            @if($user->UserAddress)
                                                                {{$user->UserAddress->city}}
                                                            @else
                                                                --
                                                            @endif
                                                        </p></div>
                                                </div>
                                            </li>

                                            <li class="list-group-item px-0">
                                                <div class="row">
                                                    <div class="col-md-3"><p class="mb-1 text-muted">کد پستی</p>
                                                        <p class="mb-0">
                                                            @if($user->UserAddress)
                                                                {{$user->UserAddress->postal_code}}
                                                            @else
                                                                --
                                                            @endif</p></div>
                                                    <div class="col-md-3"><p class="mb-1 text-muted">پلاک | واحد</p>
                                                        <p class="mb-0">
                                                            @if($user->UserAddress)
                                                                پلاک  {{$user->UserAddress->No}} واحد {{$user->UserAddress->unit}}
                                                            @else
                                                                --
                                                            @endif
                                                        </p></div>
                                                    <div class="col-md-6"><p class="mb-1 text-muted">آدرس</p>
                                                        <p class="mb-0">
                                                            @if($user->UserAddress)
                                                                {{$user->UserAddress->street}}
                                                            @else
                                                                --
                                                            @endif
                                                        </p></div>

                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="col-lg-7 col-sm-12">
                                        <div class="card">
                                            <div class="card-header"><h5>تایید اطلاعات اعتبار سنجی</h5>
                                                <p>در صورت وارد شدن اطلاعات توسط کاربر فیلد های زیر فعال می شود</p></div>
                                            <div class="card-body">
                                                <div class="col-12">
                                                    <ul class="list-group list-group-flush">
                                                        <li class="list-group-item px-0 pt-2 pb-0">
                                                            <div class="form-check form-switch custom-switch-v1 mb-2">
                                                                <input type="checkbox" disabled @checked($user->api_sync === 1) class="form-check-input input-light-success"  id="APIGet">
                                                                <label class="form-check-label" style="margin-right: 10px;" for="APIGet">اطلاعات از api گرفته شده است</label>
                                                            </div>
                                                        </li>
                                                        <li class="list-group-item px-0 pt-2 pb-0">
                                                            <div class="form-check form-switch custom-switch-v1 mb-2">
                                                                <input type="checkbox" @disabled(!$user->nationalDoc1) @disabled($user->auth_level >= 1) @checked($user->auth_level >= 1) class="form-check-input input-light-success"  id="trueIdCard">
                                                                <label class="form-check-label" style="margin-right: 10px;" for="trueIdCard-1">تصویر کارت ملی صحیح می باشد</label>
                                                            </div>
                                                        </li>
                                                        <li class="list-group-item px-0 pt-2 pb-0">
                                                            <div class="form-check form-switch custom-switch-v1 mb-2">
                                                                <input type="checkbox" @disabled(!$user->nationalDoc1) @disabled($user->auth_level >= 1) @checked($user->auth_level >= 1) class="form-check-input input-light-success"  id="trueIdNo">
                                                                <label class="form-check-label" style="margin-right: 10px;" for="trueIdNo">کد ملی کاربر با عکس کارت ملی هم خوانی دارد</label>
                                                            </div>
                                                        </li>
                                                        <li class="list-group-item px-0 pt-2 pb-0">
                                                            <div class="form-check form-switch custom-switch-v1 mb-2">
                                                                <input type="checkbox" @disabled(!$user->UserAddress)  @disabled($user->auth_level >= 1) @checked($user->auth_level >= 1) class="form-check-input input-light-success"  id="trueAddress">
                                                                <label class="form-check-label" style="margin-right: 10px;" for="trueAddress">آدرس محل سکونت به طور صحیح وارد شده است</label>
                                                            </div>
                                                        </li>
                                                        <li class="list-group-item px-0 pt-2 pb-0">
                                                            <div class="form-check form-switch custom-switch-v1 mb-2">
                                                                <input type="checkbox" @disabled(!$user->sanaDoc) @disabled($user->auth_level === 2) @checked($user->auth_level === 2) class="form-check-input input-light-success"  id="SanaUploaded">
                                                                <label class="form-check-label" style="margin-right: 10px;" for="SanaUploaded">تصویر گواهی ثنا واضح می باشد</label>
                                                            </div>
                                                        </li>

                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @if($user->auth_level === 0 && $user->address && $user->nationalDoc1 && $user->nationalDoc2)
                                        <div class="col-lg-5 col-sm-12">
                                            <div class="card">
                                                <div class="card-header"><h5>رد درخواست احراز هویت</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">دلیل رد درخواست</label>
                                                        <input type="text" class="form-control" placeholder="دلیل را وارد نمایید"
                                                               value="">
                                                    </div>
                                                    <div class="mb-3 d-flex justify-content-center">
                                                        <button style="padding: 7px;" type="button" id="rejectLevel1" data-level="3" class="btn btn-outline-danger reject-btn">رد درخواست سطح 1</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($user->auth_level === 1 && $user->sanaDoc)
                                        <div class="col-lg-5 col-sm-12">
                                            <div class="card">
                                                <div class="card-header"><h5>رد درخواست احراز هویت</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">دلیل رد درخواست</label>
                                                        <input type="text" class="form-control" placeholder="دلیل را وارد نمایید"
                                                               value="">
                                                    </div>
                                                    <div class="mb-3 d-flex justify-content-center">
                                                        <button style="padding: 7px;" type="button" id="rejectLevel1" data-level="4" class="btn btn-outline-danger reject-btn">رد درخواست سطح 2</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($user->auth_level === 2)
                                        <div class="col-lg-5 col-sm-12">
                                            <div class="card">
                                                <div class="card-header"><h5>رد درخواست احراز هویت</h5>
                                                </div>
                                                <div class="card-body">
                                                    <p class="text-center">
                                                        <i class="ti ti-circle-check text-success f-40"></i>
                                                    </p>

                                                   <p class="text-success text-center">کاربر احراز هویت سطح 2 شده است.<br> امکان رد درخواست وجود ندارد</p>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($user->auth_level === 3)
                                        <div class="col-lg-5 col-sm-12">
                                            <div class="card">
                                                <div class="card-header"><h5>رد درخواست احراز هویت</h5>
                                                </div>
                                                <div class="card-body">
                                                    <p class="text-center">
                                                        <i class="ti ti-hand-stop text-danger f-40"></i>
                                                    </p>

                                                    <p class="text-success text-center text-danger">درخواست احراز هویت سطح 1 کاربر رد شده است</p>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($user->auth_level === 4)
                                        <div class="col-lg-5 col-sm-12">
                                            <div class="card">
                                                <div class="card-header"><h5>رد درخواست احراز هویت</h5>
                                                </div>
                                                <div class="card-body">
                                                    <p class="text-center">
                                                        <i class="ti ti-hand-stop text-danger f-40"></i>
                                                    </p>

                                                    <p class="text-success text-center text-danger">درخواست احراز هویت سطح 2 کاربر رد شده است</p>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="col-lg-5 col-sm-12">
                                            <div class="card">
                                                <div class="card-header"><h5>رد درخواست احراز هویت</h5>
                                                </div>
                                                <div class="card-body">
                                                    <p class="text-center">
                                                        <i class="ti ti-hand-stop text-danger f-40"></i>
                                                    </p>

                                                    <p class="text-success text-center text-danger">تا زمانی که کاربر اطلاعات کاربری را تکمیل نکند امکان رد درخواست نیست</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                            </div>
                            <div class="col-lg-3 col-sm-12">
                                <div class="card">
                                    <div class="card-header"><h5>تصویر مدارک</h5></div>
                                    <div class="card-body pt-3">
                                        <div class="row justify-content-center">
                                            <div class="col-md-12">
                                                <p class="mb-0 text-center">روی کارت ملی</p>
                                                @if($user->nationalDoc1)
                                                <a class="img-post card" style="width: 70%; margin:auto;"
                                                                     data-lightbox="https://api.bayand.ir/{{$user->nationalDoc1->path}}"><img
                                                        src="https://api.bayand.ir/{{$user->nationalDoc1->path}}" alt="img"
                                                        class="card-img">
                                                    <div class="card-img-overlay"><i class="ti ti-search"></i></div>
                                                </a>
                                                @else
                                                    <a class="card" style="width: 70%; margin:auto;">
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M10.5 15L13.5 12M13.5 15L10.5 12" stroke="#9f1d1d" stroke-width="1.5" stroke-linecap="round"></path> <path d="M22 11.7979C22 9.16554 22 7.84935 21.2305 6.99383C21.1598 6.91514 21.0849 6.84024 21.0062 6.76946C20.1506 6 18.8345 6 16.2021 6H15.8284C14.6747 6 14.0979 6 13.5604 5.84678C13.2651 5.7626 12.9804 5.64471 12.7121 5.49543C12.2237 5.22367 11.8158 4.81578 11 4L10.4497 3.44975C10.1763 3.17633 10.0396 3.03961 9.89594 2.92051C9.27652 2.40704 8.51665 2.09229 7.71557 2.01738C7.52976 2 7.33642 2 6.94975 2C6.06722 2 5.62595 2 5.25839 2.06935C3.64031 2.37464 2.37464 3.64031 2.06935 5.25839C2 5.62595 2 6.06722 2 6.94975M21.9913 16C21.9554 18.4796 21.7715 19.8853 20.8284 20.8284C19.6569 22 17.7712 22 14 22H10C6.22876 22 4.34315 22 3.17157 20.8284C2 19.6569 2 17.7712 2 14V11" stroke="#9f1d1d" stroke-width="1.5" stroke-linecap="round"></path> </g></svg>
                                                    </a>
                                                @endif
                                            </div>
                                            <div class="col-md-12">
                                                <p class="mb-0 text-center">پشت کارت ملی</p>
                                                @if($user->nationalDoc2)
                                                    <a class="img-post card" style="width: 70%; margin:auto;"
                                                       data-lightbox="https://api.bayand.ir/{{$user->nationalDoc2->path}}"><img
                                                            src="https://api.bayand.ir/{{$user->nationalDoc2->path}}" alt="img"
                                                            class="card-img">
                                                        <div class="card-img-overlay"><i class="ti ti-search"></i></div>
                                                    </a>
                                                @else
                                                    <a class="card" style="width: 70%; margin:auto;">
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M10.5 15L13.5 12M13.5 15L10.5 12" stroke="#9f1d1d" stroke-width="1.5" stroke-linecap="round"></path> <path d="M22 11.7979C22 9.16554 22 7.84935 21.2305 6.99383C21.1598 6.91514 21.0849 6.84024 21.0062 6.76946C20.1506 6 18.8345 6 16.2021 6H15.8284C14.6747 6 14.0979 6 13.5604 5.84678C13.2651 5.7626 12.9804 5.64471 12.7121 5.49543C12.2237 5.22367 11.8158 4.81578 11 4L10.4497 3.44975C10.1763 3.17633 10.0396 3.03961 9.89594 2.92051C9.27652 2.40704 8.51665 2.09229 7.71557 2.01738C7.52976 2 7.33642 2 6.94975 2C6.06722 2 5.62595 2 5.25839 2.06935C3.64031 2.37464 2.37464 3.64031 2.06935 5.25839C2 5.62595 2 6.06722 2 6.94975M21.9913 16C21.9554 18.4796 21.7715 19.8853 20.8284 20.8284C19.6569 22 17.7712 22 14 22H10C6.22876 22 4.34315 22 3.17157 20.8284C2 19.6569 2 17.7712 2 14V11" stroke="#9f1d1d" stroke-width="1.5" stroke-linecap="round"></path> </g></svg>
                                                    </a>
                                                @endif
                                            </div>
                                            <div class="col-md-12">
                                                <p class="mb-0 text-center"> گواهی ثنا</p>
                                                @if($user->sanaDoc)
                                                    <a class="img-post card" style="width: 70%; margin:auto;"
                                                       data-lightbox="https://api.bayand.ir/{{$user->sanaDoc->path}}"><img
                                                            src="https://api.bayand.ir/{{$user->sanaDoc->path}}" alt="img"
                                                            class="card-img">
                                                        <div class="card-img-overlay"><i class="ti ti-search"></i></div>
                                                    </a>
                                                @else
                                                    <a class="card" style="width: 70%; margin:auto;">
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M10.5 15L13.5 12M13.5 15L10.5 12" stroke="#9f1d1d" stroke-width="1.5" stroke-linecap="round"></path> <path d="M22 11.7979C22 9.16554 22 7.84935 21.2305 6.99383C21.1598 6.91514 21.0849 6.84024 21.0062 6.76946C20.1506 6 18.8345 6 16.2021 6H15.8284C14.6747 6 14.0979 6 13.5604 5.84678C13.2651 5.7626 12.9804 5.64471 12.7121 5.49543C12.2237 5.22367 11.8158 4.81578 11 4L10.4497 3.44975C10.1763 3.17633 10.0396 3.03961 9.89594 2.92051C9.27652 2.40704 8.51665 2.09229 7.71557 2.01738C7.52976 2 7.33642 2 6.94975 2C6.06722 2 5.62595 2 5.25839 2.06935C3.64031 2.37464 2.37464 3.64031 2.06935 5.25839C2 5.62595 2 6.06722 2 6.94975M21.9913 16C21.9554 18.4796 21.7715 19.8853 20.8284 20.8284C19.6569 22 17.7712 22 14 22H10C6.22876 22 4.34315 22 3.17157 20.8284C2 19.6569 2 17.7712 2 14V11" stroke="#9f1d1d" stroke-width="1.5" stroke-linecap="round"></path> </g></svg>
                                                    </a>
                                                @endif
                                            </div>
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

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="position-fixed top-0 end-0 p-3" style="z-index: 99999">
                            <div id="liveToast_level1" class="toast text-white bg-success hide" role="alert" aria-live="assertive" aria-atomic="true">
                                <div class="toast-header">
                                    <strong class="me-auto">ارتقا سطح احراز هویت</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                                </div>
                                <div class="toast-body">سطح احراز هویت کاربر به سطح 1 ارتقا یافت</div>
                            </div>

                            <div id="liveToast_level2" class="toast text-white bg-success hide" role="alert" aria-live="assertive" aria-atomic="true">
                                <div class="toast-header">
                                    <strong class="me-auto">ارتقا سطح احراز هویت</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                                </div>
                                <div class="toast-body">سطح احراز هویت کاربر به سطح 2 ارتقا یافت</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="profile-2" role="tabpanel" aria-labelledby="profile-tab-2">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="position-absolute">تراکنش های ریالی</h4>
                                <div class="table-responsive" id="rial_transaction"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="profile-3" role="tabpanel" aria-labelledby="profile-tab-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="position-absolute">تراکنش های اعتباری</h4>
                                <div class="table-responsive" id="credit_transaction"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="profile-4" role="tabpanel" aria-labelledby="profile-tab-4">
                <div class="card table-card">
                    <div class="card-header"><h5>وام ها</h5></div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="pc-dt-simple">
                                <thead>
                                <tr>
                                    <th>نام وام</th>
                                    <th>وضعیت</th>
                                    <th>تاریخ دریافت</th>
                                    <th>مقدار دریافتی</th>
                                    <th>مقدار مصرف شده</th>
                                    <th class="text-end">عملیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($user->userLoans as $loan)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                            </div>
                                            <div class="flex-grow-1"><h6 class="mb-0">{{$loan->loans->name}}</h6></div>
                                        </div>
                                    </td>
                                    <td><span class="badge {{$loan->status === 0 ? 'text-bg-success' : 'text-bg-warning'}} ">
                                            {{$loan->status === 0 ? 'اتمام یافته' : 'فعال'}}
                                        </span></td>
                                    <td>
                                        {{$loan->received_date_date}}
                                        <span class="text-muted text-sm d-block">{{$loan->received_date_time}}</span>
                                    </td>
                                    <td>{{$loan->received_amount}} ریال </td>
                                    <td>{{$loan->credit_use_amount}} ریال </td>
                                    <td class="text-end ">
                                        <a data-bs-toggle="modal" data-bs-target=".loan-modal-{{$loan->id}}" class="avtar avtar-xs btn-link-secondary"><i class="ti ti-eye f-20"></i> </a>
                                    </td>
                                </tr>
                                <div class="modal fade loan-modal-{{$loan->id}}" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header"><h5 class="modal-title h4" id="myLargeModalLabel">
                                                    {{$loan->loans->name}}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row g-4">
                                                    <div class="col-md-3 col-sm-12">
                                                        <ul class="nav flex-column nav-pills" id="v-pills-tab" role="tablist"
                                                            aria-orientation="vertical">
                                                            <li><a class="nav-link active" id="v-pills-home-tab" data-bs-toggle="pill"
                                                                   href="#v-pills-home" role="tab" aria-controls="v-pills-home"
                                                                   aria-selected="true">اطلاعات وام</a></li>

                                                        </ul>
                                                    </div>
                                                    <div class="col-md-9 col-sm-12">
                                                        <div class="tab-content" id="v-pills-tabContent">
                                                            <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                                                                 aria-labelledby="v-pills-home-tab">
                                                                <ul class="list-group list-group-flush">
                                                                    <li class="list-group-item px-0 pt-0">
                                                                        <div class="row">
                                                                            <div class="col-md-3">
                                                                                <p class="mb-1 text-muted">نام وام</p>
                                                                                <p class="mb-0">{{$loan->loans->name}}</p>
                                                                            </div>
                                                                            <div class="col-md-3">
                                                                                <p class="mb-1 text-muted">وضعیت</p>
                                                                                <span class="badge {{$loan->status === 0 ? 'text-bg-success' : 'text-bg-warning'}} ">
                                                                                                {{$loan->status === 0 ? 'اتمام یافته' : 'فعال'}}
                                                                                            </span>
                                                                            </div>
                                                                            <div class="col-md-3">
                                                                                <p class="mb-1 text-muted">مقدار دریافتی</p>
                                                                                <p class="mb-0">{{ $loan->received_amount }} ریال </p>
                                                                            </div>
                                                                            <div class="col-md-3">
                                                                                <p class="mb-1 text-muted">مقدار مصرف شده</p>
                                                                                <p class="mb-0">{{ $loan->credit_use_amount }} ریال </p>
                                                                            </div>
                                                                        </div>
                                                                    </li>

                                                                    <li class="list-group-item px-0">
                                                                        <div class="row">
                                                                            <div class="col-md-3">
                                                                                <p class="mb-1 text-muted">تاریخ دریافت وام</p>
                                                                                <p class="mb-0">{{$loan->received_date_date}}</p>
                                                                            </div>
                                                                            <div class="col-md-3">
                                                                                <p class="mb-1 text-muted">تاریخ اتمام وام</p>
                                                                                <p class="mb-0">{{ $loan->finish_date }}</p>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <p class="mb-1 text-muted">قسط های پرداخت شده</p>
                                                                                <p class="mb-0">{{ $loan->paid_installments }}</p>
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
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="profile-6" role="tabpanel" aria-labelledby="profile-tab-6">
                <div class="card">

                    <div class="table-responsive">
                        @foreach($user->userLoans as $userLoan)
                        <table class="table mb-0">
                            <thead>
                            <tr>
                                <th>نام وام</th>
                                <th class="text-center">مبلغ قسط</th>
                                <th class="text-center">موعد قسط</th>
                                <th class="text-center">تاریخ پرداخت</th>
                                <th class="text-center">پاداش / جریمه</th>
                                <th class="text-center">وضعیت</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($userLoan->installments as $installment)
                            <tr>
                                <td>
                                    <p class="mb-0">{{$userLoan->loans->name}}  </p>
                                </td>
                                <td class="text-center"><p>{{$installment->amount}} ریال </p></td>
                                <td class="text-center"><p>{{$installment->due_date}} </p></td>
                                @if($installment->payment_date)
                                <td class="text-center"><p>{{$installment->payment_date}} </p></td>
                                @else
                                    <td class="text-center"><p>--</p></td>
                                @endif
                                <td class="text-center">
                                @if($installment->overdue === true)    
                                <p class="text-danger">{{number_format($installment->RW_PL)}}</p>
                                @else
                                <p class="text-success" style="direction: ltr;">{{number_format($installment->RW_PL)}}</p>

                                @endif
                                </td>
                                @if($installment->status === 1)
                                <td class="text-center"><span class="badge bg-light-success">پرداخت شده</span></td>
                                @else
                                    <td class="text-center"><span class="badge bg-light-warning">در انتظار پرداخت</span></td>
                                @endif
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="profile-7" role="tabpanel" aria-labelledby="profile-tab-7">
                <div class="card">
                    <div class="card-header">
                        <h5>کدهای یکبار مصرف</h5>
                        <p class="text-muted mb-0">تاریخچه کدهای یکبار مصرف ارسال شده برای این کاربر</p>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="table-responsive">
                            <table class="table table-hover" id="otp-codes-table">
                                <thead>
                                <tr>
                                    <th>کد OTP</th>
                                    <th>نوع</th>
                                    <th>وضعیت</th>
                                    <th>تاریخ ارسال</th>
                                    <th>توضیحات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($user->otpCodes && $user->otpCodes->count() > 0)
                                    @foreach($user->otpCodes as $index => $otpCode)
                                    <tr>
                                        <td>
                                            <span class="font-monospace">{{ $otpCode->otp_code }}</span>
                                        </td>
                                        <td>
                                            @if($otpCode->type == 'contract')
                                                <span class="">
                                                    <i class="ti ti-file-text me-1"></i>قرارداد
                                                </span>
                                            @elseif($otpCode->type == 'factor')
                                                <span class="">
                                                    <i class="ti ti-receipt me-1"></i>فاکتور
                                                </span>
                                            @elseif($otpCode->type == 'login')
                                                <span class="">
                                                    <i class="ti ti-login me-1"></i>ورود
                                                </span>
                                            @else
                                                <span class="badge bg-light-secondary">
                                                    <i class="ti ti-question me-1"></i>نامشخص
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                          
                                                <span class="badge bg-light-success">
                                                    <i class="ti ti-check me-1"></i>تحویل شده
                                                </span>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span>{{ $otpCode->created_at ? jdate($otpCode->created_at)->format('Y/m/d') : '--' }}</span>
                                                <small class="text-muted">{{ $otpCode->created_at ? jdate($otpCode->created_at)->format('H:i:s') : '--' }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ $otpCode->description ?? '--' }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="ti ti-key f-40 text-muted mb-2"></i>
                                                <p class="text-muted mb-0">هیچ کد یکبار مصرفی یافت نشد</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customJS')
    <script src="{{asset('assets/js/plugins/clipboard.min.js')}}"></script>
    <script src="{{asset('assets/js/component.js')}}"></script>
    <script src="{{asset('assets/js/plugins/simple-datatables.js')}}"></script>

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

        //Change auth level
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes_level1 = document.querySelectorAll('#APIGet, #trueIdCard, #trueIdNo, #trueAddress');
            checkboxes_level1.forEach(checkbox => checkbox.addEventListener('change', checkAndSendRequest_level1));

            const checkboxes_level2 = document.querySelectorAll('#APIGet, #trueIdCard, #trueIdNo, #trueAddress , #SanaUploaded');
            checkboxes_level2.forEach(checkbox => checkbox.addEventListener('change', checkAndSendRequest_level2));

            function checkAndSendRequest_level1() {
                const allChecked_level1 = Array.from(checkboxes_level1).every(checkbox => checkbox.checked);
                if (allChecked_level1) {
                    updateAuthLevel(1);
                }
            }

            function checkAndSendRequest_level2() {
                const allChecked_level2 = Array.from(checkboxes_level2).every(checkbox => checkbox.checked);
                if (allChecked_level2) {
                    updateAuthLevel(2);
                }
            }

            function updateAuthLevel(auth_level) {
                const userId = {{ $user->id }};
                fetch(`/users/updateAuth/${userId}/${auth_level}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            if(auth_level === 1) {
                                //Show toast alert when auth level increase to level 1
                                const toastLiveAlert_level1 = document.getElementById('liveToast_level1')
                                const toast_level1 = new bootstrap.Toast(toastLiveAlert_level1)
                                toast_level1.show()
                            }
                            if(auth_level === 2) {
                                //Show toast alert when auth level increase to level 1
                                const toastLiveAlert_level2 = document.getElementById('liveToast_level2')
                                const toast_level2 = new bootstrap.Toast(toastLiveAlert_level2)
                                toast_level2.show()
                            }
                        } else {
                            alert('خطا در به‌روزرسانی سطح احراز هویت.');
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }
        });

        //Generate Rial transaction table
        const dtt = document.createElement('table');
        dtt.classList.add('table');
        const data = {
            headings: ['شماره تراکنش', 'تاریخ', 'نوع تراکنش', 'مبلغ(ریال)', 'وضعیت', 'شناسه پرداخت', 'شرح'],
            data: [
                ['12347', '1403/12/12', true , '1.000.000', false , '234234234234' , 'پرداخت هزینه'],
                ['12234', '1403/12/12', false, '3.000.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['13234', '1403/12/12',  true , '2.000.000', false , '234234234234' , 'پرداخت هزینه'],
                ['12534', '1403/12/12', false, '300.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['16234', '1403/12/12', true , '2.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['31234', '1403/12/12', true , '10.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['51234', '1403/12/12', false, '12.000.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['71234', '1403/12/12', false, '1.000.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['17234', '1403/12/12', false, '2.000.000' , false , '234234234234' , 'پرداخت هزینه'],
                ['51234', '1403/12/12', true , '1.000.000', false , '234234234234' , 'پرداخت هزینه'],
                ['31234', '1403/12/12', true , '1.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['21234', '1403/12/12', true , '1.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['21234', '1403/12/12', true , '1.000.000', true , '234234234234' , 'پرداخت هزینه']
            ]
        };
        const renderTransactionType = function (data, cell, dataIndex, _cellIndex) {
            if ([true, false].includes(data)) {
                const currencyNode = {
                    nodeName: 'B',
                    attributes: {
                        class: 'badge'
                    },
                    childNodes: [
                        {
                            nodeName: '#text',
                            data: data === true ? ' واریز ' : ' برداشت '
                        }
                    ]
                };
                cell.childNodes = [currencyNode];

                if (data === true) {
                    currencyNode.attributes.class += ' bg-light-success';
                } else {
                    currencyNode.attributes.class += ' bg-light-danger';
                }
            }
        };
        const renderStatusType = function (data, cell, dataIndex, _cellIndex) {
            if ([true, false].includes(data)) {
                const currencyNode = {
                    nodeName: 'B',
                    attributes: {
                        class: 'badge'
                    },
                    childNodes: [
                        {
                            nodeName: '#text',
                            data: data === true ? ' موفق ' : ' ناموفق '
                        }
                    ]
                };
                cell.childNodes = [currencyNode];

                if (data === true) {
                    currencyNode.attributes.class += ' bg-light-success';
                } else {
                    currencyNode.attributes.class += ' bg-light-danger';
                }
            }
        };
        document.querySelector('#rial_transaction').appendChild(dtt);
        window.dt = new simpleDatatables.DataTable(dtt, {
            data,
            columns: [
                {
                    select: 2,
                    render: renderTransactionType,
                    type: 'boolean'
                } ,
                {
                    select: 4,
                    render: renderStatusType,
                    type: 'boolean'
                }
            ]
        });

        //Generate Credit transaction table
        const credit_dtt = document.createElement('table');
        credit_dtt.classList.add('table');
        const credit_data = {
            headings: ['شماره تراکنش', 'تاریخ', 'نوع تراکنش', 'مبلغ(ریال)', 'وضعیت', 'شناسه پرداخت', 'شرح'],
            data: [
                ['12347', '1403/12/12', true , '1.000.000', false , '234234234234' , 'پرداخت هزینه'],
                ['12234', '1403/12/12', false, '3.000.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['13234', '1403/12/12',  true , '2.000.000', false , '234234234234' , 'پرداخت هزینه'],
                ['12534', '1403/12/12', false, '300.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['16234', '1403/12/12', true , '2.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['31234', '1403/12/12', true , '10.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['51234', '1403/12/12', false, '12.000.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['71234', '1403/12/12', false, '1.000.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['17234', '1403/12/12', false, '2.000.000' , false , '234234234234' , 'پرداخت هزینه'],
                ['51234', '1403/12/12', true , '1.000.000', false , '234234234234' , 'پرداخت هزینه'],
                ['31234', '1403/12/12', true , '1.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['21234', '1403/12/12', true , '1.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['21234', '1403/12/12', true , '1.000.000', true , '234234234234' , 'پرداخت هزینه']
            ]
        };

        const renderTransactionType_credit = function (data, cell, dataIndex, _cellIndex) {
            if ([true, false].includes(data)) {
                const currencyNode = {
                    nodeName: 'B',
                    attributes: {
                        class: 'badge'
                    },
                    childNodes: [
                        {
                            nodeName: '#text',
                            data: data === true ? ' واریز ' : ' برداشت '
                        }
                    ]
                };
                cell.childNodes = [currencyNode];

                if (data === true) {
                    currencyNode.attributes.class += ' bg-light-success';
                } else {
                    currencyNode.attributes.class += ' bg-light-danger';
                }
            }
        };
        const renderStatusType_credit = function (data, cell, dataIndex, _cellIndex) {
            if ([true, false].includes(data)) {
                const currencyNode = {
                    nodeName: 'B',
                    attributes: {
                        class: 'badge'
                    },
                    childNodes: [
                        {
                            nodeName: '#text',
                            data: data === true ? ' موفق ' : ' ناموفق '
                        }
                    ]
                };
                cell.childNodes = [currencyNode];

                if (data === true) {
                    currencyNode.attributes.class += ' bg-light-success';
                } else {
                    currencyNode.attributes.class += ' bg-light-danger';
                }
            }
        };
        document.querySelector('#credit_transaction').appendChild(credit_dtt);
        window.dt = new simpleDatatables.DataTable(credit_dtt, {
            credit_data,
            columns: [
                {
                    select: 2,
                    render: renderTransactionType_credit,
                    type: 'boolean'
                } ,
                {
                    select: 4,
                    render: renderStatusType_credit,
                    type: 'boolean'
                }
            ]
        });

    </script>
    <script>
        $(document).ready(function() {
            $('.reject-btn').click(function() {
                const userId = {{ $user->id }};
                const level = $(this).data('level');
                const reason = $(this).closest('.card-body').find('input[type="text"]').val();

                $.ajax({
                    url: `/users/${userId}/reject-auth`,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        level: level,
                        reason: reason
                    },
                    success: function(response) {
                        // Show success alert
                        const alertDiv = document.createElement('div');
                        alertDiv.className = 'alert alert-success alert-dismissible fade show';
                        alertDiv.setAttribute('role', 'alert');
                        alertDiv.innerHTML = `
                            <strong>موفق!</strong> درخواست احراز هویت با موفقیت رد شد.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        `;
                        
                        // Insert the alert at the top of the container
                        const container = document.querySelector('.pc-content');
                        container.insertBefore(alertDiv, container.firstChild);
                        
                        // Auto-dismiss after 3 seconds
                        setTimeout(function() {
                            $(alertDiv).alert('close');
                            window.location.reload();
                        }, 3000);

                    
                        
                    },
                    error: function(xhr) {
                        console.error('Error:', xhr.responseText);
                        alert('خطا در انجام عملیات');
                    }
                });
            });
        });
    </script>
@endsection
