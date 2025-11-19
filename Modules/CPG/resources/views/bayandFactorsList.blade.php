@extends('cpg::layouts.master')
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
            <div class="row g-2 align-items-center mb-3">
               <div class="col-md-3">
                  <label for="settlementFilter" class="form-label mb-1">وضعیت تسویه</label>
                  <select id="settlementFilter" class="form-select">
                     <option value="all" selected>همه</option>
                     <option value="not_settlement">درخواست نشده</option>
                     <option value="pending">در دست اقدام</option>
                     <option value="rejected">نیاز به اصلاح</option>
                     <option value="settled">تسویه شده</option>
                  </select>
               </div>
               <div class="col-md-3">
                  <label for="paymentFilter" class="form-label mb-1">وضعیت پرداخت</label>
                  <select id="paymentFilter" class="form-select">
                     <option value="all" selected>همه</option>
                     <option value="paid">پرداخت شده</option>
                     <option value="not_pay">پرداخت نشده</option>
                  </select>
               </div>
               <div class="col-md-6">
                  <label for="searchInput" class="form-label mb-1">جستجو</label><br>
                  <input type="text" id="searchInput" style="width: 320px;" class="form-control" placeholder="جستجوی فاکتور ها...">
               </div>
            </div>

            <div class="table-responsive">
               <table class="table table-hover" id="pc-dt-simple">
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
                     <tr data-pay-status="{{$factor->pay_status}}" data-settlement-status="{{$factor->settlement_status}}">
                        <td class="text-center">{{$factor->factor_num}}</td>
                        <td class="text-center">{{$factor->user->fname}} {{$factor->user->lname}} </td>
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
                           @if($factor->settlement_status === 'not_settlement')
                              <span class="badge bg-light-info">درخواست نشده</span>
                           @elseif($factor->settlement_status === 'pending')
                              <span class="badge bg-light-warning">در دست اقدام</span>
                           @elseif($factor->settlement_status === 'settled')
                              <span class="badge bg-light-success">تسویه شده</span>
                           @elseif($factor->settlement_status === 'rejected')
                              <span class="badge bg-light-danger">نیاز به اصلاح</span>
                           @else
                              <span class="badge bg-light-secondary">نامشخص</span>
                           @endif
                        </td>

                        <td class="text-end">
                           <ul class="list-inline mb-0">
                           @if($factor->pay_status === 'not_pay')
                              <li class="list-inline-item">
                                 <button type="button" class="avtar avtar-s btn-link-danger btn-pc-default" style="border:none;" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-factor-id="{{$factor->id}}">
                                    <i class="ti ti-trash f-20"></i>
                                 </button>
                              </li>
                              @endif
                              <li class="list-inline-item">
                                 <a href="/vendors/bayandFactorsDetails/{{$factor->id}}" class="avtar avtar-s btn-link-danger btn-pc-default">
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
      </div>
   </div>

  <!-- Delete Confirmation Modal -->
  <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="confirmDeleteLabel">حذف فاکتور</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          آیا از حذف این فاکتور مطمئن هستید؟
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
          <form id="deleteFactorForm" method="POST" action="#">
            @csrf
            <button type="submit" class="btn btn-danger">حذف</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
  document.addEventListener('DOMContentLoaded', function () {
      var settlementFilter = document.getElementById('settlementFilter');
      var paymentFilter = document.getElementById('paymentFilter');
      var searchInput = document.getElementById('searchInput');

      function normalizeText(text){
         return (text || '').toString().trim();
      }

      function applyFilters(){
         var settlementVal = settlementFilter ? settlementFilter.value : 'all';
         var paymentVal = paymentFilter ? paymentFilter.value : 'all';
         var query = searchInput ? searchInput.value.toLowerCase().trim() : '';

         var rows = document.querySelectorAll('#pc-dt-simple tbody tr');
         rows.forEach(function(row){
            var rowPay = row.getAttribute('data-pay-status') || '';
            var rowSettlement = row.getAttribute('data-settlement-status') || '';

            var matchesSettlement = settlementVal === 'all' || rowSettlement === settlementVal;
            var matchesPayment = paymentVal === 'all' || rowPay === paymentVal;

            var text = row.textContent.toLowerCase();
            var matchesSearch = !query || text.indexOf(query) !== -1;

            if (matchesSettlement && matchesPayment && matchesSearch){
               row.style.display = '';
            } else {
               row.style.display = 'none';
            }
         });
      }

      if (settlementFilter) settlementFilter.addEventListener('change', applyFilters);
      if (paymentFilter) paymentFilter.addEventListener('change', applyFilters);
      if (searchInput) searchInput.addEventListener('input', applyFilters);

      applyFilters();

      var deleteModal = document.getElementById('confirmDeleteModal');
      if (!deleteModal) return;
      deleteModal.addEventListener('show.bs.modal', function (event) {
          var button = event.relatedTarget;
          if (!button) return;
          var factorId = button.getAttribute('data-factor-id');
          var form = document.getElementById('deleteFactorForm');
          if (form && factorId) {
              form.setAttribute('action', '/vendors/bayandFactors/delete/' + factorId);
          }
      });
  });
  </script>

@endsection
