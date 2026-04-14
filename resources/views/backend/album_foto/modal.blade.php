<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <form id="addForm" class="modal-content" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Galeri Foto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger d-none error-area"></div>

                <div class="mb-3">
                    <label>Kategori Foto</label>
                    <select name="kategori_id" class="form-control">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Judul Foto</label>
                    <input type="text" name="judul" class="form-control" placeholder="Contoh: Rapat Paripurna">
                </div>

                <div class="mb-3">
                    <label>Upload Gambar</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label>Deskripsi Singkat (Opsional)</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="mdi mdi-close"></i> Tutup</button>
                <button type="submit" class="btn btn-success"><i class="mdi mdi-content-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>