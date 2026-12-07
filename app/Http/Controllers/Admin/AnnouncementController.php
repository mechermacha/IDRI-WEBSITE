<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * FR-06: authorized administrators publish, edit, unpublish and archive
 * announcements and advertisements shown on the public front page.
 *
 * Super Admin: any announcement, company-wide or for any department.
 * Department Manager: only announcements of their own department.
 */
class AnnouncementController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $query = Announcement::with('department')->latest('id');

        if ($user->role !== 'super_admin') {
            $query->where('department_id', $user->department_id);
        }

        return view('admin.announcements.index', ['announcements' => $query->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.announcements.create', [
            'announcement' => new Announcement(['status' => 'draft']),
            'departments' => $this->allowedDepartments(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $this->authorizeDepartment($data['department_id']);

        $data['created_by'] = $request->user()->id;
        $data = $this->applyPublishRules($data);

        Announcement::create($data);

        return redirect()->route('admin.announcements.index')->with('status', __('idri.admin_saved'));
    }

    public function edit(Announcement $announcement): View
    {
        $this->authorizeDepartment($announcement->department_id);

        return view('admin.announcements.edit', [
            'announcement' => $announcement,
            'departments' => $this->allowedDepartments(),
        ]);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $this->authorizeDepartment($announcement->department_id);

        $data = $this->validated($request);
        $this->authorizeDepartment($data['department_id']);

        $announcement->update($this->applyPublishRules($data, $announcement));

        return redirect()->route('admin.announcements.index')->with('status', __('idri.admin_saved'));
    }

    public function setStatus(Request $request, Announcement $announcement): RedirectResponse
    {
        $this->authorizeDepartment($announcement->department_id);

        $status = $request->validate([
            'status' => ['required', 'in:' . implode(',', Announcement::STATUSES)],
        ])['status'];

        $announcement->status = $status;
        if ($status === 'published' && ! $announcement->published_at) {
            $announcement->published_at = now();
        }
        $announcement->save();

        return back()->with('status', __('idri.admin_saved'));
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $this->authorizeDepartment($announcement->department_id);
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('status', __('idri.admin_deleted'));
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'title_en' => ['required', 'string', 'max:160'],
            'title_sw' => ['nullable', 'string', 'max:160'],
            'body_en' => ['required', 'string', 'max:5000'],
            'body_sw' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:' . implode(',', Announcement::STATUSES)],
            'published_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['department_id'] = $data['department_id'] ?? null;

        // A department manager can only post for their own department.
        $user = $request->user();
        if ($user->role !== 'super_admin') {
            $data['department_id'] = $user->department_id;
        }

        return $data;
    }

    private function applyPublishRules(array $data, ?Announcement $existing = null): array
    {
        if ($data['status'] === 'published' && empty($data['published_at']) && ! $existing?->published_at) {
            $data['published_at'] = now();
        }

        return $data;
    }

    private function allowedDepartments()
    {
        $user = auth()->user();

        return $user->role === 'super_admin'
            ? Department::orderBy('sort_order')->get()
            : Department::where('id', $user->department_id)->get();
    }

    private function authorizeDepartment(?int $departmentId): void
    {
        $user = auth()->user();

        if ($user->role === 'super_admin') {
            return;
        }

        abort_unless(
            $user->role === 'department_manager'
            && $user->department_id !== null
            && (int) $departmentId === (int) $user->department_id,
            403
        );
    }
}
