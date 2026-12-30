/**
 * FacebookEDU — Single Lean Client Script (Sprints 1–4)
 * - Bilingual BN/EN toggle, Before/After slider, FAQ, Admission TrxID toggle
 * - Realistic Walnut Soroban + Kids Quiz Mode (Wood click + Clear English voice)
 * - Interactive 0–99 Animated Hand-Abacus (Two-hand Finger Math) & Video Playlist
 */
(() => {
  'use strict';

  const BN = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
  const toBn = (v) => String(v).replace(/\d/g, (d) => BN[+d]);
  const isBn = () => document.documentElement.lang !== 'en';
  const fmt = (v) => (isBn() ? toBn(v) : String(v));

  let audioCtx = null;
  let audioMode = 'voice'; // 'voice' | 'click' | 'mute'

  const playClick = (win = false) => {
    if (audioMode === 'mute') return;
    try {
      const AC = window.AudioContext || window.webkitAudioContext;
      if (!AC) return;
      audioCtx = audioCtx || new AC();
      if (audioCtx.state === 'suspended') audioCtx.resume();
      const now = audioCtx.currentTime;
      const notes = win ? [523, 659, 784] : [540];
      notes.forEach((f, i) => {
        const o = audioCtx.createOscillator(), g = audioCtx.createGain();
        o.type = 'triangle';
        o.frequency.setValueAtTime(f, now + i * 0.08);
        if (!win) o.frequency.exponentialRampToValueAtTime(185, now + 0.036);
        g.gain.setValueAtTime(win ? 0.11 : 0.17, now + i * 0.08);
        g.gain.exponentialRampToValueAtTime(0.001, now + i * 0.08 + (win ? 0.22 : 0.042));
        o.connect(g); g.connect(audioCtx.destination);
        o.start(now + i * 0.08); o.stop(now + i * 0.08 + (win ? 0.24 : 0.046));
      });
    } catch (_) {}
  };

  const speakEn = (text) => {
    if (audioMode !== 'voice' || !('speechSynthesis' in window) || !text) return;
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

  // 1. Bilingual Toggle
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

  // 2. Before / After Slider
  const baWrap = document.getElementById('handwritingCompare');
  const baInput = document.getElementById('baRangeInput');
  if (baWrap && baInput) {
    const sync = (v) => baWrap.style.setProperty('--pos', `${Math.max(6, Math.min(94, +v))}%`);
    baInput.addEventListener('input', (e) => sync(e.target.value));
    sync(baInput.value || 50);
  }

  // 3. FAQ / Syllabus Accordion + Admission Payment TrxID Toggle
  document.querySelectorAll('.faq-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const open = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!open));
      const panel = document.getElementById(btn.getAttribute('aria-controls'));
      if (panel) panel.hidden = open;
    });
  });

  const paySel = document.getElementById('paymentMethod');
  const trxWrap = document.getElementById('trxFieldWrap');
  if (paySel && trxWrap) {
    const syncPay = () => {
      const needs = paySel.value !== 'pay_later';
      trxWrap.hidden = !needs;
      const inp = trxWrap.querySelector('input');
      if (inp) inp.required = needs;
    };
    paySel.addEventListener('change', syncPay);
    syncPay();
  }

  // 4. Abacus Lab Tabs & Video Playlist Switcher
  document.querySelectorAll('[data-tab]').forEach((tabBtn) => {
    tabBtn.addEventListener('click', () => {
      const id = tabBtn.dataset.tab;
      document.querySelectorAll('[data-tab]').forEach((b) => {
        const on = b.dataset.tab === id;
        b.classList.toggle('active', on);
        b.setAttribute('aria-selected', String(on));
      });
      document.querySelectorAll('[data-tab-panel]').forEach((p) => {
        p.hidden = p.dataset.tabPanel !== id;
      });
    });
  });

  const vidFrame = document.getElementById('abacusVideoFrame');
  const vidTitle = document.getElementById('abacusVideoTitle');
  document.querySelectorAll('[data-video-src]').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('[data-video-src]').forEach((x) => x.classList.remove('active'));
      btn.classList.add('active');
      if (vidFrame) vidFrame.src = btn.dataset.videoSrc;
      if (vidTitle) vidTitle.textContent = btn.dataset.videoTitle;
    });
  });

  // 5. Interactive 0-99 Hand-Abacus (Two-Hand Animated Finger Math)
  const handStage = document.getElementById('handAbacusStage');
  if (handStage) {
    const slider = document.getElementById('handNumberSlider');
    const totalEl = document.getElementById('handTotalDisplay');
    const formEl = document.getElementById('handFormulaDisplay');
    const stepEl = document.getElementById('handStepMsg');
    const leftValEl = document.getElementById('leftHandVal');
    const rightValEl = document.getElementById('rightHandVal');
    let handVal = 27;
    let demoTimer = null;

    const renderHands = (val, note = '', speakTxt = '') => {
      handVal = Math.max(0, Math.min(99, val));
      const tens = Math.floor(handVal / 10);
      const ones = handVal % 10;
      const lThumb = tens >= 5;
      const lFingers = tens % 5;
      const rThumb = ones >= 5;
      const rFingers = ones % 5;

      handStage.querySelectorAll('.hf').forEach((g) => {
        const side = g.dataset.side;
        const kind = g.dataset.kind;
        const rank = +(g.dataset.rank || 0);
        const up = side === 'L'
          ? (kind === 't' ? lThumb : rank <= lFingers)
          : (kind === 't' ? rThumb : rank <= rFingers);
        g.classList.toggle('up', up);
      });

      if (slider) slider.value = String(handVal);
      if (totalEl) totalEl.textContent = fmt(handVal);
      if (leftValEl) leftValEl.textContent = fmt(tens * 10);
      if (rightValEl) rightValEl.textContent = fmt(ones);
      if (formEl) {
        formEl.textContent = tens > 0 && ones > 0
          ? `${fmt(tens * 10)} + ${fmt(ones)} = ${fmt(handVal)}`
          : fmt(handVal);
      }
      if (stepEl && note) stepEl.textContent = note;
      if (speakTxt) {
        playClick(false);
        speakEn(speakTxt);
      }
    };

    const stopDemo = () => { if (demoTimer) { clearTimeout(demoTimer); demoTimer = null; } };

    handStage.querySelectorAll('.hf').forEach((g) => {
      const toggle = () => {
        stopDemo();
        const prev = handVal;
        let tens = Math.floor(handVal / 10);
        let ones = handVal % 10;
        const side = g.dataset.side, kind = g.dataset.kind, rank = +(g.dataset.rank || 0);
        if (side === 'L') {
          if (kind === 't') tens = tens >= 5 ? tens - 5 : tens + 5;
          else {
            const cur = tens % 5;
            const nextF = cur === rank ? rank - 1 : rank;
            tens = (tens >= 5 ? 5 : 0) + nextF;
          }
        } else {
          if (kind === 't') ones = ones >= 5 ? ones - 5 : ones + 5;
          else {
            const cur = ones % 5;
            const nextF = cur === rank ? rank - 1 : rank;
            ones = (ones >= 5 ? 5 : 0) + nextF;
          }
        }
        const nextVal = tens * 10 + ones;
        const diff = nextVal - prev;
        const note = diff > 0 && prev > 0
          ? `${fmt(prev)} + ${fmt(diff)} = ${fmt(nextVal)}`
          : diff < 0 && nextVal > 0
            ? `${fmt(prev)} − ${fmt(Math.abs(diff))} = ${fmt(nextVal)}`
            : `সংখ্যা: ${fmt(nextVal)}`;
        const say = diff > 0 && prev > 0
          ? `${prev} plus ${diff} equals ${nextVal}`
          : diff < 0 && nextVal > 0
            ? `${prev} minus ${Math.abs(diff)} equals ${nextVal}`
            : String(nextVal);
        renderHands(nextVal, note, say);
      };
      g.addEventListener('click', toggle);
      g.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); } });
    });

    slider?.addEventListener('input', (e) => { stopDemo(); renderHands(+e.target.value, 'স্লাইডার দিয়ে পরিবর্তন করা হয়েছে'); });
    document.getElementById('handMinusBtn')?.addEventListener('click', () => { stopDemo(); renderHands(handVal - 1, '১ কমানো হলো', String(Math.max(0, handVal - 1))); });
    document.getElementById('handPlusBtn')?.addEventListener('click', () => { stopDemo(); renderHands(handVal + 1, '১ বাড়ানো হলো', String(Math.min(99, handVal + 1))); });
    document.querySelectorAll('[data-hand-val]').forEach((b) => {
      b.addEventListener('click', () => { stopDemo(); renderHands(+b.dataset.handVal, 'রিসেট হয়েছে', 'Zero'); });
    });

    const DEMOS = {
      count9: [
        [1, 'ডান তর্জনী তুলুন = ১', 'One'], [2, 'আরও ১ আঙুল = ২', 'Two'], [3, '৩টি আঙুল = ৩', 'Three'],
        [4, '৪টি আঙুল = ৪', 'Four'], [5, '৪টি নামিয়ে বুড়ো আঙুল = ৫!', 'Five'],
        [6, '৫ + ১ = ৬', 'Five plus one equals six'], [7, '৫ + ২ = ৭', 'Seven'],
        [8, '৫ + ৩ = ৮', 'Eight'], [9, 'সব আঙুল খোলা: ৫ + ৪ = ৯!', 'Nine']
      ],
      add45: [
        [0, 'শুরু: ০', 'Zero'], [4, 'ডান হাতে ৪টি আঙুল তুলুন (৪)', 'Four'],
        [9, 'এবার বুড়ো আঙুল (+৫) খুলুন: ৪ + ৫ = ৯!', 'Four plus five equals nine']
      ],
      add2314: [
        [23, 'শুরু: বাম হাতে ২০ + ডান হাতে ৩ = ২৩', 'Twenty three'],
        [33, 'বাম হাতে +১০ যোগ করুন: ২৩ + ১০ = ৩৩', 'Plus ten equals thirty three'],
        [37, 'ডান হাতে +৪ (বুড়ো আঙুল +৫, ১ আঙুল নামান) = ৩৭!', 'Plus four equals thirty seven']
      ],
    };

    document.querySelectorAll('[data-hand-demo]').forEach((btn) => {
      btn.addEventListener('click', () => {
        stopDemo();
        const steps = DEMOS[btn.dataset.handDemo];
        if (!steps) return;
        let idx = 0;
        const runStep = () => {
          const [val, msg, say] = steps[idx];
          renderHands(val, msg, say);
          idx++;
          if (idx < steps.length) demoTimer = setTimeout(runStep, 1350);
        };
        runStep();
      });
    });

    document.addEventListener('fbedu:lang', () => renderHands(handVal));
    renderHands(27);
  }

  // 6. Realistic Walnut Soroban + Kids Quiz Mode
  const soro = document.getElementById('sorobanWidget');
  if (!soro) return;

  const readout = document.getElementById('sorobanReadout');
  const formula = document.getElementById('sorobanFormulaExpr');
  const targetEl = document.getElementById('sorobanTargetBadge');
  const soundBtn = document.getElementById('sorobanSoundBtn');
  const resetBtn = document.getElementById('sorobanReset');
  const quizPrompt = document.getElementById('quizPrompt');
  const quizStreakEl = document.getElementById('quizStreak');
  const quizScoreEl = document.getElementById('quizScore');
  const rods = [...soro.querySelectorAll('.rod')];
  const state = rods.map(() => ({ h: 0, e: 0 }));

  let target = null, prev = 0, quizLevel = null, streak = 0, score = 0;
  const sum = () => rods.reduce((t, r, i) => t + (state[i].h * 5 + state[i].e) * (+r.dataset.place || 1), 0);

  const nextQuizQuestion = () => {
    const ranges = { easy: [1, 9], medium: [11, 99], pro: [105, 950] };
    const [min, max] = ranges[quizLevel] || [1, 9];
    target = Math.floor(Math.random() * (max - min + 1)) + min;
    state.forEach((s) => { s.h = 0; s.e = 0; });
    prev = 0;
    if (quizPrompt) quizPrompt.textContent = isBn() ? `বিডস সরিয়ে বানাও: ${toBn(target)}` : `Build on Soroban: ${target}`;
    render(false);
    speakEn(`Make ${target}`);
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
      formula.textContent = total === 0 ? (isBn() ? '০ · বিডস ক্লিক করে গুনুন' : '0 · Tap beads to count') : fmt(total);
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
      playClick(won);
      if (won) {
        speakEn(`Awesome! ${target}!`);
        if (quizLevel) {
          streak++; score += quizLevel === 'pro' ? 30 : quizLevel === 'medium' ? 20 : 10;
          if (quizStreakEl) quizStreakEl.textContent = fmt(streak);
          if (quizScoreEl) quizScoreEl.textContent = fmt(score);
          setTimeout(nextQuizQuestion, 1400);
        }
      } else {
        speakEn(spoken);
      }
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
    audioMode = audioMode === 'voice' ? 'click' : audioMode === 'click' ? 'mute' : 'voice';
    soundBtn.textContent = audioMode === 'voice' ? '🔊 Voice' : audioMode === 'click' ? '🪵 Click' : '🔇 Mute';
  });

  document.querySelectorAll('[data-abacus-target]').forEach((btn) => {
    btn.addEventListener('click', () => {
      quizLevel = null;
      document.querySelectorAll('[data-abacus-target],[data-quiz-level]').forEach((x) => x.classList.remove('active'));
      btn.classList.add('active');
      const v = btn.dataset.abacusTarget;
      target = v === 'random' ? Math.floor(Math.random() * 880) + 12 : +v;
      state.forEach((s) => { s.h = 0; s.e = 0; });
      prev = 0;
      render(false);
      speakEn(`Make ${target}`);
    });
  });

  document.querySelectorAll('[data-quiz-level]').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('[data-abacus-target],[data-quiz-level]').forEach((x) => x.classList.remove('active'));
      btn.classList.add('active');
      quizLevel = btn.dataset.quizLevel;
      nextQuizQuestion();
    });
  });

  document.addEventListener('fbedu:lang', () => render(false));
  render(false);
})();
