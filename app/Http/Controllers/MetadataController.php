<?php

namespace App\Http\Controllers;

use App\Models\Metadata;
use Illuminate\Http\Request;
use App\Http\Requests\StoreMetadataRequest;
use App\Http\Requests\UpdateMetadataRequest;
use App\Services\ExtractMetadataService;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class MetadataController extends Controller
{
    /**
     * Display the metadata list page.
     */
    public function index()
    {
        return view('backend.metadata.index');
    }

    /**
     * Datatable AJAX endpoint
     */
    public function datatable(Request $request)
    {
        $query = Metadata::query()->latest();

        return DataTables::of($query)
            ->addColumn('actions', function ($row) {
                $buttons = '';

                if (auth()->user()->can('metadata.update')) {
                    $buttons .= '<button data-id="'.$row->id.'" class="btn btn-sm btn-primary btn-edit">Edit</button> ';
                }
                if (auth()->user()->can('metadata.delete')) {
                    $buttons .= '<button data-id="'.$row->id.'" class="btn btn-sm btn-danger btn-delete">Delete</button> ';
                }
                if (auth()->user()->can('metadata.verify') && $row->status == 'draft') {
                    $buttons .= '<button data-id="'.$row->id.'" class="btn btn-sm btn-warning btn-verify">Verify</button> ';
                }
                if (auth()->user()->can('metadata.approve') && $row->status == 'verified') {
                    $buttons .= '<button data-id="'.$row->id.'" class="btn btn-sm btn-success btn-approve">Approve</button> ';
                }
                if (auth()->user()->can('metadata.publish') && $row->status == 'approved') {
                    $buttons .= '<button data-id="'.$row->id.'" class="btn btn-sm btn-info btn-publish">Publish</button> ';
                }

                return $buttons;
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    /**
     * Store new metadata
     */
    public function store(StoreMetadataRequest $request, ExtractMetadataService $extract)
    {
        $data = $request->validated();

        // Convert keywords string → array
        if ($request->keywords) {
            $data['keywords'] = array_map('trim', explode(',', $request->keywords));
        }

        // Handle file upload
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('metadata', 'public');
            $data['file_path'] = $path;

            // Auto extract metadata
            $auto = $extract->extract(storage_path('app/public/' . $path));

            $data = array_merge($data, $auto);
        }

        // Set default workflow state
        $data['status'] = 'draft';
        $data['created_by'] = auth()->id();

        $metadata = Metadata::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Metadata created successfully',
            'data' => $metadata
        ]);
    }

    /**
     * Show item by ID (used for modal edit)
     */
    public function show(Metadata $metadata)
    {
        return response()->json($metadata);
    }

    /**
     * Update metadata
     */
    public function update(UpdateMetadataRequest $request, Metadata $metadata, ExtractMetadataService $extract)
    {
        $data = $request->validated();

        if ($request->keywords) {
            $data['keywords'] = array_map('trim', explode(',', $request->keywords));
        }

        if ($request->hasFile('file')) {
            if ($metadata->file_path) {
                Storage::disk('public')->delete($metadata->file_path);
            }

            $path = $request->file('file')->store('metadata', 'public');
            $data['file_path'] = $path;

            $auto = $extract->extract(storage_path('app/public/' . $path));
            $data = array_merge($data, $auto);
        }

        $metadata->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Metadata updated successfully'
        ]);
    }

    /**
     * Delete metadata
     */
    public function destroy(Metadata $metadata)
    {
        if ($metadata->file_path) {
            Storage::disk('public')->delete($metadata->file_path);
        }

        $metadata->delete();

        return response()->json([
            'success' => true,
            'message' => 'Metadata deleted successfully'
        ]);
    }

    /**
     * Workflow: VERIFY
     */
    public function verify(Metadata $metadata)
    {
        $metadata->update([
            'status' => 'verified',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Metadata verified']);
    }

    /**
     * Workflow: APPROVE
     */
    public function approve(Metadata $metadata)
    {
        $metadata->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Metadata approved']);
    }

    /**
     * Workflow: PUBLISH
     */
    public function publish(Metadata $metadata)
    {
        $metadata->update([
            'status' => 'published',
            'published_by' => auth()->id(),
            'published_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Metadata published']);
    }

    /**
     * History log
     */
    public function history(Metadata $metadata)
    {
        $logs = $metadata->activities()->latest()->get();

        return view('backend.metadata.history', compact('metadata', 'logs'));
    }
}
