@php
    $unread = auth()->user()->unreadNotifications()->count();
    $items = auth()->user()->notifications()->limit(10)->get();
@endphp
<div class="dropdown">
    <button type="button" class="btn-pill ghost notif-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
            aria-label="Notifikasi ({{ $unread }} belum dibaca)" title="Notifikasi">
        <i class="bi bi-bell{{ $unread ? '-fill' : '' }}"></i>
        @if($unread)<span class="notif-count">{{ $unread > 99 ? '99+' : $unread }}</span>@endif
    </button>
    <div class="dropdown-menu dropdown-menu-end notif-menu">
        <div class="notif-head">
            <strong>Notifikasi</strong>
            @if($unread)
                <form method="POST" action="{{ route('notifications.readAll') }}">
                    @csrf
                    <button class="notif-all">Tandakan semua dibaca</button>
                </form>
            @endif
        </div>
        <div class="notif-list">
            @forelse($items as $n)
                <form method="POST" action="{{ route('notifications.open', $n->id) }}">
                    @csrf
                    <button class="notif-item {{ $n->read_at ? '' : 'unread' }}">
                        <span class="notif-ico {{ $n->data['tone'] }}"><i class="bi {{ $n->data['icon'] }}"></i></span>
                        <span class="notif-body">
                            <b>{{ $n->data['title'] }}</b>
                            <span>{{ $n->data['message'] }}</span>
                            @if($n->data['note'])<em>&ldquo;{{ $n->data['note'] }}&rdquo;</em>@endif
                            <small>{{ $n->created_at->locale('ms')->diffForHumans() }}</small>
                        </span>
                    </button>
                </form>
            @empty
                <div class="notif-empty">Tiada notifikasi lagi.</div>
            @endforelse
        </div>
    </div>
</div>
