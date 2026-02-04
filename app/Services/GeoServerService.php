<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeoServerService
{
    protected $base, $user, $pass;

    public function __construct()
    {
        $this->base = rtrim(config('services.geoserver.url'), '/');
        $this->user = config('services.geoserver.user');
        $this->pass = config('services.geoserver.pass');
    }

    private function client()
    {
        return Http::withBasicAuth($this->user, $this->pass)
            ->withHeaders(['Content-Type' => 'application/json']);
    }

    public function createWorkspace($workspace)
    {
        $this->client()->post("{$this->base}/rest/workspaces", [
            'workspace' => ['name' => $workspace]
        ]);
    }

    public function createPostgisDatastore($workspace, $store, $db)
    {
        $this->client()->post("{$this->base}/rest/workspaces/{$workspace}/datastores", [
            'dataStore' => [
                'name' => $store,
                'connectionParameters' => [
                    'host' => $db['host'],
                    'port' => $db['port'],
                    'database' => $db['database'],
                    'user' => $db['username'],
                    'passwd' => $db['password'],
                    'dbtype' => 'postgis',
                    'schema' => 'public'
                ]
            ]
        ]);
    }

    public function publishLayer($workspace, $store, $table)
    {
        $this->client()->post("{$this->base}/rest/workspaces/{$workspace}/datastores/{$store}/featuretypes", [
            'featureType' => [
                'name' => $table,
                'nativeName' => $table
            ]
        ]);
    }
}
