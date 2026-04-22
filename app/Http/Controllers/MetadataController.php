<?php

namespace App\Http\Controllers;

use App\Models\DataSpasial;
use App\Models\Metadata;
use App\Models\MetadataRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class MetadataController extends Controller
{
    // =====================================
    // INDEX — Daftar semua metadata
    // =====================================
    public function index()
    {
        return view('backend.metadata.index');
    }

    // =====================================
    // DATATABLE AJAX
    // =====================================
    public function datatable(Request $request)
    {
        // Hanya tampilkan metadata yang data spasialnya MASIH ADA
        $query = Metadata::with(['dataSpasial', 'createdBy'])
            ->whereHas('dataSpasial')        // ← filter orphan
            ->select('metadata.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('created_at', fn($r) => $r->created_at->format('Y-m-d'))
            ->addColumn('data_spasial_title', fn($r) => optional($r->dataSpasial)->title ?? '-')
            ->addColumn('status_badge', function ($r) {
                $status = $r->status ?? 'draft';
                $colors = [
                    'draft'     => 'secondary',
                    'verified'  => 'info',
                    'approved'  => 'warning',
                    'published' => 'success',
                ];
                $color = $colors[$status] ?? 'secondary';
                return '<span class="badge bg-' . $color . '">' . ucfirst($status) . '</span>';
            })
            ->addColumn('action', function ($r) {
                $uuid    = optional($r->dataSpasial)->uuid ?? '#';
                $editUrl = route('backend.metadata.edit', $uuid);
                return '
                <div class="btn-group btn-group-sm">
                    <a href="' . $editUrl . '" class="btn btn-warning btn-sm">
                        <i class="mdi mdi-pencil"></i> Edit
                    </a>
                </div>';
            })
            ->rawColumns(['action', 'status_badge'])
            ->make(true);
    }

    // =====================================
    // SHOW — Detail metadata (JSON)
    // =====================================
    public function show($id)
    {
        $metadata = Metadata::with('dataSpasial')->findOrFail($id);
        return response()->json($metadata);
    }

    // =====================================
    // STORE — Buat metadata baru
    // =====================================
    public function store(Request $request)
    {
        $request->validate([
            'data_spasial_id' => 'required|exists:data_spasials,id',
        ]);

        $metadata = Metadata::firstOrCreate(
            ['data_spasial_id' => $request->data_spasial_id],
            [
                'uuid'       => Str::uuid(),
                'created_by' => auth()->id(),
            ]
        );

        return response()->json(['message' => 'Metadata berhasil dibuat', 'data' => $metadata]);
    }

    // =====================================
    // UPDATE — Simpan perubahan metadata
    // (dipakai oleh form edit data spasial)
    // =====================================
    public function update(Request $request, $uuid)
    {
        $data = DataSpasial::where('uuid', $uuid)->firstOrFail();

        // ── Ambil atau buat MetadataRecord (tidak buat versi baru setiap simpan)
        $current = $data->currentMetadata;

        if (!$current) {
            // Pertama kali simpan
            $current = MetadataRecord::create([
                'uuid'            => Str::uuid(),
                'data_spasial_id' => $data->id,
                'version_number'  => 1,
                'is_current'      => true,
                'file_identifier' => Str::uuid(),
            ]);
        }

        // ── Simpan sub-tabel menggunakan foreign key yang benar
        $current->identification()->updateOrCreate(
            ['metadata_record_id' => $current->id],
            array_filter($request->only(['title', 'abstract', 'purpose', 'topic_category']), fn($v) => $v !== null)
        );

        $current->quality()->updateOrCreate(
            ['metadata_record_id' => $current->id],
            array_filter($request->only(['lineage', 'accuracy_horizontal', 'accuracy_vertical']), fn($v) => $v !== null)
        );

        $current->distribution()->updateOrCreate(
            ['metadata_record_id' => $current->id],
            array_filter($request->only(['distribution_format', 'license', 'access_constraints']), fn($v) => $v !== null)
        );

        // Contacts: update yang pertama atau buat baru
        $contactData = array_filter(
            $request->only(['organization', 'individual_name', 'email', 'phone', 'role']),
            fn($v) => $v !== null
        );
        if (!empty($contactData)) {
            $current->contacts()->updateOrCreate(
                ['metadata_record_id' => $current->id],
                $contactData
            );
        }

        // ── Reload relasi dan hitung kelengkapan
        $current->load(['identification', 'quality', 'distribution', 'contacts']);
        $completeness = $this->calculateCompleteness($current);

        $current->update(['completeness' => $completeness]);

        // ── Juga update kolom description di DataSpasial jika title diisi
        if ($request->filled('abstract')) {
            $data->update(['description' => $request->abstract]);
        }

        return back()->with('success', "Metadata berhasil disimpan. Kelengkapan: {$completeness}%");
    }


    // =====================================
    // DESTROY — Hapus metadata
    // =====================================
    public function destroy($id)
    {
        $metadata = Metadata::findOrFail($id);
        $metadata->delete();
        return response()->json(['message' => 'Metadata berhasil dihapus']);
    }

    // =====================================
    // EDIT — Form edit metadata data spasial
    // =====================================
    public function edit($uuid)
    {
        $data = DataSpasial::where('uuid', $uuid)
            ->with([
                'currentMetadata.identification',
                'currentMetadata.quality',
                'currentMetadata.contacts',
                'currentMetadata.distribution'
            ])
            ->firstOrFail();

        return view('backend.metadata.edit', compact('data'));
    }

    // =====================================
    // PREVIEW — AJAX auto-fill info data spasial
    // =====================================
    public function preview($uuid)
    {
        $ds = DataSpasial::where('uuid', $uuid)
            ->with('opd')
            ->firstOrFail();

        return response()->json([
            'id'             => $ds->id,
            'uuid'           => $ds->uuid,
            'title'          => $ds->title,
            'description'    => $ds->description,
            'spatial_format' => $ds->spatial_format,
            'geom_type'      => $ds->geom_type,
            'srs'            => $ds->srs,
            'bbox'           => $ds->bbox,          // array [minX, minY, maxX, maxY]
            'layer_name'     => $ds->layer_name,
            'workspace'      => $ds->workspace,
            'opd'            => $ds->opd?->name,
            'file_size'      => $ds->file_size,
        ]);
    }

    // =====================================
    // HISTORY METADATA
    // =====================================
    public function history($uuid)
    {
        $data = DataSpasial::where('uuid', $uuid)->firstOrFail();

        $versions = $data->metadataRecords()
            ->orderBy('version_number', 'desc')
            ->get();

        return view('backend.metadata.history', compact('data', 'versions'));
    }

    // =====================================
    // WORKFLOW: VERIFY
    // =====================================
    public function verify($metadata)
    {
        $record = Metadata::findOrFail($metadata);
        $record->update(['status' => 'verified', 'updated_by' => auth()->id()]);
        return response()->json(['message' => 'Metadata berhasil diverifikasi']);
    }

    // =====================================
    // WORKFLOW: APPROVE
    // =====================================
    public function approve($metadata)
    {
        $record = Metadata::findOrFail($metadata);
        $record->update(['status' => 'approved', 'updated_by' => auth()->id()]);
        return response()->json(['message' => 'Metadata berhasil disetujui']);
    }

    // =====================================
    // WORKFLOW: PUBLISH
    // =====================================
    public function publish($metadata)
    {
        $record = Metadata::findOrFail($metadata);
        $record->update(['status' => 'published', 'updated_by' => auth()->id()]);
        return response()->json(['message' => 'Metadata berhasil dipublish']);
    }

    // =====================================
    // HITUNG COMPLETENESS
    // =====================================
    private function calculateCompleteness($record)
    {
        $score = 0;
        $total = 6;

        $ident   = $record->identification;
        $quality = $record->quality;
        $dist    = $record->distribution;
        $contact = $record->contacts->first();

        if (!empty($ident?->title))               $score++;
        if (!empty($ident?->abstract))            $score++;
        if (!empty($quality?->lineage))           $score++;
        if (!empty($dist?->distribution_format))  $score++;
        if (!empty($contact?->organization))      $score++;
        if (!empty($contact?->email))             $score++;

        return intval(($score / $total) * 100);
    }
}