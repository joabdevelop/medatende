<?php

return [
    'title' => 'MoneyTrack',
    'logo_name' => 'MedAtende',  
    'logo_image' => 'images/logotipo.png',
    'menu' => [
        // Sidebar items:
        [
            'text' => 'Home',
            'route_name' => 'home',
            'icon' => 'home-outline',
            'icon_color' => 'red',
        ],
        [
            'text' => 'Dashboard',
            'route_name' => 'dashboard',
            'icon' => 'basketball-outline',
            'icon_color' => 'red',
        ],

        [
            'text' => 'Empresas',
            'route_name' => 'empresa.index',
            'icon' => 'people-outline',
            'icon_color' => 'red',
        ],
        [
            'text' => 'Orders',
           'route_name' => 'dashboard',
            'icon' => 'chatbubble-outline',
            'icon_color' => 'red',
        ],
         [
            'text' => 'Configurações',
            'icon' => 'barcode-outline',
            'submenu' => [
                [
                    'text' => 'Listar Usuários',
                    'route_name' => 'profile.index',
                    'icon' => 'radio-button-off',
                ],
                [
                    'text' => 'Registrar Usuarios',
                    'route_name' => 'profile.show',
                    'icon' => 'radio-button-off',
                ],

            ],
        ],
                 [
            'text' => 'Sign Out',
            'route_name' => 'dashboard',
            'icon' => 'log-out-outline',
            'icon_color' => 'red',
        ],
    ],
];