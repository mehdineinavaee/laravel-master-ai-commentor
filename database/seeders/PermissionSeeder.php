<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $resources = [
            'users' => 'کاربران',
            'faqs' => 'سوالات متداول',
            'contact' => 'تماس با ما',
            'privacies' => 'شرایط و ضوابط',
            'settings' => 'تنظیمات',
            'roles' => 'نقش‌ها',
        ];

        $actions = [
            'manage' => 'مدیریت',
            'create' => 'ایجاد',
            'read'   => 'مشاهده',
            'update' => 'ویرایش',
            'delete' => 'حذف',
        ];

        $permissions = [];

        foreach ($resources as $key => $itm_resource) {
            foreach ($actions as $action => $itm_action) {

                $permissions[] = [
                    'key' => "{$key}.{$action}",
                    'name' => "{$itm_action} {$itm_resource}",
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
            }
        }

        DB::table('permissions')->insert($permissions);
    }
}
