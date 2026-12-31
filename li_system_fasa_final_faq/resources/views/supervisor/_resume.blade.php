{{-- Resume pelajar tanpa alamat rumah, rujukan (data orang lain) dan fail sijil --}}
@php $years = fn ($a, $b, $now) => $a ? $a.' - '.($b ?: $now) : ''; @endphp
@if(! $resume)
    <div class="alert alert-light">Pelajar ini belum mengisi resume.</div>
@else
<div class="sv-res">
    <div class="glass">
        @if($resume->headline || $resume->about)
            <section><h3><i class="bi bi-person"></i> Tentang pelajar</h3>
                @if($resume->headline)<strong>{{ $resume->headline }}</strong>@endif
                @if($resume->about)<p class="mb-0">{!! nl2br(e($resume->about)) !!}</p>@endif</section>
        @endif
        @if($resume->projects->isNotEmpty())
            <section><h3><i class="bi bi-kanban"></i> Projek</h3>
                @foreach($resume->projects as $x)<div class="sv-entry"><strong>{{ $x->title }}</strong><span>{{ $x->year }}</span>@if($x->description)<p>{!! nl2br(e($x->description)) !!}</p>@endif</div>@endforeach</section>
        @endif
        @if($resume->experiences->isNotEmpty())
            <section><h3><i class="bi bi-briefcase"></i> Pengalaman</h3>
                @foreach($resume->experiences as $x)<div class="sv-entry"><strong>{{ $x->position }}</strong><span>{{ $years($x->start_year, $x->end_year, 'kini') }}</span><p>{{ $x->company }}@if($x->description)<br>{!! nl2br(e($x->description)) !!}@endif</p></div>@endforeach</section>
        @endif
    </div>
    <div class="glass">
        @if($resume->skills->isNotEmpty())
            <section><h3><i class="bi bi-tools"></i> Kemahiran</h3><div class="sv-tags">@foreach($resume->skills as $x)<span>{{ $x->name }}</span>@endforeach</div></section>
        @endif
        @if($resume->languages->isNotEmpty())
            <section><h3><i class="bi bi-translate"></i> Bahasa</h3>@foreach($resume->languages as $x)<div>{{ $x->name }}@if($x->level) <span class="text-muted">({{ $x->level }})</span>@endif</div>@endforeach</section>
        @endif
        @if($resume->educations->isNotEmpty())
            <section><h3><i class="bi bi-mortarboard"></i> Pendidikan</h3>
                @foreach($resume->educations as $x)<div class="sv-entry"><strong>{{ $x->institution }}</strong><p>{{ $x->qualification }}@if($x->start_year)<br>{{ $years($x->start_year, $x->end_year, 'kini') }}@endif</p></div>@endforeach</section>
        @endif
        @if($resume->certificates->isNotEmpty())
            <section><h3><i class="bi bi-award"></i> Sijil</h3>@foreach($resume->certificates as $x)<div class="sv-entry"><strong>{{ $x->title }}</strong><p>{{ implode(', ', array_filter([$x->issuer, $x->issued_year])) }}</p></div>@endforeach</section>
        @endif
    </div>
</div>
@endif
