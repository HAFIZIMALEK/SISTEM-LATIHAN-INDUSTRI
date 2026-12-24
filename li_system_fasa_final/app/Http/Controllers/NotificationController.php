<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use App\Models\Placement;
use Illuminate\Http\Request;

/** Notifikasi milik pengguna yang log masuk sahaja. */
class NotificationController extends Controller
{
    /** Tandakan sebagai dibaca dan buka halaman berkaitan */
    public function open(Request $request, string $notification)
    {
        $item = $request->user()->notifications()->findOrFail($notification);
        $item->markAsRead();

        $placement = Placement::find($item->data['placement_id'] ?? null);

        if (! $placement) {
            return redirect()->route('dashboard')->with('error', 'Permohonan ini sudah tiada.');
        }

        $logbook = $placement->logbooks()->find($item->data['logbook_id'] ?? null);

        if (! $logbook) {
            return redirect()->route('placements.show', $placement);
        }

        // Senarai logbook dipaginasi: cari muka surat yang mengandungi minggu ini
        $position = $placement->logbooks()->where('week_no', '<=', $logbook->week_no)->count();
        $page = (int) ceil($position / Logbook::PER_PAGE);

        return redirect()->to(route('placements.logbooks.index', ['placement' => $placement, 'page' => $page]).'#logbook-'.$logbook->id);
    }

    public function readAll(Request $request)
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back();
    }
}
