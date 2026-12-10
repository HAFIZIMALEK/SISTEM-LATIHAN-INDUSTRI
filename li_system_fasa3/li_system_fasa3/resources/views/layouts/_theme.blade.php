{{-- Tema UI Sistem LI: token reka bentuk + override Bootstrap 5 --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{
    --brand-50:#f5f0fa; --brand-100:#ebe0f5; --brand-200:#d5bdea; --brand-500:#7a3fa8; --brand-600:#652d90; --brand-700:#4b1d6b; --brand-900:#2a0f3d;
    --ink:#1b1730; --ink-2:#4a4660; --ink-3:#8a869c;
    --bg:#f6f5fb; --surface:#fff; --line:#e8e5f0;
    --ok:#12805c; --ok-bg:#e3f6ee; --warn:#a15c07; --warn-bg:#fdf0d8; --bad:#b42336; --bad-bg:#fde7ea; --info:#1d5fa8; --info-bg:#e3effb; --mute:#5b5870; --mute-bg:#eceaf3;
    --radius:14px; --shadow:0 1px 2px rgba(27,23,48,.05),0 4px 16px rgba(27,23,48,.05);
    --sidebar-w:260px;
    --bs-primary:#652d90; --bs-primary-rgb:101,45,144; --bs-link-color:#652d90; --bs-link-hover-color:#4b1d6b;
    --bs-body-font-family:'Inter',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif; --bs-body-color:var(--ink); --bs-border-color:var(--line);
}
html{scroll-behavior:smooth}
body{background:var(--bg);font-size:.925rem;color:var(--ink);-webkit-font-smoothing:antialiased}
h1,h2,h3,h4,h5,h6{color:var(--ink);letter-spacing:-.01em}
h4{font-size:1.4rem;font-weight:700}
h5{font-size:1.1rem;font-weight:650}
a{text-decoration:none}
.text-muted{color:var(--ink-3)!important}

/* ===== Shell ===== */
.app-shell{display:flex;min-height:100vh}
.sidebar{position:fixed;inset:0 auto 0 0;width:var(--sidebar-w);background:linear-gradient(180deg,var(--brand-700),var(--brand-900));color:#e9def4;display:flex;flex-direction:column;padding:1.25rem 1rem;z-index:1040;transition:transform .25s ease}
.brand{display:flex;align-items:center;gap:.7rem;padding:.25rem .5rem 1.25rem;color:#fff;font-weight:700;font-size:1.1rem}
.brand-logo{width:38px;height:38px;border-radius:11px;background:rgba(255,255,255,.14);display:grid;place-items:center;font-size:1.15rem}
.brand small{display:block;font-weight:400;font-size:.7rem;color:#c9b3de;letter-spacing:.02em}
.nav-label{font-size:.68rem;text-transform:uppercase;letter-spacing:.1em;color:#b49ccc;padding:.9rem .75rem .4rem}
.side-link{display:flex;align-items:center;gap:.75rem;padding:.65rem .85rem;border-radius:10px;color:#dccdeb;font-weight:500;margin-bottom:2px;transition:.15s}
.side-link i{font-size:1.1rem;opacity:.9}
.side-link:hover{background:rgba(255,255,255,.08);color:#fff}
.side-link.active{background:#fff;color:var(--brand-700);box-shadow:0 4px 14px rgba(0,0,0,.18)}
.side-user{margin-top:auto;background:rgba(255,255,255,.08);border-radius:12px;padding:.8rem;display:flex;align-items:center;gap:.7rem}
.avatar{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#c79cf0,#8d4fc2);display:grid;place-items:center;font-weight:700;color:#fff;flex:none}
.side-user .nm{font-weight:600;color:#fff;font-size:.85rem;line-height:1.2;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.side-user .rl{font-size:.72rem;color:#c9b3de}
.side-user>div:nth-child(2){min-width:0;flex:1}
.logout-btn{background:none;border:0;color:#dccdeb;font-size:1.15rem;padding:.25rem .4rem;border-radius:8px}
.logout-btn:hover{background:rgba(255,255,255,.12);color:#fff}
.content-area{margin-left:var(--sidebar-w);flex:1;min-width:0;display:flex;flex-direction:column}
.topbar{display:none;align-items:center;gap:.75rem;padding:.75rem 1rem;background:var(--surface);border-bottom:1px solid var(--line);position:sticky;top:0;z-index:1030}
.topbar .burger{border:0;background:var(--brand-50);color:var(--brand-700);width:40px;height:40px;border-radius:10px;font-size:1.3rem}
.page{padding:2rem 2.25rem;max-width:1280px;width:100%}
.scrim{display:none}
@media (max-width:991.98px){
    .sidebar{transform:translateX(-100%)}
    body.nav-open .sidebar{transform:none;box-shadow:0 0 40px rgba(0,0,0,.35)}
    body.nav-open .scrim{display:block;position:fixed;inset:0;background:rgba(20,10,30,.45);z-index:1035}
    .content-area{margin-left:0}
    .topbar{display:flex}
    .page{padding:1.25rem 1rem}
}

/* ===== Cards ===== */
.card{border:1px solid var(--line);border-radius:var(--radius);box-shadow:var(--shadow);background:var(--surface)}
.card-header{background:transparent!important;border-bottom:1px solid var(--line);padding:1rem 1.25rem;font-size:.95rem}
.card-body{padding:1.25rem}
.card.border-primary{border-color:var(--brand-200)!important;box-shadow:0 0 0 3px var(--brand-50),var(--shadow)}
.card>.table-responsive{border-radius:var(--radius);overflow:hidden}
form.card.card-body{padding:1rem 1.25rem}

/* ===== Buttons ===== */
.btn{border-radius:10px;font-weight:550;padding:.5rem 1rem;transition:.15s;border-width:1px}
.btn-sm{padding:.32rem .65rem;border-radius:8px;font-size:.82rem}
.btn-primary{--bs-btn-bg:var(--brand-600);--bs-btn-border-color:var(--brand-600);--bs-btn-hover-bg:var(--brand-700);--bs-btn-hover-border-color:var(--brand-700);--bs-btn-active-bg:var(--brand-900);--bs-btn-active-border-color:var(--brand-900);box-shadow:0 2px 8px rgba(101,45,144,.28)}
.btn-success{--bs-btn-bg:var(--ok);--bs-btn-border-color:var(--ok);--bs-btn-hover-bg:#0e6a4c;--bs-btn-hover-border-color:#0e6a4c}
.btn-secondary{--bs-btn-bg:#3b3752;--bs-btn-border-color:#3b3752;--bs-btn-hover-bg:#2c2940;--bs-btn-hover-border-color:#2c2940}
.btn-outline-primary{--bs-btn-color:var(--brand-600);--bs-btn-border-color:var(--brand-200);--bs-btn-hover-bg:var(--brand-600);--bs-btn-hover-border-color:var(--brand-600);--bs-btn-active-bg:var(--brand-700)}
.btn-outline-secondary{--bs-btn-color:var(--ink-2);--bs-btn-border-color:var(--line);--bs-btn-hover-bg:var(--bg);--bs-btn-hover-color:var(--ink);--bs-btn-hover-border-color:#d4d0e2;background:#fff}
.btn-outline-danger{--bs-btn-color:var(--bad);--bs-btn-border-color:#f3c4cb;--bs-btn-hover-bg:var(--bad);--bs-btn-hover-border-color:var(--bad);background:#fff}
.btn:focus-visible{box-shadow:0 0 0 .25rem rgba(101,45,144,.25)}

/* ===== Forms ===== */
.form-label{font-weight:600;font-size:.82rem;color:var(--ink-2);margin-bottom:.35rem}
.form-control,.form-select{border-radius:10px;border:1px solid #d9d5e6;padding:.6rem .85rem;background-color:#fff;color:var(--ink)}
.form-control::placeholder{color:#a9a5ba}
.form-control:focus,.form-select:focus{border-color:var(--brand-500);box-shadow:0 0 0 .22rem rgba(101,45,144,.15)}
.form-control-sm{padding:.4rem .7rem;border-radius:8px}
.form-text{color:var(--ink-3)}
.form-check-input:checked{background-color:var(--brand-600);border-color:var(--brand-600)}
.invalid-feedback{font-size:.78rem}

/* ===== Tables ===== */
.table{--bs-table-bg:transparent;margin-bottom:0}
.table thead th,.table-light{--bs-table-bg:#faf9fd;background:#faf9fd!important;color:var(--ink-3);font-size:.72rem;font-weight:650;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid var(--line);padding:.85rem 1.1rem;white-space:nowrap}
.table td{padding:.9rem 1.1rem;border-color:var(--line);color:var(--ink)}
.table-hover>tbody>tr:hover>*{--bs-table-hover-bg:#faf7fe}
.table tbody tr:last-child td{border-bottom:0}
.table .btn-sm{padding:.3rem .55rem}

/* ===== Badges (status) ===== */
.badge{border-radius:999px;font-weight:600;font-size:.74rem;padding:.38em .8em;letter-spacing:.01em}
.badge::before{content:'';display:inline-block;width:6px;height:6px;border-radius:50%;background:currentColor;margin-right:.4em;vertical-align:.08em}
.badge.bg-success{background:var(--ok-bg)!important;color:var(--ok)!important}
.badge.bg-warning{background:var(--warn-bg)!important;color:var(--warn)!important}
.badge.bg-danger{background:var(--bad-bg)!important;color:var(--bad)!important}
.badge.bg-info{background:var(--info-bg)!important;color:var(--info)!important}
.badge.bg-secondary{background:var(--mute-bg)!important;color:var(--mute)!important}
.badge.bg-primary{background:var(--brand-100)!important;color:var(--brand-700)!important}
.badge.bg-light{background:rgba(255,255,255,.16)!important;color:#fff!important}
.badge.bg-light::before{display:none}
.badge.fs-6{font-size:.8rem!important;vertical-align:middle;margin-left:.5rem}

/* ===== Alerts / lists / pagination ===== */
.alert{border:0;border-radius:12px;border-left:4px solid;padding:.85rem 1.1rem;box-shadow:var(--shadow)}
.alert-success{background:var(--ok-bg);color:#0b5a40;border-color:var(--ok)}
.alert-danger{background:var(--bad-bg);color:#8d1a2a;border-color:var(--bad)}
.alert-info{background:var(--info-bg);color:#154a82;border-color:var(--info)}
.alert-light{background:#fff;color:var(--ink-2);border:1px dashed #d4d0e2!important;border-left:1px dashed #d4d0e2!important;box-shadow:none;text-align:center;padding:2rem}
dl.row dt{color:var(--ink-3);font-weight:500;font-size:.82rem;padding-top:.55rem;padding-bottom:.55rem}
dl.row dd{font-weight:500;padding-top:.55rem;padding-bottom:.55rem;margin-bottom:0;border-bottom:1px solid #f1eff7}
dl.row dd:last-child{border-bottom:0}
.pagination{--bs-pagination-color:var(--brand-600);--bs-pagination-active-bg:var(--brand-600);--bs-pagination-active-border-color:var(--brand-600);--bs-pagination-border-radius:8px;gap:4px}
.pagination .page-link{border-radius:8px!important;border:1px solid var(--line)}
nav svg{width:1rem;height:1rem}
hr{border-color:var(--line);opacity:1}
.app-footer{padding:1rem 2.25rem 1.5rem;color:var(--ink-3);font-size:.78rem;margin-top:auto}

/* ===== Dashboard ===== */
.hero{background:linear-gradient(120deg,var(--brand-700),var(--brand-500));color:#fff;border-radius:var(--radius);padding:1.6rem 1.8rem;display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;box-shadow:0 10px 30px rgba(101,45,144,.28);position:relative;overflow:hidden}
.hero::after{content:'';position:absolute;right:-60px;top:-60px;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,.08)}
.hero h4,.hero h5{color:#fff;margin:0}
.hero p{margin:.25rem 0 0;color:#e6d6f3}
.hero .btn{position:relative;z-index:1}
.btn-light-on-brand{background:#fff;color:var(--brand-700);border:0}
.btn-light-on-brand:hover{background:var(--brand-50);color:var(--brand-900)}
.stat-card{transition:.2s}
.stat-card:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(27,23,48,.1)}
.stat-icon{width:46px;height:46px;border-radius:12px;display:grid;place-items:center;font-size:1.3rem}
.stat-icon.primary{background:var(--brand-100);color:var(--brand-600)}
.stat-icon.info{background:var(--info-bg);color:var(--info)}
.stat-icon.warning{background:var(--warn-bg);color:var(--warn)}
.stat-icon.success{background:var(--ok-bg);color:var(--ok)}
.stat-icon.danger{background:var(--bad-bg);color:var(--bad)}
.stat-icon.secondary{background:var(--mute-bg);color:var(--mute)}
.stat-value{font-size:2rem;font-weight:700;line-height:1;letter-spacing:-.02em}
.stat-label{color:var(--ink-3);font-size:.8rem;font-weight:500;margin-bottom:.35rem}
.app-card{display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap}
.co-ico{width:44px;height:44px;border-radius:12px;background:var(--brand-50);color:var(--brand-600);display:grid;place-items:center;font-size:1.2rem;flex:none}

/* ===== Auth ===== */
.auth-wrap{min-height:100vh;display:grid;grid-template-columns:1.05fr 1fr}
.auth-side{background:linear-gradient(150deg,var(--brand-900),var(--brand-600));color:#fff;padding:3rem;display:flex;flex-direction:column;justify-content:space-between;position:relative;overflow:hidden}
.auth-side::before,.auth-side::after{content:'';position:absolute;border-radius:50%;background:rgba(255,255,255,.06)}
.auth-side::before{width:420px;height:420px;right:-140px;bottom:-120px}
.auth-side::after{width:240px;height:240px;left:-80px;top:38%}
.auth-side h1{color:#fff;font-size:2.2rem;font-weight:700;line-height:1.2;max-width:460px}
.auth-side p{color:#dcc9ee;max-width:420px}
.auth-feats{list-style:none;padding:0;margin:1.5rem 0 0;position:relative;z-index:1}
.auth-feats li{display:flex;gap:.7rem;align-items:center;margin-bottom:.8rem;color:#efe5f8}
.auth-feats i{width:32px;height:32px;border-radius:9px;background:rgba(255,255,255,.14);display:grid;place-items:center}
.auth-main{display:flex;align-items:center;justify-content:center;padding:2rem 1.25rem;background:var(--surface)}
.auth-box{width:100%;max-width:440px}
.auth-box.wide{max-width:680px}
.auth-box h2{font-size:1.65rem;font-weight:700;margin-bottom:.25rem}
.auth-mobile-brand{display:none}
.input-icon{position:relative}
.input-icon>i{position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:var(--ink-3)}
.input-icon .form-control{padding-left:2.5rem}
@media (max-width:991.98px){
    .auth-wrap{grid-template-columns:1fr}
    .auth-side{display:none}
    .auth-mobile-brand{display:flex;margin-bottom:1.5rem}
    .auth-mobile-brand .brand{color:var(--brand-700);padding:0}
    .auth-mobile-brand .brand-logo{background:var(--brand-50)}
}
@media print{.sidebar,.topbar,.app-footer{display:none!important}.content-area{margin:0}}
</style>
