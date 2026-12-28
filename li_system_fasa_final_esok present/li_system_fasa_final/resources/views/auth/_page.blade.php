{{-- Log masuk & daftar dalam satu halaman: panel kaca meleret antara kedua-duanya --}}
@php
    // Ralat hanya dipaparkan pada borang yang baru dihantar
    $err = fn (string $form, string $field) => $form === $mode ? $errors->first($field) : '';
@endphp
<div class="au {{ $mode === 'register' ? 'is-register' : '' }}" id="au">
    <div class="au-bg au-bg-login"></div>
    <div class="au-bg au-bg-register"></div>
    <button type="button" class="theme-round" role="switch" aria-checked="false" aria-label="Mod gelap" title="Mod gelap" data-theme-toggle><i class="bi theme-ico"></i></button>

    {{-- ===== PANEL GAMBAR ===== --}}
    <aside class="au-art">
        <div class="au-brand"><span><img src="/images/logo-uitm.png" alt="Logo UiTM"></span><div>Sistem LI<small>Latihan Industri &middot; IMS566</small></div></div>
        <div class="au-hero">
            <h1>Urus latihan industri anda dengan lebih mudah.</h1>
            <p>Permohonan penempatan, kelulusan koordinator dan logbook mingguan dalam satu sistem.</p>
            <ul>
                <li><i class="bi bi-file-earmark-text"></i> Borang permohonan digital</li>
                <li><i class="bi bi-patch-check"></i> Kelulusan &amp; pengesahan pantas</li>
                <li><i class="bi bi-journal-text"></i> Logbook mingguan dalam talian</li>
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
                <p class="au-switch">Pelajar baharu? <a href="{{ route('register') }}" data-mode="register">Daftar akaun <i class="bi bi-arrow-right"></i></a></p>
            </div>
        </section>

        <section class="au-pane au-register" aria-label="Daftar pelajar">
            <div class="au-box wide">
                <h2>Pendaftaran Pelajar</h2>
                <p class="au-sub">Lengkapkan maklumat di bawah untuk mencipta akaun dan memohon penempatan LI.</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="row g-2">
                        @php
                            $fields = [
                                ['name', 'Nama penuh', 'text', 6],
                                ['email', 'Emel', 'email', 6],
                                ['student_no', 'No. pelajar', 'text', 4],
                                ['ic_no', 'No. kad pengenalan', 'text', 4],
                                ['phone', 'No. telefon', 'text', 4],
                                ['programme_id', 'Program', 'select', 8],
                                ['semester', 'Semester', 'number', 2],
                                ['cgpa', 'CGPA', 'number', 2],
                                ['address', 'Alamat', 'textarea', 12],
                                ['password', 'Kata laluan', 'password', 6],
                                ['password_confirmation', 'Sahkan kata laluan', 'password', 6],
                            ];
                        @endphp
                        @foreach($fields as [$f, $label, $type, $col])
                            @php
                                $bad = $err('register', $f) ? 'is-invalid' : '';
                                $value = $mode === 'register' && $type !== 'password' ? old($f) : '';
                            @endphp
                            <div class="col-sm-{{ $col }}">
                                <label class="form-label" for="r_{{ $f }}">{{ $label }}</label>
                                @if($type === 'select')
                                    <select id="r_{{ $f }}" name="{{ $f }}" class="form-select {{ $bad }}" required>
                                        <option value="">-- Pilih program --</option>
                                        @foreach($programmes as $prog)
                                            <option value="{{ $prog->id }}" @selected($value == $prog->id)>{{ $prog->label }}</option>
                                        @endforeach
                                    </select>
                                @elseif($type === 'textarea')
                                    <textarea id="r_{{ $f }}" name="{{ $f }}" rows="1" class="form-control {{ $bad }}">{{ $value }}</textarea>
                                @else
                                    <input type="{{ $type }}" id="r_{{ $f }}" name="{{ $f }}" value="{{ $value }}" class="form-control {{ $bad }}"
                                           @if($f === 'cgpa') step="0.01" min="0" max="4" @else required @endif>
                                @endif
                                @if($bad)<div class="au-err">{{ $err('register', $f) }}</div>@endif
                            </div>
                        @endforeach
                    </div>
                    <button class="btn btn-primary w-100 py-2 mt-3">Daftar akaun <i class="bi bi-arrow-right ms-1"></i></button>
                </form>
                <p class="au-switch">Sudah ada akaun? <a href="{{ route('login') }}" data-mode="login"><i class="bi bi-arrow-left"></i> Log masuk</a></p>
            </div>
        </section>
    </main>
</div>

<style>
.au{position:relative;height:100vh;height:100dvh;overflow:hidden;--ease:.9s cubic-bezier(.76,0,.18,1)}
.au-bg{position:absolute;inset:0;background:center/cover no-repeat;transition:opacity .9s ease,transform 1.6s cubic-bezier(.2,.7,.2,1)}
.au-bg-login{background-image:url('/images/login.jpg')}
.au-bg-register{background-image:url('/images/daftar.jpg');opacity:0;transform:scale(1.08)}
.au.is-register .au-bg-login{opacity:0;transform:scale(1.08)}
.au.is-register .au-bg-register{opacity:1;transform:none}

.au-art,.au-forms{position:absolute;top:0;bottom:0;width:50%;transition:transform var(--ease),clip-path var(--ease)}
.au-art{left:0;z-index:2;display:flex;flex-direction:column;justify-content:space-between;gap:1.5rem;padding:2.5rem 4.5rem 2rem 3rem;color:#fff;
    background:linear-gradient(150deg,rgba(8,28,70,.68),rgba(20,60,130,.34));clip-path:polygon(0 0,100% 0,90% 100%,0 100%);text-shadow:0 2px 14px rgba(3,14,40,.55)}
.au.is-register .au-art{transform:translateX(100%);clip-path:polygon(5% 0,100% 0,100% 100%,0 100%);padding-left:5.5rem;padding-right:3rem}
.au-art{transition:transform var(--ease),clip-path var(--ease),padding var(--ease)}
/* Panel borang dipotong senget sendiri (satu keping kaca), supaya gambar tidak tembus di tepi garisan */
.au-forms{left:45%;width:55%;background:rgba(240,246,255,.68);-webkit-backdrop-filter:blur(24px) saturate(160%);backdrop-filter:blur(24px) saturate(160%);
    clip-path:polygon(9.0909% 0,100% 0,100% 100%,0 100%)}
.au.is-register .au-forms{transform:translateX(-86.3636%);clip-path:polygon(0 0,100% 0,95.4545% 100%,0 100%)}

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
.au:not(.is-register) .au-login,.au.is-register .au-register{opacity:1;visibility:visible;filter:none;transform:none;
    transition:opacity .55s .4s ease,filter .55s .4s ease,transform .55s .4s ease,visibility 0s}
.au-register{transform:translateX(40px)}
.au-login{left:9.0909%}
.au-register{left:4.5455%;right:4.5455%}
.au-box{width:100%;max-width:420px;margin:auto}
.au-box.wide{max-width:600px}
.au-register{padding-top:1rem;padding-bottom:1rem}
.au-register .au-sub{margin-bottom:.9rem}
.au-register .form-label{margin-bottom:.2rem}
.au-register .au-switch{margin-top:.8rem}
.au-register textarea{resize:none}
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
.au-switch{text-align:center;margin:1.4rem 0 0;color:var(--ink-3)}
.au-switch a{font-weight:650}

/* Telefon & tablet: susunan sama seperti komputer tetapi menegak - gambar di atas, borang kaca di bawah, garisan senget di antaranya.
   Semasa mendaftar, gambar bertukar, garisan terbalik dan panel borang meluncur naik (borang lebih panjang). */
@media (max-width:991.98px){
    .au{--art:350px;--cut:38px;--pad:1.35rem}
    .au.is-register{--art:178px}
    .au-bg{bottom:auto;height:var(--art);transition:opacity .9s ease,transform 1.6s cubic-bezier(.2,.7,.2,1),height var(--ease)}
    .au-art,.au.is-register .au-art{left:0;right:0;bottom:auto;width:100%;height:var(--art);transform:none;overflow:hidden;
        justify-content:flex-start;gap:1.1rem;padding:1.1rem var(--pad) calc(var(--cut) + .4rem);
        clip-path:polygon(0 0,100% 0,100% calc(100% - var(--cut)),0 100%);
        background:linear-gradient(165deg,rgba(8,28,70,.72),rgba(20,60,130,.42));transition:height var(--ease),clip-path var(--ease)}
    .au.is-register .au-art{clip-path:polygon(0 0,100% 0,100% 100%,0 calc(100% - var(--cut)))}
    .au-forms,.au.is-register .au-forms{left:0;width:100%;top:calc(var(--art) - var(--cut));transform:none;
        clip-path:polygon(0 var(--cut),100% 0,100% 100%,0 100%);transition:top var(--ease),clip-path var(--ease)}
    .au.is-register .au-forms{clip-path:polygon(0 0,100% var(--cut),100% 100%,0 100%)}

    .au-hero h1{font-size:clamp(1.55rem,6.4vw,2.3rem);line-height:1.18;margin:0;max-width:17em;text-wrap:balance}
    .au-hero p{margin:.55rem 0 0;font-size:.88rem;line-height:1.45}
    .au-hero ul{grid-template-columns:repeat(3,minmax(0,1fr));gap:.6rem;margin:1rem 0 0;max-width:560px;transition:opacity .3s}
    .au-hero li{flex-direction:column;align-items:flex-start;gap:.35rem;font-size:.75rem;line-height:1.3}
    .au-hero li i{width:32px;height:32px;border-radius:10px}
    .au-hero p{transition:opacity .3s}
    .au.is-register .au-hero h1{font-size:clamp(1.2rem,5vw,1.6rem)}
    .au.is-register .au-hero :is(p,ul){opacity:0;visibility:hidden}
    .au-copy{display:none}

    .au-login,.au-register{left:0;right:0}
    .au-pane,.au-register{padding:calc(var(--cut) + 1.1rem) var(--pad) 1.5rem}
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
@media (min-width:700px) and (max-width:991.98px) and (min-height:900px){.au{--art:440px;--cut:60px;--pad:2.5rem}.au.is-register{--art:260px}
    .au-hero h1{font-size:2.6rem}.au.is-register .au-hero h1{font-size:2rem}.au-hero p{font-size:1rem}.au-hero li{font-size:.88rem}.au-art,.au.is-register .au-art{gap:1.6rem}}
/* Skrin lebih pendek: kecilkan bahagian gambar supaya butang Log Masuk kekal kelihatan */
@media (max-width:991.98px) and (max-height:819.98px){.au{--art:278px}.au-hero p{display:none}}
@media (max-width:991.98px) and (max-height:719.98px){.au{--art:192px}.au.is-register{--art:165px}.au-hero ul{display:none}}
@media (max-width:991.98px) and (max-height:519.98px){.au,.au.is-register{--art:108px;--cut:24px}.au-hero{display:none}}
@media (prefers-reduced-motion:reduce){.au *{transition:none!important}}
</style>

<script>
(function () {
    var au = document.getElementById('au');
    var urls = { login: @json(route('login', [], false)), register: @json(route('register', [], false)) };
    var titles = { login: 'Log Masuk - Sistem LI', register: 'Daftar Pelajar - Sistem LI' };

    // Kecilkan borang jika tingkap pendek, supaya tidak perlu skrol (komputer sahaja)
    function fit() {
        au.querySelectorAll('.au-pane').forEach(function (pane) {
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
        au.classList.toggle('is-register', mode === 'register');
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

    window.addEventListener('popstate', function () {
        show(location.pathname === urls.register ? 'register' : 'login');
    });
})();
</script>
