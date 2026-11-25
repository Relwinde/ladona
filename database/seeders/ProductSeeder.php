<?php
namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // CREME
            ['name' => 'Crème Chauffante', 'category_id' => 1, 'price' => 20000, 'img' => 'creme_chauffante.jpg'],
            ['name' => 'Crème Visage', 'category_id' => 1, 'price' => 3000, 'img' => 'creme_visage.jpg'],
            ['name' => 'Crème Visage Banane', 'category_id' => 1, 'price' => 5000, 'img' => 'creme_visage_banane.jpg'],
            ['name' => 'Crème Chewing Gum', 'category_id' => 1, 'price' => 8000, 'img' => 'creme_chewing.jpg'],
            ['name' => 'Crème Papaya', 'category_id' => 1, 'price' => 3000, 'img' => 'creme_papaya.jpg'],
            ['name' => 'Crème de visage réparatrice', 'category_id' => 1, 'price' => 15000, 'img' => 'creme_reparatrice.jpg'],
            ['name' => 'Crème lèvres roses', 'category_id' => 1, 'price' => 2500, 'img' => 'creme_levre.jpg'],
            ['name' => 'Crème raffermissante', 'category_id' => 1, 'price' => 20000, 'img' => 'creme_rafferme.jpg'],
            // GAMME
            ['name' => 'Gamme Banane', 'category_id' => 2, 'price' => 75000, 'img' => 'gamme_banane.jpg'],
            ['name' => 'Gamme Brown Skin', 'category_id' => 2, 'price' => 40000, 'img' => 'gamme_brown.jpg'],
            ['name' => 'Gamme Chewing Gum', 'category_id' => 2, 'price' => 83000, 'img' => 'gamme_chewing.jpg'],
            ['name' => 'Gamme diamant noir', 'category_id' => 2, 'price' => 35000, 'img' => 'gamme_diamond.jpg'],
            ['name' => 'Gamme Papaya', 'category_id' => 2, 'price' => 40000, 'img' => 'gamme_papaya.jpg'],
            ['name' => 'Gamme Extra White', 'category_id' => 2, 'price' => 90000, 'img' => 'gamme_extra_white.jpg'],
            // GEL
            ['name' => 'Gel de douche Cérémonial', 'category_id' => 3, 'price' => 35000, 'img' => 'gel_ceremonial.jpg'],
            ['name' => 'Gel de douche gommant miel', 'category_id' => 3, 'price' => 15000, 'img' => 'gel_miel.jpg'],
            // GOMMAGE
            ['name' => 'Gommage de corps Banane', 'category_id' => 4, 'price' => 15000, 'img' => 'gommage_banane.jpg'],
            ['name' => 'Gommage de corps Chewing-Gum', 'category_id' => 4, 'price' => 20000, 'img' => 'gommage_chwim.jpg'],
            ['name' => 'Gommage de corps diamant noir', 'category_id' => 4, 'price' => 10000, 'img' => 'gommage_diamant.jpg'],
            ['name' => 'Gommage de corps papaya', 'category_id' => 4, 'price' => 10000, 'img' => 'gommage_papaya.jpg'],
            ['name' => 'Gommage de visage', 'category_id' => 4, 'price' => 2000, 'img' => 'gommage_visage.jpg'],
            ['name' => 'Gommage Extra White', 'category_id' => 4, 'price' => 20000, 'img' => 'gommage_extra.jpg'],
            ['name' => 'Gommage lèvres roses', 'category_id' => 4, 'price' => 2500, 'img' => 'gommage_levre.jpg'],
            // KIT
            ['name' => 'Kit anti acné perfect facial', 'category_id' => 5, 'price' => 80000, 'img' => 'kit_acné.jpg'],
            ['name' => 'Kit lèvres roses', 'category_id' => 5, 'price' => 5000, 'img' => 'kit_levre.jpg'],
            // LAIT
            ['name' => 'Lait de corps Brown Skin', 'category_id' => 6, 'price' => 15000, 'img' => 'lait_brown.jpg'],
            ['name' => 'Lait de corps diamant noir', 'category_id' => 6, 'price' => 10000, 'img' => 'lait_diamant.jpg'],
            ['name' => 'Lait de corps jour Banane', 'category_id' => 6, 'price' => 10000, 'img' => 'lait_banane.jpg'],
            ['name' => 'Lait de corps jour Chwim-Gum', 'category_id' => 6, 'price' => 10000, 'img' => 'lait_chwim.jpg'],
            ['name' => 'Lait de corps nuit Banane', 'category_id' => 6, 'price' => 20000, 'img' => 'lait_banane_nuit.jpg'],
            ['name' => 'Lait de corps nuit Chwim-Gum', 'category_id' => 6, 'price' => 20000, 'img' => 'lait_chwim_nuit.jpg'],
            ['name' => 'Lait de corps Papaya', 'category_id' => 6, 'img' => 'lait_papaya.jpg'],
            // LOTION
            ['name' => 'Lotion de visage', 'category_id' => 7, 'price' => 5000, 'img' => 'lotion_visage.jpg'],
            // SAVON
            ['name' => 'Savon Chwim-Gum', 'category_id' => 8, 'price' => 80000, 'img' => 'savon_chwim.jpg'],
            ['name' => 'Savon de Bébé', 'category_id' => 8, 'price' => 35000, 'img' => 'savon_bebe.jpg'],
            ['name' => 'Savon de corps Banane', 'category_id' => 8, 'price' => 15000, 'img' => 'savon_banane.jpg'],
            ['name' => 'Savon de corps Bébé', 'category_id' => 8, 'price' => 10000, 'img' => 'savon_corps_bebe.jpg'],
            ['name' => 'Savon de corps Brown Skin', 'category_id' => 8, 'price' => 10000, 'img' => 'savon_brown.jpg'],
            ['name' => 'Savon de corps Chwim-Gum', 'category_id' => 8, 'price' => 20000, 'img' => 'savon_corps_chwim.jpg'],
            ['name' => 'Savon de corps Cocktail de fruit', 'category_id' => 8, 'price' => 25000, 'img' => 'savon_cocktail.jpg'],
            ['name' => 'Savon de corps Extra White', 'category_id' => 8, 'price' => 35000, 'img' => 'savon_extra.jpg'],
            ['name' => 'Savon de corps Papaya', 'category_id' => 8, 'price' => 10000, 'img' => 'savon_papaye.jpg'],
            ['name' => 'Savon de corps pour homme', 'category_id' => 8, 'price' => 15000, 'img' => 'savon_homme.jpg'],
            ['name' => 'Savon de luxe corps', 'category_id' => 8, 'price' => 15000, 'img' => 'savon_luxe.jpg'],
            ['name' => 'Savon de visage Banane', 'category_id' => 8, 'price' => 5000, 'img' => 'savon_visage_banane.jpg'],
            ['name' => 'Savon de visage Brown Skin', 'category_id' => 8, 'price' => 2000, 'img' => 'savon_visage_brown.jpg'],
            ['name' => 'Savon de visage Chwim-Gum', 'category_id' => 8, 'img' => 'savon_visage_chwim.jpg'],
            ['name' => 'Savon de visage Fleur de Lune', 'category_id' => 8, 'price' => 10000, 'img' => 'savon_visage_fleur.jpg'],
            ['name' => 'Savon de visage Papaya', 'category_id' => 8, 'price' => 2000, 'img' => 'savon_visage_papaya.jpg'],
            ['name' => 'Savon de visage Vampire', 'category_id' => 8, 'price' => 5000, 'img' => 'savon_visage_vampire.jpg'],
            ['name' => 'Savon noir blanchissant', 'category_id' => 8, 'price' => 30000, 'img' => 'savon_blanchissant.jpg'],
            ['name' => 'Savon Papaya', 'category_id' => 8, 'price' => 40000, 'img' => 'savon_papaya.jpg'],
            // SERUM
            ['name' => 'Sérum anti vergetures', 'category_id' => 9, 'price' => 5000, 'img' => 'serum_vergetures.jpg'],
            ['name' => 'Sérum DONA Gold Luxury', 'category_id' => 9, 'price' => 10000, 'img' => 'serum_gold.jpg'],

        ];

        foreach ($products as $product) {
            Product::create([
                 ...$product,
                'stock' => 10,
                'slug'  => Str::slug($product['name']),
            ]);
        }

    }
}
