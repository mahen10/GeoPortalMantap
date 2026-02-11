<div class="modal fade" id="uploadModal">
    <div class="modal-dialog">
        <form id="uploadForm"
              method="POST"
              action="{{ route('backend.data_spasial.store') }}"
              enctype="multipart/form-data">

            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5>Upload Data Spasial</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="text" 
                           name="title" 
                           class="form-control mb-2" 
                           placeholder="Judul">

                    <input type="file" 
                           name="file" 
                           class="form-control"
                           required>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Upload
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
