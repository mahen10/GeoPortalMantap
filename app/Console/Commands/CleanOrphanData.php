<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\KatalogData;
use App\Models\Metadata;
use App\Models\MetadataRecord;

class CleanOrphanData extends Command
{
    protected $signature   = 'data:clean-orphan';
    protected $description = 'Hapus katalog & metadata yang data spasialnya sudah tidak ada';

    public function handle(): int
    {
        // ───────────────────────────────────────────────
        // 1. KatalogData orphan (data_spasial sudah dihapus)
        // ───────────────────────────────────────────────
        $katalogOrphan = KatalogData::whereNotNull('data_spasial_id')
            ->whereDoesntHave('dataSpasial')
            ->get();

        $katalogNull = KatalogData::whereNull('data_spasial_id')->get();

        $totalKatalog = $katalogOrphan->count() + $katalogNull->count();
        $katalogOrphan->each->forceDelete();
        $katalogNull->each->forceDelete();

        $this->info("✅ KatalogData dihapus: {$totalKatalog} baris");

        // ───────────────────────────────────────────────
        // 2. Metadata orphan
        // ───────────────────────────────────────────────
        $metaOrphan = Metadata::whereNotNull('data_spasial_id')
            ->whereDoesntHave('dataSpasial')
            ->get();

        $metaNull = Metadata::whereNull('data_spasial_id')->get();

        $totalMeta = $metaOrphan->count() + $metaNull->count();
        $metaOrphan->each->forceDelete();
        $metaNull->each->forceDelete();

        $this->info("✅ Metadata dihapus: {$totalMeta} baris");

        // ───────────────────────────────────────────────
        // 3. MetadataRecord orphan
        // ───────────────────────────────────────────────
        $recOrphan = MetadataRecord::whereNotNull('data_spasial_id')
            ->whereDoesntHave('dataSpasial')
            ->get();

        $totalRec = $recOrphan->count();
        $recOrphan->each->forceDelete();

        $this->info("✅ MetadataRecord dihapus: {$totalRec} baris");

        $this->info('🎉 Selesai! Semua data orphan sudah dibersihkan.');
        return self::SUCCESS;
    }
}
