
<div class="table-responsive">
    <table class="table table-hover m-b-0 c_list table-bordered table-striped table-hover js-basic-example dataTable" id="tableId">
        <thead>
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Phone Number</th>
                <th>Message</th>
                <th>Date/Time</th>
                {{-- <th>Status</th> --}}
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php $n=1; @endphp
            @foreach ($data as $item)
            <tr>
                <td title="ID">{{ $n }}</td>
                <td title="Full Name">{{ $item->full_name }}</td>
                <td title="Phone Number"><a href="tel:{{ $item->phone_number }}">{{ $item->phone_number }}</a></td>
                <td title="Message">{{ \Illuminate\Support\Str::words($item->message, 7, '...') }}</td>
                <td title="Date/Time">{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y h:i A') }}</td>
                {{-- <td title="Status">
                    @if (!empty($item->status==0))
                    <span class="badge badge-success m-l-10 hidden-sm-down px-2">Active</span>
                    @else
                    <span class="badge badge-default m-l-10 hidden-sm-down px-2">Inactive</span>
                    @endif
                </td> --}}
                <td title="Action">
                    <button class="badge badge-default btn-icon btn-icon-mini p-2" title="Edit Action"  onclick="viewPrayer({{$item->id}})">
                        <i class="zmdi zmdi-eye text-info"></i>
                    </button>
                    <button class="badge badge-default btn-icon btn-icon-mini p-2" title="Delete Action" onclick="deletePrayer({{$item->id}})">
                        <i class="zmdi zmdi-delete text-danger"></i>
                    </button>
                </td>
            </tr>
            @php $n++; @endphp
            @endforeach
        </tbody>
    </table>
</div>

@include('dependences.datatable')

