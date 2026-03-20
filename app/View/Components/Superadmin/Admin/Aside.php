<?php

namespace App\View\Components\Superadmin\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Auth;

class Aside extends Component
{
    public $routes;

    public function __construct()
    {
        $userRole = Auth::check() ? Auth::user()->role : 'superadmin';
        
        $this->routes = $this->getRoutesByRole($userRole);
    }

    private function getRoutesByRole($role)
    {
        if ($role === 'admin') {
            return $this->getAdminRoutes();
        } elseif ($role === 'kasir') {
            return $this->getKasirRoutes();
        }
        
        return $this->getSuperadminRoutes();
    }

    private function getSuperadminRoutes()
    {
        return [
            [
                "label" => "Dashboard",
                "icon" => "fas fa-laptop",
                "route_name" => "dashboard",
                "route_active" => "dashboard",
                "is_dropdown" => false
            ],

            [
                "label" => "Data Master",
                "icon" => "fa fa-database",
                "route_active" => "superadmin.users.*|superadmin.kategori.*|superadmin.satuan-barang.*|superadmin.product.*|superadmin.customer.*|superadmin.supplier.*",
                "is_dropdown" => true,
                "dropdown" => [
                    [
                        "label" => "Data User",
                        "route_active" => "superadmin.users.*",
                        "route_name" => "superadmin.users.index",
                    ],
                    [
                        "label" => "Kategori Barang",
                        "route_active" => "superadmin.kategori.*",
                        "route_name" => "superadmin.kategori.index",
                    ],
                    [
                        "label" => "Satuan Barang",
                        "route_active" => "superadmin.satuan-barang.*",
                        "route_name" => "superadmin.satuan-barang.index",
                    ],
                    [
                        "label" => "Produk",
                        "route_active" => "superadmin.product.*",
                        "route_name" => "superadmin.product.index",
                    ],
                    [
                        "label" => "Customer",
                        "route_active" => "superadmin.customer.*",
                        "route_name" => "superadmin.customer.index",
                    ],
                    [
                        "label" => "Supplier",
                        "route_active" => "superadmin.supplier.*",
                        "route_name" => "superadmin.supplier.index",
                    ],
                ]
            ],

            [
                "label" => "Transaksi",
                "icon" => "fa fa-shopping-cart",
                "route_active" => "superadmin.purchase.*|superadmin.stock-opname.*",
                "is_dropdown" => true,
                "dropdown" => [
                    [
                        "label" => "Pembelian",
                        "route_active" => "superadmin.purchase.*",
                        "route_name" => "superadmin.purchase.index",
                    ],
                    [
                        "label" => "Stock Opname",
                        "route_active" => "superadmin.stock-opname.*",
                        "route_name" => "superadmin.stock-opname.index",
                    ],
                ]
            ],

            [
                "label" => "Laporan",
                "icon" => "fa fa-file-alt",
                "route_active" => "superadmin.reports.*",
                "is_dropdown" => true,
                "dropdown" => [
                    [
                        "label" => "Penjualan",
                        "route_active" => "superadmin.reports.sales-*",
                        "route_name" => "superadmin.reports.sales-period",
                    ],
                    [
                        "label" => "Pembelian",
                        "route_active" => "superadmin.reports.purchase-*",
                        "route_name" => "superadmin.reports.purchase-period",
                    ],
                    [
                        "label" => "Stok",
                        "route_active" => "superadmin.reports.stock*|superadmin.reports.low-stock|superadmin.reports.expiring*|superadmin.reports.expired*",
                        "route_name" => "superadmin.reports.stock",
                    ],
                    [
                        "label" => "Customer",
                        "route_active" => "superadmin.reports.customer-*",
                        "route_name" => "superadmin.reports.customer-data",
                    ],
                ]
            ],

            [
                "label" => "Kasir / POS",
                "icon" => "fa fa-cash-register",
                "route_name" => "kasir.pos.index",
                "route_active" => "kasir.pos.*",
                "is_dropdown" => false
            ],

        ];
    }

    private function getAdminRoutes()
    {
        return [
            [
                "label" => "Dashboard",
                "icon" => "fas fa-laptop",
                "route_name" => "admin.dashboard",
                "route_active" => "admin.dashboard",
                "is_dropdown" => false
            ],

            [
                "label" => "Data Master",
                "icon" => "fa fa-database",
                "route_active" => "admin.kategori.*|admin.satuan-barang.*|admin.product.*|admin.customer.*|admin.supplier.*",
                "is_dropdown" => true,
                "dropdown" => [
                    [
                        "label" => "Kategori Barang",
                        "route_active" => "admin.kategori.*",
                        "route_name" => "admin.kategori.index",
                    ],
                    [
                        "label" => "Satuan Barang",
                        "route_active" => "admin.satuan-barang.*",
                        "route_name" => "admin.satuan-barang.index",
                    ],
                    [
                        "label" => "Produk",
                        "route_active" => "admin.product.*",
                        "route_name" => "admin.product.index",
                    ],
                    [
                        "label" => "Customer",
                        "route_active" => "admin.customer.*",
                        "route_name" => "admin.customer.index",
                    ],
                    [
                        "label" => "Supplier",
                        "route_active" => "admin.supplier.*",
                        "route_name" => "admin.supplier.index",
                    ],
                ]
            ],

            [
                "label" => "Pembelian",
                "icon" => "fa fa-shopping-cart",
                "route_active" => "admin.purchase.*",
                "route_name" => "admin.purchase.index",
                "is_dropdown" => false
            ],

            [
                "label" => "Stock Opname",
                "icon" => "fa fa-clipboard-list",
                "route_active" => "admin.stock-opname.*",
                "route_name" => "admin.stock-opname.index",
                "is_dropdown" => false
            ],

            [
                "label" => "Laporan",
                "icon" => "fa fa-file-alt",
                "route_active" => "admin.reports.*",
                "route_name" => "admin.reports.index",
                "is_dropdown" => true,
                "dropdown" => [
                    [
                        "label" => "Penjualan",
                        "route_active" => "admin.reports.sales-*",
                        "route_name" => "admin.reports.sales-period",
                    ],
                    [
                        "label" => "Pembelian",
                        "route_active" => "admin.reports.purchase-*",
                        "route_name" => "admin.reports.purchase-period",
                    ],
                    [
                        "label" => "Stok",
                        "route_active" => "admin.reports.stock*|admin.reports.low-stock",
                        "route_name" => "admin.reports.stock",
                    ],
                    [
                        "label" => "Customer",
                        "route_active" => "admin.reports.customer-*",
                        "route_name" => "admin.reports.customer-data",
                    ],
                ]
            ],
        ];
    }

    private function getKasirRoutes()
    {
        return [
            [
                "label" => "Dashboard",
                "icon" => "fas fa-laptop",
                "route_name" => "kasir.dashboard",
                "route_active" => "kasir.dashboard",
                "is_dropdown" => false
            ],

            [
                "label" => "Kasir / POS",
                "icon" => "fa fa-cash-register",
                "route_name" => "kasir.pos.index",
                "route_active" => "kasir.pos.*",
                "is_dropdown" => false
            ],

            [
                "label" => "Customer",
                "icon" => "fa fa-users",
                "route_name" => "kasir.customer.index",
                "route_active" => "kasir.customer.*",
                "is_dropdown" => false
            ],

            [
                "label" => "Laporan Saya",
                "icon" => "fa fa-file-alt",
                "route_name" => "kasir.reports.mysales",
                "route_active" => "kasir.reports.*",
                "is_dropdown" => false
            ],
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.superadmin.admin.aside');
    }
}
