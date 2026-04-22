<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$uuid = 'd4456e4d-7bd2-4889-bfbc-3e340e0dc399';
$katalog = App\Models\KatalogData::with(['dataSpasial', 'ogcService'])->where('uuid', $uuid)->first();

if ($katalog) {
    echo "Katalog Workspace: " . ($katalog->workspace ?? 'null') . "\n";
    echo "Katalog Layer: " . ($katalog->layer_name ?? 'null') . "\n";
    echo "DataSpasial Workspace: " . ($katalog->dataSpasial->workspace ?? 'null') . "\n";
    echo "DataSpasial Layer: " . ($katalog->dataSpasial->layer_name ?? 'null') . "\n";
    echo "Extent: " . json_encode($katalog->spatial_extent) . "\n";
    echo "GeoServer Config URL: " . config('services.geoserver.url') . "\n";
    echo "GeoServer Config Workspace: " . config('services.geoserver.workspace') . "\n";
} else {
    echo "Katalog not found.\n";
}
