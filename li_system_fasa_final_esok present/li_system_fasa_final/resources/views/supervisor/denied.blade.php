@extends('supervisor.layout')
@php $left = $left ?? false; @endphp
@section('title', $left ? 'Anda telah keluar' : 'Pautan tidak sah')
@section('content')
<div class="glass text-center mx-auto" style="max-width:460px;margin-top:12vh;padding:2.2rem">
    <img src="/images/logo-uitm.png" alt="Logo UiTM" style="height:70px" class="mb-3">
    @if($left)
        <h4>Anda telah keluar</h4>
        <p class="mb-0">Untuk masuk semula, buka pautan dalam emel anda.</p>
    @else
        <h4>Pautan tidak sah atau sesi tamat</h4>
        <p class="mb-0">Buka semula pautan dalam emel anda. Jika masih gagal, minta Koordinator LI menghantar pautan baharu.</p>
    @endif
</div>
@endsection
