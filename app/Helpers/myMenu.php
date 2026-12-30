<?php

use App\Models\DUnits;
use App\Models\Employee;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

    if(!function_exists('getMenus')){
        function getMenus(){
            $uuid = Auth::user()->uuid;
            // $pj = DB::select("select * from d_units where uuid_pj = '$uuid'");
            $units = Employee::with('pjUnit')->where('uuid', $uuid) // filter employee berdasarkan UUID
            ->first();
            //  $units = Employee::with('pjUnit')
            //  ->where('uuid_employees')
            // ->first();
            // dd(count($units?->pjUnit) > 0);
            if(count($units?->pjUnit) > 0){
                // jika user is pj

                // dd('masuk sana');
                if($units->id_unit == 6){
                    // it
                    $menu = DB::select("select * from menus where header_id is null and id not in (17) order by ID asc");
                    // $menu = DB::select("select * from menus where id not in (7,8) is null order by ID asc");

                }else if($units->id_unit == 2){
                    // hrd
                    /**
                    Master show 
                    Karyawan 
                    Menu x
                    Reference x
                    Shift 
                    Jadwal
                    Unit x
                     * */ 
                    $menu = DB::select("select * from menus where id not in (7,8) order by ID asc");
                }else{
                    /**
                    Master show 
                    Karyawan x
                    Menu x
                    Reference x
                    Shift x
                    Jadwal
                    Unit x
                     * */ 
                    $menu = DB::select("select * from menus where id not in (6,7,8,9,11,17) and header_id is null order by ID asc");

                }
            }else{
                // dd('masuk sini');
                if($units->id_unit == 6){
                    // it
                    // $menu = DB::select("select * from menus where header_id is null order by ID asc");
                    $menu = DB::select("select * from menus where id not in (7,8) and header_id is null order by ID asc");

                }else if($units->id_unit == 2){
                    // hrd
                    $menu = DB::select("select * from menus where id not in (7,8) and header_id is null  order by ID asc");
                }else{
                    // bukan pj menu master di hilangkan
                    $menu = DB::select("select * from menus where id not in (2, 17) and header_id is null order by ID asc");

                }
            }
            // switch ($unit) {
            //     case '':
            //         # code...
            //         break;
                
            //     default:
            //         # code...
            //         break;
            // }
            return $menu;
        }
    }
    if(!function_exists('getSubMenu')){
        function getSubMenu($id){
            $uuid = Auth::user()->uuid;
            $units = Employee::with('pjUnit')->where('uuid', $uuid) // filter employee berdasarkan UUID
            ->first();
            //  $units = Employee::with('pjUnit')
            //  ->where('uuid_employees')
            // ->first();
            // dd(count($units?->pjUnit) > 0);
            if(count($units?->pjUnit) > 0){
                // jika user is pj

                // dd('masuk sana');
                if($units->id_unit == 6){
                    // it
                    $menu = DB::select("select * from menus where header_id =$id ");
                    // $menu = DB::select("select * from menus where id not in (7,8) =$id order by ID asc");

                }else if($units->id_unit == 2){
                    // hrd
                    $menu = DB::select("select * from menus where header_id =$id and id not in (7,8)");
                }else{
                    $menu = DB::select("select * from menus where id not in (6,7,8,9,11,17,18) and header_id =$id");

                }
            }else{
                // dd('masuk sini');
                if($units->id_unit == 6){
                    // it
                    // $menu = DB::select("select * from menus where header_id is null order by ID asc");
                    $menu = DB::select("select * from menus where header_id =$id");

                }else if($units->id_unit == 2){
                    // hrd
                    $menu = DB::select("select * from menus where  header_id =$id and id not in (7,8)");
                }else{
                    $menu = DB::select("select * from menus where  header_id =$id and id not in (6,7,8,9,11, 17, 18)");

                }
            }
            // $pj = DB::select("select * from d_units where uuid_pj = '$uuid'");
            // if(count($pj)>0){
                // $menu = DB::select("select * from menus where  header_id='$id' and id not in (7,8)");
            // }else{
            //     $menu = DB::select("select * from menus where id  in(10) and header_id='$id' order by ID asc");
            // }
            return $menu;
        }
    }
    if(!function_exists('breadcrumbs')){
        function breadcrumbs($key,$title=null){
            // $breadcrumbs = Breadcrumbs::render($key, $title);
            // return $breadcrumbs;
        }
    }
