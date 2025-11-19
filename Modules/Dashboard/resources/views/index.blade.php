@extends('dashboard::layouts.master')
@section('title', 'داشبورد')
@section('content')
    <div class="row" style="padding-left: 0">
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-1">{{$totalUsers}}</h3>
                            <p class="text-muted mb-0">کل کاربران ثبت نام شده</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-user text-secondary f-36"></i>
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
                            <h3 class="mb-1">{{$totalRequests}}</h3>
                            <p class="text-muted mb-0">کل درخواست های وام</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-file-text text-success f-36"></i>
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
                            <h3 class="mb-1">{{$totalVendors}}</h3>
                            <p class="text-muted mb-0">کل پذیرندگان فعال</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-shopping-cart text-warning f-36"></i>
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
                            <h3 class="mb-1">{{$totalTickets}}</h3>
                            <p class="text-muted mb-0">کل تیک های ثبت شده</p>
                        </div>
                        <div class="col-4 text-end">
                            <i class="ti ti-ticket text-danger f-36"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card mainChart">
            <div class="card-header pb-0 pt-2">
                <ul class="nav nav-tabs analytics-tab" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button
                                class="nav-link active"
                                id="analytics-tab-1"
                                data-bs-toggle="tab"
                                data-bs-target="#analytics-tab-1-pane"
                                type="button"
                                role="tab"
                                aria-controls="analytics-tab-1-pane"
                                aria-selected="true"
                        >ماهانه
                        </button
                        >
                    </li>

                    <li class="nav-item" role="presentation">
                        <button
                                class="nav-link"
                                id="analytics-tab-3"
                                data-bs-toggle="tab"
                                data-bs-target="#analytics-tab-3-pane"
                                type="button"
                                role="tab"
                                aria-controls="analytics-tab-3-pane"
                                aria-selected="false"
                        >هفتگی
                        </button
                        >
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-7 col-xl-8">
                        <div class="tab-content" id="myTabContent">
                            <div
                                    class="tab-pane fade show active"
                                    id="analytics-tab-1-pane"
                                    role="tabpanel"
                                    aria-labelledby="analytics-tab-1"
                                    tabindex="0"
                            >
                                <div id="overview-chart-1"></div>
                            </div>

                            <div class="tab-pane fade" id="analytics-tab-3-pane" role="tabpanel"
                                 aria-labelledby="analytics-tab-3" tabindex="0">
                                <div id="overview-chart-3"></div>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-5 col-xl-4">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="avtar avtar-s bg-light-primary">
                                            <i class="ti ti-database f-20"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="row g-1">
                                            <div class="col-6 d-flex align-items-center">
                                                <p class="text-muted mb-1">مجموع درخواست های ثبت شده</p>
                                            </div>
                                            <div class="col-6 text-end d-flex align-items-center justify-content-start">
                                                <h6 class="mb-1" id="total-all"></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="avtar avtar-s bg-light-danger">
                                            <i class="ti ti-forbid f-20"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="row g-1">
                                            <div class="col-6 d-flex align-items-center">
                                                <p class="text-muted mb-1">درخواست های رد شده</p>
                                            </div>
                                            <div class="col-6 text-end d-flex align-items-center justify-content-start">
                                                <h6 class="mb-1" id="total-rejected"></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="avtar avtar-s bg-light-success">
                                            <i class="ti ti-circle-check f-20"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="row g-1">
                                            <div class="col-6 d-flex align-items-center">
                                                <p class="text-muted mb-1">درخواست های پرداخت شده</p>
                                            </div>
                                            <div class="col-6 text-end d-flex align-items-center justify-content-start">
                                                <h6 class="mb-1" id="total-paid"></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="avtar avtar-s bg-light-secondary">
                                            <i class="ti ti-eye f-20"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="row g-1">
                                            <div class="col-6 d-flex align-items-center">
                                                <p class="text-muted mb-1">درخواست های در جریان</p>
                                            </div>
                                            <div class="col-6 text-end d-flex align-items-center justify-content-start">
                                                <h6 class="mb-1" id="total-other"></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6 col-md-12">
        <div class="card table-card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5>آخرین درخواست های تسویه</h5>
                <a href="/vendors/factors" class="link-primary">مشاهده همه</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-borderless mb-0">
                        <thead>
                        <tr>
                            <th>نام و نام خانوادگی کاربر</th>
                            <th>نام پذیرنده</th>
                            <th>تاریخ ثبت درخواست</th>
                            <th class="text-end">وضعیت</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($lastSettlements as $settlement)
                            <tr>
                                <td>{{$settlement->user->fname}} {{$settlement->user->lname}}</td>
                                <td>{{$settlement->vendor->name}}</td>
                                <td>{{$settlement->jalaliCreate}}</td>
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
            </div>
        </div>
    </div>
    <div class="col-xl-6 col-md-12">
        <div class="card table-card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5>آخرین درخواست های وام</h5>
                <a href="/balon/requests" class="link-primary">مشاهده همه</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-borderless mb-0">
                        <thead>
                        <tr>
                            <th>نام و نام خانوادگی کاربر</th>
                            <th>شماره تماس</th>
                            <th>تاریخ ثبت</th>
                            <th class="text-end">وضعیت</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($lastRequests as $request)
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
                                        <span class="badge bg-light-primary">در انتظار تشکیل پرونده بالون</span>
                                    @elseif($request->step === 4 && $request->bayand_confirm === 'waiting')
                                        <span class="badge bg-light-danger">در انتظار بررسی مدارک توسط بایند</span>
                                    @elseif($request->step === 4 && $request->bayand_confirm === 'rejected' && $request->status !== 'need_to_correct_fields')
                                        <span class="badge bg-light-danger">رد شده توسط بایند</span>
                                    @elseif($request->step === 4 && $request->status === 'need_to_correct_fields')
                                        <span class="badge bg-light-primary">در انتظار ویرایش مدارک توسط کاربر</span>
                                    @elseif($request->step === 5 && $request->status === '0')
                                        <span class="badge bg-light-primary">در انتظار اعتبار سنجی ایرانیان بالون</span>
                                    @elseif($request->step === 5 && $request->status === 'loan_filled')
                                        <span class="badge bg-light-warning">در انتظار بررسی مدارک توسط بالون</span>
                                    @elseif($request->status === 'blocked')
                                        <span class="badge bg-light-danger">بلاک شده توسط بالون</span>
                                    @elseif($request->step === 6)
                                        <span class="badge bg-light-primary">در انتظار پرداخت هزینه زیرساخت</span>
                                    @elseif($request->step === 7 && $request->status === 'user_verified')
                                        <span class="badge bg-light-primary">در انتظار ثبت چک</span>
                                    @elseif($request->step === 7 && $request->status === 'cheque_image_need_verification')
                                        <span class="badge bg-light-warning">در انتظار بررسی تصویر چک توسط بالون</span>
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
            </div>
        </div>
    </div>
@endsection

@section('customJS')
    <script src="/assets/js/plugins/apexcharts.min.js"></script>
    <script>
        // Main Chart Options
        fetch('/balon/requests-report-monthly')
            .then(response => response.json())
            .then(data => {
                // Update list items with totals
                document.getElementById('total-all').textContent = data.totals.total;
                document.getElementById('total-rejected').textContent = data.totals.rejected;
                document.getElementById('total-paid').textContent = data.totals.paid;
                document.getElementById('total-other').textContent = data.totals.other;

                //Create chart
                const monthlyChartOptions = {
                    series: data.series,
                    chart: {
                        height: 350,
                        type: 'area',
                        toolbar: {
                            show: false
                        }
                    },
                    colors: [
                        '#003dff',  // رنگ برای نمودار مسدود شده
                        '#ff0000',  // رنگ برای نمودار رد شده از اعتبارسنجی
                        '#00ff0b',  // رنگ برای نمودار پرداخت شده
                        '#a1a1a1'   // رنگ برای سایر موارد
                    ],
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        curve: 'smooth',
                        width: 2
                    },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.2,
                            opacityTo: 0.9,
                            stops: [0, 90, 100]
                        }
                    },
                    xaxis: {
                        categories: data.categories,
                        title: {
                            text: 'روز ماه'
                        }
                    },
                    tooltip: {
                        x: {
                            format: 'dd/MM/yy'
                        },
                    },
                    legend: {
                        position: 'top',
                    }
                };
                new ApexCharts(document.querySelector("#overview-chart-1"), monthlyChartOptions).render();
            });



        fetch('/balon/requests-report-weekly')
            .then(response => response.json())
            .then(data => {
                const projectChartOptions = {
                    series: data.series,
                    chart: {
                        type: 'bar',
                        height: 350,
                        stacked: true,
                        toolbar: {
                            show: false
                        }
                    },

                    responsive: [{
                        breakpoint: 480,
                        options: {
                            legend: {
                                position: 'bottom',
                                offsetX: -10,
                                offsetY: 0
                            }
                        }
                    }],
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            borderRadius: 5,
                            dataLabels: {
                                total: {
                                    enabled: true,
                                    style: {
                                        fontSize: '13px',
                                        fontWeight: 900
                                    }
                                }
                            }
                        },
                    },
                    xaxis: {
                        categories: data.categories,
                    },
                    legend: {
                        position: 'right',
                        offsetY: 40
                    },
                    fill: {
                        opacity: 1
                    },
                    colors: [
                        '#ff8181',  // رنگ برای نمودار رد شده از اعتبارسنجی
                        '#7fff82',  // رنگ برای نمودار پرداخت شده
                        '#80a0ff'   // رنگ برای سایر موارد
                    ],
                };

                new ApexCharts(document.querySelector("#overview-chart-3"), projectChartOptions).render();
            });
    </script>
@endsection
