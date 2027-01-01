@extends('layouts.app')
@section('title', 'Tetapkan temu bual')
@section('content')
<div class="dash-head">
    <div><h1>Tetapkan temu bual</h1><p>SV akan menerima emel dan boleh mengesahkan atau meminta masa lain.</p></div>
    <a href="{{ route('interviews.index') }}" class="btn-pill ghost"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
@if($options->isEmpty())
    <div class="alert alert-light">Belum ada SV dengan akses portal bagi pelajar seliaan anda. Buka <a href="{{ route('supervisor-access.index') }}">Akses SV</a> dan beri akses kepada SV dahulu.</div>
@else
<form method="POST" action="{{ route('interviews.store') }}" class="card card-body" style="max-width:760px">
    @csrf
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label" for="pair">Pelajar dan SV</label>
            <select id="pair" name="pair" required class="form-select @error('pair') is-invalid @enderror">
                <option value="">Pilih...</option>
                @php $picked = old('pair', $preselect ? ($options->flatten(1)->firstWhere('placement_id', $preselect)['value'] ?? null) : null); @endphp
                @foreach($options as $company => $rows)
                    <optgroup label="{{ $company }}">@foreach($rows as $o)<option value="{{ $o['value'] }}" @selected($picked === $o['value'])>{{ $o['label'] }}</option>@endforeach</optgroup>
                @endforeach
            </select>
            @error('pair')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if($preselect && ! $options->flatten(1)->contains('placement_id', $preselect))
                <div class="text-danger small mt-1">SV bagi pelajar yang dipilih belum ada akses portal. <a href="{{ route('supervisor-access.index') }}">Beri akses</a> dahulu.</div>
            @else
                <div class="form-text">Hanya SV yang mempunyai akses portal aktif disenaraikan.</div>
            @endif
        </div>
        @include('interviews._schedule')
        <div class="col-12"><button class="btn btn-primary"><i class="bi bi-send"></i> Hantar jemputan</button></div>
    </div>
</form>
@endif
@endsection
