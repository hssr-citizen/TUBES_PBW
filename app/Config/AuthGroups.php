<?php

namespace Config;

use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

class AuthGroups extends ShieldAuthGroups
{
    public string $defaultGroup = 'staff';

    public array $groups = [
        'staff' => [
            'title'       => 'Staff',
            'description' => 'Karyawan gudang.',
        ],
        'manager' => [
            'title'       => 'Manajer',
            'description' => 'Pengelola operasional gudang.',
        ],
        'owner' => [
            'title'       => 'Owner',
            'description' => 'Pemilik dan pengelola akses aplikasi.',
        ],
    ];

    public array $permissions = [];

    public array $matrix = [
        'staff'   => [],
        'manager' => [],
        'owner'   => [],
    ];
}
