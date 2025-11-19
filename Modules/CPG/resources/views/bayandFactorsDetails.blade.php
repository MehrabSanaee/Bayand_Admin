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
   <div class="row">
      <div class="col-sm-12">

         <div class="card">
            <div class="card-body">
               <div class="row g-3">
                  <div class="col-12">
                     <div class="row align-items-center g-3">
                        <div class="col-sm-6">
                          <h5>فاکتور {{$factor->factor_num}} 
                                    @if($factor->settlement_status === 'not_settlement')
                                       <span class="badge bg-light-danger" style="font-size: 14px;">درخواست نشده</span>
                                    @elseif($factor->settlement_status === 'pending')
                                       <span class="badge bg-light-warning" style="font-size: 14px;">درخواست شده - در انتظار پرداخت</span>
                                    @elseif($factor->settlement_status === 'settled')
                                       <span class="badge bg-light-success" style="font-size: 14px;">تسویه شده</span>
                                    @elseif($factor->settlement_status === 'rejected')
                                       <span class="badge bg-light-danger" style="font-size: 14px;">نیاز به اصلاح</span>
                                    @else
                                       <span class="badge bg-light-secondary" style="font-size: 14px;">نامشخص</span>
                                    @endif
                          </h5>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                           <h6>امروز: <span class="text-muted f-w-400">{{$factor->now}}</span>
                           </h6>
                        </div>
                     </div>
                  </div>
                  <div class="col-sm-6">
                     <div class="border rounded p-3">
                        <h6 class="mb-2">اطلاعات کاربری:</h6>
                      <p class="mb-1">نام کاربر: <b>{{$user->fname}} {{$user->lname}}</b></p>
                        <p class="mb-1">کد ملی: <b>{{$user->national_id}}</b></p>
                        <p class="mb-1">شماره موبایل: <b>{{$user->phone}}</b></p>
                       </div>
                  </div>
                  <div class="col-sm-6">
                     <div class="border rounded p-3">
                        <h6 class="mb-2">اطلاعات فاکتور:</h6>
                        <p class="mb-1">شماره فاکتور: <b>{{$factor->factor_num}}</b></p>

                        <p class="mb-1">تاریخ صدور فاکتور: <b>{{$factor->created_date}}</b></p>
                        <p class="mb-1">بابت:  <b>{{$factor->about}}</b></p>
                     </div>
                  </div>
                 
                  <div class="col-12">
                     <div class="table-responsive">
                        <table class="table table-hover mb-0">
                           <thead>
                           <tr>
                              <th class="text-center">#</th>
                              <th class="text-center">مبلغ پرداختی از بایند (ریال)</th>
                              <th class="text-center">مبلغ کل فاکتور (ریال)</th>
                              <th class="text-center">وضعیت پرداخت</th>
                              <th class="text-center">زمان پرداخت</th>
                              <th class="text-center">وضعیت تسویه</th>
                              <th class="text-center">عملیات</th>
                           </tr>
                           </thead>
                           <tbody>
                           <tr>
                              <td class="text-center">1</td>
                              <td class="text-center">{{$factor->factor_amount}} ریال</td>
                              <td class="text-center">{{$factor->loan_amount}} ریال</td>

                              <td class="text-center">
                                 @if($factor->pay_status === 'not_pay')
                                 <span class="badge bg-light-danger">پرداخت نشده</span>
                                 @else
                                    <span class="badge bg-light-success">پرداخت شده</span>
                                 @endif
                              </td>
                              @if($factor->pay_status === 'paid')
                              <td class="text-center">{{$factor->pay_time}}</td>
                              @else
                              <td class="text-center">--</td>
                              @endif
                              <td class="text-center">
                                 @if($factor->pay_status === 'paid')
                                    @if($factor->settlement_status === 'not_settlement')
                                       <span class="badge bg-light-danger">درخواست نشده</span>
                                    @elseif($factor->settlement_status === 'pending')
                                       <span class="badge bg-light-warning">درخواست شده - در انتظار پرداخت</span>
                                    @elseif($factor->settlement_status === 'settled')
                                       <span class="badge bg-light-success">تسویه شده</span>
                                    @elseif($factor->settlement_status === 'rejected')
                                       <span class="badge bg-light-danger">نیاز به اصلاح</span>
                                    @else
                                       <span class="badge bg-light-secondary">نامشخص</span>
                                    @endif
                                 @else
                                    <span class="badge bg-light-secondary">امکان درخواست تسویه بعد از پرداخت کاربر</span>
                                 @endif
                              </td>
                                
                                <td class="text-center">
                                 @if($factor->pay_status === 'paid' && $factor->settlement_status === 'not_settlement')
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#settlementModal">
                                       <i class="ph-duotone ph-paper-plane-tilt me-1"></i>
                                       درخواست تسویه
                                    </button>
                                 @elseif($factor->pay_status === 'paid' && $factor->settlement_status === 'pending')
                                    <span class="text-muted small">در انتظار پرداخت</span>
                                 @elseif($factor->pay_status === 'paid' && $factor->settlement_status === 'settled')
                                    <span class="text-success small">تسویه شده</span>
                                 @else
                                 <button type="button" class="btn btn-sm btn-outline-primary" disabled>
                                       <i class="ph-duotone ph-paper-plane-tilt me-1"></i>
                                       درخواست تسویه
                                    </button>
                                 @endif
                                </td>
                           </tr>

                           </tbody>
                        </table>
                     </div>
                     <div class="text-start">
                        @if($factor->settlement_status === 'rejected')
                           <div class="alert alert-danger d-flex align-items-center" role="alert">
                              <i class="ph-duotone ph-danger-circle me-2"></i>
                              <div>درخواست تسویه شما به دلیل "{{$factor->reject_reason}}" رد شده است. لطفا فایل اصلاح‌شده را بارگذاری کنید.</div>
                           </div>
                        @endif
                        
                        <hr class="mb-2 mt-1 border-secondary border-opacity-50">
                        
                     </div>
                     <div class="text-start">
                        <hr class="mb-2 mt-1 border-secondary border-opacity-50">
                     </div>
                  </div>
                  
                  @if($factor->pay_status === 'paid' && $settlement && isset($factor->settlement_status))
                  <div class="col-12">
                     <div class="invoice-total mr-auto border rounded p-3" style="max-width: 50% !important; ">
                        <div class="row ">
                           <p><b>اطلاعات تسویه:</b></p>
                           @if($factor->settlement_status === 'pending')
                              <div class="col-6"><p class="text-muted mb-2 text-start">زمان درخواست تسویه :</p></div>
                              <div class="col-6"><p class="mb-2 text-end"><b>{{$settlement->req_date}} ساعت {{$settlement->req_time}} </b></p></div>
                              <div class="col-6"><p class="text-muted mb-2 text-start">کمیسیون ({{$factor->commission_percent}}%) :</p></div>
                              <div class="col-6"><p class="mb-2 text-end"><b>{{$factor->commission_amount}} ریال</b></p></div>
                              <div class="col-6"><p class="text-muted mb-2 text-start">مالیات بر ارزش افزوده :</p></div>
                              <div class="col-6"><p class="mb-2 text-end"><b>{{$factor->vat_amount}} ریال</b></p></div>
                              <div class="col-6"><p class="text-muted mb-2 text-start">مبلغ قابل پرداخت پس از کسورات :</p></div>
                              <div class="col-6"><p class="mb-2 text-end"><b>{{$factor->payable_after_commission_and_vat}} ریال</b></p></div>
                           @endif
                           @if($factor->settlement_status === 'settled')
                              <div class="col-6"><p class="text-muted mb-2 text-start">زمان درخواست تسویه :</p></div>
                              <div class="col-6"><p class="mb-2 text-end"><b>{{$settlement->req_date}} ساعت {{$settlement->req_time}} </b></p></div>
                              <div class="col-6"><p class="text-muted mb-2 text-start">کمیسیون ({{$factor->commission_percent}}%) :</p></div>
                              <div class="col-6"><p class="mb-2 text-end"><b>{{$factor->commission_amount}} ریال</b></p></div>
                              <div class="col-6"><p class="text-muted mb-2 text-start">مالیات بر ارزش افزوده:</p></div>
                              <div class="col-6"><p class="mb-2 text-end"><b>{{$factor->vat_amount}} ریال</b></p></div>
                              <div class="col-6"><p class="text-muted mb-2 text-start">مبلغ قابل پرداخت پس از کسورات :</p></div>
                              <div class="col-6"><p class="mb-2 text-end"><b>{{$factor->payable_after_commission_and_vat}} ریال</b></p></div>
                              <div class="col-6"><p class="text-muted mb-2 text-start">زمان تسویه :</p></div>
                              <div class="col-6"><p class="mb-2 text-end"><b>{{$settlement->pay_date_date}} ساعت {{$settlement->pay_date_time}} </b></p></div>
                              <div class="col-6"><p class="text-muted mb-2 text-start">کد پیگیری تسویه :</p></div>
                              <div class="col-6"><p class="mb-2 text-end"><b>{{$factor->tracking_code}} </b></p></div>
                           @endif
                        </div>
                     </div>
                  </div>
                  @endif

                  @if($factorDocs)
                  <div class="col-6">
                     <div class="border rounded p-3" style="min-height: 450px;">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                           <h6 class="mb-0">فایل های فاکتور:</h6>
                           @if($factorDocs)
                           <a href="{{ route('vendors.downloadFactorDoc', ['factorId' => $factor->id]) }}" class="btn btn-sm btn-outline-primary">
                              <i class="ph-duotone ph-download me-1"></i>
                              دانلود
                           </a>
                           @endif
                        </div>
                        @if($factor->settlement_status === 'rejected')
                        @if($factorDocs)
                        @php
                           $fileExtension = strtolower(pathinfo($factorDocs->file, PATHINFO_EXTENSION));
                           $filePath = asset('uploads/factor_docs/' . basename($factorDocs->file));
                        @endphp
                        <div class="mb-3" style="height: 100%; max-height: 250px;">
                           <label class="form-label">فایل فعلی فاکتور</label>
                           <div class="border rounded p-2">
                              @if(in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                              <div class="text-center" style="height: 100%;">
                                 <img src="{{ $filePath }}" alt="فایل فاکتور" class="img-fluid" style="max-height: 300px; max-width: 100%;">
                                 
                              </div>
                              @elseif($fileExtension === 'pdf')
                              <div class="text-center" style="height: 100%;">
                                 <iframe src="{{ $filePath }}" width="100%" height="400" style="border: 1px solid #ddd; border-radius: 5px;"></iframe>
                                 
                                 </div>
                              </div>
                              @else
                              <div class="text-center p-3">
                                 <i class="ph-duotone ph-file-text f-32 text-muted"></i>
                                 <p class="mt-2 text-muted">پیش نمایش این نوع فایل در دسترس نیست ({{ strtoupper($fileExtension) }})</p>
                                 <a href="{{ $filePath }}" class="btn btn-sm btn-outline-primary" target="_blank" download>
                                    <i class="ph-duotone ph-download me-1"></i>
                                    دانلود فایل
                                 </a>
                              </div>
                              @endif
                           </div>
                        </div>
                        @endif
                        <form action="{{ route('vendors.uploadFactorDoc', ['factorId' => $factor->id]) }}" method="POST" enctype="multipart/form-data">
                           @csrf
                           <div class="mb-2">
                              <label class="form-label">بارگذاری مجدد فایل فاکتور</label>
                              <div class="dropzone" data-input-id="factor_file_input" style="border: 2px dashed #ced4da; border-radius: 8px; padding: 24px; text-align: center; cursor: pointer; background: #fafafa;">
                                 <i class="ph-duotone ph-upload-simple f-24 d-block mb-2"></i>
                                 <div class="text-muted">فایل را اینجا رها کنید یا برای انتخاب کلیک کنید</div>
                                 <div class="text-muted small mt-1">فرمت‌های مجاز: PDF, JPG, JPEG, PNG (حداکثر 5MB)</div>
                                 <div class="preview mt-3" id="preview_factor_file_input" style="display:none;"></div>
                              </div>
                              <input type="file" id="factor_file_input" name="factor_file" accept=".pdf,.jpg,.jpeg,.png" class="d-none" required>
                           </div>
                           <button type="submit" class="btn btn-sm btn-primary">
                              <i class="ph-duotone ph-upload-simple me-1"></i>
                              ارسال فایل فاکتور
                           </button>
                        </form>
                        @else
                       
                        
                        <div class="mt-3" style="height: 100%; max-height: 250px;">
                           @php
                              $fileExtension = strtolower(pathinfo($factorDocs->file, PATHINFO_EXTENSION));
                              $filePath = asset('uploads/factor_docs/' . basename($factorDocs->file));
                           @endphp
                           
                           @if(in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                              <!-- نمایش تصاویر -->
                              <div class="text-center" style="height: 100%;">
                                 <img src="{{ $filePath }}" alt="فایل فاکتور" class="img-fluid" style="max-height: 100%; max-width: 100%;">
                                 
                              </div>
                           @elseif($fileExtension === 'pdf')
                              <!-- نمایش PDF -->
                              <div class="text-center" style="height: 100%;">
                                 <iframe src="{{ $filePath }}" width="100%" height="500" style="border: 1px solid #ddd; border-radius: 5px;"></iframe>
                                 
                              </div>
                           @endif
                        </div>
                        @endif
                     </div>
                  </div>
                  @endif
                  
                  @if($settlement)
                  <div class="col-6">
                     <div class="border rounded p-3" style="min-height: 450px;">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                           <h6 class="mb-0">فایل رسید تحویل کالا/خدمات به مشتری:</h6>
                           @if($settlement && !empty($settlement->file))
                           <a href="{{ route('vendors.downloadSettlementReceipt', ['factorId' => $factor->id]) }}" class="btn btn-sm btn-outline-primary">
                              <i class="ph-duotone ph-download me-1"></i>
                              دانلود
                           </a>
                           @endif
                        </div>
                        @if($factor->settlement_status === 'rejected')
                        @if($settlement && !empty($settlement->file))
                        @php
                           $receiptFileExtension = strtolower(pathinfo($settlement->file, PATHINFO_EXTENSION));
                           $receiptFilePath = asset('uploads/settlement_receipts/' . $settlement->file);
                        @endphp
                        <div class="mb-3">
                           <label class="form-label">رسید فعلی بارگذاری‌شده</label>
                           <div class="border rounded p-2">
                              @if(in_array($receiptFileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                              <div class="text-center" style="height: 100%;">
                                 <img src="{{ $receiptFilePath }}" alt="فایل رسید" class="img-fluid" style="max-height: 300px; max-width: 100%;">
                                 
                              </div>
                              @elseif($receiptFileExtension === 'pdf')
                              <div class="text-center" style="height: 100%;">
                                 <iframe src="{{ $receiptFilePath }}" width="100%" height="400" style="border: 1px solid #ddd; border-radius: 5px;"></iframe>
                                 
                              </div>
                              @else
                              <div class="text-center p-3">
                                 <i class="ph-duotone ph-file-text f-32 text-muted"></i>
                                 <p class="mt-2 text-muted">پیش نمایش این نوع فایل در دسترس نیست ({{ strtoupper($receiptFileExtension) }})</p>
                                 <a href="{{ $receiptFilePath }}" class="btn btn-sm btn-outline-primary" target="_blank" download>
                                    <i class="ph-duotone ph-download me-1"></i>
                                    دانلود فایل
                                 </a>
                              </div>
                              @endif
                           </div>
                        </div>
                        @endif
                        <form action="/vendors/settlementReceipt/{{$factor->id}}" method="POST" enctype="multipart/form-data">
                           @csrf
                           <div class="mb-2">
                              <label class="form-label">بارگذاری مجدد رسید</label>
                              <div class="dropzone" data-input-id="receipt_file_input" style="border: 2px dashed #ced4da; border-radius: 8px; padding: 24px; text-align: center; cursor: pointer; background: #fafafa;">
                                 <i class="ph-duotone ph-upload-simple f-24 d-block mb-2"></i>
                                 <div class="text-muted">فایل را اینجا رها کنید یا برای انتخاب کلیک کنید</div>
                                 <div class="text-muted small mt-1">فرمت‌های مجاز: PDF, JPG, JPEG, PNG (حداکثر 5MB)</div>
                                 <div class="preview mt-3" id="preview_receipt_file_input" style="display:none;"></div>
                              </div>
                              <input type="file" id="receipt_file_input" name="receipt_file" accept=".pdf,.jpg,.jpeg,.png" class="d-none" required>
                           </div>
                           <button type="submit" class="btn btn-sm btn-primary">
                              <i class="ph-duotone ph-upload-simple me-1"></i>
                              ارسال فایل رسید
                           </button>
                        </form>
                        @else
                        <div class="mt-3">
                           @php
                              $receiptFileExtension = strtolower(pathinfo($settlement->file, PATHINFO_EXTENSION));
                              $receiptFilePath = asset('uploads/settlement_receipts/' . $settlement->file);
                           @endphp
                           
                           @if(in_array($receiptFileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                              <!-- نمایش تصاویر رسید -->
                              <div class="text-center" >
                                 <img src="{{ $receiptFilePath }}" alt="فایل رسید تسویه" class="img-fluid" style="max-height: 400px; max-width: 100%;">
                                 
                              </div>
                           @elseif($receiptFileExtension === 'pdf')
                              <!-- نمایش PDF رسید -->
                              <div class="text-center" >
                                 <iframe src="{{ $receiptFilePath }}" width="100%" height="500" style="border: 1px solid #ddd; border-radius: 5px;"></iframe>
                                 
                              </div>
                          
                           @endif
                        </div>
                        @endif
                     </div>
                  </div>
                  @endif
               </div>
            </div>
         </div>
      </div>
   </div>
@endsection

<!-- Modal -->
<div class="modal fade" id="settlementModal" tabindex="-1" aria-labelledby="settlementModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="/vendors/settlementReceipt/{{$factor->id}}" method="POST" enctype="multipart/form-data" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title" id="settlementModalLabel">ارسال رسید تسویه</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="receipt_file" class="form-label">فایل رسید را انتخاب کنید:</label>
          <input class="form-control" type="file" id="receipt_file" name="receipt_file" required>
        </div>
        <div class="mb-2">
          <a href="{{ $sampleSettlementPdfUrl ?? asset('files/settlement-receipt-sample.pdf') }}" download class="btn btn-link p-0">
            <i class="ph-duotone ph-download me-1"></i>
            دانلود فایل PDF نمونه رسید
          </a>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
        <button type="submit" class="btn btn-primary" id="settlement-submit-btn">
          <span id="settlement-btn-text">ارسال درخواست تسویه</span>
          <span id="settlement-btn-loader" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    var form = document.querySelector('#settlementModal form');
    var submitBtn = document.getElementById('settlement-submit-btn');
    var btnText = document.getElementById('settlement-btn-text');
    var btnLoader = document.getElementById('settlement-btn-loader');
    if(form && submitBtn && btnText && btnLoader) {
      form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        btnText.classList.add('d-none');
        btnLoader.classList.remove('d-none');
      });
    }
  });
</script>
<script>
  // Drag & Drop handler for simple dropzones
  document.addEventListener('DOMContentLoaded', function() {
    var zones = document.querySelectorAll('.dropzone');
    zones.forEach(function(zone){
      var inputId = zone.getAttribute('data-input-id');
      var fileInput = document.getElementById(inputId);
      var preview = document.getElementById('preview_' + inputId);
      if(!fileInput) return;

      function highlight(e){ e.preventDefault(); e.stopPropagation(); zone.style.background = '#f1f3f5'; }
      function unhighlight(e){ e.preventDefault(); e.stopPropagation(); zone.style.background = '#fafafa'; }

      ['dragenter','dragover'].forEach(function(name){ zone.addEventListener(name, highlight); });
      ['dragleave','drop'].forEach(function(name){ zone.addEventListener(name, unhighlight); });

      zone.addEventListener('drop', function(e){
        e.preventDefault();
        if(e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length){
          fileInput.files = e.dataTransfer.files;
          renderPreview(fileInput.files[0], preview);
        }
      });

      zone.addEventListener('click', function(){ fileInput.click(); });

      fileInput.addEventListener('change', function(){
        if(fileInput.files && fileInput.files[0]){
          renderPreview(fileInput.files[0], preview);
        }
      });
    });

    function renderPreview(file, previewEl){
      if(!previewEl) return;
      previewEl.innerHTML = '';
      if(!file) { previewEl.style.display = 'none'; return; }

      var fileType = (file.type || '').toLowerCase();
      var isImage = fileType.startsWith('image/');
      var isPdf = fileType === 'application/pdf';
      var reader = new FileReader();

      if(isImage){
        reader.onload = function(e){
          var img = document.createElement('img');
          img.src = e.target.result;
          img.alt = 'پیش D F F F نمایش فایل';
          img.style.maxHeight = '320px';
          img.style.maxWidth = '100%';
          img.className = 'img-fluid';
          previewEl.appendChild(img);
          previewEl.style.display = 'block';
        };
        reader.readAsDataURL(file);
      } else if(isPdf){
        var url = URL.createObjectURL(file);
        var iframe = document.createElement('iframe');
        iframe.src = url;
        iframe.width = '100%';
        iframe.height = '400';
        iframe.style.border = '1px solid #ddd';
        iframe.style.borderRadius = '5px';
        previewEl.appendChild(iframe);
        previewEl.style.display = 'block';
      } else {
        var icon = document.createElement('div');
        icon.className = 'text-center p-3';
        icon.innerHTML = '<i class="ph-duotone ph-file-text f-32 text-muted"></i><div class="text-muted small mt-2">پیش نمایش این نوع فایل پشتیبانی نمی‌شود</div>';
        previewEl.appendChild(icon);
        previewEl.style.display = 'block';
      }
    }
  });
</script>
