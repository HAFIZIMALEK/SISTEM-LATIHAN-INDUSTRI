{{-- Tema UI Sistem LI: token reka bentuk + override Bootstrap 5 --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{
    --brand-50:#fbf1f3; --brand-100:#f5dde2; --brand-200:#e8b9c3; --brand-500:#a02847; --brand-600:#861f3a; --brand-700:#6a1730; --brand-900:#3a0b19;
    --ink:#1d1418; --ink-2:#51444a; --ink-3:#8f8187;
    --bg:#f9f1f2; --surface:#fff; --line:#eddfe2;
    --ok:#12805c; --ok-bg:#e3f6ee; --warn:#a15c07; --warn-bg:#fdf0d8; --bad:#b42336; --bad-bg:#fde7ea; --info:#1d5fa8; --info-bg:#e3effb; --mute:#5f5559; --mute-bg:#f0eaec;
    --radius:20px; --shadow:0 1px 2px rgba(106,23,48,.05),0 4px 16px rgba(106,23,48,.05);
    --sidebar-w:250px;
    --bs-primary:#861f3a; --bs-primary-rgb:134,31,58; --bs-link-color:#861f3a; --bs-link-hover-color:#6a1730;
    --bs-body-font-family:'Inter',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif; --bs-body-color:var(--ink); --bs-border-color:var(--line);
}
html{scroll-behavior:smooth}
body{background:var(--bg);font-size:.925rem;color:var(--ink);-webkit-font-smoothing:antialiased}
h1,h2,h3,h4,h5,h6{color:var(--ink);letter-spacing:-.01em}
h4{font-size:1.4rem;font-weight:700}
h5{font-size:1.1rem;font-weight:650}
a{text-decoration:none}
.text-muted{color:var(--ink-3)!important}

/* ===== Shell (glass sidebar, burgundy) ===== */
body{background:
    radial-gradient(900px 520px at 85% -10%,#f1d3da 0%,transparent 60%),
    radial-gradient(700px 500px at -5% 105%,#efd9dd 0%,transparent 60%),
    var(--bg);background-attachment:fixed}
.app-shell{display:flex;min-height:100vh}
.sidebar{position:fixed;top:.9rem;bottom:.9rem;left:.9rem;width:var(--sidebar-w);border-radius:28px;color:#f6e3e7;display:flex;flex-direction:column;padding:1.1rem .85rem;z-index:1040;transition:transform .3s ease,width .3s ease;overflow:hidden;
    background:linear-gradient(165deg,rgba(150,48,74,.96),rgba(92,20,42,.97) 60%,rgba(66,12,30,.98));box-shadow:0 18px 50px rgba(92,20,42,.35),inset 0 1px 0 rgba(255,255,255,.18)}
.sidebar::before{content:'';position:absolute;inset:0;pointer-events:none;background:radial-gradient(300px 200px at 20% 0%,rgba(255,255,255,.16),transparent 70%)}
.sidebar>*{position:relative}
.brand{display:flex;align-items:center;gap:.7rem;padding:.2rem .45rem .9rem;color:#fff;font-weight:700;font-size:1.05rem;white-space:nowrap}
.brand-logo{width:40px;height:40px;border-radius:12px;background:#fff;color:var(--brand-600);display:grid;place-items:center;font-size:1.2rem;flex:none;box-shadow:0 4px 14px rgba(0,0,0,.2)}
.brand small{display:block;font-weight:400;font-size:.68rem;color:#e7bcc6;letter-spacing:.02em}
.side-collapse{position:absolute!important;top:1.3rem;right:.7rem;width:26px;height:26px;border-radius:50%;border:0;background:#fff;color:var(--brand-600);display:grid;place-items:center;font-size:.8rem;box-shadow:0 2px 8px rgba(0,0,0,.25);transition:transform .3s}
.side-search{display:flex;align-items:center;gap:.5rem;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.16);border-radius:14px;padding:.45rem .7rem;margin-bottom:.4rem;color:#f1d3da}
.side-search input{background:none;border:0;outline:0;color:#fff;width:100%;font-size:.82rem;min-width:0}
.side-search input::placeholder{color:#dba9b5}
.side-search kbd{background:rgba(255,255,255,.14);color:#f6e3e7;border-radius:6px;font-size:.66rem;padding:.1rem .38rem;box-shadow:none}
.nav-scroll{flex:1;overflow-y:auto;margin:0 -.25rem;padding:0 .25rem;scrollbar-width:none}
.nav-scroll::-webkit-scrollbar{display:none}
.nav-label{font-size:.64rem;text-transform:uppercase;letter-spacing:.14em;color:#d79aa9;padding:.85rem .7rem .35rem;white-space:nowrap}
.side-link{position:relative;display:flex;align-items:center;gap:.75rem;padding:.6rem .8rem;border-radius:14px;color:#f0d3da;font-weight:500;margin-bottom:2px;transition:background .2s,color .2s,transform .2s;white-space:nowrap}
.side-link i{font-size:1.05rem;opacity:.9;flex:none}
.side-link:hover{background:rgba(255,255,255,.12);color:#fff;transform:translateX(2px)}
.side-link.active{background:#fff;color:var(--brand-700);font-weight:650;box-shadow:0 6px 18px rgba(0,0,0,.2)}
.side-link .pill{margin-left:auto;background:#e0475f;color:#fff;border-radius:999px;font-size:.66rem;font-weight:700;min-width:20px;height:20px;padding:0 .35rem;display:grid;place-items:center}
.side-link.hide{display:none}
.side-user{margin-top:.6rem;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.12);border-radius:18px;padding:.65rem;display:flex;align-items:center;gap:.65rem}
.avatar{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#f4b6c3,#c24362);display:grid;place-items:center;font-weight:700;color:#fff;flex:none}
.side-user .nm{font-weight:600;color:#fff;font-size:.83rem;line-height:1.2;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.side-user .rl{font-size:.7rem;color:#e7bcc6}
.side-user>.who{min-width:0;flex:1;display:block;color:inherit}
.avatar{overflow:hidden;color:#fff}
.avatar.has-img{background:#fff}
.avatar img{width:100%;height:100%;object-fit:cover}
.side-user .avatar:hover{box-shadow:0 0 0 3px rgba(255,255,255,.35)}
button.side-link{background:none;border:0;width:100%;text-align:left}
.logout-btn{background:none;border:0;color:#f0d3da;font-size:1.1rem;padding:.25rem .4rem;border-radius:8px}
.logout-btn:hover{background:rgba(255,255,255,.14);color:#fff}
.content-area{margin-left:calc(var(--sidebar-w) + 1.8rem);flex:1;min-width:0;display:flex;flex-direction:column;transition:margin .3s ease}
.topbar{display:none;align-items:center;gap:.75rem;padding:.75rem 1rem;background:rgba(255,255,255,.8);backdrop-filter:blur(12px);border-bottom:1px solid var(--line);position:sticky;top:0;z-index:1030}
.topbar .burger{border:0;background:var(--brand-50);color:var(--brand-700);width:40px;height:40px;border-radius:12px;font-size:1.3rem}
.page{padding:1.6rem 1.8rem 1.6rem .4rem;max-width:1320px;width:100%;animation:pageIn .55s cubic-bezier(.2,.7,.2,1) both}
.scrim{display:none}
@keyframes pageIn{from{opacity:0;filter:blur(14px);transform:translateY(10px) scale(.992)}to{opacity:1;filter:blur(0);transform:none}}
body.leaving .page{opacity:0;filter:blur(14px);transform:translateY(-6px) scale(.992);transition:.22s ease-in}
/* collapsed sidebar */
body.nav-collapsed{--sidebar-w:76px}
body.nav-collapsed .sidebar{padding-inline:.6rem}
body.nav-collapsed .brand>span:last-child,body.nav-collapsed .nav-label,body.nav-collapsed .side-link span.t,body.nav-collapsed .side-search input,body.nav-collapsed .side-search kbd,body.nav-collapsed .side-user>.who,body.nav-collapsed .side-link .pill{display:none}
body.nav-collapsed .side-link,body.nav-collapsed .side-search{justify-content:center;padding-inline:0}
body.nav-collapsed .side-user{justify-content:center;flex-wrap:wrap;padding:.5rem}
body.nav-collapsed .side-collapse{position:static!important;transform:rotate(180deg);margin:0 auto .6rem}
@media (max-width:991.98px){
    .sidebar{transform:translateX(-120%);--sidebar-w:270px}
    body.nav-open .sidebar{transform:none}
    body.nav-open .scrim{display:block;position:fixed;inset:0;background:rgba(40,8,18,.45);backdrop-filter:blur(3px);z-index:1035}
    .content-area{margin-left:0}
    .topbar{display:flex}
    .page{padding:1.25rem 1rem}
    .side-collapse{display:none}
}

/* ===== Cards ===== */
.card{border:1px solid var(--line);border-radius:20px;box-shadow:var(--shadow);background:var(--surface)}
.card-header{background:transparent!important;border-bottom:1px solid var(--line);padding:1rem 1.25rem;font-size:.95rem}
.card-body{padding:1.25rem}
.card.border-primary{border-color:var(--brand-200)!important;box-shadow:0 0 0 3px var(--brand-50),var(--shadow)}
.card>.table-responsive{border-radius:var(--radius);overflow:hidden}
form.card.card-body{padding:1rem 1.25rem}

/* ===== Buttons ===== */
.btn{border-radius:10px;font-weight:550;padding:.5rem 1rem;transition:.15s;border-width:1px}
.btn-sm{padding:.32rem .65rem;border-radius:8px;font-size:.82rem}
.btn-primary{--bs-btn-bg:var(--brand-600);--bs-btn-border-color:var(--brand-600);--bs-btn-hover-bg:var(--brand-700);--bs-btn-hover-border-color:var(--brand-700);--bs-btn-active-bg:var(--brand-900);--bs-btn-active-border-color:var(--brand-900);box-shadow:0 2px 8px rgba(134,31,58,.28)}
.btn-success{--bs-btn-bg:var(--ok);--bs-btn-border-color:var(--ok);--bs-btn-hover-bg:#0e6a4c;--bs-btn-hover-border-color:#0e6a4c}
.btn-secondary{--bs-btn-bg:#3f2c33;--bs-btn-border-color:#3f2c33;--bs-btn-hover-bg:#2a1d22;--bs-btn-hover-border-color:#2a1d22}
.btn-outline-primary{--bs-btn-color:var(--brand-600);--bs-btn-border-color:var(--brand-200);--bs-btn-hover-bg:var(--brand-600);--bs-btn-hover-border-color:var(--brand-600);--bs-btn-active-bg:var(--brand-700)}
.btn-outline-secondary{--bs-btn-color:var(--ink-2);--bs-btn-border-color:var(--line);--bs-btn-hover-bg:var(--bg);--bs-btn-hover-color:var(--ink);--bs-btn-hover-border-color:#e0cfd4;background:#fff}
.btn-outline-danger{--bs-btn-color:var(--bad);--bs-btn-border-color:#f3c4cb;--bs-btn-hover-bg:var(--bad);--bs-btn-hover-border-color:var(--bad);background:#fff}
.btn:focus-visible{box-shadow:0 0 0 .25rem rgba(134,31,58,.25)}

/* ===== Forms ===== */
.form-label{font-weight:600;font-size:.82rem;color:var(--ink-2);margin-bottom:.35rem}
.form-control,.form-select{border-radius:10px;border:1px solid #e3d4d8;padding:.6rem .85rem;background-color:#fff;color:var(--ink)}
.form-control::placeholder{color:#b4a5ab}
.form-control:focus,.form-select:focus{border-color:var(--brand-500);box-shadow:0 0 0 .22rem rgba(134,31,58,.15)}
.form-control-sm{padding:.4rem .7rem;border-radius:8px}
.form-text{color:var(--ink-3)}
.form-check-input:checked{background-color:var(--brand-600);border-color:var(--brand-600)}
.invalid-feedback{font-size:.78rem}

/* ===== Tables ===== */
.table{--bs-table-bg:transparent;margin-bottom:0}
.table thead th,.table-light{--bs-table-bg:#fcf6f7;background:#fcf6f7!important;color:var(--ink-3);font-size:.72rem;font-weight:650;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid var(--line);padding:.85rem 1.1rem;white-space:nowrap}
.table td{padding:.9rem 1.1rem;border-color:var(--line);color:var(--ink)}
.table-hover>tbody>tr:hover>*{--bs-table-hover-bg:#fdf5f6}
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
.alert-light{background:#fff;color:var(--ink-2);border:1px dashed #e0cfd4!important;border-left:1px dashed #e0cfd4!important;box-shadow:none;text-align:center;padding:2rem}
dl.row dt{color:var(--ink-3);font-weight:500;font-size:.82rem;padding-top:.55rem;padding-bottom:.55rem}
dl.row dd{font-weight:500;padding-top:.55rem;padding-bottom:.55rem;margin-bottom:0;border-bottom:1px solid #f4eaec}
dl.row dd:last-child{border-bottom:0}
.pagination{--bs-pagination-color:var(--brand-600);--bs-pagination-active-bg:var(--brand-600);--bs-pagination-active-border-color:var(--brand-600);--bs-pagination-border-radius:8px;gap:4px}
.pagination .page-link{border-radius:8px!important;border:1px solid var(--line)}
nav svg{width:1rem;height:1rem}
hr{border-color:var(--line);opacity:1}
.app-footer{padding:1rem 2.25rem 1.5rem;color:var(--ink-3);font-size:.78rem;margin-top:auto}

/* ===== Dashboard (glass cards) ===== */
.dash-head{display:flex;justify-content:space-between;align-items:flex-start;gap:1rem;flex-wrap:wrap;margin-bottom:1.25rem}
.dash-head h1{font-size:2rem;font-weight:700;letter-spacing:-.03em;margin:0}
.dash-head p{margin:.2rem 0 0;color:var(--ink-3);font-size:.85rem}
.dash-actions{display:flex;gap:.55rem;flex-wrap:wrap}
.btn-pill{border-radius:999px;padding:.55rem 1.1rem;font-weight:600;font-size:.84rem;display:inline-flex;align-items:center;gap:.4rem;transition:.2s;border:1px solid transparent}
.btn-pill.ghost{background:rgba(255,255,255,.7);border-color:var(--line);color:var(--ink-2);backdrop-filter:blur(8px)}
.btn-pill.ghost:hover{background:#fff;color:var(--ink);transform:translateY(-1px)}
.btn-pill.dark{background:#1d1418;color:#fff}
.btn-pill.dark:hover{background:var(--brand-700);color:#fff;transform:translateY(-1px)}
.glass{background:rgba(255,255,255,.72);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.9);border-radius:26px;box-shadow:0 10px 30px rgba(106,23,48,.08),0 1px 0 rgba(255,255,255,.8) inset;padding:1.3rem 1.4rem}
.dash-grid{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:1.1rem;margin-bottom:1.1rem}
.hero{position:relative;overflow:hidden;color:#fff;border-radius:26px;padding:1.6rem 1.8rem;display:grid;grid-template-columns:minmax(0,1fr) 230px;gap:1rem;align-items:center;
    background:radial-gradient(500px 260px at 0% 0%,rgba(255,255,255,.18),transparent 60%),linear-gradient(125deg,#a02847,#7a1a37 55%,#5c1230);box-shadow:0 18px 40px rgba(106,23,48,.32),inset 0 1px 0 rgba(255,255,255,.25)}
.hero h4,.hero h2{color:#fff;margin:0}
.hero .chip{display:inline-flex;align-items:center;gap:.4rem;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.22);border-radius:999px;padding:.25rem .75rem;font-size:.72rem;font-weight:600;margin-bottom:.9rem}
.hero .chip i{width:7px;height:7px;border-radius:50%;background:#7dffb0;box-shadow:0 0 0 3px rgba(125,255,176,.25);animation:pulse 2s infinite}
@keyframes pulse{50%{box-shadow:0 0 0 6px rgba(125,255,176,0)}}
.hero h2{font-size:2.05rem;font-weight:700;line-height:1.12;letter-spacing:-.03em}
.hero h2 em{font-family:Georgia,'Times New Roman',serif;font-weight:400;font-style:italic}
.hero p{margin:.7rem 0 1rem;color:#f2cfd8;font-size:.85rem;max-width:440px}
.hero-stats{display:flex;gap:1.4rem;margin-bottom:1.2rem;flex-wrap:wrap}
.hero-stats div{border-left:1px solid rgba(255,255,255,.22);padding-left:.8rem}
.hero-stats b{display:block;font-size:1.25rem;font-weight:700;line-height:1.1}
.hero-stats span{font-size:.68rem;color:#e7bcc6}
.hero .btn-pill.light{background:#fff;color:var(--brand-700)}
.hero .btn-pill.light:hover{background:var(--brand-50);transform:translateY(-1px)}
.hero .btn-pill.outline{border-color:rgba(255,255,255,.5);color:#fff}
.hero .btn-pill.outline:hover{background:rgba(255,255,255,.14);color:#fff}
.ring-wrap{position:relative;width:210px;height:210px;margin-inline:auto}
.ring-wrap svg{width:100%;height:100%;transform:rotate(-90deg)}
.ring-wrap .track{stroke:rgba(255,255,255,.18)}
.ring-wrap .bar{stroke:#fff;stroke-linecap:round;transition:stroke-dashoffset 1.6s cubic-bezier(.2,.7,.2,1)}
.ring-center{position:absolute;inset:0;display:grid;place-content:center;text-align:center}
.ring-center b{font-size:2rem;font-weight:700;letter-spacing:-.03em;line-height:1}
.ring-center span{font-size:.68rem;color:#f2cfd8}
.orbit{position:absolute;inset:0;animation:spin 40s linear infinite}
.orbit .av{position:absolute;width:38px;height:38px;border-radius:50%;border:2px solid #fff;display:grid;place-items:center;font-size:.8rem;font-weight:700;color:#fff;margin:-19px;animation:spin 40s linear infinite reverse;box-shadow:0 4px 12px rgba(0,0,0,.25)}
@keyframes spin{to{transform:rotate(360deg)}}
.cal-top{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.9rem}
.cal-top .d{font-size:2.6rem;font-weight:700;color:var(--brand-600);line-height:1;letter-spacing:-.04em}
.cal-top .dn{font-weight:650;font-size:1.05rem;margin-left:.45rem}
.cal-top small{display:block;color:var(--ink-3);font-size:.72rem;margin-left:.45rem}
.cal-ico{width:34px;height:34px;border-radius:50%;background:#fff;border:1px solid var(--line);display:grid;place-items:center;color:var(--ink-2)}
.week{display:grid;grid-template-columns:repeat(7,1fr);gap:.25rem;background:rgba(255,255,255,.6);border-radius:18px;padding:.5rem;margin-bottom:.8rem}
.week div{text-align:center;font-size:.8rem;font-weight:600;padding:.3rem 0;border-radius:12px}
.week div small{display:block;font-size:.6rem;color:var(--ink-3);font-weight:500;text-transform:uppercase}
.week div.today{background:var(--brand-600);color:#fff;box-shadow:0 6px 14px rgba(134,31,58,.35)}
.week div.today small{color:#f2cfd8}
.events{list-style:none;margin:0;padding:0;display:grid;gap:.5rem}
.events li{display:flex;align-items:center;gap:.7rem;background:rgba(255,255,255,.7);border-radius:16px;padding:.6rem .8rem;transition:.2s}
.events li:hover{background:#fff;transform:translateX(3px)}
.events .tm{font-size:.7rem;color:var(--ink-3);min-width:44px;font-weight:600}
.events .bar{width:3px;align-self:stretch;border-radius:3px;background:var(--brand-500)}
.events .bar.ok{background:#17a673}.events .bar.warn{background:#e6a117}
.events b{font-size:.82rem;display:block;line-height:1.25}
.events small{color:var(--ink-3);font-size:.7rem}
.events .empty{justify-content:center;color:var(--ink-3);font-size:.8rem}
.kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:1.1rem;margin-bottom:1.1rem}
.kpi{position:relative;border-radius:24px;padding:1.1rem 1.2rem;background:rgba(255,255,255,.72);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.9);box-shadow:0 10px 30px rgba(106,23,48,.08);transition:transform .25s,box-shadow .25s;overflow:hidden}
.kpi:hover{transform:translateY(-4px);box-shadow:0 18px 38px rgba(106,23,48,.16)}
.kpi.accent{background:linear-gradient(135deg,#a02847,#6a1730);color:#fff;border-color:transparent}
.kpi .ic{width:36px;height:36px;border-radius:50%;background:#fff;color:var(--brand-600);display:grid;place-items:center;margin-bottom:.7rem;box-shadow:0 3px 10px rgba(0,0,0,.08)}
.kpi .delta{position:absolute;top:1.1rem;right:1.1rem;font-size:.68rem;font-weight:700;border-radius:999px;padding:.12rem .5rem;background:var(--ok-bg);color:var(--ok)}
.kpi .delta.warn{background:var(--warn-bg);color:var(--warn)}
.kpi.accent .delta{background:rgba(255,255,255,.9);color:var(--brand-700)}
.kpi .v{font-size:2rem;font-weight:700;letter-spacing:-.03em;line-height:1.1;font-variant-numeric:tabular-nums}
.kpi .l{font-size:.78rem;color:var(--ink-3);font-weight:500}
.kpi.accent .l{color:#f2cfd8}
.kpi svg.spark{position:absolute;right:.9rem;bottom:.9rem;width:96px;height:34px;overflow:visible}
.kpi svg.spark path{fill:none;stroke:var(--brand-500);stroke-width:2;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:var(--len);stroke-dashoffset:var(--len);animation:draw 1.6s .3s ease forwards}
.kpi.accent svg.spark path{stroke:#fff}
@keyframes draw{to{stroke-dashoffset:0}}
.panels{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);gap:1.1rem;margin-bottom:1.1rem}
.panel-title{font-weight:700;font-size:1rem;margin:0}
.panel-sub{color:var(--ink-3);font-size:.74rem;margin:.1rem 0 1rem}
.hbars{display:grid;gap:.75rem}
.hbar{display:grid;grid-template-columns:32px 130px minmax(0,1fr) 40px;align-items:center;gap:.7rem;font-size:.82rem}
.hbar .lg{width:30px;height:30px;border-radius:9px;display:grid;place-items:center;color:#fff;font-size:.68rem;font-weight:700}
.hbar .nm{font-weight:550;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.hbar .tr{height:9px;border-radius:99px;background:rgba(134,31,58,.08);overflow:hidden}
.hbar .fl{height:100%;width:0;border-radius:99px;transition:width 1.3s cubic-bezier(.2,.7,.2,1)}
.hbar .n{text-align:right;font-weight:700;font-variant-numeric:tabular-nums}
.donut-wrap{display:flex;align-items:center;gap:1.2rem;flex-wrap:wrap;justify-content:center}
.donut{position:relative;width:170px;height:170px;flex:none}
.donut svg{width:100%;height:100%;transform:rotate(-90deg)}
.donut circle{fill:none;stroke-width:15}
.donut .seg{transition:stroke-dasharray 1.4s cubic-bezier(.2,.7,.2,1)}
.donut .mid{position:absolute;inset:0;display:grid;place-content:center;text-align:center}
.donut .mid b{font-size:1.7rem;letter-spacing:-.03em;line-height:1}
.donut .mid span{font-size:.68rem;color:var(--ink-3)}
.legend{display:grid;gap:.5rem;font-size:.8rem;flex:1;min-width:130px}
.legend div{display:flex;align-items:center;gap:.5rem}
.legend i{width:9px;height:9px;border-radius:50%}
.legend b{margin-left:auto;font-variant-numeric:tabular-nums}
.glass .table thead th,.glass .table-light{background:transparent!important}
.rec{display:grid;gap:.5rem}
.rec-row{display:grid;grid-template-columns:auto minmax(0,1.2fr) minmax(0,1fr) auto auto;align-items:center;gap:.9rem;background:rgba(255,255,255,.7);border-radius:18px;padding:.65rem .9rem;transition:.2s}
.rec-row:hover{background:#fff;transform:translateX(3px);box-shadow:0 6px 18px rgba(106,23,48,.08)}
.rec-row .nm{font-weight:600;line-height:1.2}
.rec-row small{color:var(--ink-3)}
.ph-chip{border:1px solid var(--brand-200);background:var(--brand-50);color:var(--brand-700);border-radius:999px;padding:.2rem .65rem;font-size:.74rem;font-family:ui-monospace,Consolas,monospace;transition:.15s}
.ph-chip:hover{background:var(--brand-600);color:#fff;border-color:var(--brand-600)}
.letter-prev{background:#fff;border:1px solid var(--line);border-radius:14px;padding:1.1rem 1.2rem;font-size:.78rem;line-height:1.55;max-height:520px;overflow:auto;text-align:justify}
.letter-prev p{margin:0 0 .6rem}.letter-prev .sj{font-weight:700}.letter-prev .n{display:inline-block;width:1.6rem;color:var(--ink-3)}
textarea.lt{font-size:.9rem}
.letter-thumb{max-height:70px;max-width:100%;border:1px dashed var(--line);border-radius:10px;padding:4px;background:#fff}
.profile-pfp{width:92px;height:92px;border-radius:50%;overflow:hidden;background:linear-gradient(135deg,#f4b6c3,#c24362);display:grid;place-items:center;color:#fff;font-size:2.2rem;font-weight:700;box-shadow:0 8px 22px rgba(106,23,48,.22);border:3px solid #fff}
.profile-pfp img{width:100%;height:100%;object-fit:cover}
.ann{transition:.2s}.ann:hover{transform:translateY(-2px)}
.ann.pinned{border-color:var(--brand-200);box-shadow:0 0 0 3px var(--brand-50),0 10px 30px rgba(106,23,48,.1)}
.cols{display:grid;grid-template-columns:repeat(12,1fr);gap:.5rem;height:210px;align-items:end}
.col-bar{display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;gap:.3rem}
.col-bar .b{width:100%;max-width:34px;border-radius:10px 10px 4px 4px;background:linear-gradient(180deg,var(--brand-500),var(--brand-700));min-height:3px;transition:height 1.2s cubic-bezier(.2,.7,.2,1)}
.col-bar .n{font-size:.7rem;font-weight:700;color:var(--ink-2);min-height:1em}
.col-bar .m{font-size:.66rem;color:var(--ink-3);text-transform:uppercase}
.stack{display:flex;height:11px;border-radius:99px;background:rgba(134,31,58,.08);overflow:hidden}
.stack span{display:block;width:0;transition:width 1.3s cubic-bezier(.2,.7,.2,1)}
.app-card{display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap}
.co-ico{width:44px;height:44px;border-radius:14px;background:var(--brand-50);color:var(--brand-600);display:grid;place-items:center;font-size:1.2rem;flex:none}
.hero.solo{grid-template-columns:minmax(0,1fr) 210px;margin-bottom:1.1rem}
.btn-light-on-brand{background:#fff;color:var(--brand-700);border:0}
.btn-light-on-brand:hover{background:var(--brand-50);color:var(--brand-900)}
.stat-card{transition:.2s}
.stat-card:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(106,23,48,.1)}
.stat-icon{width:46px;height:46px;border-radius:12px;display:grid;place-items:center;font-size:1.3rem}
.stat-value{font-size:2rem;font-weight:700;line-height:1;letter-spacing:-.02em}
.stat-label{color:var(--ink-3);font-size:.8rem;font-weight:500;margin-bottom:.35rem}
@media (max-width:1199.98px){.dash-grid,.panels{grid-template-columns:1fr}.kpis{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media (max-width:767.98px){.hero,.hero.solo{grid-template-columns:1fr}.ring-wrap{width:170px;height:170px}.kpis{grid-template-columns:1fr 1fr}.hbar{grid-template-columns:30px minmax(0,1fr) 34px}.hbar .tr{grid-column:1/-1;order:5}.rec-row{grid-template-columns:auto 1fr auto}.rec-row>:nth-child(3){display:none}.dash-head h1{font-size:1.6rem}}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}.kpi svg.spark path{stroke-dashoffset:0}}

.stat-icon.primary{background:var(--brand-100);color:var(--brand-600)}
.stat-icon.info{background:var(--info-bg);color:var(--info)}
.stat-icon.warning{background:var(--warn-bg);color:var(--warn)}
.stat-icon.success{background:var(--ok-bg);color:var(--ok)}
.stat-icon.danger{background:var(--bad-bg);color:var(--bad)}
.stat-icon.secondary{background:var(--mute-bg);color:var(--mute)}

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
@media print{.sidebar,.topbar,.app-footer,.d-print-none{display:none!important}.content-area{margin:0}.page{animation:none;padding:0}.glass,.kpi{box-shadow:none!important;backdrop-filter:none;background:#fff!important;break-inside:avoid}body{background:#fff!important}}
</style>
