<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\BusinessSetting;
use App\Models\StaffUser;
use App\Support\AuthRoleProvisioner;
use App\Support\Themes\PlumberThemePreset;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OwnerAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) env('ADMIN_EMAIL', 'owner@example.test');
        $password = (string) env('ADMIN_PASSWORD', 'ChangeMe!2026');

        AuthRoleProvisioner::seedStaffRoles();

        $companyName = (string) config('app.name', 'Taskin Lab');
        $settings = PlumberThemePreset::settings($companyName, 'تاسكين لاب', 'bn');
        $settings['theme']['logo_url'] = 'images/services/logo.jpg';

        BusinessSetting::query()->firstOrCreate(
            ['id' => 1],
            [
                'name' => $companyName,
                'settings' => $settings,
            ],
        );

        $branch = Branch::query()->firstOrCreate(
            ['code' => 'ruh-main'],
            ['name' => 'Taskin Lab Service Center', 'name_ar' => 'مركز خدمة تاسكين لاب'],
        );

        // Use updateOrCreate (not firstOrCreate) so that changing ADMIN_EMAIL /
        // ADMIN_PASSWORD in .env and re-seeding actually applies the new
        // credentials. firstOrCreate silently ignored env changes, which made
        // login appear to reject valid credentials.
        $owner = StaffUser::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Owner',
                'password' => Hash::make($password),
                'branch_id' => $branch->id,
                'is_active' => true,
            ],
        );

        if (! $owner->hasRole('owner')) {
            $owner->assignRole('owner');
        }
    }
}
