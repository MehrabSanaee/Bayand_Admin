@extends('dashboard::layouts.master')
@section('title' , 'لیست وام های کاربران')
@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">خانه</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">وام ها</a></li>
                        <li class="breadcrumb-item" aria-current="page">لیست وام های کاربران</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title"><h2 class="mb-0">لیست وام های کاربران</h2></div>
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
                                <span class="avtar rounded-circle bg-light-success">{{$loans->where('status', 0)->count()}}</span>
                            </span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="analytics-tab-3" data-bs-toggle="tab"
                                data-bs-target="#analytics-tab-3-pane" type="button" role="tab"
                                aria-controls="analytics-tab-3-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2">وام های اتمام یافته
                                <span class="avtar rounded-circle bg-light-danger">{{$loans->where('status', 1)->count()}}</span>
                            </span>
                        </button>
                    </li>

                    <input type="text" id="searchInput" style="width: auto; position: absolute; left: 25px;" class="form-control" placeholder="جستجوی وام‌ها...">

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
                                    <th class="text-center">تاریخ اعطا</th>
                                    <th class="text-center">مبلغ وام</th>
                                    <th class="text-center">مبلغ مصرف شده</th>
                                    <th class="text-center">تعداد اقساط</th>
                                    <th class="text-center">وضعیت</th>
                                    <th class="text-end">اقساط</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($loans as $loan)
                                    <tr>
                                        <td>{{$loan->user->fname}} {{$loan->user->lname}}</td>
                                        <td>{{$loan->user->phone}}</td>
                                        <td>{{$loan->user->national_id}}</td>
                                        <td>{{$loan->loans->name}}</td>
                                        <td class="text-center">{{$loan->received_date}}</td>
                                        <td class="text-center">{{$loan->received_amount}} ریال</td>
                                        <td class="text-center">{{$loan->credit_use_amount}} ریال</td>
                                        <td class="text-center">{{$loan->loanRequest->payback_time}} ماهه</td>
                                        <td class="text-center">
                                            @if($loan->status === 0)
                                                <span class="badge bg-light-warning">فعال</span>
                                            @else
                                                <span class="badge bg-light-success">اتمام یافته</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <ul class="list-inline mb-0">
                                                <li class="list-inline-item">
                                                    <a href="/loans/userLoans/detail/{{$loan->id}}"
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
                                    <th>نام وام</th>
                                    <th class="text-center">تاریخ اعطا</th>
                                    <th class="text-center">مبلغ وام</th>
                                    <th class="text-center">مبلغ مصرف شده</th>
                                    <th class="text-center">مبلغ باقیمانده</th>
                                    <th class="text-center">تعداد اقساط</th>
                                    <th class="text-center">هزینه زیر ساخت</th>
                                    <th class="text-center">وضعیت</th>
                                    <th class="text-end">عملیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($loans as $loan)
                                    @if($loan->status === 0)
                                        <tr>
                                            <td>{{$loan->user->fname}} {{$loan->user->lname}}</td>
                                            <td>{{$loan->loans->name}}</td>
                                            <td class="text-center">{{$loan->received_date}}</td>
                                            <td class="text-center">{{$loan->received_amount}} ریال</td>
                                            <td class="text-center">{{$loan->credit_use_amount}} ریال</td>
                                            <td class="text-center">{{$loan->remainning_amount}} ریال</td>
                                            <td class="text-center">{{$loan->loanRequest->payback_time}} ماهه</td>
                                            <td class="text-center">{{$loan->Infrastructure_cost}}</td>
                                            <td class="text-center">
                                                @if($loan->status === 0)
                                                    <span class="badge bg-light-warning">فعال</span>
                                                @else
                                                    <span class="badge bg-light-success">اتمام یافته</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item">
                                                        <a href="#"
                                                           class="avtar avtar-s btn-link-danger btn-pc-default">
                                                            <i class="ti ti-eye f-20"></i>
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
                                    <th class="text-center">نام کاربر</th>
                                    <th>نام وام</th>
                                    <th class="text-center">تاریخ اعطا</th>
                                    <th class="text-center">مبلغ وام</th>
                                    <th class="text-center">مبلغ مصرف شده</th>
                                    <th class="text-center">مبلغ باقیمانده</th>
                                    <th class="text-center">تعداد اقساط</th>
                                    <th class="text-center">هزینه زیر ساخت</th>
                                    <th class="text-center">وضعیت</th>
                                    <th class="text-end">عملیات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($loans as $loan)
                                    @if($loan->status === 1)
                                        <tr>
                                            <td>{{$loan->user->fname}} {{$loan->user->lname}}</td>
                                            <td>{{$loan->loans->name}}</td>
                                            <td class="text-center">{{$loan->received_date}}</td>
                                            <td class="text-center">{{$loan->received_amount}} ریال</td>
                                            <td class="text-center">{{$loan->credit_use_amount}} ریال</td>
                                            <td class="text-center">{{$loan->remainning_amount}} ریال</td>
                                            <td class="text-center">{{$loan->loanRequest->payback_time}} ماهه</td>
                                            <td class="text-center">{{$loan->Infrastructure_cost}}</td>
                                            <td class="text-center">
                                                @if($loan->status === 0)
                                                    <span class="badge bg-light-warning">فعال</span>
                                                @else
                                                    <span class="badge bg-light-success">اتمام یافته</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item">
                                                        <a href="#"
                                                           class="avtar avtar-s btn-link-danger btn-pc-default">
                                                            <i class="ti ti-eye f-20"></i>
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
@endsection


