<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** FR-08: stored contact messages for authorized follow-up. */
class MessageController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $query = ContactMessage::with('department')->latest('id');

        if ($user->role !== 'super_admin') {
            $query->where(function ($w) use ($user) {
                $w->whereNull('department_id');
                if ($user->department_id) {
                    $w->orWhere('department_id', $user->department_id);
                }
            });
        }

        return view('admin.messages.index', ['messages' => $query->paginate(20)]);
    }

    public function handle(ContactMessage $message): RedirectResponse
    {
        $user = auth()->user();

        abort_unless(
            $user->role === 'super_admin'
            || $message->department_id === null
            || (int) $message->department_id === (int) $user->department_id,
            403
        );

        $message->update(['status' => 'handled', 'handled_at' => now()]);

        return back()->with('status', __('idri.admin_saved'));
    }
}
