{{-- Gaya tajuk "label kecil di atas" (fon DM Sans). Mesti dimuatkan selepas _theme dan _dark.
     Untuk kembali ke gaya asal, buang baris @include('layouts._headings') dalam layouts/app.blade.php. --}}
@php
    // Label kecil di atas tajuk, mengikut halaman (padanan pertama digunakan)
    $eyebrow = match (true) {
        request()->routeIs('dashboard') => 'Utama',
        request()->routeIs('logbooks.*', 'placements.logbook*') => 'Buku log',
        request()->routeIs('placements.*') => 'Permohonan',
        request()->routeIs('companies.*') => 'Direktori',
        request()->routeIs('announcements.*') => 'Hebahan',
        request()->routeIs('students.*') => 'Pelajar',
        request()->routeIs('supervisor-access.*', 'interviews.*') => 'Penyelia syarikat',
        request()->routeIs('letter-text.*', 'admin.letter.*') => 'Surat LI',
        request()->routeIs('profile.*', 'resume.*') => 'Akaun saya',
        request()->routeIs('admin.reports.*') => 'Analisis',
        request()->routeIs('admin.*') => 'Pentadbiran',
        default => 'Sistem LI',
    };
@endphp
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root{--bs-body-font-family:'DM Sans',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif}
    main.page h4,.dash-head h1{font-size:1.4rem;font-weight:700;letter-spacing:0;color:#102a56;line-height:1.25}
    main.page h4::before,.dash-head h1::before{content:'{{ $eyebrow }}';display:block;font-size:.7rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#1a4fa8;line-height:1.5}
    main.page .hero h4{color:#fff}
    main.page .hero h4::before{content:none}
    .table thead th,.table-light{color:#1a4fa8}
    [data-bs-theme=dark] main.page h4,[data-bs-theme=dark] .dash-head h1{color:#eaf2ff}
    [data-bs-theme=dark] main.page h4::before,[data-bs-theme=dark] .dash-head h1::before,
    [data-bs-theme=dark] .table thead th,[data-bs-theme=dark] .table-light{color:#9fc4ff}
</style>
