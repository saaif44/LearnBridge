/*
 * LearnBridge - Digital Handwriting Practice board
 * ------------------------------------------------
 * Two canvases sit on top of each other:
 *   1. guide canvas  -> writing lines + faded letters (redrawn when mode/item changes)
 *   2. ink canvas    -> what the student writes with finger, stylus or mouse
 *
 * Strokes are stored as arrays of points (0..1 relative to the board size), so
 * we can undo, redraw after a resize, keep separate work for each item, and
 * compare the writing with the faded letters for the trace accuracy score.
 *
 * Plain JavaScript, no library, so it also works without internet.
 */
(function () {
    'use strict';

    const root = document.getElementById('practice-app');
    if (!root) return;

    const cfg = JSON.parse(root.dataset.config);
    const items = cfg.items.length ? cfg.items : ['অ'];
    const isBangla = cfg.language === 'bn';

    const FONT_BN = '"Hind Siliguri", "Noto Sans Bengali", "Nirmala UI", "Vrinda", sans-serif';
    const FONT_EN = '"Poppins", "Century Gothic", "Segoe UI", Arial, sans-serif';
    const FONT = isBangla ? FONT_BN : FONT_EN;

    // ---------- DOM ----------
    const board = root.querySelector('.board');
    const boardWrap = root.querySelector('.board-wrap');
    const guide = root.querySelector('canvas.guide');
    const ink = root.querySelector('canvas.ink');
    const gctx = guide.getContext('2d');
    const ictx = ink.getContext('2d');
    const reference = root.querySelector('.reference');
    const itemsBar = root.querySelector('.items-bar');
    const hint = root.querySelector('.mode-hint');
    const result = root.querySelector('.result');
    const checkBtn = root.querySelector('[data-action="check"]');

    // ---------- State ----------
    const state = {
        mode: 'trace',          // trace | copy | free
        index: 0,               // current item
        color: '#1d4ed8',
        size: 6,
        erasing: false,
        strokes: {},            // { "trace-0": [stroke, ...] } - separate work per mode + item
        redo: [],
        layout: null,
        dpr: Math.min(window.devicePixelRatio || 1, 2),
    };

    const HINTS = {
        trace: 'Trace mode: go over the light grey letters carefully. When you finish, press "Check my writing".',
        copy: 'Copy mode: look at the text in the box and write it on the lines below.',
        free: 'Free writing: no help this time. Write on your own using the lines.',
    };

    const key = () => state.mode + '-' + state.index;
    const strokes = () => (state.strokes[key()] = state.strokes[key()] || []);

    // ---------- Layout ----------
    // Decide how many rows/cells the board has based on the kind of content.
    function computeLayout(width) {
        const type = cfg.contentType;
        const text = items[state.index];
        let rows, cells, rowH;

        if (type === 'letter' || type === 'number' || type === 'stroke') {
            cells = width < 520 ? 3 : (text.length > 2 ? 3 : 5);
            if (type === 'stroke') cells = width < 520 ? 2 : 3;
            const cellW = width / cells;
            rowH = Math.min(cellW, 150);
            rows = width < 520 ? 3 : 3;
        } else {
            cells = 1;
            rowH = width < 520 ? 84 : 112;
            rows = type === 'sentence' ? 3 : 4;
        }

        const pad = 18;
        return { width, rows, cells, rowH, pad, height: rows * rowH + pad * 2 };
    }

    function sizeCanvases() {
        const width = board.clientWidth;
        state.layout = computeLayout(width);
        board.style.height = state.layout.height + 'px';

        [guide, ink].forEach(c => {
            c.width = Math.round(width * state.dpr);
            c.height = Math.round(state.layout.height * state.dpr);
        });
        gctx.setTransform(state.dpr, 0, 0, state.dpr, 0, 0);
        ictx.setTransform(state.dpr, 0, 0, state.dpr, 0, 0);
    }

    // ---------- Text metrics ----------
    function fontFor(px) { return '600 ' + px + 'px ' + FONT; }

    // Find a font size whose glyph height fits the "writing band" of the row.
    function fitFont(text, maxWidth, bandHeight) {
        let size = bandHeight * 1.2;
        gctx.font = fontFor(size);
        const sample = isBangla ? 'ক' : 'H';
        const asc = gctx.measureText(sample).actualBoundingBoxAscent || size * 0.7;
        size = size * (bandHeight / asc);
        gctx.font = fontFor(size);
        // use the real ink width (some Bangla letters stick out past the advance width)
        const m = gctx.measureText(text);
        const w = Math.max(m.width, (m.actualBoundingBoxLeft || 0) + (m.actualBoundingBoxRight || 0));
        if (w > maxWidth) size = size * (maxWidth / w);
        return size;
    }

    // Returns the guide line positions for one row starting at y.
    function rowLines(y, h) {
        if (isBangla) {
            // Bangla: matra (head line) + base line, plus a dashed middle helper
            return { top: y + h * 0.10, matra: y + h * 0.26, mid: y + h * 0.53, base: y + h * 0.80, bottom: y + h * 0.95 };
        }
        // English four-line notebook: red - blue - blue - red
        return { l1: y + h * 0.12, l2: y + h * 0.37, l3: y + h * 0.62, l4: y + h * 0.87 };
    }

    // ---------- Drawing the guide ----------
    function drawGuide() {
        const L = state.layout;
        const W = L.width;
        gctx.clearRect(0, 0, W, L.height);
        const text = items[state.index];

        for (let r = 0; r < L.rows; r++) {
            const y = L.pad + r * L.rowH;
            const lines = rowLines(y, L.rowH);
            drawRowLines(lines, W);

            if (L.cells > 1) {
                // vertical cell dividers for single letters
                gctx.strokeStyle = '#cbd5e1';
                gctx.lineWidth = 1;
                gctx.setLineDash([4, 5]);
                for (let c = 1; c < L.cells; c++) {
                    const x = (W / L.cells) * c;
                    gctx.beginPath();
                    gctx.moveTo(x, y + L.rowH * 0.06);
                    gctx.lineTo(x, y + L.rowH * 0.96);
                    gctx.stroke();
                }
                gctx.setLineDash([]);
            }

            if (state.mode === 'trace') drawTraceText(text, y, r);
            if (state.mode === 'copy' && r === 0 && L.cells > 1) drawModelLetter(text, y);
        }
    }

    function drawRowLines(l, W) {
        gctx.lineWidth = 1.2;
        if (isBangla) {
            line(l.matra, W, '#ef4444', []);        // head line in red, like school copy books
            line(l.base, W, '#3b82f6', []);
            line(l.mid, W, '#cbd5e1', [6, 6]);
            line(l.bottom, W, '#e2e8f0', [2, 6]);
        } else {
            line(l.l1, W, '#ef4444', []);
            line(l.l2, W, '#60a5fa', []);
            line(l.l3, W, '#60a5fa', []);
            line(l.l4, W, '#ef4444', []);
        }
    }

    function line(y, W, color, dash) {
        gctx.strokeStyle = color;
        gctx.setLineDash(dash);
        gctx.beginPath();
        gctx.moveTo(8, y);
        gctx.lineTo(W - 8, y);
        gctx.stroke();
        gctx.setLineDash([]);
    }

    // Where the faded text goes. Used both for drawing and for scoring.
    function textPlacements() {
        const L = state.layout;
        const text = items[state.index];
        const out = [];

        for (let r = 0; r < L.rows; r++) {
            const y = L.pad + r * L.rowH;
            const l = rowLines(y, L.rowH);
            const band = isBangla ? (l.base - l.matra) * 1.0 : (l.l3 - l.l1);
            const baseY = isBangla ? l.base : l.l3;

            if (L.cells > 1) {
                const cellW = L.width / L.cells;
                const size = fitFont(text, cellW * 0.8, band);
                for (let c = 0; c < L.cells; c++) {
                    out.push({ text, x: cellW * c + cellW / 2, y: baseY, size, align: 'center', row: r, cell: c });
                }
            } else {
                const size = fitFont(text, L.width - 60, band);
                out.push({ text, x: 30, y: baseY, size, align: 'left', row: r, cell: 0 });
            }
        }
        return out;
    }

    function drawTraceText() {
        textPlacements().forEach(p => {
            gctx.font = fontFor(p.size);
            gctx.textAlign = p.align;
            gctx.textBaseline = 'alphabetic';
            // first cell / first row is a little darker as the model to look at
            const isModel = p.row === 0 && p.cell === 0;
            gctx.fillStyle = isModel ? 'rgba(0, 40, 91, 0.55)' : 'rgba(148, 163, 184, 0.38)';
            gctx.fillText(p.text, p.x, p.y);
            // dotted outline makes it feel like a tracing worksheet
            gctx.setLineDash([2, 3]);
            gctx.lineWidth = 1;
            gctx.strokeStyle = isModel ? 'rgba(0, 40, 91, 0.6)' : 'rgba(100, 116, 139, 0.55)';
            gctx.strokeText(p.text, p.x, p.y);
            gctx.setLineDash([]);
        });
    }

    function drawModelLetter() {
        const p = textPlacements()[0];
        gctx.font = fontFor(p.size);
        gctx.textAlign = p.align;
        gctx.fillStyle = 'rgba(0, 40, 91, 0.75)';
        gctx.fillText(p.text, p.x, p.y);
    }

    // ---------- Ink ----------
    function redrawInk() {
        const L = state.layout;
        ictx.clearRect(0, 0, L.width, L.height);
        strokes().forEach(s => paintStroke(ictx, s, L.width, L.height));
    }

    function paintStroke(ctx, s, W, H, widthBoost) {
        if (!s.pts.length) return;
        ctx.save();
        ctx.globalCompositeOperation = s.erase ? 'destination-out' : 'source-over';
        ctx.strokeStyle = s.color;
        ctx.fillStyle = s.color;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        const scale = W / s.w; // pen size scales with the board
        const pts = s.pts.map(p => [p[0] * W, p[1] * H, p[2]]);
        const base = (s.erase ? s.size * 3 : s.size) * scale + (widthBoost || 0);

        if (pts.length === 1) {
            ctx.beginPath();
            ctx.arc(pts[0][0], pts[0][1], base / 2, 0, Math.PI * 2);
            ctx.fill();
        } else {
            // smooth curve through mid points; width follows stylus pressure
            for (let i = 1; i < pts.length; i++) {
                const a = pts[i - 1], b = pts[i];
                const prevMid = i > 1 ? mid(pts[i - 2], a) : a;
                const m = mid(a, b);
                ctx.lineWidth = base * (0.65 + 0.7 * (b[2] || 0.5));
                ctx.beginPath();
                ctx.moveTo(prevMid[0], prevMid[1]);
                ctx.quadraticCurveTo(a[0], a[1], m[0], m[1]);
                ctx.stroke();
            }
            const last = pts[pts.length - 1];
            const lm = mid(pts[pts.length - 2], last);
            ctx.beginPath();
            ctx.moveTo(lm[0], lm[1]);
            ctx.lineTo(last[0], last[1]);
            ctx.stroke();
        }
        ctx.restore();
    }

    function mid(a, b) { return [(a[0] + b[0]) / 2, (a[1] + b[1]) / 2, b[2]]; }

    // ---------- Pointer input (mouse, finger, stylus all use pointer events) ----------
    let current = null;

    function point(e) {
        const rect = ink.getBoundingClientRect();
        let pressure = e.pressure;
        if (e.pointerType !== 'pen' || !pressure) pressure = 0.5;
        return [(e.clientX - rect.left) / rect.width, (e.clientY - rect.top) / rect.height, pressure];
    }

    ink.addEventListener('pointerdown', e => {
        if (e.button > 0) return;
        e.preventDefault();
        ink.setPointerCapture(e.pointerId);
        current = { color: state.color, size: state.size, erase: state.erasing, w: state.layout.width, pts: [point(e)] };
        strokes().push(current);
        state.redo = [];
        hideResult();
        redrawInk();
    });

    ink.addEventListener('pointermove', e => {
        if (!current) return;
        e.preventDefault();
        // getCoalescedEvents gives every point the stylus reported, so fast strokes stay smooth
        const evs = e.getCoalescedEvents ? e.getCoalescedEvents() : [e];
        evs.forEach(ev => current.pts.push(point(ev)));
        redrawInk();
    });

    const end = () => { current = null; };
    ink.addEventListener('pointerup', end);
    ink.addEventListener('pointercancel', end);
    ink.addEventListener('contextmenu', e => e.preventDefault());

    // ---------- Trace accuracy ("Check my writing") ----------
    /*
     * Idea: draw the target letters into an off-screen canvas as a mask and
     * draw the student's strokes into another one. Then count pixels:
     *   precision = how much of the ink stays inside the letter shape (with some tolerance)
     *   coverage  = how much of the letter shape was actually traced
     * Final score = 55% precision + 45% coverage. All done in the browser.
     */
    function checkAccuracy() {
        const list = strokes().filter(s => !s.erase);
        if (!list.length) {
            showResult(0, 0, 0, 'Write something first, then press check.');
            return;
        }

        const L = state.layout;
        const S = 0.5; // half resolution is accurate enough and much faster
        const W = Math.round(L.width * S), H = Math.round(L.height * S);
        const tolerance = Math.max(6, L.rowH * 0.06);

        const zone = offscreen(W, H);   // letter shape + tolerance
        const shape = offscreen(W, H);  // exact letter shape
        const user = offscreen(W, H);   // ink as written
        const wide = offscreen(W, H);   // ink made thicker (for coverage)

        textPlacements().forEach(p => {
            [zone, shape].forEach(c => {
                c.ctx.save();
                c.ctx.scale(S, S);
                c.ctx.font = fontFor(p.size);
                c.ctx.textAlign = p.align;
                c.ctx.fillStyle = '#000';
                c.ctx.fillText(p.text, p.x, p.y);
                if (c === zone) {
                    c.ctx.lineWidth = tolerance * 2;
                    c.ctx.lineJoin = 'round';
                    c.ctx.strokeStyle = '#000';
                    c.ctx.strokeText(p.text, p.x, p.y);
                }
                c.ctx.restore();
            });
        });

        // replay strokes including erasers so the result matches the screen
        strokes().forEach(s => {
            paintStroke(user.ctx, s, W, H);
            paintStroke(wide.ctx, s, W, H, tolerance * 1.6 * S);
        });

        const z = zone.ctx.getImageData(0, 0, W, H).data;
        const sh = shape.ctx.getImageData(0, 0, W, H).data;
        const u = user.ctx.getImageData(0, 0, W, H).data;
        const wd = wide.ctx.getImageData(0, 0, W, H).data;

        let inkTotal = 0, inkInside = 0, shapeTotal = 0, shapeCovered = 0;
        for (let i = 3; i < z.length; i += 4) {
            if (u[i] > 40) { inkTotal++; if (z[i] > 40) inkInside++; }
            if (sh[i] > 100) { shapeTotal++; if (wd[i] > 40) shapeCovered++; }
        }

        const precision = inkTotal ? inkInside / inkTotal : 0;
        const coverage = shapeTotal ? shapeCovered / shapeTotal : 0;
        const score = Math.round((precision * 0.55 + coverage * 0.45) * 100);

        let msg;
        if (score >= 85) msg = 'Excellent! Your letters follow the shape very well.';
        else if (score >= 70) msg = 'Good work. Try to cover every part of the letter.';
        else if (score >= 50) msg = 'Not bad. Go slower and stay on the grey lines.';
        else msg = 'Keep practising - trace slowly over the light letters.';

        if (coverage < 0.45 && precision > 0.7) msg = 'Neat, but some letters are not finished. Trace all the boxes.';

        showResult(score, precision, coverage, msg);
        markDone(score);
    }

    function offscreen(w, h) {
        const c = document.createElement('canvas');
        c.width = w; c.height = h;
        return { c, ctx: c.getContext('2d', { willReadFrequently: true }) };
    }

    function showResult(score, precision, coverage, msg) {
        result.classList.add('show');
        result.querySelector('.score-ring').style.setProperty('--p', score);
        result.querySelector('.score-ring span').textContent = score + '%';
        const stars = score >= 85 ? 5 : score >= 70 ? 4 : score >= 55 ? 3 : score >= 35 ? 2 : score > 0 ? 1 : 0;
        result.querySelector('.stars').textContent = '★'.repeat(stars) + '☆'.repeat(5 - stars);
        result.querySelector('.msg').textContent = msg;
        result.querySelector('.detail').textContent = score
            ? `Stayed on the letter: ${Math.round(precision * 100)}%  ·  Letter covered: ${Math.round(coverage * 100)}%`
            : '';
    }

    function hideResult() { result.classList.remove('show'); }

    // ---------- Progress kept on this device (no login needed) ----------
    const STORE = 'lb_handwriting_progress';

    function loadProgress() {
        try { return JSON.parse(localStorage.getItem(STORE)) || {}; } catch (e) { return {}; }
    }

    function saveProgress(p) {
        try { localStorage.setItem(STORE, JSON.stringify(p)); } catch (e) { /* private mode */ }
    }

    function today() { return new Date().toISOString().slice(0, 10); }

    function markDone(score) {
        const p = loadProgress();
        const t = today();
        if (p.lastDay !== t) {
            const yesterday = new Date(Date.now() - 864e5).toISOString().slice(0, 10);
            p.streak = p.lastDay === yesterday ? (p.streak || 0) + 1 : 1;
            p.lastDay = t;
        }
        p.sessions = (p.sessions || 0) + 1;
        if (typeof score === 'number') p.best = Math.max(p.best || 0, score);
        p.done = p.done || {};
        p.done[cfg.sheetKey + ':' + state.index] = true;
        saveProgress(p);
        renderProgress();

        // tell the server once per item so admins can see which sheets are popular
        if (cfg.doneUrl && !markDone.sent[state.index]) {
            markDone.sent[state.index] = true;
            fetch(cfg.doneUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' } }).catch(() => {});
        }
    }
    markDone.sent = {};

    function renderProgress() {
        const p = loadProgress();
        const set = (sel, v) => { const el = root.querySelector(sel); if (el) el.textContent = v; };
        set('[data-streak]', p.streak || 0);
        set('[data-sessions]', p.sessions || 0);
        set('[data-best]', (p.best || 0) + '%');
        itemsBar && itemsBar.querySelectorAll('button').forEach((b, i) => {
            b.classList.toggle('done', !!(p.done && p.done[cfg.sheetKey + ':' + i]));
        });
    }

    // ---------- UI wiring ----------
    function render() {
        sizeCanvases();
        drawGuide();
        redrawInk();
        boardWrap.classList.toggle('copy', state.mode === 'copy');
        reference.querySelector('.ref-text').textContent = items[state.index];
        reference.querySelector('.ref-text').style.fontFamily = FONT;
        hint.textContent = HINTS[state.mode];
        checkBtn.style.display = state.mode === 'trace' ? '' : 'none';
        root.querySelectorAll('.modes button').forEach(b => b.classList.toggle('on', b.dataset.mode === state.mode));
        itemsBar && itemsBar.querySelectorAll('button').forEach((b, i) => b.classList.toggle('on', i === state.index));
        const counter = root.querySelector('[data-counter]');
        if (counter) counter.textContent = (state.index + 1) + ' / ' + items.length;
        hideResult();
    }

    root.querySelectorAll('.modes button').forEach(b => b.addEventListener('click', () => {
        state.mode = b.dataset.mode;
        render();
    }));

    if (itemsBar) {
        items.forEach((t, i) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.textContent = t.length > 14 ? t.slice(0, 12) + '…' : t;
            b.title = t;
            b.style.fontFamily = FONT;
            b.addEventListener('click', () => { state.index = i; render(); });
            itemsBar.appendChild(b);
        });
    }

    root.querySelectorAll('.swatch').forEach(s => s.addEventListener('click', () => {
        state.color = s.dataset.color;
        state.erasing = false;
        root.querySelectorAll('.swatch').forEach(x => x.classList.toggle('on', x === s));
        root.querySelector('[data-action="eraser"]').classList.remove('on');
        board.classList.remove('erasing');
    }));

    root.querySelector('.size-range').addEventListener('input', e => { state.size = +e.target.value; });

    const actions = {
        eraser(btn) {
            state.erasing = !state.erasing;
            btn.classList.toggle('on', state.erasing);
            board.classList.toggle('erasing', state.erasing);
        },
        undo() {
            const s = strokes().pop();
            if (s) state.redo.push(s);
            redrawInk();
        },
        redo() {
            const s = state.redo.pop();
            if (s) strokes().push(s);
            redrawInk();
        },
        clear() {
            // clear only the writing, keep the guide
            state.strokes[key()] = [];
            state.redo = [];
            redrawInk();
            hideResult();
        },
        reset() {
            // reset the whole sheet: every item, every mode, back to trace + first item
            if (!confirm('Reset the whole practice sheet? All writing on this page will be removed.')) return;
            state.strokes = {};
            state.redo = [];
            state.index = 0;
            state.mode = 'trace';
            render();
        },
        check() { checkAccuracy(); },
        done() {
            markDone();
            toast('Saved! Great practice today.');
        },
        next() {
            if (state.index < items.length - 1) {
                state.index++;
                render();
            } else if (cfg.nextUrl) {
                window.location = cfg.nextUrl;
            } else {
                toast('You finished every item on this sheet!');
            }
        },
        prev() {
            if (state.index > 0) { state.index--; render(); }
        },
        download() {
            // merge guide + ink on a white background and save as PNG
            const L = state.layout;
            const out = document.createElement('canvas');
            out.width = guide.width; out.height = guide.height;
            const c = out.getContext('2d');
            c.fillStyle = '#fff';
            c.fillRect(0, 0, out.width, out.height);
            c.drawImage(guide, 0, 0);
            c.drawImage(ink, 0, 0);
            const a = document.createElement('a');
            a.download = 'learnbridge-practice-' + today() + '.png';
            a.href = out.toDataURL('image/png');
            a.click();
        },
        focus(btn) {
            document.body.classList.toggle('focus');
            btn.classList.toggle('on');
            setTimeout(render, 50);
        },
    };

    root.querySelectorAll('[data-action]').forEach(btn => {
        btn.addEventListener('click', () => actions[btn.dataset.action] && actions[btn.dataset.action](btn));
    });

    // keyboard shortcuts for desktop: Ctrl+Z / Ctrl+Y
    document.addEventListener('keydown', e => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'z') { e.preventDefault(); actions.undo(); }
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'y') { e.preventDefault(); actions.redo(); }
    });

    function toast(text) {
        let t = document.querySelector('.lb-toast');
        if (!t) {
            t = document.createElement('div');
            t.className = 'lb-toast';
            t.style.cssText = 'position:fixed;left:50%;bottom:24px;transform:translateX(-50%);background:#00285b;color:#fff;padding:12px 20px;border-radius:10px;z-index:99;font-weight:600;box-shadow:0 8px 24px rgba(0,0,0,.2);transition:opacity .3s';
            document.body.appendChild(t);
        }
        t.textContent = text;
        t.style.opacity = '1';
        clearTimeout(toast.timer);
        toast.timer = setTimeout(() => { t.style.opacity = '0'; }, 2200);
    }

    // redraw on resize / rotation (strokes are relative so they scale with the board)
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(render, 150);
    });

    // wait for the web font so the faded letters use the right shape
    const start = () => { render(); renderProgress(); };
    if (document.fonts && document.fonts.ready) {
        document.fonts.load('600 40px ' + FONT, items[0]).catch(() => {}).finally(() => document.fonts.ready.then(start));
    } else {
        start();
    }

    // expose for debugging in the browser console during the demo
    window.LBPractice = { state, checkAccuracy };
})();
