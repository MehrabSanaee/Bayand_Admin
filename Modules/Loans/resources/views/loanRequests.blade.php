@extends('dashboard::layouts.master')
@section('title' , 'لیست درخواست های وام')
@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">خانه</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">وام ها</a></li>
                        <li class="breadcrumb-item" aria-current="page">لیست درخواست های وام</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title"><h2 class="mb-0">لیست درخواست های وام</h2></div>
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
                <ul class="nav nav-tabs invoice-tab border-bottom mb-0" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="analytics-tab-1" data-bs-toggle="tab"
                                data-bs-target="#analytics-tab-1-pane" type="button" role="tab"
                                aria-controls="analytics-tab-1-pane" aria-selected="true">
                            <span class="d-flex align-items-center gap-2">همه درخواست ها
                                <span class="avtar rounded-circle bg-light-primary">{{count($requests)}}</span>
                            </span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="analytics-tab-2" data-bs-toggle="tab"
                                data-bs-target="#analytics-tab-2-pane" type="button" role="tab"
                                aria-controls="analytics-tab-2-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2"> نیازمند بررسی
                                <span class="avtar rounded-circle bg-light-warning">{{$requests->where('confirmation_status', 0)->count()}}</span>
                            </span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="analytics-tab-3" data-bs-toggle="tab"
                                data-bs-target="#analytics-tab-3-pane" type="button" role="tab"
                                aria-controls="analytics-tab-3-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2"> تایید شده
                                <span class="avtar rounded-circle bg-light-success">{{$requests->where('confirmation_status', 1)->count()}}</span>
                            </span>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="analytics-tab-4" data-bs-toggle="tab"
                                data-bs-target="#analytics-tab-4-pane" type="button" role="tab"
                                aria-controls="analytics-tab-4-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2"> رد شده
                                <span class="avtar rounded-circle bg-light-danger">{{$requests->where('confirmation_status', 2)->count()}}</span>
                            </span>
                        </button>
                    </li>

                    <input type="text" id="searchInput" style="width: auto; position: absolute; left: 25px;" class="form-control" placeholder="جستجوی درخواست ها...">

                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="analytics-tab-1-pane" role="tabpanel"
                         aria-labelledby="analytics-tab-1" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover" id="pc-dt-simple-1">
                                <thead>
                                <tr>
                                    <th class="text-center">نام کاربر</th>
                                    <th class="text-center">شماره تماس</th>
                                    <th class="text-center">کد ملی</th>
                                    <th>نام وام</th>
                                    <th class="text-center">تاریخ درخواست</th>
                                    <th class="text-center">مبلغ درخواستی</th>
                                    <th class="text-center">تعداد اقساط</th>
                                    <th class="text-center">قدم فعلی</th>
                                    <th class="text-end">جزئیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($requests as $item)
                                    <tr>
                                        <td>{{$item->user->fname}} {{$item->user->lname}}</td>
                                        <td>{{$item->user->phone}}</td>
                                        <td>{{$item->user->national_id}}</td>
                                        <td>{{$item->loan->name}}</td>
                                        <td class="text-center">{{$item->request_date}}</td>
                                        <td class="text-center">{{$item->request_amount}} ریال</td>
                                        <td class="text-center">{{$item->payback_time}} ماهه</td>
                                        <td class="text-center">مرحله {{$item->current_step}}</td>
                                        <td class="text-end">
                                            <ul class="list-inline mb-0">
                                                <li class="list-inline-item">
                                                    <a href="/loans/requests/detail/{{$item->id}}"
                                                       class="avtar avtar-s btn-link-danger btn-pc-default">
                                                        <i class="ti ti-eye f-20"></i>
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
                                    <th class="text-center">نام کاربر</th>
                                    <th class="text-center">شماره تماس</th>
                                    <th class="text-center">کد ملی</th>
                                    <th>نام وام</th>
                                    <th class="text-center">تاریخ درخواست</th>
                                    <th class="text-center">مبلغ درخواستی</th>
                                    <th class="text-center">تعداد اقساط</th>
                                    <th class="text-center">قدم فعلی</th>
                                    <th class="text-end">جزئیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                 @if(count($requests->where('confirmation_status', 0)))
                                @foreach($requests as $item)
                                    @if($item->confirmation_status === 0)
                                    <tr>
                                        <td>{{$item->user->fname}} {{$item->user->lname}}</td>
                                        <td>{{$item->user->phone}}</td>
                                        <td>{{$item->user->national_id}}</td>
                                        <td>{{$item->loan->name}}</td>
                                        <td class="text-center">{{$item->request_date}}</td>
                                        <td class="text-center">{{$item->request_amount}} ریال</td>
                                        <td class="text-center">{{$item->payback_time}} ماهه</td>
                                        <td class="text-center">مرحله {{$item->current_step}}</td>
                                        <td class="text-end">
                                            <ul class="list-inline mb-0">
                                                <li class="list-inline-item">
                                                    <a href="/loans/requests/detail/{{$item->id}}"
                                                       class="avtar avtar-s btn-link-danger btn-pc-default">
                                                        <i class="ti ti-eye f-20"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </td>
                                    </tr>
                                    @endif
                                @endforeach
                                  @else
                                    <tr>
                                        <td colspan="9" class="text-center">هیچ درخواستی وجود ندارد</td>
                                    </tr>
                                @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="analytics-tab-3-pane" role="tabpanel"
                         aria-labelledby="analytics-tab-3" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover" id="pc-dt-simple-3">
                                <thead>
                                <tr>
                                    <th class="text-center">نام کاربر</th>
                                    <th class="text-center">شماره تماس</th>
                                    <th class="text-center">کد ملی</th>
                                    <th>نام وام</th>
                                    <th class="text-center">تاریخ درخواست</th>
                                    <th class="text-center">مبلغ درخواستی</th>
                                    <th class="text-center">تعداد اقساط</th>
                                    <th class="text-center">قدم فعلی</th>
                                    <th class="text-end">جزئیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                 @if(count($requests->where('confirmation_status', 1)))
                                @foreach($requests as $item)
                                    @if($item->confirmation_status === 1)
                                    <tr>
                                        <td>{{$item->user->fname}} {{$item->user->lname}}</td>
                                        <td>{{$item->user->phone}}</td>
                                        <td>{{$item->user->national_id}}</td>
                                        <td>{{$item->loan->name}}</td>
                                        <td class="text-center">{{$item->request_date}}</td>
                                        <td class="text-center">{{$item->request_amount}} ریال</td>
                                        <td class="text-center">{{$item->payback_time}} ماهه</td>
                                        <td class="text-center">مرحله {{$item->current_step}}</td>
                                        <td class="text-end">
                                            <ul class="list-inline mb-0">
                                                <li class="list-inline-item">
                                                    <a href="/loans/requests/detail/{{$item->id}}"
                                                       class="avtar avtar-s btn-link-danger btn-pc-default">
                                                        <i class="ti ti-eye f-20"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </td>
                                    </tr>
                                    @endif
                                @endforeach
                                  @else
                                    <tr>
                                        <td colspan="9" class="text-center">هیچ درخواستی وجود ندارد</td>
                                    </tr>
                                @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="analytics-tab-4-pane" role="tabpanel"
                         aria-labelledby="analytics-tab-4" tabindex="0">
                        <div class="table-responsive">
                            <table class="table table-hover" id="pc-dt-simple-4">
                                <thead>
                                <tr>
                                    <th class="text-center">نام کاربر</th>
                                    <th class="text-center">شماره تماس</th>
                                    <th class="text-center">کد ملی</th>
                                    <th>نام وام</th>
                                    <th class="text-center">تاریخ درخواست</th>
                                    <th class="text-center">مبلغ درخواستی</th>
                                    <th class="text-center">تعداد اقساط</th>
                                    <th class="text-center">قدم فعلی</th>
                                    <th class="text-end">جزئیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if(count($requests->where('confirmation_status', 2)))
                                    @foreach($requests as $item)
                                        @if($item->confirmation_status === 2)
                                        <tr>
                                            <td>{{$item->user->fname}} {{$item->user->lname}}</td>
                                            <td>{{$item->user->phone}}</td>
                                            <td>{{$item->user->national_id}}</td>
                                            <td>{{$item->loan->name}}</td>
                                            <td class="text-center">{{$item->request_date}}</td>
                                            <td class="text-center">{{$item->request_amount}} ریال</td>
                                            <td class="text-center">{{$item->payback_time}} ماهه</td>
                                            <td class="text-center">مرحله {{$item->current_step}}</td>
                                            <td class="text-end">
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item">
                                                        <a href="/loans/requests/detail/{{$item->id}}"
                                                           class="avtar avtar-s btn-link-danger btn-pc-default">
                                                            <i class="ti ti-eye f-20"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr>
                                        @endif
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="9" class="text-center">هیچ درخواستی وجود ندارد</td>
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

