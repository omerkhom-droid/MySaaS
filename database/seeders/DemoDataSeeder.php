<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use App\Models\Branch;
use App\Models\Subscription;
use App\Models\CompanySetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['group' => 'المستخدمون', 'name' => 'عرض المستخدمين'],
            ['group' => 'المستخدمون', 'name' => 'إضافة مستخدم'],
            ['group' => 'المستخدمون', 'name' => 'تعديل مستخدم'],
            ['group' => 'المستخدمون', 'name' => 'حذف مستخدم'],

            ['group' => 'الأدوار', 'name' => 'عرض الأدوار'],
            ['group' => 'الأدوار', 'name' => 'إضافة دور'],
            ['group' => 'الأدوار', 'name' => 'تعديل دور'],
            ['group' => 'الأدوار', 'name' => 'حذف دور'],

            ['group' => 'الصلاحيات', 'name' => 'عرض الصلاحيات'],
            ['group' => 'الصلاحيات', 'name' => 'إضافة صلاحية'],
            ['group' => 'الصلاحيات', 'name' => 'تعديل صلاحية'],
            ['group' => 'الصلاحيات', 'name' => 'حذف صلاحية'],

            ['group' => 'الشركات', 'name' => 'عرض الشركات'],
            ['group' => 'الشركات', 'name' => 'إضافة شركة'],
            ['group' => 'الشركات', 'name' => 'تعديل شركة'],
            ['group' => 'الشركات', 'name' => 'حذف شركة'],

            ['group' => 'الفروع', 'name' => 'عرض الفروع'],
            ['group' => 'الفروع', 'name' => 'إضافة فرع'],
            ['group' => 'الفروع', 'name' => 'تعديل فرع'],
            ['group' => 'الفروع', 'name' => 'حذف فرع'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission['name'], 'guard_name' => 'web'],
                ['group' => $permission['group']]
            );
        }

        $superAdmin = Role::firstOrCreate(
            ['name' => 'Super Admin', 'guard_name' => 'web'],
            ['level' => 1]
        );

        $admin = Role::firstOrCreate(
            ['name' => 'Admin', 'guard_name' => 'web'],
            ['level' => 2]
        );

        $manager = Role::firstOrCreate(
            ['name' => 'Manager', 'guard_name' => 'web'],
            ['level' => 3]
        );

        $employee = Role::firstOrCreate(
            ['name' => 'Employee', 'guard_name' => 'web'],
            ['level' => 4]
        );

        $superAdmin->syncPermissions(Permission::all());
        $admin->syncPermissions(Permission::whereNotIn('name', ['حذف الصلاحية'])->get());
        $manager->syncPermissions(Permission::where('group', 'المستخدمون')->get());
        $employee->syncPermissions([]);

        $subscription = Subscription::create([
            'name' => 'الباقة الاحترافية',
            'type' => 'yearly',
            'price' => 1200,
            'duration_days' => 365,
            'companies_count' => 5,
            'branches_count' => 10,
            'users_count' => 50,
            'is_active' => true,
            'notes' => 'بيانات تجريبية',
        ]);

        $company = Company::create([
            'subscription_id' => $subscription->id,
            'company_name_ar' => 'شركة التجربة العربية',
            'company_name_en' => 'Demo Arabian Company',
            'company_code' => 'DEMO001',
            'commercial_register' => '1010101010',
            'tax_number' => '300000000000003',
            'phone' => '0110000000',
            'mobile' => '0550000000',
            'email' => 'info@demo.test',
            'website' => 'https://demo.test',
            'country' => 'السعودية',
            'state' => 'الرياض',
            'city' => 'الرياض',
            'address' => 'حي العليا',
            'subscription_start' => now()->toDateString(),
            'subscription_end' => now()->addYear()->toDateString(),
            'is_active' => true,
        ]);

        $company->setting()->create([]);

        $mainBranch = Branch::create([
            'company_id' => $company->id,
            'branch_name_ar' => 'الفرع الرئيسي',
            'branch_name_en' => 'Main Branch',
            'branch_code' => 'BR001',
            'commercial_register' => '1010101010',
            'tax_number' => '300000000000003',
            'phone' => '0111111111',
            'mobile' => '0551111111',
            'email' => 'main@demo.test',
            'country' => 'السعودية',
            'state' => 'الرياض',
            'city' => 'الرياض',
            'address' => 'الفرع الرئيسي - الرياض',
            'is_main' => true,
            'is_active' => true,
        ]);

        $branch2 = Branch::create([
            'company_id' => $company->id,
            'branch_name_ar' => 'فرع جدة',
            'branch_name_en' => 'Jeddah Branch',
            'branch_code' => 'BR002',
            'mobile' => '0552222222',
            'country' => 'السعودية',
            'state' => 'مكة',
            'city' => 'جدة',
            'address' => 'فرع جدة',
            'is_main' => false,
            'is_active' => true,
        ]);

        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'super@demo.test',
                'role' => 'Super Admin',
                'branch_id' => $mainBranch->id,
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@demo.test',
                'role' => 'Admin',
                'branch_id' => $mainBranch->id,
            ],
            [
                'name' => 'Manager User',
                'email' => 'manager@demo.test',
                'role' => 'Manager',
                'branch_id' => $branch2->id,
            ],
            [
                'name' => 'Employee User',
                'email' => 'employee@demo.test',
                'role' => 'Employee',
                'branch_id' => $branch2->id,
            ],
        ];

        foreach ($users as $item) {
            $user = User::create([
                'company_id' => $company->id,
                'branch_id' => $item['branch_id'],
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => Hash::make('123456'),
                'is_active' => true,
            ]);

            $user->assignRole($item['role']);
        }
    }
}