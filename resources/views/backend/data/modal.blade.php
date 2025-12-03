<!-- modals.blade.php -->

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <form id="uploadForm" class="modal-content" enctype="multipart/form-data">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Upload Data Spasial Multi-Layer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="dropZone" class="mb-3 text-center">Drag & Drop File (.geojson, .zip, .tif) atau klik</div>
        <input type="file" id="fileInput" name="file" class="d-none" />
        <div class="mb-2">
            <label>Pilih Layer Preview:</label>
            <select id="uploadLayerSelect" class="form-select"></select>
        </div>
        <div id="uploadMap" style="height:450px;"></div>
        <div class="mt-2">
            <label>Judul (opsional)</label>
            <input type="text" name="title" class="form-control" placeholder="Judul dataset (opsional)">
        </div>
        <div class="mt-2">
            <label>Deskripsi (opsional)</label>
            <textarea name="description" class="form-control" rows="2"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" type="submit"><i class="mdi mdi-content-save"></i> Simpan</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </form>
  </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Preview Data Spasial</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
            <label>Pilih Layer:</label>
            <select id="modalLayerSelect" class="form-select"></select>
        </div>
        <div id="modalMap" style="height:500px;"></div>
      </div>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="editForm" class="modal-content" enctype="multipart/form-data">
      @csrf
      <input type="hidden" id="edit_id" name="id" />
      <div class="modal-header">
        <h5 class="modal-title">Edit Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
            <label>Judul</label>
            <input type="text" id="edit_title" name="title" class="form-control" />
        </div>
        <div class="mb-2">
            <label>Deskripsi</label>
            <textarea id="edit_description" name="description" class="form-control" rows="3"></textarea>
        </div>
        <div class="mb-2">
            <label>Ganti File (opsional)</label>
            <input type="file" name="file" class="form-control" />
            <small class="text-muted">Format: geojson, zip(shp), tif</small>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-warning" type="submit"><i class="mdi mdi-content-save"></i> Update</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </form>
  </div>
</div>
