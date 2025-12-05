@extends('backend.layouts.app')

@section('title','Data Spasial')

@section('content')


<div class="row mb-2">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Manajemen Data Spasial</h4>
        <div>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="mdi mdi-cloud-upload"></i> Upload Data
            </button>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table id="dataTable" class="table table-striped table-bordered w-100">
            <thead>
                <tr>
                    <th>No</th>
                    <th>UUID</th>
                    <th>Title</th>
                    <th>Producer</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

@include('backend.data.modal')
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.5/dist/leaflet.css"/>
<style>
#dropZone { border: 2px dashed #d6d6d6; border-radius: 6px; padding: 30px; }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/leaflet@1.9.5/dist/leaflet.js"></script>

<script>
$(function(){
    // Toast util
    const Toast = Swal.mixin({ toast: true, position: 'top-end', timer: 2000, timerProgressBar: true, showConfirmButton:false });
    function toastSuccess(msg){ Toast.fire({ icon:'success', title:msg }); }
    function toastError(msg){ Toast.fire({ icon:'error', title:msg }); }

    // DataTable init
    let table = $('#dataTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('backend.data.datatable') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'uuid', name: 'uuid' },
            { data: 'title', name: 'title' },
            { data: 'producer_name', name: 'producer_name', orderable:false, searchable:false },
            { data: 'status_publish_label', name: 'status_publish', orderable:false, searchable:false },
            { data: 'action', name: 'action', orderable:false, searchable:false },
        ],
        order: [[1, 'desc']],
        pageLength: 10,
    });

    // ----------------------------
    // PREVIEW MODAL (AJAX)
    // ----------------------------
    let previewMap, previewLayer, previewLayersArr = [];
    function initPreviewMap(){
        if(!previewMap){
            previewMap = L.map('modalMap').setView([0,0],2);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution:'&copy; OpenStreetMap' }).addTo(previewMap);
        } else {
            previewMap.eachLayer(function(layer){
                // keep tile layer (first) and remove others
            });
        }
    }
    initPreviewMap();

    $(document).on('click', '.previewBtn', function(){
        let id = $(this).data('id');
        $('#modalLayerSelect').html('<option value="">-- Loading... --</option>');
        $('#previewModal').modal('show');

        $.get("{{ url('backend/data') }}/"+id+"/ajax-preview")
            .done(function(res){
                previewLayersArr = res.layers;
                $('#modalLayerSelect').empty().append('<option value="">-- Pilih Layer --</option>');
                previewLayersArr.forEach((l, i) => {
                    $('#modalLayerSelect').append(`<option value="${i}">${l.name} (${l.type})</option>`);
                });
                if(previewLayersArr.length === 1){
                    $('#modalLayerSelect').val('0').trigger('change');
                }
            })
            .fail(function(){ toastError('Gagal load preview'); });
    });

    $('#modalLayerSelect').on('change', function(){
        let i = $(this).val();
        if(previewLayer) previewMap.removeLayer(previewLayer);
        if(i === '') return;
        let layer = previewLayersArr[i];
        if(layer.type === 'geojson'){
            fetch(layer.path).then(r=>r.json()).then(data=>{
                previewLayer = L.geoJSON(data, {
                    style:{ color:'#3388ff', weight:2 },
                    pointToLayer: function(f, latlng){ return L.circleMarker(latlng,{radius:5, fillColor:'#3388ff', color:'#fff', weight:1, fillOpacity:0.8});}
                }).addTo(previewMap);
                previewMap.fitBounds(previewLayer.getBounds());
            });
        } else if(layer.type === 'raster'){
            // raster: use fallback bounds or data.epsg if available later
            let bounds = [[-90,-180],[90,180]];
            previewLayer = L.imageOverlay(layer.path, bounds).addTo(previewMap);
            previewMap.fitBounds(bounds);
        }
    });

    // ----------------------------
    // DELETE
    // ----------------------------
    $(document).on('click', '.deleteBtn', function(){
        let id = $(this).data('id');
        Swal.fire({
            title: 'Yakin menghapus data ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus'
        }).then((r)=>{
            if(r.isConfirmed){
                $.ajax({
                    url: "{{ url('backend/data/delete') }}/"+id,
                    type: 'DELETE',
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(){ toastSuccess('Data dihapus'); table.ajax.reload(); },
                    error: function(){ toastError('Gagal menghapus'); }
                });
            }
        });
    });

    // ----------------------------
    // EDIT (open edit modal & load data)
    // ----------------------------
    $(document).on('click', '.editBtn', function(){
        let id = $(this).data('id');
        // fetch model detail (we can reuse ajaxPreview to get basic data)
        $.get("{{ url('backend/data') }}/"+id+"/ajax-preview")
            .done(function(res){
                let d = res.data;
                $('#edit_id').val(d.id);
                $('#edit_title').val(d.title);
                $('#edit_description').val(d.description ?? '');
                $('#editModal').modal('show');
            });
    });

    // submit edit
    $('#editForm').on('submit', function(e){
        e.preventDefault();
        let id = $('#edit_id').val();
        let formData = new FormData(this);
        formData.append('_method', 'POST');
        $.ajax({
            url: "{{ url('backend/data/update') }}/"+id,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(){ toastSuccess('Berhasil update'); $('#editModal').modal('hide'); table.ajax.reload(); },
            error: function(xhr){
                toastError('Gagal update');
            }
        });
    });

    // ----------------------------
    // UPLOAD Modal: drag & drop + AJAX upload preview for ZIP
    // ----------------------------
    let uploadMap, uploadCurrentLayer, uploadLayersArr = [];
    function initUploadMap(){
        if(!uploadMap){
            uploadMap = L.map('uploadMap').setView([0,0],2);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution:'&copy; OpenStreetMap' }).addTo(uploadMap);
        }
    }
    initUploadMap();

    $('#dropZone').on('click', function(){ $('#fileInput').trigger('click'); });
    $('#fileInput').on('change', function(){ handleUploadFile(this.files[0]); });

    $('#dropZone').on('dragover', function(e){ e.preventDefault(); $(this).addClass('bg-light'); });
    $('#dropZone').on('dragleave', function(e){ e.preventDefault(); $(this).removeClass('bg-light'); });
    $('#dropZone').on('drop', function(e){ e.preventDefault(); $(this).removeClass('bg-light'); handleUploadFile(e.originalEvent.dataTransfer.files[0]); });

    function handleUploadFile(file){
        uploadLayersArr = [];
        $('#uploadLayerSelect').empty();
        if(uploadCurrentLayer) uploadMap.removeLayer(uploadCurrentLayer);

        let ext = file.name.split('.').pop().toLowerCase();

        if(ext === 'geojson'){
            let reader = new FileReader();
            reader.onload = function(e){
                let json = JSON.parse(e.target.result);
                uploadLayersArr.push({ name: file.name, type: 'geojson', data: json });
                populateUploadSelect();
            };
            reader.readAsText(file);
            $('#uploadForm [name="file"]').prop('files', $('#fileInput')[0].files);
        } else if(ext === 'zip'){
            // send to ajaxUploadPreview
            let fd = new FormData();
            fd.append('file', file);
            $.ajax({
                url: "{{ route('backend.data.ajaxUploadPreview') }}",
                method: 'POST',
                data: fd,
                headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
                processData: false,
                contentType: false,
                success: function(res){
                    uploadLayersArr = res.layers;
                    populateUploadSelect();
                    // attach file to form input so it will be uploaded when user clicks Save
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    document.getElementById('fileInput').files = dataTransfer.files;
                    // create a clone input for submission
                    let input = document.createElement('input');
                    input.type = 'file';
                    input.name = 'file';
                    input.style = 'display:none';
                    // cannot programmatically set file input files due to browser security in many cases;
                    // but since we already set fileInput.files above, when form is submitted, fileInput will be included.
                },
               error: function(xhr){
    console.error("UPLOAD PREVIEW ERROR:");
    console.log(xhr.responseText);   // <==== inilah letaknya
    Swal.fire('Error','Gagal membaca ZIP','error');
}

            });
        } else if(ext === 'tif' || ext === 'tiff'){
            // raster preview via objectURL
            let objUrl = URL.createObjectURL(file);
            uploadLayersArr.push({ name: file.name, type: 'raster', path: objUrl });
            populateUploadSelect();
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            document.getElementById('fileInput').files = dataTransfer.files;
        } else {
            Swal.fire('Format tidak didukung','Hanya geojson, zip(shp), tif','warning');
        }
    }

    function populateUploadSelect(){
        $('#uploadLayerSelect').empty().append('<option value="">-- Pilih Layer --</option>');
        uploadLayersArr.forEach((l,i) => {
            $('#uploadLayerSelect').append(`<option value="${i}">${l.name} (${l.type})</option>`);
        });
    }

    $('#uploadLayerSelect').on('change', function(){
        let i = $(this).val();
        if(uploadCurrentLayer) uploadMap.removeLayer(uploadCurrentLayer);
        if(i === '') return;
        let layer = uploadLayersArr[i];
        if(layer.type === 'geojson'){
            if (layer.data) {
                uploadCurrentLayer = L.geoJSON(layer.data, {
                    style:{ color:'#3388ff', weight:2 },
                    pointToLayer: function(f, latlng){ return L.circleMarker(latlng,{radius:5, fillColor:'#3388ff', color:'#fff', weight:1, fillOpacity:0.8}); }
                }).addTo(uploadMap);
                uploadMap.fitBounds(uploadCurrentLayer.getBounds());
            } else {
                // if path provided (from server), fetch it
                fetch(layer.path).then(r=>r.json()).then(data=>{
                    uploadCurrentLayer = L.geoJSON(data, {
                        style:{ color:'#3388ff', weight:2 }
                    }).addTo(uploadMap);
                    uploadMap.fitBounds(uploadCurrentLayer.getBounds());
                });
            }
        } else if(layer.type === 'raster'){
            let bounds = [[-90,-180],[90,180]];
            uploadCurrentLayer = L.imageOverlay(layer.path, bounds).addTo(uploadMap);
            uploadMap.fitBounds(bounds);
        }
    });

    // UPLOAD submit (AJAX)
    $('#uploadForm').on('submit', function(e){
        e.preventDefault();
        let fd = new FormData(this);
        // file input already set by handleUploadFile / fileInput
        $.ajax({
            url: "{{ route('backend.data.store') }}",
            method: 'POST',
            data: fd,
            headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
            contentType: false,
            processData: false,
            success: function(res){
                toastSuccess('Data berhasil diupload');
                $('#uploadModal').modal('hide');
                table.ajax.reload();
            },
            error: function(err){
                toastError('Gagal upload');
                console.error(err);
            }
        });
    });

}); // end doc ready
</script>
@endpush
