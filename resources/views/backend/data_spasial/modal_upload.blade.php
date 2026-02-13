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

                    {{-- ALERT ERROR --}}
                    <div id="uploadAlert" class="alert alert-danger d-none alert-dismissible fade show">
                        <span id="uploadAlertMsg"></span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>

                    <input type="text" 
                           name="title" 
                           class="form-control mb-2" 
                           placeholder="Judul">

                    <input type="file" 
                           name="file" 
                           id="uploadFile"
                           class="form-control"
                           required>

                    {{-- PROGRESS BAR --}}
                    <div class="progress mt-3 d-none" id="uploadProgressWrapper">
                        <div class="progress-bar progress-bar-striped progress-bar-animated"
                             id="uploadProgress"
                             role="progressbar"
                             style="width: 0%">0%</div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="uploadBtn">
                        Upload
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
