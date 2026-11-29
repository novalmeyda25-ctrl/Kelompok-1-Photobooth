<?php

namespace Database\Seeders;

use App\Models\Filter;
use Illuminate\Database\Seeder;

class FilterSeeder extends Seeder
{
    /**
     * Memindahkan filter yang tadinya ditulis manual di filters.blade.php ke database.
     * Aman dijalankan berulang kali (updateOrCreate berdasarkan nama).
     * "Original" tidak dimasukkan karena sudah ada tetap di halaman studio.
     */
    public function run(): void
    {
        $filters = [
            'Soft glow'    => 'contrast(102%) brightness(108%) saturate(118%) sepia(8%) hue-rotate(-8deg)',
            'Golden hour'  => 'contrast(106%) brightness(105%) saturate(130%) sepia(28%)',
            'Dreamy'       => 'contrast(98%) brightness(112%) saturate(125%) hue-rotate(295deg)',
            'Rose'         => 'contrast(105%) brightness(106%) saturate(125%) sepia(12%)',
            'Lavender'     => 'contrast(100%) brightness(108%) saturate(110%) hue-rotate(260deg)',
            'Vintage'      => 'sepia(25%) contrast(95%) brightness(105%) saturate(85%)',
            'Fresh Garden' => 'contrast(105%) brightness(105%) saturate(125%) hue-rotate(15deg)',
            'Fairy Dust'   => 'brightness(110%) contrast(95%) saturate(115%) sepia(10%) hue-rotate(285deg)',
            'Peach Bloom'  => 'brightness(106%) saturate(115%) sepia(15%) hue-rotate(340deg)',
        ];

        foreach ($filters as $name => $css) {
            Filter::updateOrCreate(
                ['name' => $name],
                ['css_filter' => $css]
            );
        }
    }
}
