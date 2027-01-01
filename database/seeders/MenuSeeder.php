<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    protected $menu = [];
    public function run(): void
    {
        $header = [
            ['header_id'=>null,'name'=>"Dashboard",'href'=>"/dashboard",'icon'=>'bi bi-grid','order'=>'0'],
            ['header_id'=>null,'name'=>"Master",'href'=>"#",'icon'=>'bi bi-menu-button-wide','order'=>'0'],
            ['header_id'=>null,'name'=>"Cuti",'href'=>"/cuti",'icon'=>'bx bxs-calendar','order'=>'0'],
            ['header_id'=>null,'name'=>"Izin",'href'=>"/izin",'icon'=>'bx bx-highlight','order'=>'0'],
            ['header_id'=>null,'name'=>"Approve",'href'=>"/approve",'icon'=>'bx bx-message-square-check','order'=>'0'],
            ['header_id'=>null,'name'=>"Tukar Dinas",'href'=>"/tukarshift",'icon'=>'bx bx-shuffle','order'=>'8'],
        ];
        Menu::insert($header);
        $masterId = Menu::where('name','Master')->whereNull('header_id')->value('id');
        $detail = [
            ['header_id'=>$masterId,'name'=>"Karyawan",'href'=>"/employees",'icon'=>'menu-link','order'=>'1'],
            ['header_id'=>$masterId,'name'=>"Menu",'href'=>"/master/menu",'icon'=>'menu-link','order'=>'1'],
            ['header_id'=>$masterId,'name'=>"Reference",'href'=>"/master/reference",'icon'=>'menu-link','order'=>'1'],
            ['header_id'=>$masterId,'name'=>"Shift",'href'=>"/shift",'icon'=>'menu-link','order'=>'1'],
            ['header_id'=>$masterId,'name'=>"Jadwal karyawan",'href'=>"/jadwalkerja",'icon'=>'menu-link','order'=>'1'],
            ['header_id'=>$masterId,'name'=>"Unit",'href'=>"/master/unit",'icon'=>'menu-link','order'=>'1'],
        ];
        Menu::insert($detail);

    }
}
