<?php

namespace Database\Seeders;

use App\Enums\ProductItemType;
use App\Models\Branch;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ServicesCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $consultation = ProductCategory::query()->firstOrCreate(
            ['name_en' => 'Consultation & Diagnostics'],
            ['name_ar' => 'الاستشارات والتشخيص', 'icon_key' => 'wrench'],
        );

        $maintenance = ProductCategory::query()->firstOrCreate(
            ['name_en' => 'Preventive Maintenance'],
            ['name_ar' => 'الصيانة الوقائية', 'icon_key' => 'wrench'],
        );

        $installation = ProductCategory::query()->firstOrCreate(
            ['name_en' => 'Installation & Setup'],
            ['name_ar' => 'التركيب والإعداد', 'icon_key' => 'wrench'],
        );

        $supplies = ProductCategory::query()->firstOrCreate(
            ['name_en' => 'Parts & Consumables'],
            ['name_ar' => 'القطع والمستهلكات', 'icon_key' => 'wrench'],
        );

        $services = [
            ['sku' => 'SRV-DIAG', 'cat' => $consultation, 'name_en' => 'On-site technical assessment', 'name_ar' => 'تقييم فني ميداني', 'price' => 150],
            ['sku' => 'SRV-URGENT', 'cat' => $consultation, 'name_en' => 'Priority emergency callout', 'name_ar' => 'زيارة طوارئ عاجلة', 'price' => 260],
            ['sku' => 'SRV-MAINT', 'cat' => $maintenance, 'name_en' => 'Scheduled preventive service', 'name_ar' => 'خدمة صيانة دورية', 'price' => 180],
            ['sku' => 'SRV-TUNE', 'cat' => $maintenance, 'name_en' => 'System calibration & tune-up', 'name_ar' => 'معايرة وضبط النظام', 'price' => 120],
            ['sku' => 'SRV-INSTALL', 'cat' => $installation, 'name_en' => 'Standard equipment installation', 'name_ar' => 'تركيب معدات قياسي', 'price' => 380],
            ['sku' => 'SRV-COMM', 'cat' => $installation, 'name_en' => 'Full system commissioning', 'name_ar' => 'تشغيل واعتماد النظام', 'price' => 450],
        ];

        foreach ($services as $row) {
            Product::query()->updateOrCreate(
                ['sku' => $row['sku']],
                [
                    'product_category_id' => $row['cat']->id,
                    'item_type' => ProductItemType::Service,
                    'name_en' => $row['name_en'],
                    'name_ar' => $row['name_ar'],
                    'price_ex_vat' => $row['price'],
                    'vat_rate' => 15,
                    'is_active' => true,
                ]
            );
        }

        $parts = [
            ['sku' => 'SUP-KIT', 'name_en' => 'Standard service consumables kit', 'name_ar' => 'طقم مستهلكات صيانة قياسي', 'price' => 35],
            ['sku' => 'SUP-SEAL', 'name_en' => 'Industrial sealing & fastener pack', 'name_ar' => 'حزمة مانع تسرب وتثبيت', 'price' => 25],
            ['sku' => 'SUP-FILTER', 'name_en' => 'Replacement filter cartridge', 'name_ar' => 'خرطوشة فلتر بديلة', 'price' => 65],
            ['sku' => 'SUP-SENSOR', 'name_en' => 'Replacement control sensor', 'name_ar' => 'حساس تحكم بديل', 'price' => 95],
        ];

        foreach ($parts as $row) {
            Product::query()->updateOrCreate(
                ['sku' => $row['sku']],
                [
                    'product_category_id' => $supplies->id,
                    'item_type' => ProductItemType::Part,
                    'name_en' => $row['name_en'],
                    'name_ar' => $row['name_ar'],
                    'price_ex_vat' => $row['price'],
                    'vat_rate' => 15,
                    'is_active' => true,
                    'track_stock' => true,
                    'stock_quantity' => 30,
                ]
            );
        }

        Branch::query()->firstOrCreate(
            ['code' => 'ruh-main'],
            ['name' => 'Taskin Lab Service Center', 'name_ar' => 'مركز خدمة تاسكين لاب'],
        );
    }
}
