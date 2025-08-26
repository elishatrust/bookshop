
{{-- <div class="table-responsive">
    <table class="table table-hover m-b-0 c_list table-bordered table-striped table-hover js-basic-example dataTable" id="tableId">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th style="width:10px !important">Description</th>
                <th>Attachment</th>
                <th>Created</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php $n=1; @endphp
            @foreach ($data as $item)
            <tr>
                <td title="ID">{{ $n }}</td>
                <td title="Title">{{ $item->title }}</td>
                <td title="Description">{{ \Illuminate\Support\Str::words($item->description, 10, '...') }}</td>
                <td title="Attachment">
                    @if ($item->attachment)
                        <img src="{{ Storage::url($item->attachment) }}" style="width:200px" alt="File">
                    @else
                        <img src="{{ asset('assets/img/docs/holy_bible.jpg') }}" style="width:200px" alt="File">
                    @endif
                </td>
                <td title="Created Date">{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y h:i A') }}</td>
                <td title="Status">
                    @if (!empty($item->status==0))
                    <span class="badge badge-success m-l-10 hidden-sm-down">Active</span>
                    @elseif ($item->status==1)
                    <span class="badge badge-warning m-l-10 hidden-sm-down">Inactive</span>
                    @endif
                </td>
                <td title="Action">
                    <button class="badge badge-default btn-icon btn-icon-mini p-2" title="Edit Action"  onclick="editUpdate({{$item->id}})">
                        <i class="zmdi zmdi-edit text-info"></i>
                    </button>
                    <button class="badge badge-default btn-icon btn-icon-mini p-2" title="Delete Action" onclick="deleteUpdate({{$item->id}})">
                        <i class="zmdi zmdi-delete text-danger"></i>
                    </button>
                </td>
            </tr>
            @php $n++; @endphp
            @endforeach
        </tbody>
    </table>
</div> --}}

<div class="row">
    @foreach ($data as $item)
    <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="body shadow">
            <div class="img-post m-b-15">
                @if ($item->attachment)
                    <img src="{{ Storage::url($item->attachment) }}" style="width:100%;height:50%;" title="Awesome Image" alt="File">
                @else
                    <img src="{{ asset('assets/img/docs/holy_bible.jpg') }}" style="width:100%;height:50%;" title="Awesome Image" alt="File">
                @endif
            </div>
            <h6 class="m-t-0 m-b-5">
                <a href="#!" title="Title">
                    {{ \Illuminate\Support\Str::words($item->title, 4, '...') }}
                </a>
            </h6>
            <p title="Description">
                {{ \Illuminate\Support\Str::words($item->description, 15, '...') }}
            </p>    
            <div class="status-date justify-content-between d-flex">
                <div class="date">
                    <span class="text-muted m-b-5">
                        {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}
                    </span> <br>
                    @if (!empty($item->status==0))
                    <span class="badge badge-success m-l-10 hidden-sm-down">Active</span>
                    @elseif ($item->status==1)
                    <span class="badge badge-warning m-l-10 hidden-sm-down">Inactive</span>
                    @endif
                </div>
                <div class="social_share">                            
                    <button class="btn btn-neutral btn-sm" title="Edit Action"  onclick="editUpdate({{$item->id}})">
                        <i class="zmdi zmdi-edit text-info"></i>
                    </button>
                    <button class="btn btn-neutral btn-sm" title="Delete Action" onclick="deleteUpdate({{$item->id}})">
                        <i class="zmdi zmdi-delete text-danger"></i>
                    </button>
                </div>  
            </div>
        </div>
    </div>
    @endforeach
</div>



@include('dependences.datatable')

