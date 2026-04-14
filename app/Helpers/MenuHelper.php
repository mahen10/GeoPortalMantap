<?php

namespace App\Helpers;

class MenuHelper
{
    public static function sidebar()
    {
        $u = auth()->user();

        return [

            [
                'title' => 'Dashboard',
                'icon'  => 'mdi mdi-view-dashboard-outline',
                'route' => 'backend.dashboard',
                'show'  => true,
                'children' => []
            ],

            // ==================================
            // DATA MASTER (RBAC)
            // ==================================
            [
                'title' => 'Data Master',
                'icon'  => 'mdi mdi-database-cog',
                'show'  => (
                    $u->can('user.view') || 
                    $u->can('role.view') || 
                    $u->can('permission.view')
                ),
                'children' => [
                    [
                        'title' => 'Pengguna',
                        'route' => 'backend.users.index',
                        'show'  => $u->can('user.view'),
                    ],
                    [
                        'title' => 'Role',
                        'route' => 'backend.roles.index',
                        'show'  => $u->can('role.view'),
                    ],
                    [
                        'title' => 'Permission',
                        'route' => 'backend.permissions.index',
                        'show'  => $u->can('permission.view'),
                    ],
                ]
            ],

            // ==================================
            // PUBLIKASI
            // ==================================
            [
                'title' => 'Publikasi',
                'icon'  => 'mdi mdi-file',
                'show'  => (
                    $u->can('kategori_berita.view') ||
                    $u->can('berita.view') ||
                    $u->can('jdih.view') ||
                    $u->can('opd.view') ||
                    $u->can('kategori_album_foto.view')
                ),
                'children' => [
                    [
                        'title' => 'Berita',
                        'route' => 'backend.berita.index',
                        'show'  => $u->can('berita.view'),
                    ],
                    [
                        'title' => 'Kategori Berita',
                        'route' => 'backend.kategori_berita.index',
                        'show'  => $u->can('kategori_berita.view'),
                    ],
                    [
                        'title' => 'Album Foto',
                        'route' => 'backend.album_foto.index',
                        'show'  => $u->can('kategori_album_foto.view'),
                    ],
                    [
                        'title' => 'Kategori Foto',
                        'route' => 'backend.kategori_album_foto.index',
                        'show'  => $u->can('kategori_album_foto.view'),
                    ],
                    [
                        'title' => 'JDIH',
                        'route' => 'backend.jdih.index',
                        'show'  => $u->can('jdih.view'),
                    ],
                    [
                        'title' => 'OPD',
                        'route' => 'backend.opd.index',
                        'show'  => $u->can('opd.view'),
                    ],
                ]
            ],

            // ==================================
            // GEO DATA MODULE – (NASIONAL)
            // ==================================
            [
                'title' => 'Data Spasial',
                'icon'  => 'mdi mdi-map',
                'route' => 'backend.data_spasial.index',
                'show'  => $u->can('data_spasial.view'),
                'children' => []
            ],

            [
                'title' => 'Metadata',
                'icon'  => 'mdi mdi-file-document',
                'route' => 'backend.metadata.index',
                'show'  => $u->can('metadata.view'),
                'children' => []
            ],

            [
                'title' => 'Layanan OGC',
                'icon'  => 'mdi mdi-layers',
                'route' => 'backend.ogc.index',
                'show'  => $u->can('ogc.view'),
                'children' => []
            ],

            [
                'title' => 'Katalog Data (KUGI)',
                'icon'  => 'mdi mdi-book-open',
                'route' => 'backend.katalog.index',
                'show'  => $u->can('katalog.view'),
                'children' => []
            ],

            // ==================================
            // WORKFLOW
            // ==================================
            [
                'title' => 'Verifikasi Data',
                'icon'  => 'mdi mdi-check-decagram',
                'route' => 'backend.verify.index',
                'show'  => $u->can('data.verify') || $u->can('metadata.verify'),
                'children' => []
            ],

            [
                'title' => 'Validasi Data',
                'icon'  => 'mdi mdi-clipboard-check',
                'route' => 'backend.validate.index',
                'show'  => $u->can('data.validate') || $u->can('metadata.validate'),
                'children' => []
            ],

            // MONITOR
            [
                'title' => 'Monitoring',
                'icon'  => 'mdi mdi-chart-line',
                'route' => 'backend.monitoring.index',
                'show'  => $u->can('data.monitor') || $u->can('metadata.monitor'),
                'children' => []
            ],
        ];
    }
}
