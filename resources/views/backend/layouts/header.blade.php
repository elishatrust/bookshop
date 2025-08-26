<div class="block-header">
    <div class="card">
        <div class="body">
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12  d-flex justify-content-between">
                    <div>
                        <h2 class="text-uppercase">{{ $data['header' ]}}</h2>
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


    <div class="row clearfix">
        <div class="col-lg-5 col-md-5 col-sm-12">
            List of <strong>{{ $data['header' ]}}</strong>
        </div>
        <div class="col-lg-7 col-md-7 col-sm-12 justify-content-end">
            <a href="#largeModal" onclick="clear_input()" data-toggle="modal" data-target="#largeModal" title="Add New" class="float-right px-4" style="transform:scale(2.0)"><i class="zmdi zmdi-plus-circle"></i></a>
        </div>
    </div>
    <br>