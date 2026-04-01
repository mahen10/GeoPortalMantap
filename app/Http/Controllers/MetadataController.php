<?php

namespace App\Http\Controllers;

use App\Models\DataSpasial;
use App\Models\MetadataRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MetadataController extends Controller
{

    public function edit($uuid)
    {
        $data = DataSpasial::where('uuid',$uuid)
            ->with([
                'currentMetadata.identification',
                'currentMetadata.quality',
                'currentMetadata.contacts',
                'currentMetadata.distribution'
            ])
            ->firstOrFail();

        return view('backend.metadata.edit', compact('data'));
    }


   public function update(Request $request, $uuid)
{
    $data = DataSpasial::where('uuid',$uuid)->firstOrFail();

    $current = $data->currentMetadata;

    if($current){

        $current->update([
            'is_current' => false
        ]);

        $version = $current->version_number + 1;

    }else{

        $version = 1;

    }

    $record = MetadataRecord::create([
        'uuid' => Str::uuid(),
        'data_spasial_id' => $data->id,
        'version_number' => $version,
        'is_current' => true,
        'file_identifier' => Str::uuid()
    ]);

    $record->identification()->create($request->only([
        'title','abstract','purpose','topic_category'
    ]));

    $record->quality()->create($request->only([
        'lineage','accuracy_horizontal','accuracy_vertical'
    ]));

    $record->distribution()->create($request->only([
        'distribution_format','license','access_constraints'
    ]));

    $record->contacts()->create($request->only([
        'organization','individual_name','email','phone','role'
    ]));


    $record->load([
        'identification',
        'quality',
        'distribution',
        'contacts'
    ]);

    $record->update([
        'completeness' => $this->calculateCompleteness($record)
    ]);

    return back()->with('success','Metadata berhasil disimpan.');
}


    // =====================================
    // HITUNG COMPLETENESS
    // =====================================
    private function calculateCompleteness($record)
    {
        $score = 0;
        $total = 6;

        $ident = $record->identification;
        $quality = $record->quality;
        $dist = $record->distribution;
        $contact = $record->contacts->first();

        if (!empty($ident?->title)) $score++;
        if (!empty($ident?->abstract)) $score++;

        if (!empty($quality?->lineage)) $score++;

        if (!empty($dist?->distribution_format)) $score++;

        if (!empty($contact?->organization)) $score++;
        if (!empty($contact?->email)) $score++;

        return intval(($score / $total) * 100);
    }


    // =====================================
    // HISTORY METADATA
    // =====================================
    public function history($uuid)
    {
        $data = DataSpasial::where('uuid',$uuid)->firstOrFail();

        $versions = $data->metadataRecords()
            ->orderBy('version_number','desc')
            ->get();

        return view('backend.metadata.history', compact('data','versions'));
    }

}