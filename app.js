(function () {
    'use strict';

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ----- 1. Hintergrund: schwebende Punkte mit Verbindungslinien -----
    function startBackground(canvas) {
        const ctx = canvas.getContext('2d');
        let w = 0;
        let h = 0;
        let dots = [];

        function resize() {
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            w = window.innerWidth;
            h = window.innerHeight;
            canvas.width = w * dpr;
            canvas.height = h * dpr;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            // Anzahl abhängig von der Bildschirmfläche (weniger auf dem Handy)
            const count = Math.min(90, Math.floor((w * h) / 18000));
            dots = Array.from({ length: count }, () => ({
                x: Math.random() * w,
                y: Math.random() * h,
                vx: (Math.random() - 0.5) * 0.4,
                vy: (Math.random() - 0.5) * 0.4,
                r: Math.random() * 1.6 + 0.8
            }));
        }

        function draw() {
            ctx.clearRect(0, 0, w, h);

            for (const d of dots) {
                if (!reduceMotion) {
                    d.x += d.vx;
                    d.y += d.vy;
                    if (d.x < 0 || d.x > w) d.vx *= -1;
                    if (d.y < 0 || d.y > h) d.vy *= -1;
                }
                ctx.beginPath();
                ctx.arc(d.x, d.y, d.r, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(0, 243, 255, 0.55)';
                ctx.fill();
            }

            for (let i = 0; i < dots.length; i++) {
                for (let j = i + 1; j < dots.length; j++) {
                    const a = dots[i];
                    const b = dots[j];
                    const dist = Math.hypot(a.x - b.x, a.y - b.y);
                    if (dist < 150) {
                        ctx.strokeStyle = 'rgba(77, 127, 255, ' + (0.25 * (1 - dist / 150)) + ')';
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        ctx.moveTo(a.x, a.y);
                        ctx.lineTo(b.x, b.y);
                        ctx.stroke();
                    }
                }
            }

            if (!reduceMotion) {
                requestAnimationFrame(draw);
            }
        }

        resize();
        draw();
        window.addEventListener('resize', function () {
            resize();
            if (reduceMotion) draw();
        });
    }

    // ----- 2. Tippeffekt für Untertitel -----
    function typewriter(el) {
        if (reduceMotion) return;
        const text = el.textContent.trim();
        el.textContent = '';
        el.classList.add('typing');
        let i = 0;
        const timer = setInterval(function () {
            i++;
            el.textContent = text.slice(0, i);
            if (i >= text.length) {
                clearInterval(timer);
                el.classList.remove('typing');
            }
        }, 45);
    }

    // ----- 3. Meldungen automatisch ausblenden -----
    function initToasts() {
        document.querySelectorAll('.toast').forEach(function (t, i) {
            setTimeout(function () {
                t.classList.add('is-hiding');
                setTimeout(function () { t.remove(); }, 450);
            }, 3500 + i * 300);
        });
    }

    // ----- 4. Abschnitte beim Scrollen einblenden -----
    function initReveal() {
        const items = document.querySelectorAll('[data-reveal]');
        if (!('IntersectionObserver' in window)) {
            items.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }
        const io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) {
                    en.target.classList.add('is-visible');
                    io.unobserve(en.target);
                }
            });
        }, { threshold: 0.12 });
        items.forEach(function (el) { io.observe(el); });
    }

    // ----- 5. Login: Rolle wählen füllt den Benutzernamen -----
    function initLogin() {
        const form = document.getElementById('loginForm');
        if (!form) return;
        const user = document.getElementById('username');
        const pass = document.getElementById('password');
        const options = document.querySelectorAll('[data-fill-user]');

        user.focus();
        options.forEach(function (btn) {
            btn.addEventListener('click', function () {
                user.value = btn.dataset.fillUser;
                pass.value = '';
                pass.focus();
                options.forEach(function (b) {
                    b.classList.toggle('selected', b === btn);
                });
            });
        });
    }

    // ----- 6. Farbe der Zahlenfelder passt sich dem Wert an -----
    function initScoreInputs() {
        document.addEventListener('input', function (e) {
            const el = e.target;
            if (!el.matches || !el.matches('input.num')) return;
            let v = parseInt(el.value, 10);
            if (isNaN(v)) return;
            v = Math.min(10, Math.max(1, v));
            el.className = el.className.replace(/\bscore-\d+\b/, 'score-' + v);
        });
    }

    // ----- 7. Enter in der Tabelle speichert die aktuelle Zeile -----
    function initEnterSaves() {
        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter' || !e.target.matches || !e.target.matches('.board input.num')) return;
            e.preventDefault();
            const row = e.target.closest('tr');
            const save = row && row.querySelector('button[name="update"]');
            if (save) save.click();
        });
    }

    // ----- 8. Nachfrage vor dem Löschen -----
    function initConfirm() {
        document.addEventListener('click', function (e) {
            const btn = e.target.closest ? e.target.closest('[data-confirm]') : null;
            if (btn && !window.confirm(btn.dataset.confirm)) {
                e.preventDefault();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.querySelector('.bg-canvas');
        if (canvas) startBackground(canvas);

        document.querySelectorAll('[data-typewriter]').forEach(typewriter);

        initToasts();
        initReveal();
        initLogin();
        initScoreInputs();
        initEnterSaves();
        initConfirm();
    });
})();
