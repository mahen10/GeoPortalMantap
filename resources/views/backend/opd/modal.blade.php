<!-- ADD -->
<div class="modal fade" id="addModal">
  <div class="modal-dialog">
    <form id="addForm" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Tambah OPD</h5>
       <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

      </div>

      <div class="modal-body">
        <div class="alert alert-danger d-none error-area"></div>

        <div class="mb-3">
          <label>Nama OPD</label>
          <input name="nama_opd" class="form-control" required>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Tutup
        </button>
        <button type="submit" class="btn btn-success">
            Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<!-- EDIT -->
<div class="modal fade" id="editModal">
  <div class="modal-dialog">
    <form id="editForm" class="modal-content">
      @csrf
      @method('PUT')

      <input type="hidden" id="edit_id" name="id">

      <div class="modal-header">
        <h5 class="modal-title">Edit OPD</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

      </div>

      <div class="modal-body">
        <div class="alert alert-danger d-none error-area"></div>

        <div class="mb-3">
          <label>Nama OPD</label>
          <input id="edit_nama_opd" name="nama_opd" class="form-control">
        </div>

           <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active" value="1" >
                                                    <label class="form-check-label ms-1" for="edit_is_active">Aktifasi</label>
                                                </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Tutup
        </button>
        <button type="submit" class="btn btn-warning">
            Update
        </button>
      </div>
    </form>
  </div>
</div>
