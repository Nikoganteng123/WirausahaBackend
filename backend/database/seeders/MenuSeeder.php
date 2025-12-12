<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus duplikat menu berdasarkan nama dan kategori
        $this->command->info('Membersihkan duplikat menu...');
        
        // Ambil semua menu yang duplikat (nama + kategori sama)
        $allMenus = Menu::orderBy('id')->get();
        $seen = [];
        $duplicateIds = [];
        
        foreach ($allMenus as $menu) {
            $key = $menu->nama . '|' . $menu->kategori;
            if (isset($seen[$key])) {
                // Ini duplikat, simpan ID untuk dihapus
                $duplicateIds[] = $menu->id;
            } else {
                // Pertama kali muncul, simpan ID yang akan dipertahankan
                $seen[$key] = $menu->id;
            }
        }
        
        // Hapus duplikat
        if (count($duplicateIds) > 0) {
            Menu::whereIn('id', $duplicateIds)->delete();
            $this->command->info("Menghapus " . count($duplicateIds) . " menu duplikat.");
        } else {
            $this->command->info("Tidak ada duplikat menu.");
        }

        $menus = [
            // Menu Mie
            [
                'kategori' => 'Mie',
                'nama' => 'Mie Suit',
                'harga' => 15500,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Mie',
                'nama' => 'Mie Hompimpa Lv 1–4',
                'harga' => 15500,
                'level_opsional' => 'Level 1-4',
            ],
            [
                'kategori' => 'Mie',
                'nama' => 'Mie Hompimpa Lv 6–8',
                'harga' => 16400,
                'level_opsional' => 'Level 6-8',
            ],
            [
                'kategori' => 'Mie',
                'nama' => 'Mie Gacoan Lv 0–4',
                'harga' => 15500,
                'level_opsional' => 'Level 0-4',
            ],
            [
                'kategori' => 'Mie',
                'nama' => 'Mie Gacoan Lv 6–8',
                'harga' => 16400,
                'level_opsional' => 'Level 6-8',
            ],
            
            // Menu Dimsum
            [
                'kategori' => 'Dimsum',
                'nama' => 'Siomay',
                'harga' => 14500,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Dimsum',
                'nama' => 'Udang Rambutan',
                'harga' => 14500,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Dimsum',
                'nama' => 'Udang Keju',
                'harga' => 14500,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Dimsum',
                'nama' => 'Lumpia Udang',
                'harga' => 14500,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Dimsum',
                'nama' => 'Pangsit Goreng',
                'harga' => 15500,
                'level_opsional' => null,
            ],
            
            // Menu Minuman
            [
                'kategori' => 'Minuman',
                'nama' => 'Es Gobak Sodor',
                'harga' => 14500,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Minuman',
                'nama' => 'Es Teklek',
                'harga' => 11400,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Minuman',
                'nama' => 'Es Sluku Bathok',
                'harga' => 11400,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Minuman',
                'nama' => 'Es Petak Umpet',
                'harga' => 14500,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Minuman',
                'nama' => 'Air Mineral',
                'harga' => 9500,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Minuman',
                'nama' => 'Lemon Tea',
                'harga' => 11400,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Minuman',
                'nama' => 'Chocoan',
                'harga' => 13600,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Minuman',
                'nama' => 'Orange',
                'harga' => 10500,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Minuman',
                'nama' => 'Teh',
                'harga' => 9500,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Minuman',
                'nama' => 'Teh Tarik',
                'harga' => 11800,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Minuman',
                'nama' => 'Vanilla Latte',
                'harga' => 13600,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Minuman',
                'nama' => 'Thai Tea',
                'harga' => 13600,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Minuman',
                'nama' => 'Green Thai Tea',
                'harga' => 13600,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Minuman',
                'nama' => 'Extra Joss Susu',
                'harga' => 5000,
                'level_opsional' => null,
            ],
            [
                'kategori' => 'Minuman',
                'nama' => 'Kuku Bima Susu',
                'harga' => 5000,
                'level_opsional' => null,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::updateOrCreate(
                [
                    'nama' => $menu['nama'],
                    'kategori' => $menu['kategori'],
                ],
                $menu
            );
        }
    }
}
