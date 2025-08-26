@extends('backend.layouts.app')
@section('content')

<section class="content home">
        <div class="block-header">
            <div class="card">
                <div class="body">
                    <div class="row clearfix">
                        <div class="col-lg-12 col-md-12 col-sm-12  d-flex justify-content-between">
                            <div>
                                <h2>Dashboard</h2>
                                <ul class="breadcrumb padding-0">
                                    <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}"><i class="zmdi zmdi-home"></i></a></li>
                                    <li class="breadcrumb-item active">{{ $data['header'] }}</li>
                                </ul>
                            </div>
                            <div id="clock" class="px-4">
                                @php
                                    date_default_timezone_set('UTC');
                                    echo date('H:i:s')                                
                                @endphp
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>

            <div class="row clearfix">
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <a href="{{ route('admin-user') }}">
                        <div class="card text-center">
                            <div class="body">
                                <p class="m-b-20"><i class="zmdi zmdi-account-box zmdi-hc-3x col-green"></i></p>
                                <span>TOTAL USER</span>
                                <h3 class="m-b-0 number count-to" data-from="0" data-to="{{ !empty($users) ? $users : 0 }}" data-speed="2000" data-fresh-interval="700">{{ !empty($users) ? $users : 0 }}</h3>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <a href="{{ route('admin-prayer') }}">
                        <div class="card text-center">
                            <div class="body">
                                <p class="m-b-20"><i class="zmdi zmdi-assignment zmdi-hc-3x col-blue"></i></p>
                                <span>PRAYER REQUESTS</span>
                                <h3 class="m-b-0 number count-to" data-from="0" data-to="{{ !empty($prayers) ? $prayers : 0 }}" data-speed="2000" data-fresh-interval="700">{{ !empty($prayers) ? $prayers : 0 }}</h3>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <a href="{{ route('admin-update') }}">
                        <div class="card text-center">
                            <div class="body">
                                <p class="m-b-20"><i class="zmdi zmdi-balance zmdi-hc-3x col-amber"></i></p>
                                <span>UPDATES & EVENTS</span>
                                <h3 class="m-b-0 number count-to" data-from="0" data-to="{{  !empty($updates) ? $updates : 0 }}" data-speed="2000" data-fresh-interval="700">{{  !empty($updates) ? $updates : 0 }}</h3>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <a href="{{ route('admin-order') }}">
                        <div class="card text-center">
                            <div class="body">
                                <p class="m-b-20"><i class="zmdi zmdi-shopping-basket zmdi-hc-3x"></i></p>
                                <span>TOTAL ORDERS</span>
                                <h3 class="m-b-0 number count-to" data-from="0" data-to="{{ !empty($orders) ? $orders : 0 }}" data-speed="2000" data-fresh-interval="700">{{ !empty($orders) ? $orders : 0 }}</h3>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <hr>

        </div>

        <div class="row clearfix">
            <div class="col-lg-8 col-md-6 com-sm-12">
                <div class="card">
                    <div class="header">
                        <h2>Latest <strong>Prayer Requests</strong> Posted By People</h2>
                    </div>
                    <div class="body sales_report">
                        <div class="table-responsive">
                            <table class="table m-b-0 table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Message</th>
                                        <th>Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $n=1; @endphp
                                    @foreach ($prayer_requests as $item)
                                    <tr>
                                        <td title="ID">{{ $n }}</td>
                                        <td title="Full Name">{{ $item->full_name }}</td>
                                        <td title="Phone Number"><a href="tel:{{ $item->phone_number }}">{{ $item->phone_number }}</a></td>                
                                        <td title="Message">{{ \Illuminate\Support\Str::words($item->message, 5, '...') }}</td>
                                        <td title="Date/Time">{{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</td>
                                    </tr>
                                @php $n++; @endphp
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card">
                    <div class="header">
                        <h2><strong>Performance</strong> Statistics </h2>
                    </div>
                    <div class="body align-center">
                        <div class="row">
                            <div class="col-4">
                                <h4 class="margin-0">60%</h4>
                                <p>Monthly</p>
                            </div>
                            <div class="col-4">
                                <h4 class="margin-0">20%</h4>
                                <p>Weekly</p>
                            </div>
                            <div class="col-4">
                                <h4 class="margin-0">30%</h4>
                                <p>Daily</p>
                            </div>
                        </div>
                        <div class="sparkline-pie">6,1,3</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
