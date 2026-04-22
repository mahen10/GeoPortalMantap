<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="addForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Katalog Map</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-none error-area"></div>

                    <div class="mb-3">
                        <label>Data Spasial <span class="text-danger">*</span></label>
                        <select name="data_spasial_id" class="form-select" required>
                            <option value="">-- Pilih Data Spasial --</option>
                            @foreach($dataSpasial as $ds)
                                <option value="{{ $ds->id }}">{{ $ds->title }} (Layer: {{ $ds->layer_name }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Judul Peta <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required placeholder="Judul yang akan ditampilkan di web publik">
                    </div>

                    <div class="mb-3">
                        <label>Instansi / Produsen</label>
                        <input type="text" name="publisher" class="form-control" placeholder="Kosongkan jika ingin mengikuti asal data spasial">
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi Singkat</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Status Publikasi <span class="text-danger">*</span></label>
                        <select name="status_publish" class="form-select" required>
                            <option value="1">Publish</option>
                            <option value="0">Draft</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editForm">
                @csrf
                <input type="hidden" id="edit_id">
                
                <div class="modal-header">
                    <h5 class="modal-title">Edit Katalog Map</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-none error-area"></div>

                    <div class="mb-3">
                        <label>Data Spasial <span class="text-danger">*</span></label>
                        <select name="data_spasial_id" id="edit_data_spasial_id" class="form-select" required>
                            <option value="">-- Pilih Data Spasial --</option>
                            @foreach($dataSpasial as $ds)
                                <option value="{{ $ds->id }}">{{ $ds->title }} (Layer: {{ $ds->layer_name }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Judul Peta <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="edit_title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Instansi / Produsen</label>
                        <input type="text" name="publisher" id="edit_publisher" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi Singkat</label>
                        <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Status Publikasi <span class="text-danger">*</span></label>
                        <select name="status_publish" id="edit_status_publish" class="form-select" required>
                            <option value="1">Publish</option>
                            <option value="0">Draft</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
