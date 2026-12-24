{{-- Mod gelap: warna gantian apabila <html data-bs-theme="dark">. Mesti dimuatkan selepas _theme.
     Resume dan pratonton surat kekal putih kerana ia mewakili kertas/PDF. --}}
<style>
[data-bs-theme=dark]{
    --ink:#e8edf7; --ink-2:#c5cfe2; --ink-3:#9dabc6;
    --bg:#0b1424; --surface:#131f37; --line:rgba(150,180,230,.17); --bs-border-color:rgba(150,180,230,.17);
    --brand-50:rgba(96,150,240,.15); --brand-100:rgba(96,150,240,.24); --brand-200:rgba(120,165,240,.42); --brand-500:#6d9ff0;
    --ok:#56d3a4; --ok-bg:rgba(40,170,120,.18); --warn:#f0b75a; --warn-bg:rgba(225,150,40,.18); --bad:#ff8c9b; --bad-bg:rgba(220,60,85,.20);
    --info:#83b8f5; --info-bg:rgba(60,130,220,.20); --mute:#b3bccd; --mute-bg:rgba(150,165,195,.18);
    --glass:rgba(18,30,54,.72); --glass-line:rgba(150,180,230,.16);
    --glass-shadow:0 14px 38px rgba(0,0,0,.32),inset 0 1px 0 rgba(255,255,255,.05);
    --shadow:0 4px 16px rgba(0,0,0,.25); --field:rgba(8,16,32,.55); --raise:rgba(140,170,225,.09); --raise-2:rgba(140,170,225,.17); --accent:#94baf8;
}
/* Latar */
[data-bs-theme=dark] body{background:#0b1424}
[data-bs-theme=dark] body::before{background:linear-gradient(150deg,rgba(8,15,30,.88),rgba(10,20,40,.80) 55%,rgba(8,15,30,.90)),url('/images/latar.jpg') center/cover no-repeat}
[data-bs-theme=dark] .dash-head h1,[data-bs-theme=dark] .dash-head p,[data-bs-theme=dark] main.page>h4,[data-bs-theme=dark] .app-footer{text-shadow:none}
[data-bs-theme=dark] .app-footer{color:var(--ink-3)}
[data-bs-theme=dark] .topbar{background:rgba(13,23,43,.82)}
[data-bs-theme=dark] .topbar .burger{color:var(--accent)}
[data-bs-theme=dark] .sidebar{background:linear-gradient(165deg,rgba(26,56,112,.82),rgba(13,30,66,.86) 60%,rgba(8,19,44,.92));border-color:rgba(150,180,230,.18)}
[data-bs-theme=dark] .hero{background:radial-gradient(500px 260px at 0% 0%,rgba(255,255,255,.12),transparent 60%),linear-gradient(125deg,rgba(32,78,156,.92),rgba(18,50,108,.92) 55%,rgba(11,32,74,.95));border-color:rgba(150,180,230,.24)}
[data-bs-theme=dark] .kpi.accent{background:linear-gradient(135deg,rgba(34,82,162,.95),rgba(15,44,98,.95))}

/* Kad dan baris */
[data-bs-theme=dark] .rec-row,[data-bs-theme=dark] .events li,[data-bs-theme=dark] .week,[data-bs-theme=dark] .cal-ico,[data-bs-theme=dark] .kpi .ic{background:var(--raise)}
[data-bs-theme=dark] .rec-row:hover,[data-bs-theme=dark] .events li:hover{background:var(--raise-2)}
[data-bs-theme=dark] .kpi.accent .ic{background:rgba(255,255,255,.16);color:#fff}
[data-bs-theme=dark] .hbar .tr,[data-bs-theme=dark] .stack{background:rgba(150,180,230,.14)}
[data-bs-theme=dark] .donut circle:not(.seg){stroke:rgba(150,180,230,.14)}
[data-bs-theme=dark] .col-bar .b{background:linear-gradient(180deg,#6d9ff0,#2657aa)}
[data-bs-theme=dark] :is(.cal-top .d,.co-ico,.kpi:not(.accent) .ic,.stat-icon.primary,.notif-all,.ph-chip,.badge.bg-primary){color:var(--accent)!important}
[data-bs-theme=dark] .ph-chip:hover{color:#fff!important}
[data-bs-theme=dark] .bg-white,[data-bs-theme=dark] .bg-light:not(.badge){background:var(--raise)!important}
[data-bs-theme=dark] .text-primary{color:var(--accent)!important}
[data-bs-theme=dark] .text-danger{color:var(--bad)!important}
[data-bs-theme=dark] .text-success{color:var(--ok)!important}
[data-bs-theme=dark] dl.row dd,[data-bs-theme=dark] .notif-item{border-bottom-color:var(--line)}
[data-bs-theme=dark] .profile-pfp{border-color:rgba(255,255,255,.75)}

/* Jadual */
[data-bs-theme=dark] .table thead th,[data-bs-theme=dark] .table-light{--bs-table-bg:transparent;background:rgba(140,170,225,.07)!important}
[data-bs-theme=dark] .table-hover>tbody>tr:hover>*{--bs-table-hover-bg:rgba(140,170,225,.08)}

/* Butang */
[data-bs-theme=dark] a:not([class]){color:var(--accent)}
[data-bs-theme=dark] .btn-primary{--bs-btn-bg:#2f66c4;--bs-btn-border-color:#2f66c4;--bs-btn-hover-bg:#2757ab;--bs-btn-hover-border-color:#2757ab}
[data-bs-theme=dark] .btn-success{--bs-btn-bg:#12805c;--bs-btn-border-color:#12805c}
[data-bs-theme=dark] .btn-secondary{--bs-btn-bg:#3a4760;--bs-btn-border-color:#3a4760;--bs-btn-hover-bg:#475673;--bs-btn-hover-border-color:#475673}
[data-bs-theme=dark] .btn-light{--bs-btn-color:var(--ink);--bs-btn-bg:var(--raise-2);--bs-btn-border-color:var(--line);--bs-btn-hover-color:#fff;--bs-btn-hover-bg:rgba(140,170,225,.28);--bs-btn-hover-border-color:var(--line)}
[data-bs-theme=dark] .btn-outline-primary{--bs-btn-color:var(--accent);--bs-btn-hover-bg:#2f66c4;--bs-btn-hover-border-color:#2f66c4}
[data-bs-theme=dark] .btn-outline-secondary{--bs-btn-border-color:rgba(150,180,230,.3);--bs-btn-hover-bg:var(--raise-2);--bs-btn-hover-border-color:rgba(150,180,230,.45);background:var(--raise)}
[data-bs-theme=dark] .btn-outline-secondary:hover{background:var(--raise-2)}
[data-bs-theme=dark] .btn-outline-danger{--bs-btn-border-color:rgba(255,140,155,.4);--bs-btn-hover-bg:#b42336;--bs-btn-hover-border-color:#b42336;background:var(--raise)}
[data-bs-theme=dark] .btn-outline-danger:hover{background:#b42336}
[data-bs-theme=dark] .btn-pill.dark{background:#e8edf7;color:#0b1424}
[data-bs-theme=dark] .btn-pill.dark:hover{background:#fff;color:#0b1424}
[data-bs-theme=dark] .btn-pill.ghost:hover{background:rgba(38,56,92,.95)!important}
[data-bs-theme=dark] .hero .btn-pill.light:hover,[data-bs-theme=dark] .hs-cta:hover{background:#dce6f6}
[data-bs-theme=dark] .pagination{--bs-pagination-color:var(--accent);--bs-pagination-bg:var(--raise);--bs-pagination-active-bg:#2f66c4;--bs-pagination-disabled-bg:transparent}

/* Borang */
[data-bs-theme=dark] :is(.form-control,.form-select),[data-bs-theme=dark] .au :is(.form-control,.form-select){background-color:var(--field);border-color:rgba(150,180,230,.28);color:var(--ink);box-shadow:none}
[data-bs-theme=dark] :is(.form-control,.form-select):focus,[data-bs-theme=dark] .au :is(.form-control,.form-select):focus{background-color:#0c1730;border-color:var(--brand-500);box-shadow:0 0 0 .22rem rgba(109,159,240,.25)}
[data-bs-theme=dark] :is(.form-control,.form-select).is-invalid,[data-bs-theme=dark] .au :is(.form-control,.form-select).is-invalid{border-color:var(--bad)}
[data-bs-theme=dark] .form-control:disabled{background-color:var(--raise);color:var(--ink-3)}
[data-bs-theme=dark] .form-control::placeholder{color:#8291ad}
[data-bs-theme=dark] .form-control::file-selector-button{background:var(--raise-2);color:var(--ink)}
[data-bs-theme=dark] .form-select option{background:#131f37}
[data-bs-theme=dark] .form-check-input:not(:checked){background-color:var(--field);border-color:rgba(150,180,230,.45)}
[data-bs-theme=dark] .form-check-input:checked{background-color:#2f66c4;border-color:#2f66c4}
[data-bs-theme=dark] .invalid-feedback,[data-bs-theme=dark] .au-err{color:var(--bad)}

/* Makluman dan notifikasi */
[data-bs-theme=dark] .alert-success{color:#a5ecd0}
[data-bs-theme=dark] .alert-danger{color:#ffc2ca}
[data-bs-theme=dark] .alert-info{color:#c0dbfb}
[data-bs-theme=dark] :is(.alert-success,.alert-danger,.alert-info){-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px)}
[data-bs-theme=dark] .alert-light{border-color:rgba(150,180,230,.3)!important}
[data-bs-theme=dark] .notif-menu{background:#14213b;box-shadow:0 18px 44px rgba(0,0,0,.5)}
[data-bs-theme=dark] .notif-item:hover{background:var(--raise)}

/* Kertas kekal putih */
[data-bs-theme=dark] .letter-prev{--ink-3:#566079;background:#fff;color:#14171d}

/* Log masuk dan daftar */
[data-bs-theme=dark] .au-forms{background:rgba(11,20,38,.80)}
[data-bs-theme=dark] .au-bg{filter:brightness(.72)}

/* ===== Butang tukar mod ===== */
.theme-ico::before{content:"\f495"}
[data-bs-theme=dark] .theme-ico::before{content:"\f5a1"}
.theme-round{width:42px;height:42px;border-radius:50%;border:1px solid var(--line);background:var(--glass);color:var(--ink);display:grid;place-items:center;font-size:1.1rem;flex:none}
.theme-round:hover{background:var(--brand-100)}
/* Logo UiTM dalam kotak putih */
.brand-logo img,.au-brand>span img{height:34px;width:auto;display:block}
/* Sidebar: di kiri kotak carian */
.side-collapse{z-index:2} /* sebelum ini terlindung oleh pautan logo */
.side-tools{display:flex;gap:.5rem;margin-bottom:.4rem}
.side-tools .side-search{flex:1;min-width:0;margin:0}
.theme-side{width:39px;flex:none;border-radius:14px;border:1px solid rgba(255,255,255,.16);background:rgba(255,255,255,.1);color:#fff;display:grid;place-items:center;font-size:1rem;padding:0;transition:background .2s}
.theme-side:hover{background:rgba(255,255,255,.22)}
body.nav-collapsed .side-tools{flex-direction:column}
body.nav-collapsed .theme-side{width:100%;height:39px}
/* Log masuk: di kiri logo; semasa mendaftar panel borang berada di kiri, jadi butang ke penjuru */
.au .theme-round{position:absolute;top:2.5rem;left:3rem;z-index:5;transition:top .9s cubic-bezier(.76,0,.18,1),left .9s cubic-bezier(.76,0,.18,1)}
.au .au-brand{margin-left:56px;transition:margin .9s cubic-bezier(.76,0,.18,1)}
.au.is-register .theme-round{top:1rem;left:1rem}
.au.is-register .au-brand{margin-left:0}
@media (min-width:992px) and (max-width:1279.98px){.au .au-register{padding-top:4.2rem}}
@media (max-width:991.98px){.au .theme-round,.au.is-register .theme-round{top:1.1rem;left:var(--pad)}.au .au-brand,.au.is-register .au-brand{margin-left:54px}}
.theme-side:focus-visible,.theme-round:focus-visible{outline:3px solid var(--brand-500);outline-offset:2px}
</style>
