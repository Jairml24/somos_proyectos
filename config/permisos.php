<?php

/*
 * CATÁLOGO DE PERMISOS
 *
 * Cada módulo declara sus permisos aquí. Los nombres quedan como "modulo.accion"
 * (por ejemplo "usuarios.ver"). Después de agregar un módulo o una acción nueva,
 * ejecuta:  php artisan db:seed --class=RolesPermisosSeeder
 *
 * La pantalla de Roles lee este archivo para mostrar las casillas agrupadas.
 */
return [
    'canales' => [
        'etiqueta' => 'Canales de captación',
        'permisos' => [
            'ver' => 'Ver listado',
            'crear' => 'Crear',
            'editar' => 'Editar',
            'estado' => 'Activar / desactivar',
            'eliminar' => 'Eliminar',
        ],
    ],
    'clientes' => [
        'etiqueta' => 'Clientes',
        'permisos' => [
            'ver' => 'Ver listado',
            'crear' => 'Crear',
            'editar' => 'Editar',
            'estado' => 'Activar / desactivar',
            'eliminar' => 'Eliminar',
        ],
    ],

    'proveedores' => [
        'etiqueta' => 'Proveedores',
        'permisos' => [
            'ver' => 'Ver listado',
            'crear' => 'Crear',
            'editar' => 'Editar',
            'estado' => 'Activar / desactivar',
            'eliminar' => 'Eliminar',
        ],
    ],

    'profesionales' => [
        'etiqueta' => 'Profesionales',
        'permisos' => [
            'ver' => 'Ver listado',
            'crear' => 'Crear',
            'editar' => 'Editar',
            'estado' => 'Activar / desactivar',
            'eliminar' => 'Eliminar',
        ],
    ],

    'ubicaciones' => [
        'etiqueta' => 'Ubicaciones',
        'permisos' => ['ver' => 'Ver listado', 'crear' => 'Crear', 'editar' => 'Editar', 'estado' => 'Activar / desactivar', 'eliminar' => 'Eliminar'],
    ],

     'tipos_proyecto' => [
        'etiqueta' => 'Tipos de proyecto',
        'permisos' => [
            'ver' => 'Ver listado',
            'crear' => 'Crear',
            'editar' => 'Editar',
            'estado' => 'Activar / desactivar',
            'eliminar' => 'Eliminar',
        ],
    ],

    'tipos_terreno' => [
        'etiqueta' => 'Tipos de terreno',
        'permisos' => [
            'ver' => 'Ver listado',
            'crear' => 'Crear',
            'editar' => 'Editar',
            'estado' => 'Activar / desactivar',
            'eliminar' => 'Eliminar',
        ],
    ],

    'formas_pago' => [
        'etiqueta' => 'Formas de pago',
        'permisos' => [
            'ver' => 'Ver listado',
            'crear' => 'Crear',
            'editar' => 'Editar',
            'estado' => 'Activar / desactivar',
            'eliminar' => 'Eliminar',
        ],
    ],

    'usuarios' => [
        'etiqueta' => 'Usuarios',
        'permisos' => [
            'ver' => 'Ver listado',
            'crear' => 'Crear',
            'editar' => 'Editar',
            'estado' => 'Activar / desactivar',
            'eliminar' => 'Eliminar',
        ],
    ],

    'roles' => [
        'etiqueta' => 'Roles',
        'permisos' => [
            'ver' => 'Ver listado',
            'crear' => 'Crear',
            'editar' => 'Editar',
            'eliminar' => 'Eliminar',
        ],
    ],

    'agenda' => [
        'etiqueta' => 'Agenda',
        'permisos' => [
            'ver' => 'Ver calendario',
            'crear' => 'Agendar',
            'editar' => 'Editar',
            'eliminar' => 'Eliminar',
        ],
    ],

    'empresa' => [
        'etiqueta' => 'Datos de la empresa',
        'permisos' => [
            'ver' => 'Ver',
            'editar' => 'Editar',
        ],
    ],

    'backups' => [
        'etiqueta' => 'Copias de seguridad',
        'permisos' => [
            'ver' => 'Ver historial',
            'crear' => 'Generar backup',
            'descargar' => 'Descargar backup',
            'eliminar' => 'Eliminar backup',
        ],
    ],
];