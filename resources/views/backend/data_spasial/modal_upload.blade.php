<div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="uploadModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            {{-- OVERLAY LOADER --}}
            <div id="loadingOverlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255, 255, 255, 0.9); z-index: 1050; display: none; text-align: center; padding-top: 100px;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h5 class="mt-3 text-primary">Sedang Menganalisis Data...</h5>
                <p>Proses ini bisa memakan waktu hingga beberapa menit (GDAL/OGR). Mohon jangan menutup jendela.</p>
                <div class="progress mt-3 mx-5" style="height: 25px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" id="progressBar" style="width: 0%">0%</div>
                </div>
            </div>
            {{-- END OVERLAY LOADER --}}

            <div class="modal-header">
                <h5 class="modal-title" id="uploadModalLabel">Unggah Data Spasial Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="closeModalBtn"></button>
            </div>
            <form id="uploadForm" enctype="multipart/form-data">
                @csrf 
                <div class="modal-body">
                    <div class="alert alert-danger error-area d-none"></div>

                    <p>Unggah file spasial Anda dalam format **ZIP** (untuk Shapefile), **GeoTIFF** (`.tif`, `.tiff`), atau **LAZ** yang valid. Ukuran maksimal: 500 MB.</p>
                    
                    <div class="mb-3">
                        <label for="file" class="form-label">Pilih File</label>
                        <input type="file" class="form-control" id="file" name="file" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="cancelUploadBtn">Tutup</button>
                    <button type="submit" class="btn btn-primary" id="btnUpload">
                        <i class="mdi mdi-cloud-upload"></i> Unggah & Analisis
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>