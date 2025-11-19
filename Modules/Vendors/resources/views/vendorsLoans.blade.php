@extends('dashboard::layouts.master')
@section('title' , 'لیست وام ها')
@section('breadcrumb')
    <div class="toast-container position-absolute p-3" id="toastPlacement" style="left:0">
        <div class="toast toastAdd hide fade">

            <div class="toast-header bg-success" style="color: white;"> <strong class="me-auto">چند لحظه پیش</strong> <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button></div>
            <div class="toast-body bg-light-success">وام با موفقیت به فروشگاه اضافه شد</div>
        </div>
    </div>
    <div class="toast-container position-absolute p-3" id="toastPlacement" style="left:0">
        <div class="toast toastRemove hide fade">
            <div class="toast-header bg-danger" style="color: white;"> <strong class="me-auto">چند لحظه پیش</strong> <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button></div>
            <div class="toast-body bg-light-danger">وام با موفقیت به از فروشگاه حذف شد</div>
        </div>
    </div>
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">خانه</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0)">فروشگاه ها</a></li>
                        <li class="breadcrumb-item" aria-current="page">وام های فروشگاه</li>
                    </ul>
                </div>
                <div class="col-md-12">
                    <div class="page-header-title"><h2 class="mb-0">وام های فروشگاه {{$vendorName}}</h2></div>
                </div>

            </div>
        </div>
    </div>

@endsection
@section('content')

    <div class="row">
        <div class="col-6">
            <div class="card table-card">
                <div class="card-header"><h5 class="mb-0">وام های دردسترس</h5></div>
                <div class="card-body pt-3">
                    <div class="table-responsive">
                        <table class="table table-hover" id="pc-dt-simple">
                            <thead>
                            <tr>
                                <th>نام</th>
                                <th>نوع وام</th>
                                <th>مشاهده وام</th>
                                <th>تخصیص</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($loans as $loan)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 ms-3"><h6 class="mb-0">{{$loan->name}}</h6></div>
                                    </div>
                                </td>
                                @if($loan->type === 'VL')
                                    <td>وام پذیرنده</td>
                                @elseif($loan->type === 'BL')
                                    <td>وام بانکی</td>
                                @elseif($loan->type === 'CL')
                                    <td>وام بدون بهره</td>
                                @endif
                                <td class="text-center"><a href="#"><i class="ti ti-eye f-20"></i></a></td>

                                <td class="text-center"><a href="#" id="{{$loan->id}}" class="addLoan avtar avtar-xs btn-light-success"><i
                                            class="ti ti-arrow-big-left f-20"></i> </a></td>
                            </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card table-card">
                <div class="card-header"><h5 class="mb-0">وام های مخصوص فروشگاه</h5></div>
                <div class="card-body pt-3">
                    <div class="table-responsive">
                        <table class="table table-hover" id="vendor-loans-table">
                            <thead>
                            <tr>
                                <th>نام</th>
                                <th>نوع وام</th>
                                <th>مشاهده وام</th>
                                <th>عدم تخصیص</th>
                            </tr>
                            </thead>
                            @if(count($vendorLoans) === 0)
                                <tbody>
                                <tr>
                                    <td colspan="4" class="text-center">هیچ وامی برای نمایش وجود ندارد</td>
                                </tr>
                                </tbody>
                            @else
                            <tbody>
                            @foreach($vendorLoans as $vendorLoan)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 ms-3"><h6 class="mb-0">{{$vendorLoan->loans->name}}</h6></div>
                                        </div>
                                    </td>
                                    @if($vendorLoan->loans->type === 'VL')
                                        <td>وام پذیرنده</td>
                                    @elseif($vendorLoan->loans->type === 'BL')
                                        <td>وام بانکی</td>
                                    @elseif($vendorLoan->loans->type === 'CL')
                                        <td>وام بدون بهره</td>
                                    @endif
                                    <td class="text-center"><a href="#"><i class="ti ti-eye f-20"></i></a></td>

                                    <td class="text-center"><a href="#" id="{{$vendorLoan->loans->id}}" class="removeLoan avtar avtar-xs btn-light-danger"><i
                                                class="ti ti-trash f-20"></i> </a></td>
                                </tr>
                            @endforeach
                            </tbody>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customJS')
    <script>
        $(document).ready(function() {
            $(document).on('click', '.addLoan', function(e) {
                e.preventDefault();
                var vendorId = '{{$vendorId}}';
                var loanId = $(this).attr('id');

                $.ajax({
                    url: '/vendors/assignLoans',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        loanId: loanId,
                        vendorId: vendorId,
                        action: 'add'
                    },
                    success: function(response) {
                        if (response.html) {
                            $('#vendor-loans-table tbody').html(response.html);
                            $('.toastAdd').addClass('show');
                            $('.toastAdd').removeClass('hide');
                        } else {
                            alert('خطا در تخصیص وام');
                        }
                    },
                    error: function() {
                        alert('خطا در ارسال درخواست');
                    }
                });
            });


            $(document).on('click', '.removeLoan', function(e) {
                e.preventDefault();
                var vendorId = '{{$vendorId}}';
                var loanId = $(this).attr('id');

                $.ajax({
                    url: '/vendors/assignLoans',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        loanId: loanId,
                        vendorId: vendorId,
                        action: 'remove'
                    },
                    success: function(response) {
                        if (response.html) {
                            $('#vendor-loans-table tbody').html(response.html);
                            $('.toastRemove').addClass('show');
                            $('.toastRemove').removeClass('hide');
                        } else {
                            $('#vendor-loans-table tbody').html(' <tr> <td colspan="4" class="text-center">هیچ وامی برای نمایش وجود ندارد</td> </tr>');
                        }
                    },
                    error: function() {
                        alert('خطا در ارسال درخواست');
                    }
                });
            });
        });
    </script>
@endsection
