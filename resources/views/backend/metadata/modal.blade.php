<!-- ADD MODAL / Generate Metadata -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="addForm">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="mdi mdi-database-plus"></i> Generate Metadata dari Data Spasial</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-info mb-3">
                        <i class="mdi mdi-information-outline"></i>
                        <strong>Cara kerja:</strong> Pilih Data Spasial yang sudah diupload. Sistem akan otomatis mengisi detail metadata dari data tersebut.
                    </div>
                    <div class="alert alert-danger error-area d-none"></div>

                    <!-- Step 1: Pilih Data Spasial -->
                    <div class="mb-3">
                        <label class="fw-bold">Data Spasial <span class="text-danger">*</span></label>
                        <select name="data_spasial_id" id="add_data_spasial_id" class="form-select" required>
                            <option value="">-- Pilih Data Spasial --</option>
                            @foreach(\App\Models\DataSpasial::orderBy('title')->get() as $d)
                                <option value="{{ $d->id }}" data-uuid="{{ $d->uuid }}">
                                    {{ $d->title }} 
                                    @if($d->layer_name) (Layer: {{ $d->layer_name }}) @endif
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Hanya data spasial yang sudah diupload ke sistem yang tampil di sini.</small>
                    </div>

                    <!-- Preview info (auto-fill) -->
                    <div id="preview-info" class="d-none">
                        <hr>
                        <h6 class="text-primary"><i class="mdi mdi-eye"></i> Pratinjau Data Spasial</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td class="text-muted" width="120">Format</td>
                                        <td>: <strong id="pv_format">-</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Tipe Geometri</td>
                                        <td>: <strong id="pv_geom">-</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Sistem Koordinat</td>
                                        <td>: <strong id="pv_srs">-</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Layer Name</td>
                                        <td>: <strong id="pv_layer">-</strong></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td class="text-muted" width="80">Batas Wilayah (BBOX)</td>
                                    </tr>
                                    <tr>
                                        <td><small id="pv_bbox" class="font-monospace text-success">-</small></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div id="pv_desc_wrap">
                            <strong>Deskripsi:</strong>
                            <p id="pv_desc" class="text-muted mb-0">-</p>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="mdi mdi-database-plus"></i> Generate Metadata
                    </button>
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
                        <label>Abstrak / Deskripsi</label>
                        <textarea name="abstract" id="edit_abstract" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Format Distribusi</label>
                            <input type="text" name="distribution_format" id="edit_distribution_format" class="form-control" placeholder="SHP, GeoJSON, dll">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Lisensi</label>
                            <input type="text" name="license" id="edit_license" class="form-control" placeholder="Open Data, CC-BY, dll">
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-warning" type="submit">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
/* Auto-fill preview ketika Data Spasial dipilih */
$('#add_data_spasial_id').on('change', function() {
    var id   = $(this).val();
    var uuid = $(this).find(':selected').data('uuid');
    if (!id) {
        $('#preview-info').addClass('d-none');
        return;
    }

    // Fetch info data spasial via AJAX
    $.get("{{ url('backend/data_spasial') }}/" + uuid + "/metadata-preview", function(res) {
        $('#preview-info').removeClass('d-none');
        $('#pv_format').text(res.spatial_format || '-');
        $('#pv_geom').text(res.geom_type || '-');
        $('#pv_srs').text(res.srs || 'EPSG:4326');
        $('#pv_layer').text(res.layer_name || '-');
        $('#pv_desc').text(res.description || '-');

        if (res.bbox && res.bbox.length === 4) {
            var b = res.bbox;
            $('#pv_bbox').text(
                'MinX: ' + b[0] + ', MinY: ' + b[1] +
                ', MaxX: ' + b[2] + ', MaxY: ' + b[3]
            );
        } else {
            $('#pv_bbox').text('Tidak tersedia');
        }
    }).fail(function() {
        $('#preview-info').addClass('d-none');
    });
});
</script>
