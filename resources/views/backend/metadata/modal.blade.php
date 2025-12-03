<!-- ADD MODAL -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form id="addForm">
                @csrf

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Generate Metadata</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-danger error-area d-none"></div>

                    <div class="mb-3">
                        <label>Data Spasial</label>
                        <select name="data_spasial_id" class="form-control" required>
                            <option value="">-- Pilih Data Spasial --</option>
                            @foreach(\App\Models\DataSpasial::all() as $d)
                                <option value="{{ $d->id }}">{{ $d->nama_file }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Generate</button>
                </div>

            </form>

        </div>
    </div>
</div>




<!-- EDIT MODAL -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form id="editForm">
                @csrf
                @method('PUT')

                <input type="hidden" id="edit_id">

                <div class="modal-header bg-warning">
                    <h5 class="modal-title">Edit Metadata</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="alert alert-danger error-area d-none"></div>

                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="title" id="edit_title" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Abstrak</label>
                        <textarea name="abstract" id="edit_abstract" class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Keywords (pisahkan dengan koma)</label>
                        <input type="text" name="keywords" id="edit_keywords" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Resolusi Spasial</label>
                        <input type="text" name="spatial_resolution" id="edit_spatial_resolution" class="form-control">
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-warning" type="submit">Simpan perubahan</button>
                </div>

            </form>

        </div>
    </div>
</div>
