@extends('dashboard::layouts.master')
@section('title' , 'لیست درخواست اعتبار سازمانی')
@section('breadcrumb')
   <div class="page-header">
      <div class="page-block">
         <div class="row align-items-center">
            <div class="col-md-12">
               <ul class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/">خانه</a></li>
                  <li class="breadcrumb-item"><a href="javascript: void(0)">فروشگاه ها</a></li>
                  <li class="breadcrumb-item" aria-current="page">لیست درخواست اعتبار سازمانی</li>
               </ul>
            </div>
            <div class="col-md-12">
               <div class="page-header-title"><h2 class="mb-0">لیست درخواست اعتبار سازمانی</h2></div>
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
                           <th class="text-center">نام سازمان</th>
                           <th class="text-center">نام نماینده</th>
                           <th class="text-center">شماره تماس نماینده</th>
                           <th class="text-center">سمت نماینده</th> 
                           <th class="text-center">ایمیل</th>
                           <th class="text-center">شماره تماس سازمان</th>
                           <th class="text-center">توضیحات</th>
                        </tr>
                        </thead>
                    
                        <tbody>
                            @foreach($request as $item)
                           <tr>
                              <td class="text-center">{{$item->id}}</td>
                              <td class="text-center">{{$item->org_name}}</td>
                              <td class="text-center">{{$item->agent_name}}</td>
                              <td class="text-center">{{$item->agent_contact}}</td>
                              <td class="text-center">{{$item->agent_position}}</td>
                              
                              <td class="text-center">{{$item->email}}</td>
                              <td class="text-center">{{$item->org_contact}}</td>
                              <td class="text-center">{{$item->description}}</td>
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
                                 
                                </div>
                            </div>
                        </div>
                    </div>
               </div>
  
            

        
            </div>
         </div>
      </div>
   </div>
  
@endsection

