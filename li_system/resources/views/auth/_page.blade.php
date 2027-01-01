{{-- Log masuk & FAQ dalam satu halaman: panel kaca meleret antara kedua-duanya --}}
@php
    // Ralat hanya dipaparkan pada borang yang baru dihantar
    $err = fn (string $form, string $field) => $form === $mode ? $errors->first($field) : '';
@endphp
<div class="au {{ $mode === 'faq' ? 'is-faq' : '' }}" id="au">
    <div class="au-bg au-bg-login"></div>
    <div class="au-bg au-bg-faq"></div>
    <button type="button" class="theme-round" role="switch" aria-checked="false" aria-label="Mod gelap" title="Mod gelap" data-theme-toggle><i class="bi theme-ico"></i></button>

    {{-- ===== PANEL GAMBAR ===== --}}
    <aside class="au-art">
        <div class="au-brand"><span><img src="/images/logo-uitm.png" alt="Logo UiTM"></span><div>Sistem LI<small>Latihan Industri &middot; IMS566</small></div></div>
        <div class="au-hero au-hero-login">
            <h1>Urus latihan industri anda dengan lebih mudah.</h1>
            <p>Permohonan penempatan, kelulusan koordinator dan logbook mingguan dalam satu sistem.</p>
            <ul>
                <li><i class="bi bi-file-earmark-text"></i> Borang permohonan digital</li>
                <li><i class="bi bi-patch-check"></i> Kelulusan &amp; pengesahan pantas</li>
                <li><i class="bi bi-journal-text"></i> Logbook mingguan dalam talian</li>
            </ul>
        </div>
        <div class="au-hero au-hero-faq">
            <h1>Ada soalan? Jawapannya di sini.</h1>
            <p>Panduan ringkas tentang permohonan penempatan, logbook, portal SV syarikat dan keselamatan data dalam Sistem LI.</p>
            <ul>
                <li><i class="bi bi-person-badge"></i> Pelajar, koordinator &amp; admin</li>
                <li><i class="bi bi-building"></i> Penyelia (SV) syarikat</li>
                <li><i class="bi bi-shield-lock"></i> Keselamatan &amp; data peribadi</li>
            </ul>
        </div>
        <div class="au-copy">&copy; IMS566 Group Project</div>
    </aside>

    {{-- ===== PANEL BORANG ===== --}}
    <main class="au-forms">
        <section class="au-pane au-login" aria-label="Log masuk">
            <div class="au-box">
                <h2>Selamat kembali</h2>
                <p class="au-sub">Log masuk ke akaun Sistem Pengurusan Latihan Industri anda.</p>

                @if(session('success'))
                    <div class="alert alert-success py-2">{{ session('success') }}</div>
                @endif
                @if($mode === 'login' && $errors->has('google'))
                    <div class="alert alert-danger py-2 d-flex gap-2 align-items-start"><i class="bi bi-exclamation-circle mt-1"></i><span>{{ $errors->first('google') }}</span></div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <label class="form-label" for="l_email">Emel</label>
                    <div class="au-field">
                        <i class="bi bi-envelope"></i>
                        <input type="email" id="l_email" name="email" value="{{ $mode === 'login' ? old('email') : '' }}" placeholder="nama@contoh.com" autocomplete="username"
                               class="form-control {{ $err('login', 'email') ? 'is-invalid' : '' }}" required>
                    </div>
                    @if($err('login', 'email'))<div class="au-err">{{ $err('login', 'email') }}</div>@endif

                    <label class="form-label mt-3" for="l_password">Kata laluan</label>
                    <div class="au-field">
                        <i class="bi bi-lock"></i>
                        <input type="password" id="l_password" name="password" placeholder="Masukkan kata laluan" autocomplete="current-password" class="form-control" required>
                        <button type="button" class="au-eye" data-eye="l_password" aria-label="Tunjuk kata laluan"><i class="bi bi-eye"></i></button>
                    </div>
                    @if($err('login', 'password'))<div class="au-err">{{ $err('login', 'password') }}</div>@endif

                    <div class="form-check my-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button class="btn btn-primary w-100 py-2">Log Masuk <i class="bi bi-arrow-right ms-1"></i></button>
                </form>

                <div class="au-or"><span>atau</span></div>
                <a href="{{ route('google.redirect') }}" class="au-google" id="google_btn">
                    <svg viewBox="0 0 48 48" width="20" height="20" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/></svg>
                    Log masuk dengan Google
                </a>
                <p class="au-switch">Ada soalan tentang sistem? <a href="{{ route('faq') }}" data-mode="faq">Lihat FAQ <i class="bi bi-arrow-right"></i></a></p>
            </div>
        </section>

        <section class="au-pane au-faq" aria-label="Soalan lazim">
            @php
                $faqCats = \App\Support\Faq::CATEGORIES;
                $faqGroups = collect(\App\Support\Faq::ITEMS)->groupBy(0);
                $catIcons = ['umum' => 'info-circle', 'mohon' => 'send', 'logbook' => 'journal-text', 'sv' => 'building', 'selamat' => 'shield-lock'];
                $suggest = ['Bila saya boleh mohon LI?', 'SV perlu akaun ke?', 'Siapa sahkan logbook saya?', 'Macam mana hantar surat LI?'];
            @endphp
            <div class="au-box faq-box">
                <header class="faq-top">
                    <span class="faq-eyebrow"><i class="bi bi-life-preserver"></i> Pusat Bantuan</span>
                    <h2>Soalan Lazim</h2>
                    <p class="au-sub">Semua yang anda perlu tahu tentang Sistem Pengurusan Latihan Industri.</p>

                    <div class="faq-tabs" role="tablist" aria-label="Pilih paparan">
                        <button type="button" class="faq-tab active" role="tab" aria-selected="true" data-tab="list"><i class="bi bi-question-circle"></i> Soalan Lazim <span class="faq-count">{{ count(\App\Support\Faq::ITEMS) }}</span></button>
                        <button type="button" class="faq-tab" role="tab" aria-selected="false" data-tab="ai"><i class="bi bi-stars"></i> Tanya AI</button>
                        <span class="faq-tab-ind" aria-hidden="true"></span>
                    </div>
                </header>

                {{-- ===== Senarai soalan ===== --}}
                <div class="faq-view is-active" data-view="list" role="tabpanel">
                    <div class="faq-tools">
                        <div class="au-field">
                            <i class="bi bi-search"></i>
                            <input type="search" id="faq_q" class="form-control" placeholder="Cari soalan..." autocomplete="off" aria-label="Cari soalan">
                        </div>
                        <div class="faq-chips" aria-label="Kategori soalan">
                            <button type="button" class="faq-chip active" data-cat="all">Semua</button>
                            @foreach($faqCats as $key => $label)
                                <button type="button" class="faq-chip" data-cat="{{ $key }}"><i class="bi bi-{{ $catIcons[$key] }}"></i> {{ $label }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="faq-list" id="faq_list">
                        @foreach($faqCats as $key => $label)
                            <div class="faq-group" data-cat="{{ $key }}">
                                <h3><i class="bi bi-{{ $catIcons[$key] }}"></i> {{ $label }}</h3>
                                @foreach($faqGroups[$key] ?? [] as [, $q, $ans])
                                    <details class="faq-item" data-cat="{{ $key }}" @if($loop->parent->first && $loop->first) open @endif>
                                        <summary>{{ $q }}<i class="bi bi-plus-lg"></i></summary>
                                        <div class="faq-ans">{!! $ans !!}</div>
                                    </details>
                                @endforeach
                            </div>
                        @endforeach
                        <div class="faq-empty" id="faq_empty" hidden>
                            <i class="bi bi-search"></i>
                            <p>Tiada soalan yang sepadan.</p>
                            <button type="button" class="btn btn-primary btn-sm" id="faq_to_ai"><i class="bi bi-stars me-1"></i> Tanya Pembantu AI</button>
                        </div>
                    </div>
                </div>

                {{-- ===== Pembantu AI ===== --}}
                <div class="faq-view" data-view="ai" role="tabpanel">
                    <div class="faq-ai">
                        <div class="faq-ai-log" id="faq_ai_log" aria-live="polite">
                            <div class="faq-hello">
                                <span class="faq-ai-ico"><i class="bi bi-stars"></i></span>
                                <b>Hai! Saya Pembantu Sistem LI.</b>
                                <p>Tanya apa-apa tentang permohonan, logbook, SV syarikat atau keselamatan data.</p>
                                <div class="faq-suggest">
                                    @foreach($suggest as $sg)
                                        <button type="button" data-ask="{{ $sg }}">{{ $sg }}</button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <form class="faq-ai-form" id="faq_ai_form" autocomplete="off">
                            <input type="text" id="faq_ai_q" class="form-control" maxlength="500" placeholder="Taip soalan anda..." aria-label="Soalan untuk Pembantu AI" required>
                            <button class="btn btn-primary" aria-label="Hantar"><i class="bi bi-arrow-up"></i></button>
                        </form>
                        <small class="faq-ai-note">Jawapan AI mungkin tidak tepat. Rujuk koordinator LI untuk keputusan rasmi.</small>
                    </div>
                </div>

                <p class="au-switch">Sudah jelas? <a href="{{ route('login') }}" data-mode="login"><i class="bi bi-arrow-left"></i> Kembali ke log masuk</a></p>
            </div>
        </section>
    </main>
</div>

<style>
.au{position:relative;height:100vh;height:100dvh;overflow:hidden;--ease:.9s cubic-bezier(.76,0,.18,1)}
.au-bg{position:absolute;inset:0;background:center/cover no-repeat;transition:opacity .9s ease,transform 1.6s cubic-bezier(.2,.7,.2,1)}
.au-bg-login{background-image:url('/images/login.jpg')}
.au-bg-faq{background-image:url('/images/daftar.jpg');opacity:0;transform:scale(1.08)}
.au.is-faq .au-bg-login{opacity:0;transform:scale(1.08)}
.au.is-faq .au-bg-faq{opacity:1;transform:none}

.au-art,.au-forms{position:absolute;top:0;bottom:0;width:50%;transition:transform var(--ease),clip-path var(--ease)}
.au-art{left:0;z-index:2;display:flex;flex-direction:column;justify-content:space-between;gap:1.5rem;padding:2.5rem 4.5rem 2rem 3rem;color:#fff;
    background:linear-gradient(150deg,rgba(8,28,70,.68),rgba(20,60,130,.34));clip-path:polygon(0 0,100% 0,90% 100%,0 100%);text-shadow:0 2px 14px rgba(3,14,40,.55)}
.au.is-faq .au-art{transform:translateX(100%);clip-path:polygon(5% 0,100% 0,100% 100%,0 100%);padding-left:5.5rem;padding-right:3rem}
.au-art{transition:transform var(--ease),clip-path var(--ease),padding var(--ease)}
/* Panel borang dipotong senget sendiri (satu keping kaca), supaya gambar tidak tembus di tepi garisan */
.au-forms{left:45%;width:55%;background:rgba(240,246,255,.68);-webkit-backdrop-filter:blur(24px) saturate(160%);backdrop-filter:blur(24px) saturate(160%);
    clip-path:polygon(9.0909% 0,100% 0,100% 100%,0 100%)}
.au.is-faq .au-forms{transform:translateX(-86.3636%);clip-path:polygon(0 0,100% 0,95.4545% 100%,0 100%)}

.au-brand{display:flex;align-items:center;gap:.7rem;font-weight:700;font-size:1.1rem}
.au-brand>span{width:42px;height:42px;border-radius:12px;background:#fff;color:var(--brand-600);display:grid;place-items:center;font-size:1.25rem;text-shadow:none}
.au-brand small{display:block;font-weight:400;font-size:.7rem;opacity:.85}
.au-hero h1{color:#fff;font-size:clamp(2rem,3.4vw,3.2rem);font-weight:700;line-height:1.14;max-width:560px}
.au-hero p{max-width:460px;margin-top:1rem;opacity:.92}
.au-hero ul{list-style:none;padding:0;margin:1.5rem 0 0;display:grid;gap:.7rem}
.au-hero li{display:flex;align-items:center;gap:.75rem}
.au-hero li i{width:36px;height:36px;border-radius:11px;display:grid;place-items:center;background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.3);
    -webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px)}
.au-copy{font-size:.8rem;opacity:.75}

.au-pane{position:absolute;inset:0;overflow-y:auto;display:flex;padding:2rem 1.5rem;
    opacity:0;visibility:hidden;filter:blur(14px);transform:translateX(-40px);
    transition:opacity .35s ease,filter .35s ease,transform .35s ease,visibility 0s .35s}
.au:not(.is-faq) .au-login,.au.is-faq .au-faq{opacity:1;visibility:visible;filter:none;transform:none;
    transition:opacity .55s .4s ease,filter .55s .4s ease,transform .55s .4s ease,visibility 0s}
.au-faq{transform:translateX(40px)}
.au-login{left:9.0909%}
.au-faq{left:4.5455%;right:4.5455%}
.au-box{width:100%;max-width:420px;margin:auto}
.au-box.wide{max-width:600px}
.au-faq{padding-top:1rem;padding-bottom:1rem}
.au-faq .au-sub{margin-bottom:.9rem}
.au-faq .form-label{margin-bottom:.2rem}
.au-faq .au-switch{margin-top:.8rem}
.au-faq textarea{resize:none}
.au-box h2{font-size:2rem;font-weight:700;margin-bottom:.35rem}
.au-sub{color:var(--ink-3);margin-bottom:1.6rem}
.au-field{position:relative}
.au-field>i{position:absolute;left:.95rem;top:50%;transform:translateY(-50%);color:var(--ink-3);z-index:1}
.au-field .form-control{padding-left:2.6rem;padding-right:2.6rem}
.au-eye{position:absolute;right:.5rem;top:50%;transform:translateY(-50%);border:0;background:none;color:var(--ink-3);z-index:1}
.au .form-control,.au .form-select{border-radius:13px;background-color:rgba(255,255,255,.62);border:1px solid rgba(255,255,255,.95);box-shadow:0 2px 10px rgba(20,50,110,.08)}
.au .form-control:focus,.au .form-select:focus{background-color:#fff;border-color:var(--brand-500);box-shadow:0 0 0 .22rem rgba(45,105,200,.18)}
.au .form-control.is-invalid,.au .form-select.is-invalid{border-color:#c0304a}
.au-err{color:#b42336;font-size:.78rem;margin-top:.3rem}
.au .btn-primary{border-radius:13px}
.au-or{display:flex;align-items:center;gap:.8rem;margin:1.1rem 0;color:var(--ink-3);font-size:.78rem}
.au-or::before,.au-or::after{content:"";flex:1;height:1px;background:rgba(20,50,110,.14)}
.au-google{display:flex;align-items:center;justify-content:center;gap:.65rem;width:100%;min-height:46px;padding:.55rem 1rem;border-radius:13px;
    background:#fff;border:1px solid #dadce0;color:#3c4043;font-weight:600;text-decoration:none;box-shadow:0 2px 10px rgba(20,50,110,.08);transition:background .2s,box-shadow .2s}
.au-google:hover{background:#f8faff;color:#202124;box-shadow:0 4px 14px rgba(20,50,110,.14)}
.au-google:focus-visible{outline:2px solid var(--brand-500);outline-offset:2px}
[data-bs-theme=dark] .au-or::before,[data-bs-theme=dark] .au-or::after{background:rgba(150,180,230,.2)}
[data-bs-theme=dark] .au-google{background:#131c2e;border-color:rgba(150,180,230,.28);color:#e3e8f2;box-shadow:none}
[data-bs-theme=dark] .au-google:hover{background:#1a2640;color:#fff}
.au-switch{text-align:center;margin:1.4rem 0 0;color:var(--ink-3)}
.au-switch a{font-weight:650}

/* Telefon & tablet: susunan sama seperti komputer tetapi menegak - gambar di atas, borang kaca di bawah, garisan senget di antaranya.
   Semasa mendaftar, gambar bertukar, garisan terbalik dan panel borang meluncur naik (borang lebih panjang). */
@media (max-width:991.98px){
    .au{--art:350px;--cut:38px;--pad:1.35rem}
    .au.is-faq{--art:178px}
    .au-bg{bottom:auto;height:var(--art);transition:opacity .9s ease,transform 1.6s cubic-bezier(.2,.7,.2,1),height var(--ease)}
    .au-art,.au.is-faq .au-art{left:0;right:0;bottom:auto;width:100%;height:var(--art);transform:none;overflow:hidden;
        justify-content:flex-start;gap:1.1rem;padding:1.1rem var(--pad) calc(var(--cut) + .4rem);
        clip-path:polygon(0 0,100% 0,100% calc(100% - var(--cut)),0 100%);
        background:linear-gradient(165deg,rgba(8,28,70,.72),rgba(20,60,130,.42));transition:height var(--ease),clip-path var(--ease)}
    .au.is-faq .au-art{clip-path:polygon(0 0,100% 0,100% 100%,0 calc(100% - var(--cut)))}
    .au-forms,.au.is-faq .au-forms{left:0;width:100%;top:calc(var(--art) - var(--cut));transform:none;
        clip-path:polygon(0 var(--cut),100% 0,100% 100%,0 100%);transition:top var(--ease),clip-path var(--ease)}
    .au.is-faq .au-forms{clip-path:polygon(0 0,100% var(--cut),100% 100%,0 100%)}

    .au-hero h1{font-size:clamp(1.55rem,6.4vw,2.3rem);line-height:1.18;margin:0;max-width:17em;text-wrap:balance}
    .au-hero p{margin:.55rem 0 0;font-size:.88rem;line-height:1.45}
    .au-hero ul{grid-template-columns:repeat(3,minmax(0,1fr));gap:.6rem;margin:1rem 0 0;max-width:560px;transition:opacity .3s}
    .au-hero li{flex-direction:column;align-items:flex-start;gap:.35rem;font-size:.75rem;line-height:1.3}
    .au-hero li i{width:32px;height:32px;border-radius:10px}
    .au-hero p{transition:opacity .3s}
    .au.is-faq .au-hero h1{font-size:clamp(1.2rem,5vw,1.6rem)}
    .au.is-faq .au-hero :is(p,ul){opacity:0;visibility:hidden}
    .au-copy{display:none}

    .au-login,.au-faq{left:0;right:0}
    .au-pane,.au-faq{padding:calc(var(--cut) + 1.1rem) var(--pad) 1.5rem}
    .au-pane{overscroll-behavior:contain}
    .au-box h2{font-size:1.6rem}
    .au-box .au-sub{margin-bottom:1.1rem}
    .au-switch{margin-top:1.1rem}
    /* 16px: elak iPhone zum masuk apabila medan disentuh */
    .au .form-control,.au .form-select{font-size:1rem}
    .au-login .form-control,.au .btn-primary{min-height:46px}
    .au-eye{width:44px;height:44px;right:0}
}
/* Tablet menegak */
@media (min-width:700px) and (max-width:991.98px) and (min-height:900px){.au{--art:440px;--cut:60px;--pad:2.5rem}.au.is-faq{--art:260px}
    .au-hero h1{font-size:2.6rem}.au.is-faq .au-hero h1{font-size:2rem}.au-hero p{font-size:1rem}.au-hero li{font-size:.88rem}.au-art,.au.is-faq .au-art{gap:1.6rem}}
/* Skrin lebih pendek: kecilkan bahagian gambar supaya butang Log Masuk kekal kelihatan */
@media (max-width:991.98px) and (max-height:819.98px){.au{--art:278px}.au-hero p{display:none}}
@media (max-width:991.98px) and (max-height:719.98px){.au{--art:192px}.au.is-faq{--art:165px}.au-hero ul{display:none}}
@media (max-width:991.98px) and (max-height:519.98px){.au,.au.is-faq{--art:108px;--cut:24px}.au-hero{display:none}}
@media (prefers-reduced-motion:reduce){.au *{transition:none!important}}
/* Hero ikut mod */
.au-hero-faq{display:none}
.au.is-faq .au-hero-login{display:none}
.au.is-faq .au-hero-faq{display:block}

/* ===== FAQ ===== */
@media (min-width:992px){
    .au-faq{padding:2.4rem 2.2rem 1.6rem}
    .faq-box{height:100%;display:flex;flex-direction:column;margin:0 auto}
    .faq-view.is-active{flex:1;min-height:0}
    .faq-list{flex:1;min-height:0;overflow-y:auto}
    .faq-ai{height:100%}
    .faq-ai-log{flex:1;min-height:0}
}
.faq-box{max-width:620px}
.faq-top h2{margin-bottom:.25rem}
.faq-top .au-sub{margin-bottom:1rem}
.faq-eyebrow{display:inline-flex;align-items:center;gap:.4rem;font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--brand-600);
    background:rgba(255,255,255,.7);border:1px solid rgba(255,255,255,.95);border-radius:999px;padding:.28rem .7rem;margin-bottom:.7rem}

/* Tab bersegmen */
.faq-tabs{position:relative;display:grid;grid-template-columns:1fr 1fr;padding:4px;border-radius:14px;background:rgba(20,50,110,.08);margin-bottom:1rem}
.faq-tab{position:relative;z-index:1;border:0;background:none;padding:.55rem .5rem;border-radius:10px;font-weight:650;font-size:.86rem;color:var(--ink-2);
    display:flex;align-items:center;justify-content:center;gap:.45rem;transition:color .25s}
.faq-tab.active{color:var(--brand-700)}
.faq-tab-ind{position:absolute;top:4px;bottom:4px;left:4px;width:calc(50% - 4px);border-radius:10px;background:#fff;box-shadow:0 2px 10px rgba(20,50,110,.14);transition:transform .35s cubic-bezier(.6,0,.2,1)}
.faq-tabs.on-ai .faq-tab-ind{transform:translateX(100%)}
.faq-count{font-size:.68rem;font-weight:700;background:var(--brand-50);color:var(--brand-600);border-radius:999px;padding:.05rem .45rem}

.faq-view{display:none;flex-direction:column}
.faq-view.is-active{display:flex;animation:faqin .35s ease}
@keyframes faqin{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}

/* Carian & kategori */
.faq-tools{display:grid;gap:.6rem;margin-bottom:.6rem}
.faq-tools .form-control{padding-right:1rem}
.faq-chips{display:flex;gap:.4rem;overflow-x:auto;scrollbar-width:none;padding-bottom:2px}
.faq-chips::-webkit-scrollbar{display:none}
@media (min-width:992px){.faq-chips{flex-wrap:wrap;overflow:visible}}
@media (max-width:991.98px){.faq-chips{-webkit-mask-image:linear-gradient(90deg,#000 85%,transparent);mask-image:linear-gradient(90deg,#000 85%,transparent);padding-right:2rem}}
.faq-chip{flex:none;display:inline-flex;align-items:center;gap:.35rem;border:1px solid rgba(255,255,255,.95);background:rgba(255,255,255,.5);color:var(--ink-2);
    border-radius:999px;padding:.3rem .7rem;font-size:.76rem;font-weight:600;transition:background .2s,color .2s,border-color .2s}
.faq-chip:hover{background:#fff;color:var(--brand-600)}
.faq-chip.active{background:var(--brand-600);border-color:var(--brand-600);color:#fff}

/* Senarai mengikut kumpulan */
.faq-list{padding:.2rem .35rem .4rem .1rem;margin-right:-.35rem;scrollbar-width:thin}
.faq-group+.faq-group{margin-top:1.1rem}
.faq-group h3{display:flex;align-items:center;gap:.45rem;font-size:.72rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--ink-3);margin:0 0 .5rem .2rem}
.faq-group h3 i{color:var(--brand-500);font-size:.85rem}
.faq-item{border-radius:12px;background:rgba(255,255,255,.6);border:1px solid rgba(255,255,255,.9);transition:background .2s,box-shadow .2s}
.faq-item+.faq-item{margin-top:.4rem}
.faq-item:hover{background:rgba(255,255,255,.8)}
.faq-item[open]{background:#fff;box-shadow:0 8px 24px rgba(20,50,110,.12)}
.faq-item summary{list-style:none;cursor:pointer;display:flex;align-items:center;gap:.75rem;padding:.72rem .9rem;font-weight:600;font-size:.88rem;color:var(--ink)}
.faq-item summary::-webkit-details-marker{display:none}
.faq-item summary:focus-visible{outline:2px solid var(--brand-500);outline-offset:-2px;border-radius:12px}
.faq-item summary i{margin-left:auto;flex:none;width:24px;height:24px;border-radius:8px;display:grid;place-items:center;font-size:.75rem;color:var(--brand-600);background:var(--brand-50);transition:background .2s,color .2s}
.faq-item summary i::before{transition:transform .3s}
.faq-item[open] summary i::before{transform:rotate(45deg)}
.faq-item[open] summary i{background:var(--brand-600);color:#fff}
.faq-ans{padding:0 .9rem .85rem;margin-top:-.15rem;color:var(--ink-2);font-size:.85rem;line-height:1.6}
.faq-empty{text-align:center;padding:2rem 1rem;color:var(--ink-3)}
.faq-empty>i{font-size:1.6rem;display:block;margin-bottom:.4rem}
.faq-empty p{margin:0 0 .8rem}
.faq-empty .btn{border-radius:10px}

/* Pembantu AI */
.faq-ai{display:flex;flex-direction:column;border-radius:18px;background:rgba(255,255,255,.6);border:1px solid rgba(255,255,255,.95);box-shadow:0 6px 22px rgba(20,50,110,.1);padding:.8rem}
.faq-ai-log{overflow-y:auto;display:flex;flex-direction:column;gap:.5rem;padding:.3rem .2rem .8rem;min-height:300px}
.faq-hello{margin:auto 0;text-align:center;padding:1rem .5rem}
.faq-hello b{display:block;font-size:1rem;color:var(--ink);margin-top:.7rem}
.faq-hello p{color:var(--ink-3);font-size:.84rem;margin:.25rem auto 1rem;max-width:340px}
.faq-ai-ico{width:48px;height:48px;border-radius:15px;margin:0 auto;display:grid;place-items:center;color:#fff;font-size:1.25rem;
    background:linear-gradient(135deg,var(--brand-500),#7b5cff);box-shadow:0 8px 20px rgba(80,90,230,.35)}
.faq-suggest{display:flex;flex-wrap:wrap;justify-content:center;gap:.4rem}
.faq-suggest button{border:1px solid var(--brand-100);background:#fff;color:var(--brand-600);border-radius:999px;padding:.35rem .8rem;font-size:.78rem;font-weight:600;transition:background .2s,color .2s}
.faq-suggest button:hover{background:var(--brand-600);color:#fff;border-color:var(--brand-600)}
.faq-msg{max-width:85%;padding:.6rem .85rem;border-radius:16px;font-size:.86rem;line-height:1.55;white-space:pre-wrap;word-wrap:break-word;animation:faqin .25s ease}
.faq-msg.bot{align-self:flex-start;background:#fff;color:var(--ink);border-bottom-left-radius:5px;box-shadow:0 2px 8px rgba(20,50,110,.08)}
.faq-msg.me{align-self:flex-end;background:var(--brand-600);color:#fff;border-bottom-right-radius:5px}
.faq-msg .faq-src{display:flex;align-items:center;gap:.3rem;margin-top:.35rem;font-size:.68rem;color:var(--ink-3)}
.faq-msg.typing{color:var(--ink-3)}
.faq-msg.typing span{display:inline-block;width:6px;height:6px;margin:0 1px;border-radius:50%;background:currentColor;animation:faqdot 1s infinite}
.faq-msg.typing span:nth-child(2){animation-delay:.15s}.faq-msg.typing span:nth-child(3){animation-delay:.3s}
@keyframes faqdot{0%,80%,100%{opacity:.25}40%{opacity:1}}
.faq-ai-form{display:flex;gap:.45rem;padding:.35rem;border-radius:14px;background:#fff;box-shadow:0 2px 10px rgba(20,50,110,.08)}
.au .faq-ai-form .form-control{flex:1;border:0;box-shadow:none;background:transparent}
.au .faq-ai-form .form-control:focus{box-shadow:none}
.faq-ai-form .btn{flex:none;width:42px;height:42px;padding:0;border-radius:11px}
.faq-ai-note{display:block;text-align:center;font-size:.7rem;color:var(--ink-3);margin-top:.5rem}

@media (max-width:991.98px){
    .faq-ai-log{min-height:340px;max-height:60vh}
    .faq-tab{font-size:.82rem}
}

/* Mod gelap */
[data-bs-theme=dark] .faq-eyebrow{background:rgba(20,34,62,.7);border-color:rgba(150,180,230,.2);color:#9cc0ff}
[data-bs-theme=dark] .faq-tabs{background:rgba(0,0,0,.25)}
[data-bs-theme=dark] .faq-tab.active{color:#fff}
[data-bs-theme=dark] .faq-tab-ind{background:rgba(70,110,190,.45);box-shadow:none}
[data-bs-theme=dark] .faq-count{background:rgba(109,159,240,.18);color:#9cc0ff}
[data-bs-theme=dark] .faq-chip{background:rgba(20,34,62,.7);border-color:rgba(150,180,230,.22);color:var(--ink-2)}
[data-bs-theme=dark] .faq-chip.active{background:var(--brand-600);border-color:var(--brand-600);color:#fff}
[data-bs-theme=dark] .faq-item{background:rgba(20,34,62,.55);border-color:rgba(150,180,230,.16)}
[data-bs-theme=dark] .faq-item:hover{background:rgba(24,40,72,.75)}
[data-bs-theme=dark] .faq-item[open]{background:rgba(26,44,80,.9);box-shadow:none}
[data-bs-theme=dark] .faq-item summary i{background:rgba(109,159,240,.16);color:#9cc0ff}
[data-bs-theme=dark] .faq-item[open] summary i{background:var(--brand-500);color:#fff}
[data-bs-theme=dark] .faq-ai{background:rgba(20,34,62,.55);border-color:rgba(150,180,230,.18);box-shadow:none}
[data-bs-theme=dark] .faq-msg.bot,[data-bs-theme=dark] .faq-ai-form,[data-bs-theme=dark] .faq-suggest button{background:rgba(26,44,80,.95);box-shadow:none}
[data-bs-theme=dark] .faq-suggest button{border-color:rgba(150,180,230,.25);color:#9cc0ff}
[data-bs-theme=dark] .faq-suggest button:hover{background:var(--brand-500);color:#fff}
</style>

<script>
(function () {
    var au = document.getElementById('au');
    var urls = { login: @json(route('login', [], false)), faq: @json(route('faq', [], false)) };
    var titles = { login: 'Log Masuk - Sistem LI', faq: 'Soalan Lazim (FAQ) - Sistem LI' };

    // Kecilkan borang jika tingkap pendek, supaya tidak perlu skrol (komputer sahaja)
    function fit() {
        au.querySelectorAll('.au-login').forEach(function (pane) {
            var box = pane.querySelector('.au-box'), css = getComputedStyle(pane);
            box.style.zoom = '';
            if (window.innerWidth < 992) return;
            var room = pane.clientHeight - parseFloat(css.paddingTop) - parseFloat(css.paddingBottom);
            if (box.offsetHeight > room) box.style.zoom = Math.floor(room / box.offsetHeight * 1000) / 1000;
        });
    }
    fit();
    window.addEventListener('resize', fit);
    window.addEventListener('load', fit);
    if (document.fonts) document.fonts.ready.then(fit);

    function show(mode) {
        au.classList.toggle('is-faq', mode === 'faq');
        document.title = titles[mode];
    }

    au.addEventListener('click', function (e) {
        var eye = e.target.closest('[data-eye]');
        if (eye) {
            var input = document.getElementById(eye.dataset.eye), reveal = input.type === 'password';
            input.type = reveal ? 'text' : 'password';
            eye.firstElementChild.className = 'bi ' + (reveal ? 'bi-eye-slash' : 'bi-eye');
            return;
        }
        var link = e.target.closest('a[data-mode]');
        if (!link || e.metaKey || e.ctrlKey || e.shiftKey) return;
        e.preventDefault();
        history.pushState({ mode: link.dataset.mode }, '', link.href);
        show(link.dataset.mode);
    });

    // Google: bawa pilihan "Ingat saya"
    var gBtn = document.getElementById('google_btn'), rem = document.getElementById('remember');
    if (gBtn && rem) gBtn.addEventListener('click', function () { if (rem.checked) gBtn.href = gBtn.href.split('?')[0] + '?remember=1'; });

    // FAQ: tab
    var tabs = au.querySelector('.faq-tabs');
    function tab(name) {
        tabs.classList.toggle('on-ai', name === 'ai');
        tabs.querySelectorAll('.faq-tab').forEach(function (t) {
            var on = t.dataset.tab === name;
            t.classList.toggle('active', on);
            t.setAttribute('aria-selected', on);
        });
        au.querySelectorAll('.faq-view').forEach(function (v) { v.classList.toggle('is-active', v.dataset.view === name); });
        if (name === 'ai') setTimeout(function () { aiQ.focus(); }, 50);
    }
    tabs.addEventListener('click', function (e) { var t = e.target.closest('.faq-tab'); if (t) tab(t.dataset.tab); });

    // FAQ: tapis mengikut kategori dan carian
    var q = document.getElementById('faq_q'), cat = 'all';
    var groups = au.querySelectorAll('.faq-group'), empty = document.getElementById('faq_empty');
    function filter() {
        var term = (q.value || '').trim().toLowerCase(), shown = 0;
        groups.forEach(function (g) {
            var n = 0;
            g.querySelectorAll('.faq-item').forEach(function (it) {
                var ok = (cat === 'all' || it.dataset.cat === cat) && (!term || it.textContent.toLowerCase().indexOf(term) > -1);
                it.hidden = !ok;
                if (ok) { n++; if (term) it.open = true; }
            });
            g.hidden = n === 0;
            shown += n;
        });
        empty.hidden = shown > 0;
    }
    q.addEventListener('input', filter);
    au.querySelectorAll('.faq-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
            au.querySelectorAll('.faq-chip').forEach(function (c) { c.classList.toggle('active', c === chip); });
            cat = chip.dataset.cat;
            filter();
        });
    });

    // Pembantu AI
    var aiForm = document.getElementById('faq_ai_form'), aiQ = document.getElementById('faq_ai_q'), aiLog = document.getElementById('faq_ai_log');
    var aiUrl = @json(route('faq.ask', [], false)), csrf = @json(csrf_token()), chatHistory = [], busy = false;
    function bubble(cls, text, src) {
        var hello = aiLog.querySelector('.faq-hello');
        if (hello) hello.remove();
        var el = document.createElement('div');
        el.className = 'faq-msg ' + cls;
        el.textContent = text;
        if (src) { var s = document.createElement('span'); s.className = 'faq-src'; s.textContent = src; el.appendChild(s); }
        aiLog.appendChild(el);
        aiLog.scrollTop = aiLog.scrollHeight;
        return el;
    }
    function ask(text) {
        text = (text || '').trim();
        if (!text || busy) return;
        busy = true;
        bubble('me', text);
        aiQ.value = '';
        var wait = bubble('bot typing', '');
        wait.innerHTML = '<span></span><span></span><span></span>';
        fetch(aiUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ question: text, history: chatHistory.slice(-6) })
        }).then(function (r) {
            if (r.status === 429) throw new Error('Terlalu banyak soalan. Sila tunggu sebentar.');
            if (r.status === 419) throw new Error('Sesi tamat. Muat semula halaman ini.');
            if (!r.ok) throw new Error('Maaf, pembantu tidak dapat menjawab sekarang.');
            return r.json();
        }).then(function (d) {
            wait.remove();
            bubble('bot', d.answer, d.source === 'ai' ? '✦ Dijana oleh AI' : '✓ Dipadankan daripada FAQ');
            chatHistory.push({ role: 'user', text: text }, { role: 'model', text: d.answer });
        }).catch(function (err) {
            wait.remove();
            bubble('bot', err.message);
        }).finally(function () {
            busy = false;
            aiQ.focus();
        });
    }
    aiForm.addEventListener('submit', function (e) { e.preventDefault(); ask(aiQ.value); });
    aiLog.addEventListener('click', function (e) { var b = e.target.closest('[data-ask]'); if (b) ask(b.dataset.ask); });
    document.getElementById('faq_to_ai').addEventListener('click', function () {
        var term = q.value.trim();
        tab('ai');
        if (term) ask(term);
    });
})();
</script>
