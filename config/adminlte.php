<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    |
    | Here you can change the default title of your admin panel.
    |
    | For detailed instructions you can look the title section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'title' => 'Gestion SAPAM',
    'title_prefix' => '',
    'title_postfix' => '',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    |
    | Here you can activate the favicon.
    |
    | For detailed instructions you can look the favicon section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_ico_only' => false,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Google Fonts
    |--------------------------------------------------------------------------
    |
    | Here you can allow or not the use of external google fonts. Disabling the
    | google fonts may be useful if your admin panel internet access is
    | restricted somehow.
    |
    | For detailed instructions you can look the google fonts section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Logo
    |--------------------------------------------------------------------------
    |
    | Here you can change the logo of your admin panel.
    |
    | For detailed instructions you can look the logo section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'logo' => '<b>SAPAM</b> gestión',
    'logo_img' => 'images/sapam.png',
    'logo_img_class' => 'brand-image img-circle elevation-3',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'Admin Logo',

    /*
    |--------------------------------------------------------------------------
    | Authentication Logo
    |--------------------------------------------------------------------------
    |
    | Here you can setup an alternative logo to use on your login and register
    | screens. When disabled, the admin panel logo will be used instead.
    |
    | For detailed instructions you can look the auth logo section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'auth_logo' => [
        'enabled' => false,
        'img' => [
            'path' => 'images/sapam.png',
            'alt' => 'Auth Logo',
            'class' => '',
            'width' => 50,
            'height' => 50,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Preloader Animation
    |--------------------------------------------------------------------------
    |
    | Here you can change the preloader animation configuration. Currently, two
    | modes are supported: 'fullscreen' for a fullscreen preloader animation
    | and 'cwrapper' to attach the preloader animation into the content-wrapper
    | element and avoid overlapping it with the sidebars and the top navbar.
    |
    | For detailed instructions you can look the preloader section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'preloader' => [
        'enabled' => true,
        'mode' => 'fullscreen',
        'img' => [
            'path' => 'images/sapam.png',
            'alt' => 'AdminLTE Preloader Image',
            'effect' => 'animation__shake',
            'width' => 60,
            'height' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    |
    | Here you can activate and change the user menu.
    |
    | For detailed instructions you can look the user menu section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'usermenu_enabled' => true,
    'usermenu_header' => false,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => false,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | Here we change the layout of your admin panel.
    |
    | For detailed instructions you can look the layout section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => null,
    'layout_fixed_navbar' => null,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => true,

    /*
    |--------------------------------------------------------------------------
    | Authentication Views Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the authentication views.
    |
    | For detailed instructions you can look the auth classes section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the admin panel.
    |
    | For detailed instructions you can look the admin panel classes here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-white navbar-light',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar of the admin panel.
    |
    | For detailed instructions you can look the sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | Control Sidebar (Right Sidebar)
    |--------------------------------------------------------------------------
    |
    | Here we can modify the right sidebar aka control sidebar of the admin panel.
    |
    | For detailed instructions you can look the right sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    |
    | Here we can modify the url settings of the admin panel.
    |
    | For detailed instructions you can look the urls section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_route_url' => false,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => false,
    'disable_darkmode_routes' => false,

    /*
    |--------------------------------------------------------------------------
    | Laravel Asset Bundling
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Laravel Asset Bundling option for the admin panel.
    | Currently, the next modes are supported: 'mix', 'vite' and 'vite_js_only'.
    | When using 'vite_js_only', it's expected that your CSS is imported using
    | JavaScript. Typically, in your application's 'resources/js/app.js' file.
    | If you are not using any of these, leave it as 'false'.
    |
    | For detailed instructions you can look the asset bundling section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'laravel_asset_bundling' => false,
    'laravel_css_path' => 'css/app.css',
    'laravel_js_path' => 'js/app.js',

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar/top navigation of the admin panel.
    |
    | For detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'menu' => [
        [
            'text' => ' Pagar Recibo',
            'icon' => 'fas fa-fw fa-receipt',
            'classes' => 'bg_blue text_white',
            'submenu' => [
                [
                    'text' => 'Realizar Pago',
                    'url' => 'admin/adeudos',
                    'icon' => 'fas fa-fw fa-hand-holding-dollar',
                    'classes' => 'bg_white text_black',
                ],
                [
                    'text' => 'Lista de Recibos',
                    'url' => 'admin/adeudos/recibo',
                    'icon' => 'fas fa-fw fa-bars',
                    'classes' => 'bg_white text_black',
                ],

            ],
        ],
        [
            'text' => 'Contratos',
            'icon' => 'fas fa-fw fa-file-invoice',
            'classes' => 'bg_blue text_white',
            'submenu' => [
                [
                    'text' => 'Crear contratos',
                    'url' => 'admin/contratos/create',
                    'icon' => 'fas fa-fw fa-circle-plus',
                    'classes' => 'bg_white text_black',
                ],
                [
                    'text' => 'Lista de Contratos',
                    'url' => 'admin/contratos',
                    'icon' => 'fas fa-fw fa-file-circle-check',
                    'classes' => 'bg_white text_black',
                ],
                [
                    'text' => ' Contratos Baja',
                    'url' => 'admin/contratos/baja',
                    'icon' => 'fas fa-fw fa-file-circle-xmark',
                    'classes' => 'bg_white text_black',
                ],

            ],
        ],
        [
            'text' => 'Servicios',
            'icon' => 'fas fa-fw fa-hand-holding-droplet',
            'classes' => 'bg_blue text_white',
            'submenu' => [
                [
                    'text' => 'Nuevo Servicio',
                    'url' => '/admin/servicios/create',
                    'icon' => 'fas fa-fw fa-circle-plus',
                    'classes' => 'bg_white text_black',
                ],
                [
                    'text' => 'Pendientes',
                    'url' => 'admin/servicios',
                    'icon' => 'fas fa-fw fa-clock',
                    'classes' => 'bg_white text_black',
                ],
                [
                    'text' => 'Realizados',
                    'url' => 'admin/servicios/realizado',
                    'icon' => 'fas fa-fw fa-clipboard-check',
                    'classes' => 'bg_white text_black',
                ],

            ],
        ],
        [
            'text' => 'Egresos',
            'icon' => 'fas fa-fw fa-right-from-bracket',
            'classes' => 'bg_blue text_white',
            'submenu' => [
                [
                    'text' => 'Nuevo Egreso',
                    'url' => '/admin/egresos/create',
                    'icon' => 'fas fa-fw fa-circle-plus',
                    'classes' => 'bg_white text_black',
                ],
                [
                    'text' => 'Egresos realizados',
                    'url' => 'admin/egresos',
                    'icon' => 'fas fa-fw fa-sack-dollar',
                    'classes' => 'bg_white text_black',
                    'can' => '!is-admin',
                ],
                [
                    'text' => 'Egresos de las cajas',
                    'url' => 'admin/egresos/todos',
                    'icon' => 'fas fa-fw fa-clipboard-check',
                    'classes' => 'bg_white text_black',
                    'can' => 'is-admin',
                ],

            ],
        ],
        [
            'text' => 'Corte de caja',
            'icon' => 'fas fa-fw fa-cash-register',
            'classes' => 'bg_blue text_white',
            'submenu' => [
                [
                    'text' => ' Aperturar Caja',
                    'url' => 'admin/cortecaja/aperturar',
                    'icon' => 'fas fa-fw fa-lock-open',
                    'classes' => 'bg_white text_black',
                ],
                [
                    'text' => 'Cerrar caja',
                    'url' => 'admin/cortecaja/cerrar',
                    'icon' => 'fas fa-fw fa-lock',
                    'classes' => 'bg_white text_black',
                ],
                [
                    'text' => 'Listado de cortes',
                    'url' => 'admin/cortecaja',
                    'icon' => 'fas fa-fw fa-clipboard-list',
                    'classes' => 'bg_white text_black',
                    'can' => 'is-admin',
                ],

            ],
        ],
        [
            'text' => 'Contribuyentes',
            'icon' => 'fas fa-fw fa-users',
            'classes' => 'bg_blue text_white',
            'submenu' => [
                [
                    'text' => 'Activos',
                    'url' => 'admin/contribuyentes',
                    'icon' => 'fas fa-fw fa-user-check',
                    'classes' => 'bg_white text_black',
                ],
                [
                    'text' => 'Baja',
                    'url' => 'admin/contribuyentes/baja',
                    'icon' => 'fas fa-fw fa-user-minus',
                    'classes' => 'bg_white text_black',
                ],

            ],
        ],
        [
            'text' => 'Viviendas',
            'url' => 'admin/viviendas',
            'icon' => 'fas fa-fw fa-house',
            'classes' => 'bg_blue text_white',
        ],

        [
            'text' => 'Adimnistrador',
            'icon' => 'fas fa-user-tie',
            'classes' => 'bg_blue text_white',
            'can' => 'is-admin',
            'submenu' => [

                [
                    'text' => 'Usuarios',
                    'icon' => 'fas fa-user',
                    'classes' => 'bg_blue text_white',
                    'submenu' => [
                        [
                            'text' => 'Usuarios del sistema',
                            'url' => 'admin/usuarios',
                            'icon' => 'fas fa-address-book',
                            'classes' => 'bg_white text_black',
                        ],

                    ],
                ],
                [
                    'text' => 'Roles',
                    'icon' => 'fas fa-fw fa-briefcase',
                    'classes' => 'bg_blue text_white',
                    'submenu' => [
                        [
                            'text' => 'Listado de roles',
                            'url' => 'admin/roles',
                            'icon' => 'fas fa-bars',
                            'classes' => 'bg_white text_black',
                        ],

                    ],
                ],
                [
                    'text' => 'Cajas de Cobro',
                    'icon' => 'fas fa-cash-register',
                    'classes' => 'bg_blue text_white',
                    'submenu' => [
                        [
                            'text' => 'Cajas Activas',
                            'url' => 'admin/cajas',
                            'icon' => 'fas fa-store',
                            'classes' => 'bg_white text_black',
                        ],
                        [
                            'text' => 'Cajas de Baja',
                            'url' => 'admin/cajas/baja',
                            'icon' => 'fas fa-store-slash',
                            'classes' => 'bg_white text_black',
                        ],

                    ],

                ],
                [
                    'text' => 'Tipos de Contratos',
                    'icon' => 'fas fa-file-contract',
                    'classes' => 'bg_blue text_white',
                    'submenu' => [
                        [
                            'text' => 'Tipos Activos',
                            'url' => 'admin/tiposcontratos',
                            'icon' => 'fas fa-check-circle',
                            'classes' => 'bg_white text_black',
                        ],
                        [
                            'text' => 'Tipos de Baja',
                            'url' => 'admin/tiposcontratos/baja',
                            'icon' => 'fas fa-minus-circle',
                            'classes' => 'bg_white text_black',
                        ],

                    ],

                ],
                [
                    'text' => 'Tipos de Servicios',
                    'icon' => 'fas fa-hand-holding',
                    'classes' => 'bg_blue text_white',
                    'submenu' => [
                        [
                            'text' => 'Tipos Activas',
                            'url' => 'admin/tiposervicios',
                            'icon' => 'fas fa-check-circle',
                            'classes' => 'bg_white text_black',
                        ],
                        [
                            'text' => 'Tipos de Baja',
                            'url' => 'admin/tiposervicios/baja',
                            'icon' => 'fas fa-minus-circle',
                            'classes' => 'bg_white text_black',
                        ],

                    ],

                ],

            ],
        ],


    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    |
    | Here we can modify the menu filters of the admin panel.
    |
    | For detailed instructions you can look the menu filters section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins Initialization
    |--------------------------------------------------------------------------
    |
    | Here we can modify the plugins used inside the admin panel.
    |
    | For detailed instructions you can look the plugins section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Plugins-Configuration
    |
    */

    'plugins' => [
        'Datatables' => [
            'active' => true,
            'files' => [
                // 1. DATA TABLES CORE (JS)
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js',
                ],
                // 2. DATA TABLES BOOTSTRAP 4 (JS) - Debe ir después del Core JS
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.25/js/dataTables.bootstrap4.min.js',
                ],
                // 3. DATA TABLES BOOTSTRAP 4 (CSS)
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css',
                ],

                // DEPENDENCIAS PARA EXPORTACIÓN (ZIP, PDFMake)
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js',
                ],

                // 4. BUTTONS CORE (JS) - Debe ir después de Core JS y dependencias
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js',
                ],
                // 5. BUTTONS BOOTSTRAP 4 (JS)
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/buttons/1.7.1/js/buttons.bootstrap4.min.js',
                ],
                // 6. TIPOS DE BOTONES (HTML5, Print, etc.)
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/buttons/1.7.1/js/buttons.colVis.min.js',
                ],
                // 7. BUTTONS BOOTSTRAP 4 (CSS)
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/buttons/1.7.1/css/buttons.bootstrap4.min.css',
                ],
            ],
        ],
        'Select2' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.css',
                ],
            ],
        ],
        'Chartjs' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.0/Chart.bundle.min.js',
                ],
            ],
        ],
        'Sweetalert2' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => true,
                    // Cargar la última versión del JS
                    'location' => '//cdn.jsdelivr.net/npm/sweetalert2@11',
                ],
                [
                    'type' => 'css',
                    'asset' => true,
                    // Cargar la última versión del CSS
                    'location' => '//cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css',
                ],
            ],
        ],
        'Pace' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-radar.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | IFrame
    |--------------------------------------------------------------------------
    |
    | Here we change the IFrame mode configuration. Note these changes will
    | only apply to the view that extends and enable the IFrame mode.
    |
    | For detailed instructions you can look the iframe mode section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/IFrame-Mode-Configuration
    |
    */

    'iframe' => [
        'default_tab' => [
            'url' => null,
            'title' => null,
        ],
        'buttons' => [
            'close' => true,
            'close_all' => true,
            'close_all_other' => true,
            'scroll_left' => true,
            'scroll_right' => true,
            'fullscreen' => true,
        ],
        'options' => [
            'loading_screen' => 1000,
            'auto_show_new_tab' => true,
            'use_navbar_items' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Livewire support.
    |
    | For detailed instructions you can look the livewire here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'livewire' => false,
];
