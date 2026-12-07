<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocaleAndTheme;
use App\Models\Announcement;
use App\Models\ContactMessage;
use App\Models\Department;
use App\Models\FurnitureCategory;
use App\Models\FurnitureProduct;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('home', [
            // FR-06: announcements and advertisements posted by admins
            'announcements' => Announcement::live()->with('department')->take(6)->get(),
            'departments' => Department::orderBy('sort_order')->get(),
            'projects' => Project::published()->with('department')->latest('updated_at')->take(3)->get(),
            'products' => FurnitureProduct::published()->with('category')->latest()->take(3)->get(),
        ]);
    }

    public function department(Department $department): View
    {
        return view('department', [
            'department' => $department,
            'projects' => $department->projects()->where('is_published', true)->latest('updated_at')->take(6)->get(),
            'announcements' => Announcement::live()
                ->where('department_id', $department->id)->take(4)->get(),
        ]);
    }

    public function projects(Request $request): View
    {
        $data = $request->validate([
            'department' => ['nullable', 'exists:departments,slug'],
            'status' => ['nullable', 'in:' . implode(',', Project::STATUSES)],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Project::published()->with('department');

        if (! empty($data['department'])) {
            $query->whereHas('department', fn ($d) => $d->where('slug', $data['department']));
        }
        if (! empty($data['status'])) {
            $query->where('status', $data['status']);
        }
        if (! empty($data['q'])) {
            $term = '%' . addcslashes($data['q'], '%_\\') . '%';
            $query->where(function ($w) use ($term) {
                $w->where('title_en', 'like', $term)
                    ->orWhere('title_sw', 'like', $term)
                    ->orWhere('description_en', 'like', $term)
                    ->orWhere('description_sw', 'like', $term);
            });
        }

        return view('projects', [
            'projects' => $query->latest('updated_at')->paginate(9)->withQueryString(),
            'departments' => Department::orderBy('sort_order')->get(),
            'statuses' => Project::STATUSES,
            'filters' => $data,
        ]);
    }

    public function furniture(Request $request): View
    {
        $data = $request->validate([
            'category' => ['nullable', 'exists:furniture_categories,slug'],
        ]);

        $query = FurnitureProduct::published()->with('category');

        if (! empty($data['category'])) {
            $query->whereHas('category', fn ($c) => $c->where('slug', $data['category']));
        }

        return view('furniture', [
            'products' => $query->latest()->paginate(12)->withQueryString(),
            'categories' => FurnitureCategory::orderBy('sort_order')->get(),
            'filters' => $data,
        ]);
    }

    public function careers(): View
    {
        return view('careers', ['departments' => Department::orderBy('sort_order')->get()]);
    }

    public function tenders(): View
    {
        return view('tenders');
    }

    public function about(): View
    {
        return view('about');
    }

    public function contact(Request $request): View
    {
        return view('contact', [
            'departments' => Department::orderBy('sort_order')->get(),
            'selected' => $request->query('department'),
        ]);
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'contact' => ['required', 'string', 'max:190'],
            'department' => ['nullable', 'exists:departments,slug'],
            'message' => ['required', 'string', 'max:3000'],
            'website' => ['nullable', 'max:0'], // honeypot: real people leave it empty
        ]);

        $department = ! empty($data['department'])
            ? Department::where('slug', $data['department'])->first()
            : null;

        ContactMessage::create([
            'department_id' => $department?->id,
            'name' => $data['name'],
            'contact' => $data['contact'],
            'message' => $data['message'],
        ]);

        return redirect()->route('contact')->with('sent', true);
    }

    public function settings(): View
    {
        return view('settings');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'locale' => ['required', 'in:' . implode(',', SetLocaleAndTheme::LOCALES)],
            'theme' => ['required', 'in:' . implode(',', SetLocaleAndTheme::THEMES)],
        ]);

        $oneYear = 60 * 24 * 365;
        Cookie::queue('idri_locale', $data['locale'], $oneYear);
        Cookie::queue('idri_theme', $data['theme'], $oneYear);

        return redirect()->route('settings')->with('saved', true);
    }
}
