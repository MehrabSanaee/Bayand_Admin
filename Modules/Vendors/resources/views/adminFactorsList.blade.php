@extends('dashboard::layouts.master')
@section('title' , 'لیست فاکتور های بایند')
@section('breadcrumb')
   <div class="page-header">
      <div class="page-block">
         <div class="row align-items-center">
            <div class="col-md-12">
               <ul class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">خانه</a></li>
                  <li class="breadcrumb-item"><a href="javascript: void(0)">فاکتور ها</a></li>
                  <li class="breadcrumb-item" aria-current="page">لیست فاکتور ها</li>
               </ul>
            </div>
            <div class="col-md-12">
               <div class="page-header-title"><h2 class="mb-0">لیست فاکتور های بایند</h2></div>
            </div>
            @if(session()->has('success'))
            <div class="toast text-white bg-success fade show" style="position: absolute; left: 45px;" role="alert" aria-live="assertive" aria-atomic="true">
               <div class="d-flex">
                  <div class="toast-body"> {{ session('success') }}</div>
                  <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
               </div>
            </div>
            @endif
         </div>
      </div>
   </div>
@endsection

@section('content')
   <div class="col-12">
      <div class="card">
         <div class="card-body">
            <ul class="nav nav-tabs invoice-tab border-bottom mb-0" id="myTab" role="tablist">
               <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="analytics-tab-1" data-bs-toggle="tab"
                          data-bs-target="#analytics-tab-1-pane" type="button" role="tab"
                          aria-controls="analytics-tab-1-pane" aria-selected="true">
                            <span class="d-flex align-items-center gap-2">همه فاکتور ها
                                <span class="avtar rounded-circle bg-light-primary">{{count($factors)}}</span>
                            </span>
                  </button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="analytics-tab-2" data-bs-toggle="tab"
                          data-bs-target="#analytics-tab-2-pane" type="button" role="tab"
                          aria-controls="analytics-tab-2-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2">فاکتور ها پرداخت شده
                                <span class="avtar rounded-circle bg-light-success">{{$factors->where('pay_status' , 'paid')->count()}}</span>
                            </span>
                  </button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="analytics-tab-3" data-bs-toggle="tab"
                          data-bs-target="#analytics-tab-3-pane" type="button" role="tab"
                          aria-controls="analytics-tab-3-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2">فاکتور های پرداخت نشده
                                <span class="avtar rounded-circle bg-light-danger">{{$factors->where('pay_status' , 'not_pay')->count()}}</span>
                            </span>
                  </button>
               </li>

               <input type="text" id="searchInput" style="width: auto; position: absolute; left: 25px;" class="form-control" placeholder="جستجوی فاکتور ها...">
            </ul>
            <div class="tab-content" id="myTabContent">
               <div class="tab-pane fade show active" id="analytics-tab-1-pane" role="tabpanel"
                    aria-labelledby="analytics-tab-1" tabindex="0">
                  <div class="table-responsive">
                     <table class="table table-hover" id="pc-dt-simple-1">
                        <thead>
                        <tr>
                           <th class="text-center">شماره فاکتور</th>
                           <th class="text-center">نام کاربر</th>
                           <th class="text-center">موبایل کاربر</th>
                           <th class="text-center">مبلغ فاکتور</th>
                           <th class="text-center">تاریخ فاکتور</th>
                           <th class="text-center">وضعیت پرداخت</th>
                           <th class="text-center">وضعیت تسویه</th>
                           <th class="text-end">عملیات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($factors as $factor)
                           <tr @if($factor->deleted == 1) style="background-color: rgba(255,0,0, .1);" @endif>
                              <td class="text-center">{{$factor->factor_num}}</td>
                              <td class="text-center">{{$factor->user->fname}} {{$factor->user->lname}}</td>
                              <td class="text-center">{{$factor->user->phone}} </td>
                              <td class="text-center">{{$factor->factor_amount}}</td>
                              <td class="text-center">{{$factor->date}}</td>
 
                              <td class="text-center">
                                 @if($factor->pay_status !== 'not_pay')
                                    <span class="badge bg-light-success">پرداخت شده</span>
                                 @else
                                    <span class="badge bg-light-danger">پرداخت نشده</span>
                                 @endif
                              </td>

                              <td class="text-center">
                              @if($factor->deleted === 0)
                                 @if($factor->settlement_status === 'not_settlement')
                                    <span class="badge bg-light-danger">درخواست نشده</span>
                                 @elseif($factor->settlement_status === 'pending')
                                    <span class="badge bg-light-warning">در دست اقدام</span>
                                 @else
                                    <span class="badge bg-light-success">تسویه شده</span>
                                 @endif
                              @else
                              <span class="badge bg-light-danger">حذف شده</span>
                              @endif
                              </td>

                              <td class="text-end">
                                 <ul class="list-inline mb-0">
                                    <li class="list-inline-item">
                                       <a href="/vendors/factorDetails/{{$factor->id}}" class="avtar avtar-s btn-link-danger btn-pc-default">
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
                           <th class="text-center">شماره فاکتور</th>
                           <th class="text-center">کدملی کاربر</th>
                           <th class="text-center">موبایل کاربر</th>
                           <th class="text-center">مبلغ فاکتور</th>
                           <th class="text-center">تاریخ فاکتور</th>
                           <th class="text-center">وضعیت پرداخت</th>
                           <th class="text-center">وضعیت تسویه</th>
                           <th class="text-end">عملیات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if($factors->where('pay_status' , 'paid')->count() > 0)
                        @foreach($factors as $factor)
                           @if($factor->pay_status === 'paid')
                           <tr @if($factor->deleted == 1) style="background-color: rgba(255,0,0, .1);" @endif>
                              <td class="text-center">{{$factor->factor_num}}</td>
                              <td class="text-center">{{$factor->user->national_id}} </td>
                              <td class="text-center">{{$factor->user->phone}} </td>
                              <td class="text-center">{{$factor->factor_amount}}</td>
                              <td class="text-center">{{$factor->date}}</td>
 
                              <td class="text-center">
                                 @if($factor->pay_status !== 'not_pay')
                                    <span class="badge bg-light-success">پرداخت شده</span>
                                 @else
                                    <span class="badge bg-light-danger">پرداخت نشده</span>
                                 @endif
                              </td>

                              <td class="text-center">
                              @if($factor->deleted === 0)
                                 @if($factor->settlement_status === 'not_settlement')
                                    <span class="badge bg-light-danger">درخواست نشده</span>
                                 @elseif($factor->settlement_status === 'pending')
                                    <span class="badge bg-light-warning">در دست اقدام</span>
                                 @else
                                    <span class="badge bg-light-success">تسویه شده</span>
                                 @endif
                              @else
                              <span class="badge bg-light-danger">حذف شده</span>
                              @endif
                              </td>

                              <td class="text-end">
                                 <ul class="list-inline mb-0">
                                    <li class="list-inline-item">
                                       <a href="/vendors/factorDetails/{{$factor->id}}" class="avtar avtar-s btn-link-danger btn-pc-default">
                                          <i class="ti ti-eye f-20"></i>
                                       </a>
                                    </li>
                                 </ul>
                              </td>
                           </tr>
                           @endif
                        @endforeach
                        @else
                           <tr @if($factor->deleted == 1) style="background-color: rgba(255,0,0, .1);" @endif>
                              <td colspan="8" class="text-center">
                                 <h6 class="text-center">فاکتوری وجود ندارد</h6>
                              </td>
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
                           <th class="text-center">شماره فاکتور</th>
                           <th class="text-center">کدملی کاربر</th>
                           <th class="text-center">موبایل کاربر</th>
                           <th class="text-center">مبلغ فاکتور</th>
                           <th class="text-center">تاریخ فاکتور</th>
                           <th class="text-center">وضعیت پرداخت</th>
                           <th class="text-center">وضعیت تسویه</th>
                           <th class="text-end">عملیات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if($factors->where('pay_status' , 'not_pay')->count() > 0)
                        @foreach($factors as $factor)
                           @if($factor->pay_status === 'not_pay')
                           <tr>
                              <td class="text-center">{{$factor->factor_num}}</td>
                              <td class="text-center">{{$factor->user->national_id}} </td>
                              <td class="text-center">{{$factor->user->phone}} </td>
                              <td class="text-center">{{$factor->factor_amount}}</td>
                              <td class="text-center">{{$factor->date}}</td>
 
                              <td class="text-center">
                                 @if($factor->pay_status !== 'not_pay')
                                    <span class="badge bg-light-success">پرداخت شده</span>
                                 @else
                                    <span class="badge bg-light-danger">پرداخت نشده</span>
                                 @endif
                              </td>

                              <td class="text-center">
                              @if($factor->deleted === 0)
                                 @if($factor->settlement_status === 'not_settlement')
                                    <span class="badge bg-light-danger">درخواست نشده</span>
                                 @elseif($factor->settlement_status === 'pending')
                                    <span class="badge bg-light-warning">در دست اقدام</span>
                                 @else
                                    <span class="badge bg-light-success">تسویه شده</span>
                                 @endif
                              @else
                              <span class="badge bg-light-danger">حذف شده</span>
                              @endif
                              </td>

                              <td class="text-end">
                                 <ul class="list-inline mb-0">
                                    <li class="list-inline-item">
                                       <a href="/vendors/factorDetails/{{$factor->id}}" class="avtar avtar-s btn-link-danger btn-pc-default">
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
                              <td colspan="8" class="text-center">
                                 <h6 class="text-center">فاکتوری وجود ندارد</h6>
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
