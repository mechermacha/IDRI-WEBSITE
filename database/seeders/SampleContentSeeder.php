<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Department;
use App\Models\FurnitureCategory;
use App\Models\FurnitureProduct;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Sample content so the site is not empty on first run.
 * Everything is labelled "Sample" or "Mfano". Delete it from the admin area
 * (announcements) or the database once IDRI has real content.
 */
class SampleContentSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::pluck('id', 'slug');
        $adminId = User::where('role', 'super_admin')->value('id');

        // Announcements and advertisements shown on the front page
        $announcements = [
            [
                'department_id' => null, 'is_pinned' => true,
                'title_en' => '[Sample] Free site visit and quotation for new house projects',
                'title_sw' => '[Mfano] Ukaguzi wa eneo na nukuu bila malipo kwa miradi mipya ya nyumba',
                'body_en' => 'Planning to build? Tell us your plot location and plan. We visit the site, discuss the scope and prepare a quotation.',
                'body_sw' => 'Unapanga kujenga? Tuambie eneo la kiwanja na ramani yako. Tunatembelea eneo, tunajadili wigo wa kazi na kuandaa nukuu.',
            ],
            [
                'department_id' => $dept['finishing-furniture'], 'is_pinned' => false,
                'title_en' => '[Sample] Made-to-order wardrobes and beds from our workshop',
                'title_sw' => '[Mfano] Kabati za nguo na vitanda vya kuagiza kutoka karakana yetu',
                'body_en' => 'Send your measurements and preferred materials. We reply with a quotation and a production time.',
                'body_sw' => 'Tutumie vipimo vyako na vifaa unavyopendelea. Tunakujibu kwa nukuu na muda wa utengenezaji.',
            ],
            [
                'department_id' => null, 'is_pinned' => false,
                'title_en' => '[Sample] General job applications are open',
                'title_sw' => '[Mfano] Maombi ya kazi ya jumla yako wazi',
                'body_en' => 'Masons, roofers, carpenters, furniture makers and installers can apply at any time, even without an advertised vacancy.',
                'body_sw' => 'Waashi, mafundi wa kuezeka, maseremala, mafundi wa samani na wafungaji wanaweza kuomba wakati wowote, hata bila nafasi iliyotangazwa.',
            ],
        ];

        foreach ($announcements as $row) {
            Announcement::updateOrCreate(
                ['title_en' => $row['title_en']],
                $row + ['status' => 'published', 'published_at' => now(), 'created_by' => $adminId]
            );
        }

        // Projects
        $projects = [
            ['construction', 'ongoing', 'Three-bedroom family house', 'Nyumba ya familia ya vyumba vitatu', 'Foundation, walls and slab for a single-storey family home.', 'Msingi, kuta na slabu ya nyumba ya familia ya ghorofa moja.'],
            ['construction', 'completed', 'Two-storey office block', 'Jengo la ofisi la ghorofa mbili', 'Reinforced concrete frame with office floors and a stair core.', 'Fremu ya zege lenye nondo, sakafu za ofisi na ngazi.'],
            ['roofing', 'completed', 'Warehouse roof, iron sheets on steel purlins', 'Paa la ghala, mabati juu ya purlini za chuma', 'Long-span roof cover with ridge ventilation and gutters.', 'Paa la urefu mkubwa lenye matundu ya hewa na mifereji.'],
            ['roofing', 'ongoing', 'Timber truss roof for a school hall', 'Paa la kenchi za mbao kwa ukumbi wa shule', 'Treated timber trusses with iron sheet cover.', 'Kenchi za mbao zilizotibiwa na mabati.'],
            ['finishing-furniture', 'completed', 'Apartment finishing: tiles, ceilings and paint', 'Umaliziaji wa ghorofa: vigae, dari na rangi', 'Floor tiling, gypsum ceilings and interior paint for eight units.', 'Vigae vya sakafu, dari za jipsamu na rangi ya ndani kwa vyumba nane.'],
            ['finishing-furniture', 'ongoing', 'Furniture set for hotel rooms', 'Seti ya samani kwa vyumba vya hoteli', 'Beds, wardrobes and desks built in the workshop.', 'Vitanda, kabati za nguo na meza vinavyotengenezwa karakana.'],
        ];

        foreach ($projects as [$slug, $status, $titleEn, $titleSw, $descEn, $descSw]) {
            Project::updateOrCreate(['title_en' => $titleEn], [
                'department_id' => $dept[$slug],
                'title_sw' => $titleSw,
                'description_en' => $descEn,
                'description_sw' => $descSw,
                'location' => null, // IDRI to confirm real locations
                'status' => $status,
                'is_published' => true,
            ]);
        }

        // Furniture
        $categories = [
            'beds' => ['Beds', 'Vitanda', 1],
            'tables' => ['Tables', 'Meza', 2],
            'storage' => ['Storage', 'Kabati', 3],
            'seating' => ['Seating', 'Viti na makochi', 4],
            'office' => ['Office', 'Ofisi', 5],
        ];
        $cat = [];
        foreach ($categories as $slug => [$en, $sw, $order]) {
            $cat[$slug] = FurnitureCategory::updateOrCreate(
                ['slug' => $slug],
                ['name_en' => $en, 'name_sw' => $sw, 'sort_order' => $order]
            )->id;
        }

        $products = [
            ['beds', 'Platform bed, 6 × 6 ft', 'Kitanda cha jukwaa, futi 6 × 6', 1830, 2030, 900, 'Hardwood frame with plywood slats', 'Fremu ya mbao ngumu na mbao za plywood', 'made_to_order', true],
            ['tables', 'Six-seat dining table', 'Meza ya kulia ya viti sita', 1800, 900, 750, 'Hardwood top on steel legs', 'Juu la mbao ngumu, miguu ya chuma', 'ready_made', true],
            ['storage', 'Three-door wardrobe', 'Kabati la nguo la milango mitatu', 1500, 600, 2100, 'Laminated board with aluminium handles', 'Bodi ya laminate yenye vishikio vya alumini', 'made_to_order', true],
            ['seating', 'Three-seat sofa', 'Kochi la watu watatu', 2000, 900, 850, 'Timber frame, fabric upholstery', 'Fremu ya mbao, kitambaa cha kufunika', 'made_to_order', true],
            ['office', 'Office desk with drawers', 'Meza ya ofisi yenye droo', 1400, 700, 750, 'Laminated board, steel drawer runners', 'Bodi ya laminate, reli za droo za chuma', 'ready_made', true],
            ['storage', 'Kitchen base cabinet set', 'Seti ya kabati za chini za jikoni', null, null, null, 'Moisture-resistant board', 'Bodi inayostahimili unyevu', 'made_to_order', true],
        ];

        foreach ($products as [$c, $nameEn, $nameSw, $w, $d, $h, $matEn, $matSw, $avail, $quote]) {
            FurnitureProduct::updateOrCreate(['name_en' => $nameEn], [
                'furniture_category_id' => $cat[$c],
                'name_sw' => $nameSw,
                'width_mm' => $w, 'depth_mm' => $d, 'height_mm' => $h,
                'materials_en' => $matEn, 'materials_sw' => $matSw,
                'availability' => $avail,
                'indicative_price' => null, // IDRI to set prices
                'quotation_only' => $quote,
                'is_published' => true,
            ]);
        }
    }
}
