@extends('dashboard::layouts.master')
@section('title' , 'لاگ تغیرات شماره تماس')
@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">خانه</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">کاربران</a></li>
                        <li class="breadcrumb-item" aria-current="page">لاگ تغیرات شماره تماس</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title"><h2 class="mb-0">لاگ تغیرات شماره تماس</h2></div>
                  
                </div>

            </div>
        </div>
    </div>

@endsection

@section('content')
    <div class="col-sm-12">
        <div class="card table-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="pc-dt-simple">
                        <thead>
                        <tr>
                    
                            <th>نام و نام خانوادگی</th>
                            <th>کد ملی</th>
                            <th>شماره تماس قبلی</th>
                            <th>شماره تماس جدید</th>
                            <th>تاریخ تغیرات</th>
                    
                        </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                            <tr>
                                <td>{{$log->user->fname}} {{$log->user->lname}}</td>
                                <td>{{$log->user->national_id}}</td>
                                <td>{{$log->old_phone}}</td>
                                <td>{{$log->new_phone}}</td>
                                <td>{{$log->created_at_jalali}}</td>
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
    <script src="{{asset('assets/js/plugins/simple-datatables.js')}}"></script>
    <script>const dataTable = new simpleDatatables.DataTable('#pc-dt-simple', {
            sortable: false,
            perPage: 10
        });</script>
@endsection
