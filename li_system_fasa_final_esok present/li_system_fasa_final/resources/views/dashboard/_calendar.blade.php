{{-- Kalendar mini minggu semasa + acara penempatan akan datang. Param: $events (koleksi date/title/sub/tone) --}}
@php
    $now = now();
    $days = ['Isnin', 'Selasa', 'Rabu', 'Khamis', 'Jumaat', 'Sabtu', 'Ahad'];
    $months = ['Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun', 'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember'];
    $weekStart = $now->copy()->startOfWeek();
@endphp
<div class="glass">
    <div class="cal-top">
        <div>
            <span class="d">{{ $now->format('d') }}</span><span class="dn">{{ $days[$now->dayOfWeekIso - 1] }}</span>
            <small>{{ $months[$now->month - 1] }} {{ $now->year }} &middot; Minggu {{ $now->weekOfYear }}</small>
        </div>
        <span class="cal-ico"><i class="bi bi-calendar3"></i></span>
    </div>
    <div class="week">
        @for($i = 0; $i < 7; $i++)
            @php $d = $weekStart->copy()->addDays($i); @endphp
            <div class="{{ $d->isSameDay($now) ? 'today' : '' }}"><small>{{ substr($days[$i], 0, 3) }}</small>{{ $d->day }}</div>
        @endfor
    </div>
    <ul class="events">
        @forelse($events as $e)
            <li>
                <span class="tm">{{ $e['date']->format('d/m') }}</span>
                <span class="bar {{ $e['tone'] }}"></span>
                <div><b>{{ $e['title'] }}</b><small>{{ $e['sub'] }}</small></div>
            </li>
        @empty
            <li class="empty"><i class="bi bi-calendar-check me-2"></i>Tiada acara akan datang</li>
        @endforelse
    </ul>
</div>
