@extends('dashboard::layouts.master')
@section('title' , 'لیست کاربران')
@section('breadcrumb')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">خانه</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">کاربران</a></li>
                        <li class="breadcrumb-item" aria-current="page">لیست کاربران</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title"><h2 class="mb-0">لیست کاربران</h2></div>
                    <a href="#"
                       style="float: left;"
                       class="btn btn-primary d-inline-flex align-items-center gap-2"
                       data-bs-toggle="modal"
                       data-bs-target="#customer-edit_add-modal"><i
                            class="ti ti-plus f-18"></i> افزودن کاربر</a>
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
                            <th>#</th>
                            <th>نام و نام خانوادگی</th>
                            <th>شماره تماس</th>
                            <th>تاریخ تولد</th>
                            <th>کد ملی</th>
                            <th class="text-center">API</th>
                            <th>تاریخ ثبت نام</th>
                            <th>سطح احراز</th>
                            <th class="text-center">علمیات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{$user->id}}</td>
                            <td>
                                <div class="d-flex align-items-center">
{{--                                    <div class="flex-shrink-0">--}}
{{--                                        <img src="assets/images/user/avatar-2.jpg" alt="user image" class="img-radius wid-40">--}}
{{--                                    </div>--}}
                                    <div class="flex-grow-1"><h6 class="mb-0">{{$user->fname}} {{$user->lname}}</h6></div>
                                </div>
                            </td>
                            <td style="direction: ltr;">{{ preg_replace('/(\d{4})/', '$1 ', $user->phone) }}</td>
                            <td >{{$user->brith_date }}</td>
                            <td style="direction: ltr;">{{ $user->national_id }}</td>
                            <td><span class="badge {{$user->api_sync == 1 ? 'bg-success' : 'bg-danger'}}">{{ $user->api_sync === 1 ? "گرفته شده" : "گرفته نشده"}}</span></td>
                            <td>{{\Morilog\Jalali\Jalalian::fromDateTime($user->created_at)->format('Y-m-d')}}<span class="text-muted text-sm d-block">{{\Morilog\Jalali\Jalalian::fromDateTime($user->created_at)->format('h:i a')}}</span></td>
                            <td><span class="badge {{ $user->auth_level == 1 ? 'bg-light-warning' : ($user->auth_level == 2 ? 'bg-light-success' : ($user->auth_level == 0 || $user->auth_level == 3 || $user->auth_level == 4 ? 'bg-light-danger' : '')) }}">
                                    @if($user->auth_level == 0 || $user->auth_level == 1 || $user->auth_level == 2)
                                     سطح  {{$user->auth_level}}
                                    @elseif($user->auth_level == 3)
                                        رد شده سطح 1
                                    @elseif($user->auth_level == 4)
                                        رد شده سطح 2
                                    @endif
                                </span>
                            </td>
                            <td class="text-center">
                                <ul class="list-inline me-auto mb-0">
                                    <li class="list-inline-item align-bottom" data-bs-toggle="tooltip"
                                        title="نمایش"><a href="/users/details/{{$user->id}}"
                                                        class="avtar avtar-xs btn-link-secondary btn-pc-default"
                                                        ><i
                                                class="ti ti-eye f-18"></i></a></li>
                                    <li class="list-inline-item align-bottom" data-bs-toggle="tooltip"
                                        title="حذف"><a href="#"
                                                          class="avtar avtar-xs btn-link-danger btn-pc-default"><i
                                                class="ti ti-trash f-18"></i></a></li>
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
@endsection


@section('customJS')
    <script src="{{asset('assets/js/plugins/simple-datatables.js')}}"></script>
    <script>const dataTable = new simpleDatatables.DataTable('#pc-dt-simple', {
            sortable: false,
            perPage: 10
        });</script>
@endsection
