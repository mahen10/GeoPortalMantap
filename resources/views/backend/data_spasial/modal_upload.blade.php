<div class="modal fade" id="uploadModal">
    <div class="modal-dialog">
        <form id="uploadForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Upload Data Spasial</h5>
                </div>
                <div class="modal-body">
                    <input type="text" name="title" class="form-control mb-2" placeholder="Judul">
                    <input type="file" name="file" class="form-control">
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">Upload</button>
                </div>
            </div>
        </form>
    </div>
</div>
