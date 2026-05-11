<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Store;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Sale;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Rôles
        $roleSuperAdmin = Role::updateOrCreate(['name' => 'super-admin',   'guard_name' => 'web']);
        $roleManager    = Role::updateOrCreate(['name' => 'gestionnaire',  'guard_name' => 'web']);
        $roleAdmin      = Role::updateOrCreate(['name' => 'admin',         'guard_name' => 'web']);

        // Magasins
        $store1 = Store::firstOrCreate(['name' => 'Supermarché Centre-Ville'], [
            'address' => '12 Rue de la République', 'city' => 'Lyon', 'postal_code' => '69001',
        ]);
        $store2 = Store::firstOrCreate(['name' => 'Épicerie du Port'], [
            'address' => '3 Quai des Pêcheurs', 'city' => 'Bordeaux', 'postal_code' => '33000',
        ]);

        // Utilisateurs
        $sa = User::updateOrCreate(['email' => 'superadmin@antegaspi.fr'], [
            'name' => 'Super Admin', 'password' => Hash::make('Password123!'), 'email_verified_at' => now(),
        ]);
        $sa->syncRoles($roleSuperAdmin);

        $adm = User::updateOrCreate(['email' => 'admin@antegaspi.fr'], [
            'name' => 'Admin Lyon', 'password' => Hash::make('Password123!'),
            'store_id' => $store1->id, 'email_verified_at' => now(),
        ]);
        $adm->syncRoles($roleAdmin);

        $mgr = User::updateOrCreate(['email' => 'gestionnaire@antegaspi.fr'], [
            'name' => 'Jean Dupont', 'password' => Hash::make('Password123!'),
            'store_id' => $store1->id, 'email_verified_at' => now(),
        ]);
        $mgr->syncRoles($roleManager);

        // Produits + Stocks + Historique ventes
        $products = [
            ['name'=>'Tomates cerises', 'category'=>'Légumes',  'unit'=>'kg',    'unit_price'=>3.50, 'shelf_life_days'=>7,  'sku'=>'VEG-001'],
            ['name'=>'Pain de campagne','category'=>'Boulangerie','unit'=>'pièce','unit_price'=>2.80, 'shelf_life_days'=>3,  'sku'=>'BOU-001'],
            ['name'=>'Lait entier',     'category'=>'Laitier',   'unit'=>'L',     'unit_price'=>1.20, 'shelf_life_days'=>14, 'sku'=>'LAI-001'],
            ['name'=>'Poulet entier',   'category'=>'Viandes',   'unit'=>'kg',    'unit_price'=>8.90, 'shelf_life_days'=>5,  'sku'=>'VIA-001'],
            ['name'=>'Yaourt nature',   'category'=>'Laitier',   'unit'=>'pièce', 'unit_price'=>0.75, 'shelf_life_days'=>21, 'sku'=>'LAI-002'],
        ];

        foreach ($products as $p) {
            $product = Product::firstOrCreate(
                ['sku' => $p['sku'], 'store_id' => $store1->id],
                array_merge($p, ['store_id' => $store1->id])
            );
            Stock::firstOrCreate(
                ['product_id' => $product->id, 'store_id' => $store1->id],
                ['quantity' => rand(15, 80), 'min_threshold' => 10, 'max_threshold' => 100, 'last_updated' => now()]
            );
            for ($i = 90; $i >= 1; $i--) {
                Sale::firstOrCreate(
                    ['product_id' => $product->id, 'store_id' => $store1->id, 'sale_date' => now()->subDays($i)->toDateString()],
                    ['quantity_sold' => round(rand(5, 25) + abs(sin($i / 7) * 8), 2)]
                );
            }
        }

        $this->command->info('✅ Seeder OK');
        $this->command->table(['Email', 'Mot de passe', 'Rôle'], [
            ['superadmin@antegaspi.fr',  'Password123!', 'super-admin'],
            ['admin@antegaspi.fr',       'Password123!', 'admin'],
            ['gestionnaire@antegaspi.fr','Password123!', 'gestionnaire'],
        ]);
    }
}
