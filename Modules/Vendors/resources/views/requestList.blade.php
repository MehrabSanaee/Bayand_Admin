@extends('dashboard::layouts.master')
@section('title' , 'لیست فاکتور ها')
@section('breadcrumb')
   <div class="page-header">
      <div class="page-block">
         <div class="row align-items-center">
            <div class="col-md-12">
               <ul class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/">خانه</a></li>
                  <li class="breadcrumb-item"><a href="javascript: void(0)">فروشگاه ها</a></li>
                  <li class="breadcrumb-item" aria-current="page">لیست درخواست ها</li>
               </ul>
            </div>
            <div class="col-md-12">
               <div class="page-header-title"><h2 class="mb-0">لیست درخواست ها</h2></div>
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
                            <span class="d-flex align-items-center gap-2">همه درخواست ها
                                <span class="avtar rounded-circle bg-light-primary">{{count($request)}}</span>
                            </span>
                  </button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="analytics-tab-2" data-bs-toggle="tab"
                          data-bs-target="#analytics-tab-2-pane" type="button" role="tab"
                          aria-controls="analytics-tab-2-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2">درخواست های تسویه شده
                                <span class="avtar rounded-circle bg-light-success">{{$request->where('status' , 2)->count()}}</span>
                            </span>
                  </button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="analytics-tab-3" data-bs-toggle="tab"
                          data-bs-target="#analytics-tab-3-pane" type="button" role="tab"
                          aria-controls="analytics-tab-3-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2">درخواست های تسویه نشده
                                <span class="avtar rounded-circle bg-light-danger">{{$request->where('status' , 1)->count()}}</span>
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
                           <th class="text-center">شناسه فاکتور</th>
                           <th class="text-center">درخواست کننده</th>
                           <th class="text-center">تاریخ درخواست</th>
                           <th class="text-center">مبلغ درخواست</th>
                           <th class="text-center">وضعیت تسویه</th>
                           <th class="text-center">تاریخ تسویه</th>
                           <th class="text-center">کد پیگیری</th>
                           <th class="text-end">عملیات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($request as $item)
                           <tr>
                              <td class="text-center">{{$item->factor->factor_num}}</td>
                              <td class="text-center">{{$item->vendor}}</td>
                              <td class="text-center">{{$item->request_date}}</td>
                               <td class="text-center">{{number_format($item->factor->order_amount)}} ریال</td>

                               <td class="text-center">
                                 @if($item->status === 2)
                                    <span class="badge bg-light-success">تسویه شده</span>
                                 @else
                                    <span class="badge bg-light-danger">تسویه نشده</span>
                                 @endif
                              </td>

                               @if($item->status === 2 && $item->pay_date !== null)
                               <td class="text-center">{{$item->pay_date}}</td>
                               @else
                                   <td class="text-center">--</td>
                               @endif

                               @if($item->status === 2 && $item->tracking_code !== null)
                                   <td class="text-center">{{$item->tracking_code}}</td>
                               @else
                                   <td class="text-center">--</td>
                               @endif


                               <td class="text-end">
                                 <ul class="list-inline mb-0">
                                    <li class="list-inline-item">
                                        @if($item->status === 2 && $item->pay_date !== null)
                                            <a href="#" class="avtar avtar-s btn-link-danger btn-pc-default">
                                                <i class="ti ti-alert-circle f-20"></i>
                                            </a>
                                        @else
                                            <a href="#" class="avtar avtar-s btn-link-success btn-pc-default" data-request-id="{{ $item->id }}">
                                                <i class="ti ti-check f-20"></i>
                                            </a>
                                        @endif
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
                            <th class="text-center">شناسه فاکتور</th>
                            <th class="text-center">درخواست کننده</th>
                            <th class="text-center">تاریخ درخواست</th>
                            <th class="text-center">مبلغ درخواست</th>
                            <th class="text-center">وضعیت تسویه</th>
                            <th class="text-center">تاریخ تسویه</th>
                            <th class="text-center">کد پیگیری</th>
                            <th class="text-end">عملیات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if($request->where('status' , 2)->count() > 0)
                            @foreach($request as $item)
                                @if($item->status === 2)
                                <tr>
                                    <td class="text-center">{{$item->factor->factor_num}}</td>
                                    <td class="text-center">{{$item->vendor}}</td>
                                    <td class="text-center">{{$item->request_date}}</td>
                                    <td class="text-center">{{number_format($item->factor->order_amount)}} ریال</td>

                                    <td class="text-center">
                                        @if($item->status === 2)
                                            <span class="badge bg-light-success">تسویه شده</span>
                                        @else
                                            <span class="badge bg-light-danger">تسویه نشده</span>
                                        @endif
                                    </td>

                                    @if($item->status === 2 && $item->pay_date !== null)
                                        <td class="text-center">{{$item->pay_date}}</td>
                                    @else
                                        <td class="text-center">--</td>
                                    @endif

                                    @if($item->status === 2 && $item->tracking_code !== null)
                                        <td class="text-center">{{$item->tracking_code}}</td>
                                    @else
                                        <td class="text-center">--</td>
                                    @endif


                                    <td class="text-end">
                                        <ul class="list-inline mb-0">
                                            <li class="list-inline-item">
                                                @if($item->status === 2 && $item->pay_date !== null)
                                                    <a href="#" class="avtar avtar-s btn-link-danger btn-pc-default">
                                                        <i class="ti ti-alert-circle f-20"></i>
                                                    </a>
                                                @else
                                                    <a href="#" class="avtar avtar-s btn-link-success btn-pc-default">
                                                        <i class="ti ti-check f-20"></i>
                                                    </a>
                                                @endif
                                            </li>
                                        </ul>
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                        @else
                           <tr>
                              <td colspan="8" class="text-center">
                                 <h6 class="text-center">درخواستی وجود ندارد</h6>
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
                              <th class="text-center">شناسه فاکتور</th>
                              <th class="text-center">درخواست کننده</th>
                              <th class="text-center">تاریخ درخواست</th>
                              <th class="text-center">مبلغ درخواست</th>
                              <th class="text-center">وضعیت تسویه</th>
                              <th class="text-center">تاریخ تسویه</th>
                              <th class="text-center">کد پیگیری</th>
                              <th class="text-end">عملیات</th>
                          </tr>
                          </thead>
                          <tbody>
                          @if($request->where('status' , 1)->count() > 0)
                              @foreach($request as $item)
                                  @if($item->status === 1)
                                      <tr>
                                          <td class="text-center">{{$item->factor->factor_num}}</td>
                                          <td class="text-center">{{$item->vendor}}</td>
                                          <td class="text-center">{{$item->request_date}}</td>
                                          <td class="text-center">{{number_format($item->factor->order_amount)}} ریال</td>

                                          <td class="text-center">
                                              @if($item->status === 2)
                                                  <span class="badge bg-light-success">تسویه شده</span>
                                              @else
                                                  <span class="badge bg-light-danger">تسویه نشده</span>
                                              @endif
                                          </td>

                                          @if($item->status === 2 && $item->pay_date !== null)
                                              <td class="text-center">{{$item->pay_date}}</td>
                                          @else
                                              <td class="text-center">--</td>
                                          @endif

                                          @if($item->status === 2 && $item->tracking_code !== null)
                                              <td class="text-center">{{$item->tracking_code}}</td>
                                          @else
                                              <td class="text-center">--</td>
                                          @endif


                                          <td class="text-end">
                                              <ul class="list-inline mb-0">
                                                  <li class="list-inline-item">
                                                      @if($item->status === 2 && $item->pay_date !== null)
                                                          <a href="#" class="avtar avtar-s btn-link-danger btn-pc-default">
                                                              <i class="ti ti-alert-circle f-20"></i>
                                                          </a>
                                                      @else
                                                          <a href="#" class="avtar avtar-s btn-link-success btn-pc-default">
                                                              <i class="ti ti-check f-20"></i>
                                                          </a>
                                                      @endif
                                                  </li>
                                              </ul>
                                          </td>
                                      </tr>
                                  @endif
                              @endforeach
                          @else
                              <tr>
                                  <td colspan="8" class="text-center">
                                      <h6 class="text-center">درخواستی وجود ندارد</h6>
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
   <!-- Modal -->
   <div class="modal fade" id="trackingCodeModal" tabindex="-1" aria-labelledby="trackingCodeModalLabel" aria-hidden="true">
       <div class="modal-dialog">
           <div class="modal-content">
               <div class="modal-header">
                   <h5 class="modal-title" id="trackingCodeModalLabel">تسویه حساب با فروشگاه</h5>
                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <form id="trackingCodeForm">
               <div class="modal-body">

                       <div class="mb-3">
                           <label for="trackingCode" class="form-label">کد پیگیری پرداخت به کاربر را وارد نمایید</label>
                           <input type="text" class="form-control" id="trackingCode" name="trackingCode" required>
                           <input type="hidden" id="requestId" name="requestId">
                       </div>

               </div>
               <div class="modal-footer">
                   <button type="submit" class="btn btn-success">تسویه</button>
                   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">بستن</button>
               </div>
               </form>
           </div>
       </div>
   </div>
@endsection

@section('customJS')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
    const modal = new bootstrap.Modal(document.getElementById('trackingCodeModal'));

    document.querySelectorAll('.btn-link-success').forEach(button => {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            const requestId = this.getAttribute('data-request-id');
            document.getElementById('requestId').value = requestId;
            modal.show();
        });
    });

    document.getElementById('trackingCodeForm').addEventListener('submit', function (event) {
        event.preventDefault();
        const formData = new FormData(this);

        fetch('/vendors/updateTrackingCode', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            console.log(data);
            if (data.success) {
                modal.hide();
                // Optionally, reload the page or update the table row
                location.reload();
            } else {
                alert('Failed to update tracking code.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the tracking code.');
        });
    });
});

    </script>
@endsection
