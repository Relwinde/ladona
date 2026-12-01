<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Announcements\StoreRequest;
use App\Http\Requests\Announcements\UpdateRequest;
use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Middleware;

class AnnouncementsController extends Controller
{
    #[Middleware('permission:announcements.view')]
    public function index(): View
    {
        return view('pages.admin.settings.announcements');
    }

    #[Middleware('permission:announcements.create')]
    public function store(StoreRequest $request): RedirectResponse
    {
        Announcement::create($request->validated());

        return back()->with('success', __('messages.announcements.created'));
    }

    #[Middleware('permission:announcements.update')]
    public function update(UpdateRequest $request, string $id): RedirectResponse
    {
        $announcement = Announcement::find($id);

        if (! $announcement) {
            return back()->with('error', __('messages.announcements.notFound'));
        }

        $announcement->update($request->validated());

        return back()->with('success', __('messages.announcements.updated'));
    }

    #[Middleware('permission:announcements.delete')]
    public function destroy(string $id): RedirectResponse
    {
        $announcement = Announcement::find($id);

        if (! $announcement) {
            return back()->with('error', __('messages.announcements.notFound'));
        }

        $announcement->delete();

        return back()->with('success', __('messages.announcements.deleted'));
    }
}
