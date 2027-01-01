<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Company;
use Illuminate\Http\Request;

/** Pengumuman: kakitangan mempromosi syarikat yang membuka kekosongan LI; semua pengguna boleh baca. */
class AnnouncementController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Announcement::class);
        $user = auth()->user();

        $announcements = Announcement::with(['company', 'author'])
            // Pelajar hanya nampak yang masih dibuka; kakitangan nampak semua (termasuk tamat tempoh)
            ->when(! $user->isStaff(), fn ($q) => $q->open())
            ->orderByDesc('is_pinned')
            ->latest()
            ->paginate(10);

        // Pelajar membuka halaman ini: kosongkan bilangan pengumuman baharu pada menu
        if ($user->isStudent()) {
            $user->forceFill(['announcements_seen_at' => now()])->save();
        }

        return view('announcements.index', compact('announcements'));
    }

    public function create()
    {
        $this->authorize('create', Announcement::class);

        return view('announcements.create', ['companies' => Company::orderBy('name')->get(), 'announcement' => null]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Announcement::class);

        $request->user()->announcements()->create($this->validated($request));

        return redirect()->route('announcements.index')->with('success', 'Pengumuman diterbitkan.');
    }

    public function edit(Announcement $announcement)
    {
        $this->authorize('update', $announcement);

        return view('announcements.edit', ['companies' => Company::orderBy('name')->get(), 'announcement' => $announcement]);
    }

    public function update(Request $request, Announcement $announcement)
    {
        $this->authorize('update', $announcement);
        $announcement->update($this->validated($request));

        return redirect()->route('announcements.index')->with('success', 'Pengumuman dikemaskini.');
    }

    public function destroy(Announcement $announcement)
    {
        $this->authorize('delete', $announcement);
        $announcement->delete();

        return redirect()->route('announcements.index')->with('success', 'Pengumuman dipadam.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:3000'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'slots' => ['nullable', 'integer', 'min:1', 'max:500'],
            'closing_date' => ['nullable', 'date'],
            'is_pinned' => ['nullable', 'boolean'],
        ]);
        $data['is_pinned'] = $request->boolean('is_pinned');

        return $data;
    }
}
