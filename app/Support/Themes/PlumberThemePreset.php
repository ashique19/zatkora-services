<?php

namespace App\Support\Themes;

use App\Models\BusinessSetting;
use Illuminate\Support\Str;

class PlumberThemePreset
{
    public static function settings(string $nameEn, string $nameAr, string $locale = 'en'): array
    {
        $base = BusinessSetting::defaultSettings();

        $base['default_locale'] = $locale;
        $base['theme'] = [
            'layout_key' => 'plumber',
            'logo_url' => null,
            'colors' => [
                'navy' => '#0F172A',
                'steel' => '#334155',
                'sky' => '#E0F2FE',
                'ice' => '#F8FAFC',
                'safety' => '#0D9488',
                'accent' => '#6366F1',
                'slate' => '#475569',
            ],
            'font' => 'Instrument Sans',
            'font_ar' => 'Tajawal',
        ];

        $base['invoicing']['default_document_type'] = 'simplified';

        $base['legal_entity'] = [
            'name_en' => $nameEn,
            'name_ar' => $nameAr,
            'vat_number' => '311122393500004',
            'cr_number' => '1010987654',
            'address' => 'Al Olaya Street, Building 12, Riyadh 12211, Kingdom of Saudi Arabia',
            'address_ar' => 'شارع العليا، مبنى ١٢، الرياض ١٢٢١١، المملكة العربية السعودية',
        ];

        $base['content']['plumber'] = self::demoPlumberContent($nameEn, $nameAr);

        return $base;
    }

    /**
     * @return array<string, mixed>
     */
    public static function demoPlumberContent(string $nameEn, string $nameAr): array
    {
        $contactSlug = str_replace('-', '', Str::slug($nameEn));

        return [
            'tagline_en' => 'Professional technical & facility services across Saudi Arabia',
            'tagline_ar' => 'خدمات فنية وإدارة مرافق احترافية في المملكة العربية السعودية',
            'about_en' => "{$nameEn} delivers reliable residential and commercial technical services — diagnostics, preventive maintenance, installations, and rapid callouts. Our certified team arrives on schedule with transparent SAR quotes before work begins.",
            'about_ar' => "تقدّم {$nameAr} خدمات فنية موثوقة للمنازل والمنشآت التجارية — التشخيص، الصيانة الوقائية، التركيبات، وزيارات الطوارئ. فريقنا المعتمد يلتزم بالمواعيد مع عروض أسعار شفافة بالريال قبل بدء العمل.",
            'hours' => [
                ['label_en' => 'Sat – Thu', 'label_ar' => 'السبت – الخميس', 'value_en' => '8:00 AM – 9:00 PM', 'value_ar' => '٨:٠٠ ص – ٩:٠٠ م'],
                ['label_en' => 'Friday', 'label_ar' => 'الجمعة', 'value_en' => '2:00 PM – 9:00 PM', 'value_ar' => '٢:٠٠ م – ٩:٠٠ م'],
                ['label_en' => 'Priority dispatch', 'label_ar' => 'طوارئ', 'value_en' => '24/7 support', 'value_ar' => 'دعم على مدار الساعة'],
            ],
            'location' => [
                'map_placeholder' => true,
                'lat' => 24.7136,
                'lng' => 46.6753,
            ],
            'contact' => [
                'phone' => '+966 11 200 4472',
                'whatsapp' => '+966500000447',
                'email' => "service@{$contactSlug}.sa",
            ],
            'trust_points' => [
                ['icon' => 'shield', 'title_en' => 'Certified specialists', 'title_ar' => 'فنيون معتمدون', 'body_en' => 'Compliant workmanship with documented inspection reports.', 'body_ar' => 'تنفيذ متوافق مع المعايير مع تقارير فحص موثّقة.'],
                ['icon' => 'clock', 'title_en' => 'Same-day dispatch', 'title_ar' => 'زيارات في نفس اليوم', 'body_en' => 'Most service requests scheduled within 4 hours in Riyadh.', 'body_ar' => 'معظم الطلبات خلال ٤ ساعات داخل الرياض.'],
                ['icon' => 'receipt', 'title_en' => 'ZATCA-ready SAR pricing', 'title_ar' => 'أسعار واضحة بالريال', 'body_en' => 'Itemised quotes; ZATCA-compliant VAT invoices for B2B & B2C.', 'body_ar' => 'عروض أسعار مفصّلة وفواتير ضريبية متوافقة مع الزكاة والضريبة.'],
            ],
            'materials_note_en' => 'Parts and consumables used on your visit are itemised on the service invoice—not listed as a public retail catalog.',
            'materials_note_ar' => 'القطع والمستهلكات المستخدمة في الزيارة تُفصَّل في فاتورة الخدمة—وليست متجرًا عامًا للتجهيزات.',
            'featured_services' => [
                ['key' => 'leak-repair', 'badge_en' => 'Popular', 'badge_ar' => 'الأكثر طلباً'],
                ['key' => 'drain-clear', 'badge_en' => 'Fast', 'badge_ar' => 'سريع'],
                ['key' => 'water-heater', 'badge_en' => 'Install', 'badge_ar' => 'تركيب'],
            ],
            'service_categories' => [
                [
                    'slug' => 'emergency',
                    'name_en' => 'Consultation & Diagnostics',
                    'name_ar' => 'الاستشارات والتشخيص',
                    'items' => [
                        ['slug' => 'leak-repair', 'name_en' => 'On-site technical assessment', 'name_ar' => 'تقييم فني ميداني', 'desc_en' => 'Full diagnostic inspection and action plan', 'desc_ar' => 'فحص تشخيصي شامل وخطة عمل', 'price_sar' => 150.00],
                        ['slug' => 'burst-pipe', 'name_en' => 'Priority emergency callout', 'name_ar' => 'زيارة طوارئ عاجلة', 'desc_en' => 'Rapid response and fault isolation', 'desc_ar' => 'استجابة سريعة وعزل الأعطال', 'price_sar' => 260.00],
                    ],
                ],
                [
                    'slug' => 'maintenance',
                    'name_en' => 'Preventive Maintenance',
                    'name_ar' => 'الصيانة الوقائية',
                    'items' => [
                        ['slug' => 'drain-clear', 'name_en' => 'Scheduled preventive service', 'name_ar' => 'خدمة صيانة دورية', 'desc_en' => 'Routine inspection and servicing', 'desc_ar' => 'فحص وصيانة دورية شاملة', 'price_sar' => 180.00],
                        ['slug' => 'fixture-service', 'name_en' => 'System calibration & tune-up', 'name_ar' => 'معايرة وضبط النظام', 'desc_en' => 'Performance testing and optimization', 'desc_ar' => 'اختبار الأداء وتحسين الكفاءة', 'price_sar' => 120.00],
                    ],
                ],
                [
                    'slug' => 'install',
                    'name_en' => 'Installation & Setup',
                    'name_ar' => 'التركيب والإعداد',
                    'items' => [
                        ['slug' => 'water-heater', 'name_en' => 'Standard equipment installation', 'name_ar' => 'تركيب معدات قياسي', 'desc_en' => 'Supply and labour, standard setup', 'desc_ar' => 'توريد وتركيب قياسي متكامل', 'price_sar' => 380.00],
                        ['slug' => 'filtration', 'name_en' => 'Full system commissioning', 'name_ar' => 'تشغيل واعتماد النظام', 'desc_en' => 'End-to-end setup and handover', 'desc_ar' => 'إعداد وتشغيل وتسليم كامل', 'price_sar' => 450.00],
                    ],
                ],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $content
     */
    public static function findServiceItem(array $content, string $key): ?array
    {
        foreach ($content['service_categories'] ?? [] as $category) {
            foreach ($category['items'] ?? [] as $item) {
                if (($item['slug'] ?? '') === $key) {
                    return $item + ['category' => $category];
                }
            }
        }

        return null;
    }
}
