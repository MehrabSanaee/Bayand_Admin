@extends('dashboard::layouts.master')
@section('title' , 'لیست وام های کاربران')
@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">خانه</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">وام های کاربران</a></li>
                        <li class="breadcrumb-item" aria-current="page">اقساط وام</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title"><h2 class="mb-0">اقساط وام</h2></div>
                </div>

            </div>
        </div>
    </div>

@endsection
@section('content')
    {{--User Loans Data--}}
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-primary"><i class="ti ti-circles f-24"></i></div>
                        </div>
                        <div class="flex-grow-1 ms-3"><p class="mb-1">کل اقساط </p>
                            <div class="d-flex align-items-center justify-content-sm-between">
                                <h4 class="mb-0">{{count($installments)}}</h4> <span style="margin-right: 5px;"></span>
                                <span class="text-primary fw-medium">{{$installments->sum}} ریال</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-success"><i class="ti ti-circle-check f-24"></i></div>
                        </div>
                        <div class="flex-grow-1 ms-3"><p class="mb-1">پرداخت شده</p>
                            <div class="d-flex align-items-center justify-content-sm-between">
                                <h4 class="mb-0">{{$installments->where('status' , 1)->count()}}</h4><span style="margin-right: 5px;"></span>
                                <span class="text-success fw-medium">{{$installments->sum_payed}} ریال </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-warning"><i class="ti ti-circle-x f-24"></i></div>
                        </div>
                        <div class="flex-grow-1 ms-3"><p class="mb-1">باقیمانده</p>
                            <div class="d-flex align-items-center justify-content-sm-between">
                                <h4 class="mb-0">{{$installments->where('status' , 0)->count()}} </h4><span style="margin-right: 5px;"></span>
                                <span class="text-warning fw-medium">{{$installments->remaining}} ریال </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avtar bg-light-danger"><i class="ti ti-circle-x f-24"></i></div>
                        </div>
                        <div class="flex-grow-1 ms-3"><p class="mb-1">اقساط معوق</p>
                            <div class="d-flex align-items-center justify-content-sm-between">
                                <h4 class="mb-0">{{$installments->where('is_deferred')->count()}} </h4><span style="margin-right: 5px;"></span>
                                <span class="text-danger fw-medium">{{$installments->referred_amount}} ریال </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div><h5 class="mb-1">اقساط</h5>
                            <p class="text-muted mb-2">لیست تمامی اقساط کاربر</p></div>

                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover" id="pc-dt-simple">
                            <thead>

                            <tr>
                                <th class="text-center">شماره</th>
                                <th class="text-center">مبلغ</th>
                                <th class="text-center">موعد قسط</th>
                                <th class="text-center">تاریخ پرداخت</th>
                                <th class="text-center">جریمه/پاداش</th>
                                <th class="text-center">مجموع پرداختی</th>
                                <th class="text-center">وضعیت</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($installments as $key=>$item)
                                <tr>
                                <td class="text-center">
                                    <h6 class="mb-0">{{$key + 1}}</h6>
                                </td>
                                <td class="text-center">{{$item->amount}} ریال </td>
                                <td class="text-center">{{$item->due_date}}</td>
                                <td class="text-center">{{$item->payment_date_date ? $item->payment_date_date : '***'}}</td>
                                    @if($item->RW_PL > 0)
                                        <td class="text-danger text-center"> +{{$item->RW_PL}} ریال</td>
                                    @elseif($item->RW_PL < 0)
                                        <td class="text-success text-center"> {{($item->RW_PL)}} ریال</td>
                                    @else
                                        <td class="text-center">***</td>

                                    @endif
                                    <td class="text-center">{{$item->payed ? $item->payed : '***'}}</td>
                                <td class="text-center">
                                    @if($item->status === 1)
                                        <span class="badge bg-light-success">پرداخت شده</span>
                                    @elseif($item->is_deferred === 1)
                                        <span class="badge bg-light-danger">معوق</span>
                                    @else
                                        <span class="badge bg-light-warning">درانتظار پرداخت</span>
                                    @endif

                                </td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customJS')
    <script src="{{asset('assets/js/plugins/apexcharts.min-1.js')}}"></script>
    <script src="{{asset('../assets/js/plugins/peity-vanilla.min.js')}}"></script>
    <script src="{{asset('../assets/js/pages/course-dashboard.js')}}"></script>
    <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min-1.js"></script>
    <script>
        function floatchart() {
            var e = {
                series: [{{$installments->where('status' , 1)->count() / count($installments) * 100}}],
                chart: {height: 100, type: "radialBar"},
                plotOptions: {
                    radialBar: {
                        hollow: {
                            margin: 0,
                            size: "50%",
                            background: "transparent",
                            imageOffsetX: 0,
                            imageOffsetY: 0,
                            position: "front"
                        },
                        track: {background: "#cfeee3", strokeWidth: "50%"},
                        dataLabels: {
                            show: !0, name: {show: !1}, value: {
                                formatter: function (e) {
                                    return parseInt(e)
                                }, offsetY: 7, color: "#2ca87f", fontSize: "20px", fontWeight: "700", show: !0
                            }
                        }
                    }
                },
                colors: ["#2ca87f"],
                fill: {type: "solid"},
                stroke: {lineCap: "round"}
            }
            new ApexCharts(document.querySelector("#total-earning-graph-1"), e).render();
        }
    </script>
@endsection
