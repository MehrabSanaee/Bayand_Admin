@extends('dashboard::layouts.master')
@section('title' , 'پشتیبانی')


@section('content')
    <div class="col-sm-12">
        <div class="card table-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="pc-dt-simple">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>عنوان تیکت</th>
                            <th>کاربر</th>
                            <th class="text-center">اولویت</th>
                            <th>تاریخ ایجاد</th>
                            <th class="text-center">وضعیت</th>
                            <th class="text-center">علمیات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($tickets as $ticket)
                            <tr class="{{ $ticket->status == 1 ? '' : ($ticket->status == 2 ? 'table-warning' : ($ticket->status == 3 ? 'table-danger' : '')) }}">
                                <td>{{$ticket->id}}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1"><h6 class="mb-0">{{$ticket->subject}}</h6></div>
                                    </div>
                                </td>
                                <td>{{$ticket->user->fname}} {{$ticket->user->lname}}</td>
                                <td class="text-center"><span class="text-center badge {{ $ticket->priority == 1 ? 'bg-light-danger' : ($ticket->priority == 2 ? 'bg-light-warning' : ($ticket->priority == 3 ? 'bg-light-success' : '')) }}">
                                        @if($ticket->priority == 1) خیلی مهم @endif
                                        @if($ticket->priority == 2) مهم @endif
                                        @if($ticket->priority == 3) کم اهمیت @endif
                                    </span>
                                </td>
                                <td>{{\Morilog\Jalali\Jalalian::fromDateTime($ticket->created_at)->format('Y-m-d')}}<span class="text-muted text-sm d-block">{{\Morilog\Jalali\Jalalian::fromDateTime($ticket->created_at)->format('h:i a')}}</span></td>
                                <td class="text-center"><span class="text-center badge {{ $ticket->status == 1 ? 'bg-light-danger' : ($ticket->status == 2 ? 'bg-light-warning' : ($ticket->status == 3 ? 'bg-light-success' : '')) }}">
                                        @if($ticket->status == 1) پاسخ داده نشده @endif
                                        @if($ticket->status == 2) پاسخ داده شده @endif
                                        @if($ticket->status == 3) بسته شده @endif
                                    </span>
                                </td>
                                <td class="text-center">
                                    <ul class="list-inline me-auto mb-0">
                                        <li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="نمایش">
                                            <a href="/support/details/{{$ticket->id}}" class="avtar avtar-xs btn-link-secondary btn-pc-default">
                                                <i class="ti ti-eye f-18"></i>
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
@endsection

@section('customJS')
    <script src="{{asset('assets/js/plugins/prism.js')}}"></script>
    <script src="{{asset('assets/js/plugins/quill.min.js')}}"></script>

@endsection