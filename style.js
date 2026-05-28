/*
============================================================
  STYLE.JS — Interaksi UI (partikel, toggle, strength, dll)
  Digunakan bersama oleh semua halaman
============================================================
*/
(function() {
    'use strict';

    // ─── Partikel Latar Belakang ──────────────────────────
    var canvas = document.getElementById('particles-canvas');
    if (canvas) {
        var ctx = canvas.getContext('2d');
        var particles = [];
        var COUNT = 50;
        var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function resize() {
            canvas.width  = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        resize();
        window.addEventListener('resize', resize);

        // Inisialisasi partikel
        for (var i = 0; i < COUNT; i++) {
            particles.push({
                x:  Math.random() * canvas.width,
                y:  Math.random() * canvas.height,
                r:  Math.random() * 1.5 + 0.4,
                dx: (Math.random() - 0.5) * 0.3,
                dy: (Math.random() - 0.5) * 0.3,
                o:  Math.random() * 0.4 + 0.1
            });
        }

        function draw() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            for (var i = 0; i < particles.length; i++) {
                var p = particles[i];

                // Gerakkan partikel (kecuali reduced motion aktif)
                if (!prefersReduced) {
                    p.x += p.dx;
                    p.y += p.dy;
                    if (p.x < 0)             p.x = canvas.width;
                    if (p.x > canvas.width)  p.x = 0;
                    if (p.y < 0)             p.y = canvas.height;
                    if (p.y > canvas.height) p.y = 0;
                }

                ctx.beginPath();
                ctx.arc(p.x, p.y, Math.max(0.1, p.r), 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(45,212,160,' + p.o + ')';
                ctx.fill();
            }

            // Garis koneksi antar partikel berdekatan
            for (var i = 0; i < particles.length; i++) {
                for (var j = i + 1; j < particles.length; j++) {
                    var dx   = particles[i].x - particles[j].x;
                    var dy   = particles[i].y - particles[j].y;
                    var dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 120) {
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.strokeStyle = 'rgba(45,212,160,' + (0.06 * (1 - dist / 120)) + ')';
                        ctx.lineWidth = 0.5;
                        ctx.stroke();
                    }
                }
            }

            requestAnimationFrame(draw);
        }
        draw();
    }

    // ─── Efek Fokus pada Input ────────────────────────────
    document.querySelectorAll('.fi').forEach(function(inp) {
        inp.addEventListener('focus', function() {
            this.closest('.fi-wrap').classList.add('focused');
        });
        inp.addEventListener('blur', function() {
            this.closest('.fi-wrap').classList.remove('focused');
        });
    });

    // ─── Toggle Visibilitas Password ──────────────────────
    document.querySelectorAll('.pw-toggle').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var targetId = this.getAttribute('data-target');
            var input    = document.getElementById(targetId);
            if (!input) return;

            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';

            this.querySelector('.eye-open').style.display   = show ? 'none'  : 'block';
            this.querySelector('.eye-closed').style.display  = show ? 'block' : 'none';
            this.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            input.focus();
        });
    });

    // ─── Indikator Kekuatan Password ─────────────────────
    var regPw    = document.getElementById('reg-pw');
    var strInner = document.getElementById('str-inner');
    var strText  = document.getElementById('str-text');
    var strBar   = document.getElementById('str-bar');

    if (regPw && strInner) {
        regPw.addEventListener('input', function() {
            var val   = this.value;
            var score = 0;

            if (val.length >= 6)            score++;
            if (val.length >= 10)           score++;
            if (/[A-Z]/.test(val))          score++;
            if (/[0-9]/.test(val))          score++;
            if (/[^A-Za-z0-9]/.test(val))   score++;

            var levels = [
                { w: '0%',   c: 'transparent', t: '\u00a0',       tc: 'var(--fg-muted)' },
                { w: '20%',  c: '#f87171',      t: 'Sangat lemah',  tc: '#f87171' },
                { w: '40%',  c: '#fb923c',      t: 'Lemah',         tc: '#fb923c' },
                { w: '60%',  c: '#fbbf24',      t: 'Cukup',         tc: '#fbbf24' },
                { w: '80%',  c: '#34d399',      t: 'Kuat',          tc: '#34d399' },
                { w: '100%', c: '#2dd4a0',      t: 'Sangat kuat',   tc: '#2dd4a0' }
            ];

            var lvl = val.length === 0 ? levels[0] : levels[Math.min(score, 5)];
            strInner.style.width      = lvl.w;
            strInner.style.background = lvl.c;
            strText.textContent       = lvl.t;
            strText.style.color       = lvl.tc;
            strBar.style.opacity      = val.length === 0 ? '0' : '1';
        });
    }

    // ─── Loading State pada Submit ────────────────────────
    document.querySelectorAll('form[id]').forEach(function(form) {
        var btn = form.querySelector('.btn-primary');
        if (!btn) return;

        form.addEventListener('submit', function() {
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            btn.classList.add('loading');
        });
    });

})();