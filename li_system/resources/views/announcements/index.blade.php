@extends('layouts.app')
@section('title', 'Pengumuman')

@section('content')
<div class="dash-head">
    <div><h1>Pengumuman</h1><p>Syarikat yang membuka kekosongan latihan industri.</p></div>
    @can('create', \App\Models\Announcement::class)
        <div class="dash-actions"><a href="{{ route('announcements.create') }}" class="btn-pill dark"><i class="bi bi-megaphone"></i> Pengumuman baharu</a></div>
    @endcan
</div>

@can('create', \App\Models\Announcement::class)
    <div class="alert alert-info py-2 small"><i class="bi bi-pin-angle-fill me-1"></i> Pengumuman yang di-<strong>pin</strong> akan dipaparkan dahulu pada slaid bergerak di dashboard pelajar (maksimum 3 pengumuman yang masih dibuka).</div>
@endcan

<div class="d-grid gap-3">
@forelse($announcements as $a)
    <article class="glass ann {{ $a->is_pinned ? 'pinned' : '' }}">
        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
            <div class="d-flex gap-3">
                <div class="co-ico"><i class="bi {{ $a->company ? 'bi-building' : 'bi-megaphone' }}"></i></div>
                <div>
                    <h3 class="panel-title">@if($a->is_pinned)<i class="bi bi-pin-angle-fill text-danger me-1" title="Di-pin"></i>@endif{{ $a->title }}</h3>
                    <div class="small text-muted">
                        {{ $a->created_at->format('d/m/Y') }} &middot; {{ $a->author->name }}
                        @if($a->company) &middot; <a href="{{ route('companies.show', $a->company) }}">{{ $a->company->name }}</a>@endif
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2 flex-wrap align-items-center">
                @if($a->slots)<span class="badge bg-primary">{{ $a->slots }} kekosongan</span>@endif
                @if($a->closing_date)
                    <span class="badge bg-{{ $a->isClosed() ? 'secondary' : 'warning text-dark' }}">{{ $a->isClosed() ? 'Ditutup' : 'Tutup '.$a->closing_date->format('d/m/Y') }}</span>
                @endif
            </div>
        </div>
        <p class="mt-3 mb-3">{!! nl2br(e($a->body)) !!}</p>
        <div class="d-flex gap-2 flex-wrap">
            @if($a->company && ! $a->isClosed())
                @if(auth()->user()->isStudent())
                    <a href="{{ route('placements.create', ['company_id' => $a->company_id]) }}" class="btn btn-sm btn-primary rounded-pill px-3"><i class="bi bi-send me-1"></i> Mohon sekarang</a>
                @endif
                <a href="{{ route('companies.show', $a->company) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Maklumat syarikat</a>
            @endif
            @can('update', $a)
                <a href="{{ route('announcements.edit', $a) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('announcements.destroy', $a) }}" onsubmit="return confirm('Padam pengumuman ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger rounded-pill px-3"><i class="bi bi-trash"></i></button></form>
            @endcan
        </div>
    </article>
@empty
    <div class="alert alert-light">Tiada pengumuman buat masa ini.</div>
@endforelse
</div>
<div class="mt-3">{{ $announcements->links() }}</div>
@endsection
