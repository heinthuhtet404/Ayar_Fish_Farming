document.addEventListener('DOMContentLoaded', () => {
    const $ = (s, r = document) => r.querySelector(s),
          $$ = (s, r = document) => [...r.querySelectorAll(s)];

    // ---- Mobile menu ----
    const mb = $('#mb'),
          nav = $('#nav');
    if (mb) mb.onclick = () => {
        const o = nav.classList.toggle('open');
        mb.setAttribute('aria-expanded', o)
    };

    // ---- Dropdown ----
    $$('.dd>button').forEach(b => b.onclick = e => {
        e.stopPropagation();
        b.parentElement.classList.toggle('open')
    });
    document.onclick = e => {
        $$('.dd.open').forEach(d => {
            if (!d.contains(e.target)) d.classList.remove('open')
        })
    };

    // ---- TOC generation + Layout auto-adjust ----
    const prose = $('.prose'),
          toc = $('#toc'),
          layout = $('.layout');

    if (prose && toc && layout) {
        const hs = $$('h2,h3', prose);
        const hasHeadings = hs.length > 2;

        if (hasHeadings) {
            // ✅ Headings 3+ → TOC ဖန်တီး + has-toc class
            toc.removeAttribute('hidden');
            toc.innerHTML = '<b>ဤစာမျက်နှာတွင်</b>';

            hs.forEach((h, i) => {
                h.id = h.id || 's' + i;
                const a = document.createElement('a');
                a.href = '#' + h.id;
                a.textContent = h.textContent;
                if (h.tagName === 'H3') a.className = 'l3';
                toc.appendChild(a);
            });

            const b = $('b', toc);
            if (b) b.onclick = () => toc.classList.toggle('open');

            // Active link highlight on scroll
            const io = new IntersectionObserver(es => es.forEach(en => {
                if (en.isIntersecting) {
                    $$('a', toc).forEach(a => a.classList.toggle('cur', a.hash === '#' + en.target.id))
                }
            }), { rootMargin: '-80px 0px -70% 0px' });
            hs.forEach(h => io.observe(h));

            // Layout: has-toc
            layout.classList.remove('no-toc', 'solo');
            layout.classList.add('has-toc');
        } else {
            // ❌ Headings < 3 → aside ဖျောက် + no-toc
            toc.setAttribute('hidden', '');
            toc.innerHTML = '';
            layout.classList.remove('has-toc', 'solo');
            layout.classList.add('no-toc');
        }

        // Reading time
        const m = $('#rt');
        if (m) {
            const n = prose.textContent.length;
            m.textContent = 'ဖတ်ချိန် ခန့်မှန်း ' + Math.max(1, Math.round(n / 900)) + ' မိနစ်';
        }
    }

    // ---- Progress + Back to top ----
    const pg = $('#prog'),
          tp = $('#top');
    addEventListener('scroll', () => {
        const h = document.documentElement,
              p = h.scrollTop / (h.scrollHeight - h.clientHeight || 1);
        if (pg) pg.style.width = (p * 100) + '%';
        if (tp) tp.style.display = h.scrollTop > 700 ? 'block' : 'none'
    }, { passive: true });
    if (tp) tp.onclick = () => scrollTo({ top: 0 });

    // ---- Font size ----
    let fs = +localStorage.getItem('fs') || 18;
    const set = v => {
        fs = Math.min(24, Math.max(16, v));
        document.documentElement.style.setProperty('--fs', fs + 'px');
        try { localStorage.setItem('fs', fs) } catch (e) { }
    };
    set(fs);
    $$('[data-fs]').forEach(b => b.onclick = () => set(fs + (+b.dataset.fs)));

    // ---- Close nav on link click ----
    const nav3 = document.getElementById('nav');
    if (nav3) nav3.addEventListener('click', e => {
        if (e.target.closest('a')) nav3.classList.remove('open')
    });

    // ---- Scroll reveal ----
    if ('IntersectionObserver' in window) {
        const io2 = new IntersectionObserver(es => es.forEach(en => {
            if (en.isIntersecting) {
                en.target.classList.add('in');
                io2.unobserve(en.target)
            }
        }), { threshold: .06, rootMargin: '0px 0px -6% 0px' });

        document.querySelectorAll('.cat,.path a,.sp a,.card,.gal figure,.rel a,.person,.stats div,.facts div')
            .forEach(el => {
                el.classList.add('rv');
                io2.observe(el)
            });
    }
});