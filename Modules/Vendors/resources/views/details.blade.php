@extends('dashboard::layouts.master')
@section('title' , 'جزئیات فروشگاه')


@section('content')
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body py-0">
                <ul class="nav nav-tabs profile-tabs" id="myTab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" id="profile-tab-1" data-bs-toggle="tab"
                                            href="#profile-1" role="tab" aria-selected="true"><i
                                class="ti ti-user me-2"></i>گزارشات فروشگاه</a></li>
                    <li class="nav-item"><a class="nav-link" id="profile-tab-2" data-bs-toggle="tab"
                                            href="#profile-2" role="tab" aria-selected="true"><i
                                class="ti ti-coin me-2"></i>تراکنش های ریالی</a></li>
                    <li class="nav-item"><a class="nav-link" id="profile-tab-3" data-bs-toggle="tab"
                                            href="#profile-3" role="tab" aria-selected="true"><i
                                class="ti ti-credit-card me-2"></i>تراکنش های اعتباری</a></li>

                </ul>
            </div>
        </div>
        <div class="tab-content">
            <div class="tab-pane" id="profile-1" role="tabpanel" aria-labelledby="profile-tab-1">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="position-absolute">گزارشات</h4>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="profile-2" role="tabpanel" aria-labelledby="profile-tab-2">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="position-absolute">تراکنش های ریالی</h4>
                                <div class="table-responsive" id="rial_transaction"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="profile-3" role="tabpanel" aria-labelledby="profile-tab-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="position-absolute">تراکنش های اعتباری</h4>
                                <div class="table-responsive" id="credit_transaction"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('customJS')
    <script src="{{asset('assets/js/plugins/clipboard.min.js')}}"></script>
    <script src="{{asset('assets/js/component.js')}}"></script>
    <script src="{{asset('assets/js/plugins/simple-datatables.js')}}"></script>
    <script>
        //Generate Rial transaction table
        const dtt = document.createElement('table');
        dtt.classList.add('table');
        const data = {
            headings: ['شماره تراکنش', 'تاریخ', 'نوع تراکنش', 'مبلغ(ریال)', 'وضعیت', 'شناسه پرداخت', 'شرح'],
            data: [
                ['12347', '1403/12/12', true , '1.000.000', false , '234234234234' , 'پرداخت هزینه'],
                ['12234', '1403/12/12', false, '3.000.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['13234', '1403/12/12',  true , '2.000.000', false , '234234234234' , 'پرداخت هزینه'],
                ['12534', '1403/12/12', false, '300.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['16234', '1403/12/12', true , '2.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['31234', '1403/12/12', true , '10.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['51234', '1403/12/12', false, '12.000.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['71234', '1403/12/12', false, '1.000.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['17234', '1403/12/12', false, '2.000.000' , false , '234234234234' , 'پرداخت هزینه'],
                ['51234', '1403/12/12', true , '1.000.000', false , '234234234234' , 'پرداخت هزینه'],
                ['31234', '1403/12/12', true , '1.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['21234', '1403/12/12', true , '1.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['21234', '1403/12/12', true , '1.000.000', true , '234234234234' , 'پرداخت هزینه']
            ]
        };
        const renderTransactionType = function (data, cell, dataIndex, _cellIndex) {
            if ([true, false].includes(data)) {
                const currencyNode = {
                    nodeName: 'B',
                    attributes: {
                        class: 'badge'
                    },
                    childNodes: [
                        {
                            nodeName: '#text',
                            data: data === true ? ' واریز ' : ' برداشت '
                        }
                    ]
                };
                cell.childNodes = [currencyNode];

                if (data === true) {
                    currencyNode.attributes.class += ' bg-light-success';
                } else {
                    currencyNode.attributes.class += ' bg-light-danger';
                }
            }
        };
        const renderStatusType = function (data, cell, dataIndex, _cellIndex) {
            if ([true, false].includes(data)) {
                const currencyNode = {
                    nodeName: 'B',
                    attributes: {
                        class: 'badge'
                    },
                    childNodes: [
                        {
                            nodeName: '#text',
                            data: data === true ? ' موفق ' : ' ناموفق '
                        }
                    ]
                };
                cell.childNodes = [currencyNode];

                if (data === true) {
                    currencyNode.attributes.class += ' bg-light-success';
                } else {
                    currencyNode.attributes.class += ' bg-light-danger';
                }
            }
        };
        document.querySelector('#rial_transaction').appendChild(dtt);
        window.dt = new simpleDatatables.DataTable(dtt, {
            data,
            columns: [
                {
                    select: 2,
                    render: renderTransactionType,
                    type: 'boolean'
                } ,
                {
                    select: 4,
                    render: renderStatusType,
                    type: 'boolean'
                }
            ]
        });

        //Generate Credit transaction table
        const credit_dtt = document.createElement('table');
        credit_dtt.classList.add('table');
        const credit_data = {
            headings: ['شماره تراکنش', 'تاریخ', 'نوع تراکنش', 'مبلغ(ریال)', 'وضعیت', 'شناسه پرداخت', 'شرح'],
            data: [
                ['12347', '1403/12/12', true , '1.000.000', false , '234234234234' , 'پرداخت هزینه'],
                ['12234', '1403/12/12', false, '3.000.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['13234', '1403/12/12',  true , '2.000.000', false , '234234234234' , 'پرداخت هزینه'],
                ['12534', '1403/12/12', false, '300.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['16234', '1403/12/12', true , '2.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['31234', '1403/12/12', true , '10.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['51234', '1403/12/12', false, '12.000.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['71234', '1403/12/12', false, '1.000.000' , true , '234234234234' , 'پرداخت هزینه'],
                ['17234', '1403/12/12', false, '2.000.000' , false , '234234234234' , 'پرداخت هزینه'],
                ['51234', '1403/12/12', true , '1.000.000', false , '234234234234' , 'پرداخت هزینه'],
                ['31234', '1403/12/12', true , '1.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['21234', '1403/12/12', true , '1.000.000', true , '234234234234' , 'پرداخت هزینه'],
                ['21234', '1403/12/12', true , '1.000.000', true , '234234234234' , 'پرداخت هزینه']
            ]
        };
        const renderTransactionType_credit = function (data, cell, dataIndex, _cellIndex) {
            if ([true, false].includes(data)) {
                const currencyNode = {
                    nodeName: 'B',
                    attributes: {
                        class: 'badge'
                    },
                    childNodes: [
                        {
                            nodeName: '#text',
                            data: data === true ? ' واریز ' : ' برداشت '
                        }
                    ]
                };
                cell.childNodes = [currencyNode];

                if (data === true) {
                    currencyNode.attributes.class += ' bg-light-success';
                } else {
                    currencyNode.attributes.class += ' bg-light-danger';
                }
            }
        };
        const renderStatusType_credit = function (data, cell, dataIndex, _cellIndex) {
            if ([true, false].includes(data)) {
                const currencyNode = {
                    nodeName: 'B',
                    attributes: {
                        class: 'badge'
                    },
                    childNodes: [
                        {
                            nodeName: '#text',
                            data: data === true ? ' موفق ' : ' ناموفق '
                        }
                    ]
                };
                cell.childNodes = [currencyNode];

                if (data === true) {
                    currencyNode.attributes.class += ' bg-light-success';
                } else {
                    currencyNode.attributes.class += ' bg-light-danger';
                }
            }
        };
        document.querySelector('#credit_transaction').appendChild(credit_dtt);
        window.dt = new simpleDatatables.DataTable(credit_dtt, {
            credit_data,
            columns: [
                {
                    select: 2,
                    render: renderTransactionType_credit,
                    type: 'boolean'
                } ,
                {
                    select: 4,
                    render: renderStatusType_credit,
                    type: 'boolean'
                }
            ]
        });


    </script>
@endsection
