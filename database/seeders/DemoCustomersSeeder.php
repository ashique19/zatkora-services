<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class DemoCustomersSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Al-Noor Commercial Group',
                'legal_name_en' => 'Al-Noor Commercial Group LLC',
                'legal_name_ar' => 'مجموعة النور التجارية ذ.م.م',
                'phone' => '+966501112233',
                'email' => 'operations@alnoor-group.test',
                'vat_number' => '310123456700003',
                'vat_registered' => true,
                'country_code' => 'SA',
                'street_name' => 'King Fahd Road',
                'city' => 'Riyadh',
            ],
            [
                'name' => 'Horizon Facility Management',
                'legal_name_en' => 'Horizon Facility Management Est.',
                'legal_name_ar' => 'مؤسسة أفق لإدارة المرافق',
                'phone' => '+966504445566',
                'email' => 'facilities@horizon-fm.test',
                'vat_number' => '310987654300003',
                'vat_registered' => true,
                'country_code' => 'SA',
                'street_name' => 'Olaya Street',
                'city' => 'Riyadh',
            ],
            [
                'name' => 'Tariq Al-Mansoor',
                'legal_name_en' => 'Tariq Al-Mansoor',
                'legal_name_ar' => 'طارق المنصور',
                'phone' => '+966557778899',
                'email' => 'tariq.mansoor@example.test',
                'vat_registered' => false,
                'country_code' => 'SA',
                'street_name' => 'Al-Tahlia Street',
                'city' => 'Jeddah',
            ],
        ];

        foreach ($customers as $row) {
            Customer::query()->updateOrCreate(
                ['email' => $row['email']],
                $row,
            );
        }
    }
}
