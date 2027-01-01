<?php

use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

if (!function_exists('getMenus')) {
    /**
     * Menu utama (header) disesuaikan dengan role user.
     * Roles: direktur, sdm, kepala_unit, karyawan
     */
    function getMenus()
    {
        $user = Auth::user();
        if (!$user) {
            return collect();
        }

        $role = strtolower(trim((string) $user->role));

        $allowedHeaderIds = match ($role) {
            'direktur', 'admin' => [1, 2, 3, 4, 5, 12, 13, 14, 17, 22],
            'sdm'        => [1, 2, 3, 4, 5, 12, 13, 14, 17, 22],
            'kepala_unit' => [1, 2, 3, 4, 5, 12, 22],
            default       => [1, 3, 4, 12, 22], // karyawan
        };

        return DB::table('menus')
            ->whereIn('id', $allowedHeaderIds)
            ->whereNull('header_id')
            ->whereNull('inactive_date')
            ->orderBy('order', 'asc')
            ->orderBy('id', 'asc')
            ->get();
    }
}

if (!function_exists('getSubMenu')) {
    /**
     * Sub-menu disesuaikan dengan role user.
     */
    function getSubMenu($id)
    {
        $user = Auth::user();
        if (!$user) {
            return collect();
        }

        $role = strtolower(trim((string) $user->role));

        $allowedChildIds = match ($role) {
            'direktur', 'admin' => null, // semua sub-menu
            'sdm'      => [2 => [6, 9, 10, 11], 13 => [19, 20], 14 => [15, 16, 21]],
            'kepala_unit' => [2 => [10]], // hanya Jadwal karyawan di Master
            default    => [],
        };

        $query = DB::table('menus')
            ->where('header_id', $id)
            ->whereNull('inactive_date')
            ->orderBy('order', 'asc')
            ->orderBy('id', 'asc');

        if ($allowedChildIds === null) {
            return $query->get();
        }

        if (!isset($allowedChildIds[$id])) {
            return collect();
        }

        return $query->whereIn('id', $allowedChildIds[$id])->get();
    }
}

if (!function_exists('breadcrumbs')) {
    function breadcrumbs($key, $title = null)
    {
        return null;
    }
}
