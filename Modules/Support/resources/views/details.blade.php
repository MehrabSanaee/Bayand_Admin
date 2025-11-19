@extends('dashboard::layouts.master')
@section('title' , 'پشتیبانی')


@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-4 d-flex align-items-center">
                            <h5><i data-feather="message-square" class="icon-svg-primary"></i><span
                                        class="p-l-5">شماره تیکت: {{$ticket->id}}</span></h5>
                        </div>
                        <div class="col-md-8 d-flex align-items-center justify-content-start">

                            <span style="font-size: 14px;" class="text-center  badge m-l-10 {{ $ticket->priority == 1 ? 'bg-light-danger' : ($ticket->priority == 2 ? 'bg-light-warning' : ($ticket->priority == 3 ? 'bg-light-success' : '')) }}">
                                <i class="mx-2 feather icon-layers"></i>
                                @if($ticket->priority == 1) خیلی مهم @endif
                                @if($ticket->priority == 2) مهم @endif
                                @if($ticket->priority == 3) کم اهمیت @endif
                                    </span>
                        </div>
                    </div>
                </div>
                <div class="card-body border-bottom py-4">
                    <div class="row align-items-center">
                        <div class="col-md-12"><h4 class="d-inline-block mb-0">موضوع: {{$ticket->subject}}</h4></div>
                    </div>
                </div>
                @foreach($replays as $replay)
                    <div class="border-bottom card-body">
                        @if($replay->is_replay == 0)
                        <div class="col" style="padding: 10px; background: gainsboro; border-radius: 15px;">
                            <div class="row">
                                <div class="col" >
                                    <div class=""><h4 class="d-inline-block">{{$ticket->user->fname}} {{$ticket->user->lname}}</h4>
                                        <p class="text-muted"><td>{{\Morilog\Jalali\Jalalian::fromDateTime($replay->created_at)->format('Y-m-d h:i a')}}</p></div>
                                </div>

                            </div>
                            <div class="">
                                {{$replay->message}}
                            </div>
                            @if($replay->file)
                                <div class="col-md-12" style="text-align: left">
                                    <a href="{{$replay->file->path}}" target="_blank" download>
                                        <span class="img-fluid">{{ basename($replay->file->path) }}</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                        @else
                        <div class="col" style="direction: ltr; text-align: left; padding: 10px; background: #f6f6f6; border-radius: 15px;">
                            <div class="row">
                                <div class="col" >
                                    <div class=""><h4 class="d-inline-block">کارشناس</h4>
                                        <p class="text-muted"><td>{{\Morilog\Jalali\Jalalian::fromDateTime($replay->created_at)->format('Y-m-d h:i a')}}</p></div>
                                </div>

                            </div>
                            <div class="">
                                {{$replay->message}}
                            </div>

                            @if($replay->file)
                                <div class="col-md-12" style="text-align: right">
                                    <a href="{{$replay->file->path}}" target="_blank" download>
                                        <span class="img-fluid">{{ basename($replay->file->path) }}</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                        @endif
                    </div>
                @endforeach
                            <div class="card-body">
                                <div class="container">
                                    <form action="/support/replayTicket" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-3"><label class="form-label" for="replay">پاسخ</label>
                                            <textarea rows="5" name="replay" class="form-control" id="replay"
                                                       placeholder="پاسخ خود را وارد نمایید"></textarea>
                                        </div>


                                            <div  class="fallback dropzone"><input name="file" type="file" multiple="multiple"></div>
                                        <input type="hidden" name="ticket_id" value="{{$ticket->id}}">
                                        <div class="text-end mt-4">
                                            <button type="submit" class="btn btn-primary">ارسال پاسخ</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
            </div>
        </div>
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 99999">
            <div id="ticketClose" class="toast text-white bg-success hide" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <strong class="me-auto">تغیر وضعیت تیکت</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">وضعیت تیکت به بسته شده تغیر یافت</div>
            </div>

            <div id="ticketReplay" class="toast text-white bg-success hide" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <strong class="me-auto">تغیر وضعیت تیکت</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">وضعیت تیکت به پاسخ داده شده تغیر یافت</div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h5>جزئیات تیکت</h5></div>
                <div class="card-body">
                    <div id="ticketStatus" class="alert d-block text-center text-uppercase {{ $ticket->status == 1 ? 'alert-warning' : ($ticket->status == 2 ? 'alert-success' : ($ticket->status == 3 ? 'alert-danger' : '')) }}">
                        <i class="mx-2 feather icon-message-circle"></i>
                        وضعیت:
                        @if($ticket->status == 1) پاسخ داده نشده @endif
                        @if($ticket->status == 2) پاسخ داده شده @endif
                        @if($ticket->status == 3) بسته شده @endif

                    </div>
                    <div class="alert alert-info d-block text-center text-uppercase ">
                        <i class="mx-2 feather icon-server"></i> دپارتمان: {{$ticket->department}}

                    </div>
                    <div class="select-block">
                        <div class="mb-2">
                            <select class="form-control col-sm-12" onchange="updateTicketStatus(event, {{ $ticket->id }})">
                                <option disabled selected>تغیر وضعیت تیکت به: </option>
                                <option value="3">بسته شده</option>
                                <option value="2">پاسخ داده شده</option>
                            </select>
                        </div>
                    </div>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <div class="media align-items-center"><label class="mb-0 wid-100">نام کاربر:</label>
                            <div class="media-body"><p class="mb-0"><img src="../assets/images/user/avatar-5-1.jpg"
                                                                         alt=""
                                                                         class="wid-20 rounded me-1 img-fluid"><a
                                            href="#" class="link-secondary">{{$ticket->user->fname}} {{$ticket->user->lname}}</a></p></div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="media align-items-center"><label class="mb-0 wid-100">شماره تماس:</label>
                            <div class="media-body"><p class="mb-0"><i class="feather icon-phone me-1"></i><label
                                            class="mb-0">{{$ticket->user->phone}}</label></p></div>
                        </div>
                    </li>

                </ul>
            </div>
        </div>
    </div>
@endsection

@section('customJS')
    <script src="{{asset('assets/js/plugins/prism.js')}}"></script>
    <script src="{{asset('assets/js/plugins/quill.min.js')}}"></script>
    <script>
        function updateTicketStatus(event, ticketId) {
            fetch(`/support/ticketStatus/${event.target.value}/${ticketId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
                .then(response => response.json())
                .then(data => {
                    const ticketStatusDiv = document.getElementById('ticketStatus');
                    if(data.status === '3') {
                        const ticketClose = document.getElementById('ticketClose')
                        const toast_level1 = new bootstrap.Toast(ticketClose)
                        toast_level1.show()
                        ticketStatusDiv.className = 'alert d-block text-center text-uppercase alert-danger';
                        ticketStatusDiv.innerHTML = `                    <i class="mx-2 feather icon-message-circle"></i>
                    وضعیت:
                    بسته شده
                `;
                    }
                    if(data.status === '2') {
                        const ticketReplay = document.getElementById('ticketReplay')
                        const toast_level2 = new bootstrap.Toast(ticketReplay)
                        toast_level2.show()
                        ticketStatusDiv.className = 'alert d-block text-center text-uppercase alert-success';
                        ticketStatusDiv.innerHTML = `                    <i class="mx-2 feather icon-message-circle"></i>
                    وضعیت:
                    پاسخ داده شده
                `;
                    }
                })
                .catch(error => console.log('Error:', error));
        }
    </script>
@endsection