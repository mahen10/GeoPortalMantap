<div class="modal fade" id="uploadModal">
  <div class="modal-dialog">
    <form id="uploadForm" class="modal-content" enctype="multipart/form-data">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Unggah Data Spasial Baru</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-danger d-none error-area"></div>

        <div class="mb-3">
          <label>Judul Data <span class="text-danger">*</span></label>
          <input name="title" class="form-control" required/>
        </div>

        <div class="mb-3">
          <label>Deskripsi</label>
          <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
          <label>Tipe Data Spasial <span class="text-danger">*</span></label>
          <select name="type" class="form-control" required>
            <option value="vector">Vector</option>
            <option value="raster">Raster (Citra/DEM)</option>
            <option value="tile">Tile (Vektor/Raster)</option>
            <option value="lidar">Lidar</option>
            <option value="satellite">Satellite</option>
            <option value="other">Lainnya</option>
          </select>
        </div>

        <div class="mb-3">
          <label>File Spasial (Multiple Files Allowed) <span class="text-danger">*</span></label>
          <input type="file" name="spatial_files[]" class="form-control" multiple required/>
          <small class="text-muted">Untuk Shapefile, unggah semua file (.shp, .dbf, .shx, dll.). Untuk GeoTIFF/LAS, unggah file utamanya.</small>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="mdi mdi-close"></i> Tutup</button>
        <button type="submit" class="btn btn-success"><i class="mdi mdi-upload"></i> Unggah & Simpan</button>
      </div>
    </form>
  </div>
</div>