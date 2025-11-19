@extends('dashboard::layouts.master')
@section('title' , 'لیست درخواست ایجاد فروشگاه')
@section('breadcrumb')
   <div class="page-header">
      <div class="page-block">
         <div class="row align-items-center">
            <div class="col-md-12">
               <ul class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/">خانه</a></li>
                  <li class="breadcrumb-item"><a href="javascript: void(0)">فروشگاه ها</a></li>
                  <li class="breadcrumb-item" aria-current="page">لیست درخواست ایجاد فروشگاه</li>
               </ul>
            </div>
            <div class="col-md-12">
               <div class="page-header-title"><h2 class="mb-0">لیست درخواست ایجاد فروشگاه</h2></div>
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
                            <span class="d-flex align-items-center gap-2">درخواست های بررسی شده
                                <span class="avtar rounded-circle bg-light-success">{{$request->where('status' , 1)->count()}}</span>
                            </span>
                  </button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="analytics-tab-3" data-bs-toggle="tab"
                          data-bs-target="#analytics-tab-3-pane" type="button" role="tab"
                          aria-controls="analytics-tab-3-pane" aria-selected="false">
                            <span class="d-flex align-items-center gap-2">درخواست های بررسی نشده
                                <span class="avtar rounded-circle bg-light-danger">{{$request->where('status' , 0)->count()}}</span>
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
                           <th class="text-center">شناسه درخواست</th>
                           <th class="text-center">نام فروشگاه</th>
                           <th class="text-center">نام نماینده</th>
                           <!-- <th class="text-center">سمت نماینده</th> -->
                           <th class="text-center">شماره تماس نماینده</th>
                           <!-- <th class="text-center">ایمیل</th> -->
                           <th class="text-center">حوزه فعالیت</th>
                           <th class="text-center">وضعیت درخواست</th>
                           <th class="text-end">عملیات</th>
                        </tr>
                        </thead>
                    
                        <tbody>
                        @foreach($request as $item)
                           <tr>
                              <td class="text-center">{{$item->id}}</td>
                              <td class="text-center">{{$item->store_name}}</td>
                              <td class="text-center">{{$item->agent_name}}</td>
                              <td class="text-center">{{$item->contact_number}}</td>
                              <td class="text-center">{{$item->store_field}}</td>
                            
                               <td class="text-center">
                               @if($item->status === 0)
                                    <span class="badge bg-light-warning">بررسی نشده</span>
                               @else
                               <span class="badge bg-light-success">بررسی شده</span>
                               @endif
                              </td>

                            

                               <td class="text-end">
                                 <ul class="list-inline mb-0">
                                    <li class="list-inline-item">
                                        <a href="javascript:void(0)" class="avtar avtar-s btn-link-info btn-pc-default" data-bs-toggle="modal" data-bs-target="#requestModal" 
                                        onclick="showRequestDetails({{ $item->id }}, '{{ $item->store_name }}', '{{ $item->agent_name }}', '{{ $item->contact_number }}', '{{ $item->store_field }}', '{{ $item->status }}' , '{{$item->jalali_created_at}}' , '{{$item->agent_position}}' , '{{$item->email}}' , '{{$item->store_field}}' , '{{$item->store_address}}' , '{{$item->description}}')">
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
                  
                  <!-- Request Details Modal -->
                    <div class="modal fade" id="requestModal" tabindex="-1" aria-labelledby="requestModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="requestModalLabel">جزئیات درخواست</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-6">
                                        <div class="row mb-3">
                                        <div class="col-md-4">
                                            <strong>نام فروشگاه:</strong>
                                        </div>
                                        <div class="col-md-8">
                                            <span id="modalStoreName"></span>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <strong>نام نماینده:</strong>
                                        </div>
                                        <div class="col-md-8">
                                            <span id="modalAgentName"></span>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <strong>شماره تماس:</strong>
                                        </div>
                                        <div class="col-md-8">
                                            <span id="modalContactNumber"></span>
                                        </div>
                                    </div>
                                
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <strong>وضعیت:</strong>
                                        </div>
                                        <div class="col-md-8">
                                            <span id="modalStatus"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <strong>تاریخ درخواست:</strong>
                                                </div>
                                                <div class="col-md-8">
                                                    <span id="created_at"></span>
                                                </div>
                                            </div>  
                                </div>
                                        <div class="col-6">
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <strong>سمت نماینده:</strong>
                                                </div>
                                                <div class="col-md-8">
                                                    <span id="agent_position"></span>
                                                </div>
                                            </div>  
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <strong>ایمیل:</strong>
                                                </div>
                                                <div class="col-md-8">
                                                    <span id="email"></span>
                                                </div>
                                            </div>  
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <strong>حوزه فعالیت:</strong>
                                                </div>
                                                <div class="col-md-8">
                                                    <span id="store_field"></span>
                                                </div>
                                            </div>  
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <strong>آدرس فروشگاه:</strong>
                                                </div>
                                                <div class="col-md-8">
                                                    <span id="store_address"></span>
                                                </div>
                                            </div>  
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <strong>توضیحات:</strong>
                                                </div>
                                                <div class="col-md-8">
                                                    <span id="description"></span>
                                                </div>
                                            </div>  
                                        </div>
                                    </div>


                                    
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">بستن</button>
                                    @if($item->status === 0)
                                        <button type="button" class="btn btn-success" id="changeStatusBtn" onclick="changeStatus({{ $item->id }})">تغییر وضعیت به بررسی شده</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
               </div>
  
               <div class="tab-pane fade" id="analytics-tab-2-pane" role="tabpanel"
                    aria-labelledby="analytics-tab-2" tabindex="0">
                  <div class="table-responsive">
                     <table class="table table-hover" id="pc-dt-simple-2">
                        <thead>
                        <tr>
                           <th class="text-center">شناسه درخواست</th>
                           <th class="text-center">نام فروشگاه</th>
                           <th class="text-center">نام نماینده</th>
                           <th class="text-center">شماره تماس نماینده</th>
                           <th class="text-center">حوزه فعالیت</th>
                           <th class="text-center">وضعیت درخواست</th>
                           <th class="text-end">عملیات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if($request->where('status', 1)->count() > 0)
                           @foreach($request as $item)
                              @if($item->status === 1)
                              <tr>
                                 <td class="text-center">{{$item->id}}</td>
                                 <td class="text-center">{{$item->store_name}}</td>
                                 <td class="text-center">{{$item->agent_name}}</td>
                                 <td class="text-center">{{$item->contact_number}}</td>
                                 <td class="text-center">{{$item->store_field}}</td>
                                 <td class="text-center">
                                    <span class="badge bg-light-success">بررسی شده</span>
                                 </td>
                                 <td class="text-end">
                                    <ul class="list-inline mb-0">
                                       <li class="list-inline-item">
                                           <a href="javascript:void(0)" class="avtar avtar-s btn-link-info btn-pc-default" data-bs-toggle="modal" data-bs-target="#requestModal" 
                                              onclick="showRequestDetails({{ $item->id }}, '{{ $item->store_name }}', '{{ $item->agent_name }}', '{{ $item->contact_number }}', '{{ $item->store_field }}', '{{ $item->status }}' , '{{$item->jalali_created_at}}' , '{{$item->agent_position}}' , '{{$item->email}}' , '{{$item->store_field}}' , '{{$item->store_address}}' , '{{$item->description}}')">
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
                              <td colspan="7" class="text-center">
                                 <h6 class="text-center">درخواست بررسی شده ای وجود ندارد</h6>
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
                           <th class="text-center">شناسه درخواست</th>
                           <th class="text-center">نام فروشگاه</th>
                           <th class="text-center">نام نماینده</th>
                           <th class="text-center">شماره تماس نماینده</th>
                           <th class="text-center">حوزه فعالیت</th>
                           <th class="text-center">وضعیت درخواست</th>
                           <th class="text-end">عملیات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @if($request->where('status', 0)->count() > 0)
                           @foreach($request as $item)
                              @if($item->status === 0)
                              <tr>
                                 <td class="text-center">{{$item->id}}</td>
                                 <td class="text-center">{{$item->store_name}}</td>
                                 <td class="text-center">{{$item->agent_name}}</td>
                                 <td class="text-center">{{$item->contact_number}}</td>
                                 <td class="text-center">{{$item->store_field}}</td>
                                 <td class="text-center">
                                    <span class="badge bg-light-warning">بررسی نشده</span>
                                 </td>
                                 <td class="text-end">
                                    <ul class="list-inline mb-0">
                                       <li class="list-inline-item">
                                           <a href="javascript:void(0)" class="avtar avtar-s btn-link-info btn-pc-default" data-bs-toggle="modal" data-bs-target="#requestModal" 
                                              onclick="showRequestDetails({{ $item->id }} , '{{ $item->store_name }}', '{{ $item->agent_name }}', '{{ $item->contact_number }}', '{{ $item->store_field }}', '{{ $item->status }}' , '{{$item->jalali_created_at}}' , '{{$item->agent_position}}' , '{{$item->email}}' , '{{$item->store_field}}' , '{{$item->store_address}}' , '{{$item->description}}')">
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
                              <td colspan="7" class="text-center">
                                 <h6 class="text-center">درخواست بررسی نشده ای وجود ندارد</h6>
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
<script>
let currentRequestId = null;

function showRequestDetails(id, storeName, agentName, contactNumber, storeField, status, created_at, agent_position, email, store_field, store_address, description) {
    currentRequestId = id;
    document.getElementById('modalStoreName').textContent = storeName;
    document.getElementById('modalAgentName').textContent = agentName;
    document.getElementById('modalContactNumber').textContent = contactNumber;
    document.getElementById('created_at').textContent = created_at;
    document.getElementById('agent_position').textContent = agent_position;
    document.getElementById('email').textContent = email;
    document.getElementById('store_field').textContent = store_field;
    document.getElementById('store_address').textContent = store_address;
    document.getElementById('description').textContent = description;
    document.getElementById('modalStatus').textContent = status === '0' ? 'بررسی نشده' : 'بررسی شده';
    document.getElementById('modalStatus').className = status === '0' ? 'badge bg-light-warning' : 'badge bg-light-success';
    
    // Show/hide change status button based on current status
    const changeStatusBtn = document.getElementById('changeStatusBtn');
    if (status === '1') {
        changeStatusBtn.style.display = 'none';
    } else {
        changeStatusBtn.style.display = 'block';
    }
}

function showAlert(message, type) {
    // Create alert element in modal
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.setAttribute('role', 'alert');
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    // Add alert to the modal
    const modalBody = document.querySelector('#requestModal .modal-body');
    const firstChild = modalBody.firstChild;
    modalBody.insertBefore(alertDiv, firstChild);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        alertDiv.remove();
        location.reload();
    }, 4000);

    
}

function changeStatus(id) {
    if (!id) return;
    
    // Show loading state
    const button = document.getElementById('changeStatusBtn');
    const originalText = button.innerHTML;
    button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> در حال تغییر وضعیت...';
    button.disabled = true;

    // Send AJAX request
    $.ajax({
        url: '/vendors/updateRequestStatus/' + id,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
        },
        success: function(response) {
            console.log(response);
            // Show success message
            showAlert('وضعیت درخواست با موفقیت تغییر یافت', 'success');
            
            // Update UI
            document.getElementById('modalStatus').textContent = 'بررسی شده';
            document.getElementById('modalStatus').className = 'badge bg-light-success';
            button.style.display = 'none';
            
        },
        error: function(xhr) {
            // Show error message
            showAlert('خطایی در تغییر وضعیت رخ داد', 'danger');
        },
        complete: function() {
            // Reset button state
            button.innerHTML = originalText;
            button.disabled = false;
        }
    });
}
</script>
@endsection
