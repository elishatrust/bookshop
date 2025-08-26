

@extends('backend.layouts.app')
<link rel="stylesheet" href="{{ asset('assets/backend/plugins/jquery-datatable/dataTables.bootstrap4.min.css')}}">
@section('content')

<section class="content contact">
    <div class="container-fluid">

        @include('backend.layouts.header')

        <div class="row clearfix">
            <div class="col-lg-12 col-sm-12">
                <div class="card">
                    
                    <div class="body">
                        <div id="getView">
                            <img src="{{ asset('assets/backend/loader.svg') }}" alt="">
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>



<div class="modal fade" id="largeModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="title" id="largeModalLabel">Updates / Events </h4><strong class="text-danger float-right">Required *</strong>
            </div>
            <div class="modal-body">

                <form id="form" onsubmit="save(event)" enctype="form-data/multipart">
                    @csrf
                    <input type="hidden" class="form-control" id="hidden_id" name="hidden_id" >
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <b for="">Title <span class="text-danger">*</span></b>
                            <div class="form-group">
                                <input type="text" id="title" name="title" class="form-control" placeholder="Enter a title" required>
                            </div>
                        </div>
                        <div class="col-md-12 col-sm-12">
                            <b for="">Description <span class="text-danger">*</span></b>
                            <div class="form-group">
                                <textarea name="description" id="description" cols="30" rows="4" class="form-control" placeholder="Enter a description..." required></textarea>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <b for="">Attach file (jpg,jpeg,png)</b>
                            <div class="form-group">
                                <input type="file" id="attachment" name="attachment" class="form-control" placeholder="Image* (jpg,jpeg,png)">
                            </div>
                            <span class="text-danger" id="previewImage">
                                Note: Attach image, if you want to change it.
                            </span>
                            {{-- <img id="previewImage" src="" alt="Attachment" width="200" class="d-none"> --}}
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <b for="">Status <span class="text-danger">*</span></b>
                            <select name="show_status" id="show_status" class="form-control show-tick" required>
                                <option>~Select~</option>
                                <option value="0">Active</option>
                                <option value="1">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" onclick="closeModel()" class="btn btn-danger btn-simple btn-round waves-effect" data-dismiss="modal">CLOSE</button>
                        <button type="submit" id="submitBtn" class="btn btn-raised btn-primary btn-round waves-effect">SAVE</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
$(document).ready(function () {
    getView();
    closeModel();
});


function getView() {
    jQuery.ajax({
        type: "GET",
        url: "{{ route('admin-update-view') }}",
        dataType: 'html',
        cache: false,
        success: function (data) {
            $("#getView").html(data)
        }
    });
}

function clear_input() {
    document.getElementById('form').reset();
    $("#hidden_id").val("")
    getView()
}

function closeModel(){
    $('#largeModal').modal('hide');
}

function deleteUpdate(id){
    var conf = confirm("Are you Sure you want to delete?");
    if (!conf) {
        return;
    }

    jQuery.ajax({
            type: "GET",
            url: "/admin/update-delete/"+id,
            dataType: 'json',
            success: function (data) {
                if (data.status == 200) {
                    showFlashMessage("success", data.message);
                    clear_input()
                } else {
                    showFlashMessage("warning", data.message);
                }

                disableBtn("submitBtn", false);
                $("#submitBtn").html("Save ")
            }
    });
}


$('#previewImage').hide();
function editUpdate(id){
    document.getElementById('form').reset();
    $("#hidden_id").val("")

    $('#largeModal').modal('show');
    $("#submitBtn").html("Update");
    $('#previewImage').show();

    jQuery.ajax({
        type: "GET",
        url: "/admin/update-edit/"+id,
        dataType: 'json',
        success: function (data) {
            $("#hidden_id").val(data.id)

            var rowData=data.data;

            $("#title").val(rowData.title);
            $("#description").val(rowData.description);
            $("#show_status").val(rowData.status);

            $("#previewImage").attr("src", "/storage/" + rowData.attachment.replace("uploads/", ""));


            if (rowData.attachment) {
                $("#previewImage").attr("src", "/" + rowData.attachment);
            } else {
                $("#previewImage").attr("src", "");
            }



            $("#submitBtn").html("Update");
        }
    });
}


function save(e) {
    e.preventDefault();

    var form = document.getElementById('form');
    var formData = new FormData(form);

    jQuery.ajax({
        type: "POST",
        url: "{{ route('admin-update-save') }}",
        data: formData,
        dataType: 'json',
        processData: false,
        contentType: false,
        cache: false,
        success: function (data) {
            if (data.status == 200) {
                showFlashMessage("success", data.message);
                clear_input()
            } else {
                showFlashMessage("warning", data.message);
            }

            disableBtn("submitBtn", false);
            $("#submitBtn").html("Save")
        }
    });
}
</script>
@endsection
