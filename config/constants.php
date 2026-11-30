<?php

$arrAllPermissions = [
    'super admin',
    'developer with full access',
    'manage users',
    'manage distributors',    
    'product status',
    'manage products',
    'jacuzzi-app',
    'spa-app',
    'corporate-app',
    'cms',
];

return [
    'permissions' => $arrAllPermissions,

    'roles' => [
        [
            'name' => 'smart-spa',
            'permissions' => $arrAllPermissions,
        ],
        [
            'name' => 'public',
            'permissions' => [],
        ],
        [
            'name' => 'single product user',
            'permissions' => ['spa-app', 'product status'],
        ],
        [
            'name' => 'multiple product user',
            'permissions' => ['spa-app', 'manage products', 'manage users', 'product status'],
        ],
        [
            'name' => 'corporate product user',
            'permissions' => ['spa-app', 'manage products', 'manage users', 'product status'],
        ],        
        [
            'name' => 'distributor',
            'permissions' => ['product status', 'manage products'],
        ],
    ],
];
