<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use App\Models\Permission;
use App\Models\ProductCategory;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $permissions = collect([
            'dashboard.view' => 'Dashboard',
            'products.view' => 'Products',
            'products.create' => 'Products',
            'products.update' => 'Products',
            'products.delete' => 'Products',
            'customers.view' => 'Customers',
            'customers.create' => 'Customers',
            'customers.update' => 'Customers',
            'customers.delete' => 'Customers',
            'sales.view' => 'Sales',
            'sales.view-all' => 'Sales',
            'sales.create' => 'Sales',
            'sales.update' => 'Sales',
            'sales.delete' => 'Sales',
            'recoveries.view' => 'Recoveries',
            'recoveries.collect' => 'Recoveries',
            'reports.view' => 'Reports',
            'settings.manage' => 'Settings',
        ])->map(fn ($module, $slug) => Permission::firstOrCreate(
            ['slug' => $slug],
            ['name' => str($slug)->replace('.', ' ')->title(), 'module' => $module]
        ));

        $roles = [
            'super-admin' => ['name' => 'Super Admin', 'permissions' => $permissions->pluck('id')->all()],
            'admin' => ['name' => 'Admin', 'permissions' => $permissions->except(['settings.manage'])->pluck('id')->all()],
            'salesman' => ['name' => 'Salesman', 'permissions' => $permissions->only(['dashboard.view', 'customers.view', 'customers.create', 'sales.view', 'sales.create'])->pluck('id')->all()],
            'recovery-officer' => ['name' => 'Recovery Officer', 'permissions' => $permissions->only(['dashboard.view', 'recoveries.view', 'recoveries.collect', 'customers.view', 'sales.view'])->pluck('id')->all()],
            'accountant' => ['name' => 'Accountant', 'permissions' => $permissions->only(['dashboard.view', 'recoveries.view', 'reports.view', 'sales.view'])->pluck('id')->all()],
        ];

        foreach ($roles as $slug => $payload) {
            $role = Role::firstOrCreate(['slug' => $slug], ['name' => $payload['name']]);
            $role->permissions()->sync($payload['permissions']);
        }

        ProductCategory::firstOrCreate(['slug' => 'mobile-phones'], ['name' => 'Mobile Phones']);
        ProductCategory::firstOrCreate(['slug' => 'vehicles'], ['name' => 'Vehicles']);
        ProductCategory::firstOrCreate(['slug' => 'general-products'], ['name' => 'General Products']);

        CompanySetting::firstOrCreate(['id' => 1], [
            'company_name' => 'IMS Finance',
            'phone' => '+92 300 0000000',
            'email' => 'info@example.com',
            'whatsapp_number' => '+92 300 0000000',
            'address' => 'Main Business Road',
            'invoice_footer' => 'Thank you for your business.',
            'terms_conditions' => 'Installments must be paid by the due date. Late payments may attract fines as agreed.',
        ]);

        User::firstOrCreate(['email' => 'admin@ims.test'], [
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
            'role_id' => Role::where('slug', 'super-admin')->value('id'),
            'status' => 'active',
        ]);
    }
}
