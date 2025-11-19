@extends('cpg::layouts.master')
@section('title' , 'لیست فاکتور ها')
@section('breadcrumb')
   <div class="page-header">
      <div class="page-block">
         <div class="row align-items-center">
            <div class="col-md-12">
               <ul class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">خانه</a></li>
                  <li class="breadcrumb-item"><a href="javascript: void(0)">فاکتور ها</a></li>
                  <li class="breadcrumb-item"><a href="javascript: void(0)">لیست فاکتور ها</a></li>
                  <li class="breadcrumb-item" aria-current="page">جزئیات فاکتور</li>
               </ul>
            </div>
            <div class="col-md-12 d-flex align-items-center justify-content-sm-between">
               <div class="page-header-title"><h2 class="mb-0">جزئیات فاکتور </h2></div>
               <div class="d-print-none card mb-3" style="margin-left: 1.5rem">
                  <div class="card-body p-3">
                     <ul class="list-inline ms-auto mb-0 d-flex justify-content-end flex-wrap">
                        <li class="list-inline-item align-bottom me-2"><a href="#"
                                                                          class="avtar avtar-s btn-link-secondary"><i
                                      class="ph-duotone ph-pencil-simple-line f-22"></i></a></li>
                        <li class="list-inline-item align-bottom me-2"><a href="#"
                                                                          class="avtar avtar-s btn-link-secondary"><i
                                      class="ph-duotone ph-eye f-22"></i></a></li>
                        <li class="list-inline-item align-bottom me-2"><a href="#"
                                                                          class="avtar avtar-s btn-link-secondary"><i
                                      class="ph-duotone ph-download-simple f-22"></i></a></li>
                        <li class="list-inline-item align-bottom me-2"><a href="#"
                                                                          class="avtar avtar-s btn-link-secondary"><i
                                      class="ph-duotone ph-printer f-22"></i></a></li>
                        <li class="list-inline-item align-bottom me-2"><a href="#"
                                                                          class="avtar avtar-s btn-link-secondary"><i
                                      class="ph-duotone ph-paper-plane-tilt f-22"></i></a></li>
                        <li class="list-inline-item align-bottom me-2"><a href="#"
                                                                          class="avtar avtar-s btn-link-secondary"><i
                                      class="ph-duotone ph-share-network f-22"></i></a></li>
                     </ul>
                  </div>
               </div>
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
                  <div class="col-12">
                     <div class="row align-items-center g-3">
                        <div class="col-sm-6">
                          <h5>فاکتور {{$factor->factor_num}}</h5>
                        </div>
                        <div class="col-sm-6 text-sm-end"><h6>امروز: <span class="text-muted f-w-400">{{$factor->now}}</span>
                           </h6><h6>سر رسید فاکتور: <span class="text-muted f-w-400">{{$factor->order_due_date}}</span></h6></div>
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <div class="border rounded p-3">
                        <h6 class="mb-2">اطلاعات کاربری:</h6>
{{--                        <p class="mb-1">نام کاربر: <b>{{$user->fname}} {{$user->lname}}</b></p>--}}

                        <p class="mb-1">کد ملی: <b>{{$factor->national_id}}</b></p>
                        <p class="mb-1">شماره موبایل: <b>{{$factor->phone}}</b></p>
                       </div>
                  </div>
                  <div class="col-sm-6">
                     <div class="border rounded p-3">
                        <h6 class="mb-2">اطلاعات فاکتور:</h6>
                        <p class="mb-1">شماره فاکتور: <b>{{$factor->factor_num}}</b></p>

                        <p class="mb-1">تاریخ صدور فاکتور: <b>{{$factor->created_date}}</b></p>
                        <p class="mb-1">تاریخ سررسید فاکتور: <b>{{$factor->order_due_date}}</b></p>
                     </div>
                  </div>
                  <div class="col-12">
                     <div class="table-responsive">
                        <table class="table table-hover mb-0">
                           <thead>
                           <tr>
                              <th class="text-center">#</th>
                              <th class="text-center">مبلغ فاکتور</th>
                              <th class="text-center">وضعیت پرداخت</th>
                              <th class="text-center">تاریخ پرداخت</th>
                              <th class="text-center">ساعت پرداخت</th>
                           </tr>
                           </thead>
                           <tbody>
                           <tr>
                              <td class="text-center">1</td>
                              <td class="text-center">{{$factor->order_amount}} ریال</td>
                              <td class="text-center">
                                 @if($factor->pay_status == 0)
                                 <span class="badge bg-light-danger">پرداخت نشده</span>
                                 @else
                                    <span class="badge bg-light-success">پرداخت شده</span>
                                 @endif
                              </td>
                              @if($factor->pay_date)
                                 <td class="text-center">{{$factor->pay_date_date}}</td>
                                 <td class="text-center">{{$factor->pay_date_time}}</td>
                              @else
                              <td class="text-center">--</td>
                              <td class="text-center">--</td>
                              @endif
                           </tr>

                           </tbody>
                        </table>
                     </div>
                     <div class="text-start">
                        <hr class="mb-2 mt-1 border-secondary border-opacity-50">
                     </div>
                  </div>
                  @if($factor->pay_status === 1)
                  <div class="col-12">
                     <div class="invoice-total mr-auto">
                        <div class="row">
                           <div class="col-6"><p class="text-muted mb-2 text-start">وضعیت تسویه :</p></div>
                           <div class="col-6 text-end">
                              @if($factor->settlement_status === 0)
                              <p class="mb-2 text-end badge bg-light-danger">درخواست نشده</p>
                              @elseif($factor->settlement_status === 1)
                                 <p class="mb-2 text-end badge bg-light-warning">درخواست شده - در انتظار پرداخت</p>
                              @else
                                 <p class="mb-2 text-end badge bg-light-success">تسویه شده</p>
                              @endif
                           </div>
                           @if($factor->settlement_status === 1 && $settlement)
                              <div class="col-6"><p class="text-muted mb-2 text-start">زمان درخواست تسویه :</p></div>
                              <div class="col-6"><p class="mb-2 text-end">{{$settlement->req_date}} ساعت {{$settlement->req_time}} </p></div>
                           @endif
                           @if($factor->settlement_status === 2 && $settlement)
                              <div class="col-6"><p class="text-muted mb-2 text-start">زمان تسویه :</p></div>
                              <div class="col-6"><p class="mb-2 text-end">{{$settlement->pay_date_date}} ساعت {{$settlement->pay_date_time}} </p></div>
                           @endif
                        </div>
                     </div>
                  </div>
                  @endif
                  @if($factor->pay_status === 1 && $factor->settlement_status === 0)
                  <form action="#" method="post" class="col-12 text-end d-print-none">
                     <a href="/vendors/settlementRequest/{{$factor->id}}" class="btn btn-outline-primary btn-print-invoice">درخواست تسویه</a>
{{--                     <button class="btn btn-outline-primary btn-print-invoice">درخواست تسویه</button>--}}
                  </form>
                  @endif
               </div>
            </div>
         </div>
      </div>
   </div>
@endsection
