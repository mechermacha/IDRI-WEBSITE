<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

/** BR-01: the three initial departments. Furniture sits inside the third. */
class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'slug' => 'construction',
                'name_en' => 'Construction',
                'name_sw' => 'Ujenzi',
                'description_en' => 'House construction from foundation to handover.',
                'description_sw' => 'Ujenzi wa nyumba kuanzia msingi hadi kukabidhi.',
                'services_en' => ['House construction', 'Foundations and structure', 'Extensions and renovation'],
                'services_sw' => ['Ujenzi wa nyumba', 'Misingi na muundo', 'Upanuzi na ukarabati'],
                'sort_order' => 1,
            ],
            [
                'slug' => 'roofing',
                'name_en' => 'Roofing',
                'name_sw' => 'Uezekaji',
                'description_en' => 'Roof structure and cover for homes and commercial buildings.',
                'description_sw' => 'Muundo na kuezeka paa kwa nyumba na majengo ya biashara.',
                'services_en' => ['Timber roof trusses', 'Iron sheet and tile roofing', 'Gutters and repairs'],
                'services_sw' => ['Kenchi za mbao', 'Uezekaji wa mabati na vigae', 'Mifereji ya maji na matengenezo'],
                'sort_order' => 2,
            ],
            [
                'slug' => 'finishing-furniture',
                'name_en' => 'Finishing & Furniture',
                'name_sw' => 'Umaliziaji na Samani',
                'description_en' => 'Interior and exterior finishing, plus ready-made and custom furniture.',
                'description_sw' => 'Umaliziaji wa ndani na nje, pamoja na samani zilizotengenezwa tayari na za kuagiza.',
                'services_en' => ['Plastering and painting', 'Ceilings, floors and tiling', 'Furniture for interiors'],
                'services_sw' => ['Kupiga lipu na kupaka rangi', 'Dari, sakafu na vigae', 'Samani za ndani'],
                'sort_order' => 3,
            ],
        ];

        foreach ($rows as $row) {
            Department::updateOrCreate(['slug' => $row['slug']], $row);
        }
    }
}
