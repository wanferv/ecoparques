<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class MenuService
{
    public function getMenuForUser()
    {
        $user = Auth::user();

        if (!$user) {
            return [];
        }

        $permisos = $user->getAllPermissions()->pluck('name')->toArray();
        $isAdmin = $user->hasRole('admin');

        // Define tus menús y los permisos que requiere cada uno:
        $menu_definicion = [
            [
                'label' => 'Dashboard',
                'icon'  => 'ti ti-home',
                'route' => 'dashboard',
                'permiso' => 'ver dashboard', // Corregido: espacio en lugar de guion bajo
            ],
         /*    [
                'label' => 'Usuarios',
                'icon'  => 'ti ti-users',
                'route' => 'users',
                'permiso' => 'gestionar usuarios', // Corregido
            ], */
            [
                'label' => 'Ecoparque',
                'icon'  => 'ti ti-settings',
                'permiso' => null, // Se muestra si algún hijo aplica
                'children' => [
                    [
                        'label'   => 'Ecoparques',
                        'icon'    => 'ti ti-door-enter',
                        'route'   => 'ecoparques',
                        'permiso' => 'ingresos.view',
                    ],
                    [
                        'label' => 'Días sin Servicio',
                        'icon' => 'ti ti-calendar-off',
                        'route' => 'dias_sin_servicio',                                
                        'permiso' => 'eco_dias_sin_servicio',
                    ],
                    [
                        'label' => 'Lector de QR',
                        'icon' => 'ti ti-qrcode',
                        'route' => 'lectorqr',
                        'permiso' => 'eco_lector_qr',
                    ],
                    [
                        'label'   => 'Reservas',
                        'icon'    => 'ti ti-calendar',
                        'route'   => 'reservas',
                        'permiso' => 'ver_reservas',
                    ],
                 /*    [
                        'label'   => 'Pagos',
                        'icon'    => 'ti ti-credit-card',
                        'route'   => 'pagos',
                        'permiso' => 'pagos.view',
                    ], */
                ]
            ],
            [
                'label' => 'Reportes',
                'icon'  => 'ti ti-settings',
                'permiso' => null,
                'children' => [
                    [
                        'label' => 'Operativo',
                        'icon'  => 'ti ti-file-analytics',
                        'route' => 'reporte-operativo',
                        'permiso' => 'ver_reportes',
                    ],
                    [
                        'label' => 'Visitantes',
                        'icon'  => 'ti ti-users-group',
                        'route' => 'reporte-visitantes',
                        'permiso' => 'ver_reportes',
                    ],
                    [   
                        'label' => 'Histórico de Ocupación',
                        'icon'  => 'ti ti-calendar-stats',
                        'route' => 'reporte-historico-ocupacion',
                        'permiso' => 'ver_reportes',
                    ],
                    [
                        'label' => 'Comparativo Ecoparques',
                        'icon'  => 'ti ti-trophy',
                        'route' => 'reporte-comparativo-ecoparques',
                        'permiso' => 'ver_reportes',
                    ],
                ]
            ],
            [
                'label' => 'Configuración',
                'icon'  => 'ti ti-settings',
                'permiso' => null, 
                'children' => [
                    [
                        'label' => 'Personas',
                        'icon'  => 'ti ti-user-plus', 
                        'route' => 'personas',
                        'permiso' => 'gestionar_personas',
                    ],
                    [
                        'label' => 'Usuarios',
                        'icon'  => 'ti ti-users',
                        'route' => 'usuarios',
                        'permiso' => 'gestionar usuarios',
                    ],                      
                    [
                        'label' => 'Roles y Permisos',
                        'icon'  => 'ti ti-shield-lock',
                        'route' => 'roles-permisos',
                        'permiso' => 'rolesypermisos',
                    ],
                    [
                        'label'   => 'Auditoría',
                        'icon'    => 'ti ti-clipboard-text',
                        'route'   => 'auditoria',
                        'permiso' => 'ver_auditoria',
                    ],
                ]
            ],
        ];

        $final_menus = [];

        foreach ($menu_definicion as $item) {
            // Verificar el permiso del ítem principal
            $tienePermiso = $this->checkPermission($item, $permisos, $isAdmin);

            if ($tienePermiso) {
                // Si el ítem tiene hijos, filtra los hijos
                if (isset($item['children'])) {
                    $children = [];
                    foreach ($item['children'] as $child) {
                        if ($this->checkPermission($child, $permisos, $isAdmin)) {
                            $children[] = $child;
                        }
                    }
                    // Si hay hijos que pasaron la validación, agrega el padre con los hijos filtrados
                    if (!empty($children)) {
                        $item['children'] = $children;
                        $final_menus[] = $item;
                    }
                } else {
                    // Si no tiene hijos, simplemente agrega el ítem al menú final
                    $final_menus[] = $item;
                }
            }
        }

        return $final_menus;
    }

    private function checkPermission($item, $permisos, $isAdmin = false)
    {
        // Si es admin, tiene acceso total
        if ($isAdmin) {
            return true;
        }

        // Si el ítem no requiere un permiso, siempre lo incluye
        if (!isset($item['permiso']) || $item['permiso'] === null) {
            return true;
        }

        // Verifica si el permiso del ítem está en la lista de permisos del usuario
        return in_array($item['permiso'], $permisos);
    }
}
