/**
 * FacebookEDU — Single Lean Client Script
 * Handles: BN/EN toggle, Before/After slider, FAQ accordion, Course filter,
 * and Realistic Walnut Soroban (Bangla numerals, ৪+৫=৯ formula, wood click + clear English voice).
 */
(() => {
  'use strict';

  const BN = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
  const toBn = (v) => String(v).replace(/\d/g, (d) => BN[+d]);
  const isBn = () => document.documentElement.lang !== 'en';
  const fmt = (v) => (isBn() ? toBn(v) : String(v));

  // 1. Instant Bilingual (BN <-> EN) Toggle with Cookie Persistence
  const langBtn = document.getElementById('langToggle');
  if (langBtn) {
    langBtn.addEventListener('click', () => {
      const next = (langBtn.dataset.lang || 'bn') === 'bn' ? 'en' : 'bn';
      const dict = window.FBEDU_I18N?.[next];
      if (!dict) return;
      document.documentElement.lang = next;
      document.body.className = `lang-${next}`;
      langBtn.dataset.lang = next;
      document.querySelectorAll('[data-i18n]').forEach((el) => {
        const k = el.dataset.i18n;
        if (dict[k] !== undefined) el.textContent = dict[k];
      });
      document.cookie = `fbedu_lang=${next}; path=/; max-age=31536000; SameSite=Lax`;
      document.dispatchEvent(new CustomEvent('fbedu:lang'));
    });
  }

  // 2. Before / After Handwriting Slider
  const baWrap = document.getElementById('handwritingCompare');
  const baInput = document.getElementById('baRangeInput');
  if (baWrap && baInput) {
    const sync = (v) => baWrap.style.setProperty('--pos', `${Math.max(6, Math.min(94, +v))}%`);
    baInput.addEventListener('input', (e) => sync(e.target.value));
    sync(baInput.value || 50);
  }

  // 3. FAQ Accordion & Course Category Filter
  document.querySelectorAll('.faq-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const open = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!open));
      const panel = document.getElementById(btn.getAttribute('aria-controls'));
      if (panel) panel.hidden = open;
    });
  });

  document.querySelectorAll('[data-filter]').forEach((pill) => {
    pill.addEventListener('click', () => {
      document.querySelectorAll('[data-filter]').forEach((b) => b.classList.remove('active'));
      pill.classList.add('active');
      const cat = pill.dataset.filter;
      document.querySelectorAll('[data-course-cat]').forEach((card) => {
        card.style.display = cat === 'all' || card.dataset.courseCat === cat ? '' : 'none';
      });
    });
  });

  // 3b. Admission Form: toggle TrxID field cleanly when bKash/Nagad is chosen
  const paySel = document.getElementById('paymentMethod');
  const trxWrap = document.getElementById('trxFieldWrap');
  if (paySel && trxWrap) {
    const syncPay = () => {
      const needsTrx = paySel.value !== 'pay_later';
      trxWrap.hidden = !needsTrx;
      const inp = trxWrap.querySelector('input');
      if (inp) inp.required = needsTrx;
    };
    paySel.addEventListener('change', syncPay);
    syncPay();
  }

  // 4. Realistic Walnut Soroban Abacus (Wood Click + Clear English Voice + Bangla Formula)
  const soro = document.getElementById('sorobanWidget');
  if (!soro) return;

  const readout = document.getElementById('sorobanReadout');
  const formula = document.getElementById('sorobanFormulaExpr');
  const targetEl = document.getElementById('sorobanTargetBadge');
  const soundBtn = document.getElementById('sorobanSoundBtn');
  const resetBtn = document.getElementById('sorobanReset');
  const rods = [...soro.querySelectorAll('.rod')];
  const state = rods.map(() => ({ h: 0, e: 0 }));

  let mode = 'voice'; // 'voice' | 'click' | 'mute'
  let ctx = null;
  let target = null;
  let prev = 0;

  const sum = () => rods.reduce((t, r, i) => t + (state[i].h * 5 + state[i].e) * (+r.dataset.place || 1), 0);

  const clickSfx = (win) => {
    if (mode === 'mute') return;
    try {
      const AC = window.AudioContext || window.webkitAudioContext;
      if (!AC) return;
      ctx = ctx || new AC();
      if (ctx.state === 'suspended') ctx.resume();
      const now = ctx.currentTime;
      const notes = win ? [523, 659, 784] : [540];
      notes.forEach((f, i) => {
        const o = ctx.createOscillator(), g = ctx.createGain();
        o.type = 'triangle';
        o.frequency.setValueAtTime(f, now + i * 0.08);
        if (!win) o.frequency.exponentialRampToValueAtTime(185, now + 0.036);
        g.gain.setValueAtTime(win ? 0.11 : 0.17, now + i * 0.08);
        g.gain.exponentialRampToValueAtTime(0.001, now + i * 0.08 + (win ? 0.22 : 0.042));
        o.connect(g); g.connect(ctx.destination);
        o.start(now + i * 0.08); o.stop(now + i * 0.08 + (win ? 0.24 : 0.046));
      });
    } catch (_) {}
  };

  const speak = (text) => {
    if (mode !== 'voice' || !('speechSynthesis' in window) || !text) return;
    try {
      speechSynthesis.cancel();
      const u = new SpeechSynthesisUtterance(text);
      u.lang = 'en-US'; u.rate = 1.02;
      const v = speechSynthesis.getVoices().find((x) => /en[-_](US|GB)/i.test(x.lang) && /(Google|Samantha|Natural|Daniel)/i.test(x.name))
        || speechSynthesis.getVoices().find((x) => /^en/i.test(x.lang));
      if (v) u.voice = v;
      speechSynthesis.speak(u);
    } catch (_) {}
  };

  const render = (acted, delta = 0) => {
    const total = sum();
    rods.forEach((r, i) => {
      const d = state[i].h * 5 + state[i].e;
      r.querySelector('.rod-val').textContent = fmt(d);
      const hb = r.querySelector('.bead.top');
      hb.classList.toggle('on', state[i].h === 1);
      hb.setAttribute('aria-pressed', String(state[i].h === 1));
      r.querySelectorAll('.bead.bot').forEach((b, bi) => {
        const on = bi < state[i].e;
        b.classList.toggle('on', on);
        b.setAttribute('aria-pressed', String(on));
      });
    });

    readout.textContent = fmt(String(total).padStart(4, '0'));
    let spoken = '';

    if (acted) {
      if (total === 0) {
        formula.textContent = prev > 0 ? `${fmt(prev)} − ${fmt(prev)} = ${fmt(0)}` : fmt(0);
        spoken = 'Zero';
      } else if (delta === 1 && total <= 4) {
        formula.textContent = fmt(total);
        spoken = String(total);
      } else if (prev > 0 && delta !== 0) {
        const sign = delta > 0 ? '+' : '−';
        formula.textContent = `${fmt(prev)} ${sign} ${fmt(Math.abs(delta))} = ${fmt(total)}`;
        spoken = `${prev} ${delta > 0 ? 'plus' : 'minus'} ${Math.abs(delta)} equals ${total}`;
      } else {
        formula.textContent = fmt(total);
        spoken = String(total);
      }
    } else {
      formula.textContent = total === 0
        ? (isBn() ? '০ · বিডস ক্লিক করে গুনুন' : '0 · Tap beads to count')
        : fmt(total);
    }

    const won = target !== null && total === target;
    readout.classList.toggle('win', won);
    if (targetEl && target !== null) {
      targetEl.hidden = false;
      targetEl.classList.toggle('win', won);
      targetEl.textContent = won
        ? (isBn() ? `🎉 দারুণ! ${toBn(target)} মিলেছে!` : `🎉 Great! ${target}!`)
        : (isBn() ? `লক্ষ্য: ${toBn(target)}` : `Target: ${target}`);
    }

    if (acted) {
      clickSfx(won);
      speak(won ? `Awesome! ${target}!` : spoken);
    }
    prev = total;
  };

  rods.forEach((r, i) => {
    r.querySelector('.bead.top').addEventListener('click', () => {
      prev = sum(); state[i].h ^= 1; render(true, sum() - prev);
    });
    r.querySelectorAll('.bead.bot').forEach((b, bi) => {
      b.addEventListener('click', () => {
        prev = sum(); state[i].e = state[i].e === bi + 1 ? bi : bi + 1; render(true, sum() - prev);
      });
    });
  });

  resetBtn?.addEventListener('click', () => {
    prev = sum(); state.forEach((s) => { s.h = 0; s.e = 0; }); render(true, -prev);
  });

  soundBtn?.addEventListener('click', () => {
    mode = mode === 'voice' ? 'click' : mode === 'click' ? 'mute' : 'voice';
    soundBtn.textContent = mode === 'voice' ? '🔊 Voice' : mode === 'click' ? '🪵 Click' : '🔇 Mute';
  });

  document.querySelectorAll('[data-abacus-target]').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('[data-abacus-target]').forEach((x) => x.classList.remove('active'));
      btn.classList.add('active');
      const v = btn.dataset.abacusTarget;
      target = v === 'random' ? Math.floor(Math.random() * 880) + 12 : +v;
      state.forEach((s) => { s.h = 0; s.e = 0; });
      prev = 0;
      render(false);
      speak(`Make ${target}`);
    });
  });

  document.addEventListener('fbedu:lang', () => render(false));
  render(false);
})();
