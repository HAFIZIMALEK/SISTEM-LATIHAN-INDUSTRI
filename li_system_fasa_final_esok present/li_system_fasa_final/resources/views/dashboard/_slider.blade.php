{{-- Hero slider: Ken Burns, animasi huruf, bulatan & anak panah bergambar.
     Param: $slides = [['image','kicker','title','text','url','cta'], ...] (lihat DashboardController::heroSlides) --}}
<section class="hs" id="heroSlider" role="region" aria-roledescription="carousel" aria-label="Sorotan" data-interval="7000">
    <div class="hs-stage">
        @foreach($slides as $i => $s)
            <div class="hs-slide {{ $i === 0 ? 'is-active' : '' }}" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} daripada {{ count($slides) }}" @if($i > 0) inert @endif>
                <img class="hs-img" src="{{ $s['image'] }}" alt="">
                <div class="hs-body">
                    <span class="hs-kicker">{{ $s['kicker'] }}</span>
                    <h2 class="hs-title {{ mb_strlen($s['title']) > 34 ? 'long' : '' }}">{{ $s['title'] }}</h2>
                    @if(filled($s['text']))<p class="hs-text">{{ $s['text'] }}</p>@endif
                    <a href="{{ $s['url'] }}" class="hs-cta">{{ $s['cta'] }} <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        @endforeach
    </div>

    @if(count($slides) > 1)
        <button type="button" class="hs-arrow prev" aria-label="Slaid sebelumnya"><span class="hs-peek"></span><i class="bi bi-chevron-left"></i></button>
        <button type="button" class="hs-arrow next" aria-label="Slaid seterusnya"><span class="hs-peek"></span><i class="bi bi-chevron-right"></i></button>
        <div class="hs-nav">
            @foreach($slides as $i => $s)
                <button type="button" class="hs-dot {{ $i === 0 ? 'on' : '' }}" aria-label="Slaid {{ $i + 1 }}: {{ $s['title'] }}" @if($i === 0) aria-current="true" @endif><img src="{{ $s['image'] }}" alt=""></button>
            @endforeach
            <button type="button" class="hs-pause" aria-label="Hentikan slaid automatik"><i class="bi bi-pause-fill"></i></button>
        </div>
    @endif
</section>

<style>
.hs{position:relative;height:clamp(320px,34vw,410px);border-radius:26px;overflow:hidden;margin-bottom:1.1rem;background:var(--brand-900);color:#fff;box-shadow:var(--glass-shadow);touch-action:pan-y}
.hs-stage,.hs-slide{position:absolute;inset:0}
.hs-slide{overflow:hidden;visibility:hidden}
.hs-slide.is-active,.hs-slide.is-leaving{visibility:visible}
.hs-img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.hs-slide.is-active .hs-img,.hs-slide.is-leaving .hs-img{animation:hsZoom 14s ease-out both}
.hs-slide:nth-child(even) .hs-img{--hx:-2.5%;--hy:1.5%}
@keyframes hsZoom{from{transform:scale(1.02)}to{transform:scale(1.16) translate(var(--hx,2.5%),var(--hy,-1.5%))}}
.hs-slide::after{content:'';position:absolute;inset:0;background:linear-gradient(180deg,rgba(10,29,62,.30),rgba(10,29,62,.52) 55%,rgba(10,29,62,.68))}
.hs-body{position:absolute;inset:0;z-index:1;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:1rem 5.5rem 3.6rem}
.hs-kicker{font-size:.8rem;font-weight:600;color:#dce6f6;margin-bottom:.6rem}
.hs-title{color:#fff;font-size:clamp(1.7rem,3.7vw,2.9rem);font-weight:700;line-height:1.14;letter-spacing:-.03em;margin:0;max-width:20em;text-wrap:balance;overflow-wrap:anywhere;text-shadow:0 2px 18px rgba(10,29,62,.55)}
.hs-title.long{font-size:clamp(1.35rem,2.7vw,2.1rem)}
.hs-word{display:inline-block;max-width:100%}
.hs-ch{display:inline-block}
.hs-text{margin:.7rem 0 0;color:#eaf0fa;font-size:.92rem;max-width:36em}
.hs-cta{margin-top:1.1rem;background:#fff;color:var(--brand-700);border-radius:999px;padding:.55rem 1.2rem;font-weight:600;font-size:.86rem;transition:background .2s,transform .2s}
.hs-cta:hover{background:var(--brand-100);color:var(--brand-700);transform:translateY(-1px)}
.hs-play .hs-ch{animation:hsCh .7s cubic-bezier(.2,.9,.25,1.15) both;animation-delay:calc(var(--base) + var(--i) * var(--step))}
.hs-play .hs-kicker,.hs-play .hs-text,.hs-play .hs-cta{animation:hsUp .6s ease-out both;animation-delay:var(--base)}
.hs-play .hs-text{animation-delay:calc(var(--base) + .55s)}
.hs-play .hs-cta{animation-delay:calc(var(--base) + .7s)}
@keyframes hsCh{from{opacity:0;transform:translateY(75%) rotate(38deg) scale(.75)}}
@keyframes hsUp{from{opacity:0;transform:translateY(14px)}}
.hs-arrow{position:absolute;top:50%;z-index:3;width:48px;height:48px;margin-top:-24px;border-radius:50%;border:0;padding:0;background:rgba(10,29,62,.45);color:#fff;font-size:1.1rem;display:grid;place-items:center;overflow:hidden;transition:box-shadow .2s}
.hs-arrow.prev{left:1.1rem}.hs-arrow.next{right:1.1rem}
.hs-arrow i{position:relative;text-shadow:0 0 8px rgba(10,29,62,.9)}
.hs-peek{position:absolute;inset:0;background:center/cover;opacity:0;transform:scale(1.5);transition:opacity .3s,transform .4s}
.hs-arrow:hover .hs-peek,.hs-arrow:focus-visible .hs-peek{opacity:1;transform:none}
.hs-arrow:hover{box-shadow:0 0 0 2px #fff}
.hs-nav{position:absolute;z-index:3;left:0;right:0;bottom:.9rem;display:flex;justify-content:center;align-items:center;gap:.55rem;pointer-events:none}
.hs-nav button{pointer-events:auto;width:32px;height:32px;border-radius:50%;padding:0;flex:none}
.hs-dot{border:2px solid rgba(255,255,255,.35);overflow:hidden;background:none;opacity:.75;transition:transform .25s,opacity .25s,border-color .25s}
.hs-dot img{width:100%;height:100%;object-fit:cover;display:block}
.hs-dot:hover{opacity:1}
.hs-dot.on{border-color:#fff;opacity:1;transform:scale(1.16)}
.hs-pause{border:0;background:rgba(10,29,62,.45);color:#fff;display:grid;place-items:center;margin-left:.3rem}
.hs button:focus-visible,.hs-cta:focus-visible{outline:3px solid #fff;outline-offset:2px}
@media (max-width:767.98px){.hs{height:350px}.hs-arrow{display:none}.hs-body{padding:1rem 1.3rem 3.6rem}}
@media (prefers-reduced-motion:reduce){.hs *,.hs-slide .hs-img{animation:none!important;transition:none!important}}
@media print{.hs{display:none}}
</style>

<script>
(function () {
    var root = document.getElementById('heroSlider');
    var slides = Array.from(root.querySelectorAll('.hs-slide'));
    var dots = Array.from(root.querySelectorAll('.hs-dot'));
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var current = 0, timer = null, running = [], stopped = reduce, hovering = false, focused = false;

    // Pecahkan tajuk kepada huruf; pembaca skrin tetap membaca tajuk penuh melalui aria-label
    if (!reduce) root.querySelectorAll('.hs-title').forEach(function (h) {
        var text = h.textContent.trim(), n = 0;
        h.setAttribute('aria-label', text);
        h.textContent = '';
        text.split(/\s+/).forEach(function (word, w) {
            if (w) h.append(' ');
            var box = document.createElement('span');
            box.className = 'hs-word'; box.setAttribute('aria-hidden', 'true');
            Array.from(word).forEach(function (c) {
                var s = document.createElement('span');
                s.className = 'hs-ch'; s.textContent = c; s.style.setProperty('--i', n++);
                box.append(s);
            });
            h.append(box);
        });
        h.style.setProperty('--step', Math.min(38, 900 / Math.max(n, 1)) + 'ms');
    });

    function play(slide, delay) {
        slide.style.setProperty('--base', delay + 'ms');
        slide.classList.add('hs-play');
    }
    function wrap(i) { return (i + slides.length) % slides.length; }
    function sync() {
        dots.forEach(function (d, i) {
            d.classList.toggle('on', i === current);
            if (i === current) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current');
        });
        [['.prev', -1], ['.next', 1]].forEach(function (a) {
            root.querySelector(a[0] + ' .hs-peek').style.backgroundImage = 'url("' + slides[wrap(current + a[1])].querySelector('img').src + '")';
        });
    }
    function go(target, dir) {
        target = wrap(target);
        if (target === current) return;
        // Klik pantas: siapkan peralihan semasa serta-merta
        running.forEach(function (a) { a.finish(); });
        slides.forEach(function (s) { s.classList.remove('is-leaving'); });
        var from = slides[current], to = slides[target];
        current = target;
        from.classList.remove('is-active', 'hs-play'); from.inert = true;
        to.classList.add('is-active'); to.inert = false;
        if (!reduce) {
            from.classList.add('is-leaving');
            var opt = { duration: 850, easing: 'cubic-bezier(.7,0,.2,1)' };
            var out = from.animate([{ transform: 'none' }, { transform: 'translateY(' + -100 * dir + '%)' }], opt);
            var into = to.animate([{ transform: 'translateY(' + 100 * dir + '%)' }, { transform: 'none' }], opt);
            running = [out, into];
            out.onfinish = function () { if (slides[current] !== from) from.classList.remove('is-leaving'); };
            play(to, 450);
        }
        sync(); schedule();
    }
    function schedule() {
        clearTimeout(timer);
        if (stopped || hovering || focused || document.hidden) return;
        timer = setTimeout(function () { go(current + 1, 1); }, +root.dataset.interval);
    }

    if (!reduce) play(slides[0], 250);
    if (slides.length < 2) return;

    root.querySelector('.prev').addEventListener('click', function () { go(current - 1, -1); });
    root.querySelector('.next').addEventListener('click', function () { go(current + 1, 1); });
    dots.forEach(function (d, i) { d.addEventListener('click', function () { go(i, i > current ? 1 : -1); }); });

    var pause = root.querySelector('.hs-pause');
    function showPause() {
        pause.firstElementChild.className = 'bi ' + (stopped ? 'bi-play-fill' : 'bi-pause-fill');
        pause.setAttribute('aria-label', stopped ? 'Mainkan slaid automatik' : 'Hentikan slaid automatik');
    }
    pause.addEventListener('click', function () { stopped = !stopped; showPause(); schedule(); });
    showPause();

    root.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') go(current - 1, -1);
        if (e.key === 'ArrowRight') go(current + 1, 1);
    });
    // Berhenti seketika semasa tetikus atau fokus papan kekunci berada pada slider
    root.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { hovering = true; schedule(); } });
    root.addEventListener('pointerleave', function () { hovering = false; schedule(); });
    root.addEventListener('focusin', function (e) { focused = e.target.matches(':focus-visible'); schedule(); });
    root.addEventListener('focusout', function () { focused = false; schedule(); });
    document.addEventListener('visibilitychange', schedule);

    // Leret pada telefon
    var x0 = null;
    root.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    root.addEventListener('touchend', function (e) {
        if (x0 === null) return;
        var dx = e.changedTouches[0].clientX - x0; x0 = null;
        if (Math.abs(dx) > 45) go(current + (dx < 0 ? 1 : -1), dx < 0 ? 1 : -1);
    });
    sync(); schedule();
})();
</script>
