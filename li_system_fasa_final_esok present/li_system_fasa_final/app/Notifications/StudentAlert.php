<?php

namespace App\Notifications;

use App\Models\Logbook;
use App\Models\Placement;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

/** Notifikasi dalam aplikasi untuk pelajar: status permohonan dan komen logbook. */
class StudentAlert extends Notification
{
    public function __construct(private array $data)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return $this->data;
    }

    /** Status dan/atau catatan permohonan telah berubah */
    public static function placementReviewed(Placement $placement, bool $statusChanged): self
    {
        [$title, $tone, $icon] = ! $statusChanged
            ? ['Catatan baharu pada permohonan', 'info', 'bi-chat-left-text']
            : match ($placement->status) {
                'approved' => ['Permohonan diluluskan', 'ok', 'bi-check-circle'],
                'rejected' => ['Permohonan ditolak', 'bad', 'bi-x-circle'],
                default => ['Permohonan kembali menunggu semakan', 'warn', 'bi-hourglass-split'],
            };

        return new self([
            'title' => $title,
            'message' => $placement->company->name.' - '.$placement->job_title,
            'note' => filled($placement->remarks) ? Str::limit($placement->remarks, 120) : null,
            'tone' => $tone,
            'icon' => $icon,
            'placement_id' => $placement->id,
            'logbook_id' => null,
        ]);
    }

    public static function placementDeleted(Placement $placement): self
    {
        return new self([
            'title' => 'Permohonan dipadam oleh koordinator',
            'message' => $placement->company->name.' - '.$placement->job_title,
            'note' => null,
            'tone' => 'bad',
            'icon' => 'bi-trash',
            'placement_id' => null,
            'logbook_id' => null,
        ]);
    }

    /** SV syarikat memberi ulasan atau mengesahkan logbook */
    public static function logbookReviewedBySupervisor(Logbook $logbook): self
    {
        $verified = $logbook->sv_verified_at !== null;

        return new self([
            'title' => $verified ? 'Logbook disahkan oleh SV syarikat' : 'Ulasan baharu daripada SV syarikat',
            'message' => 'Minggu '.$logbook->week_no.' - '.$logbook->sv_name,
            'note' => filled($logbook->sv_comment) ? Str::limit($logbook->sv_comment, 120) : null,
            'tone' => $verified ? 'ok' : 'info',
            'icon' => $verified ? 'bi-journal-check' : 'bi-chat-left-text',
            'placement_id' => $logbook->placement_id,
            'logbook_id' => $logbook->id,
        ]);
    }

    public static function logbookVerified(Logbook $logbook): self
    {
        $hasComment = filled($logbook->comment);

        return new self([
            'title' => $hasComment ? 'Komen baharu pada logbook' : 'Logbook disahkan',
            'message' => 'Minggu '.$logbook->week_no.' telah disahkan',
            'note' => $hasComment ? Str::limit($logbook->comment, 120) : null,
            'tone' => $hasComment ? 'info' : 'ok',
            'icon' => $hasComment ? 'bi-chat-left-text' : 'bi-journal-check',
            'placement_id' => $logbook->placement_id,
            'logbook_id' => $logbook->id,
        ]);
    }
}
