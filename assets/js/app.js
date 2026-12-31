/**
 * FacebookEDU — Single Lean Client Script
 * - Bilingual BN/EN site toggle, Before/After slider, FAQ, Admission TrxID toggle
 * - Low-latency wooden SFX + Bilingual (Bangla & English) TTS Engine
 * - Rounded Soroban with Step-by-Step Animated Demos & Kids Quiz
 * - Improved 0–99 Animated Hand-Abacus with Live Soroban Sync & Local BN/EN Toggle
 */
(() => {
  'use strict';

  const BN_DIGITS = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
  const toBn = (v) => String(v).replace(/\d/g, (d) => BN_DIGITS[+d]);

  // Accurate traditional Bangla number words (0–99) for natural bn-BD speech
  const BN_WORDS = [
    'শূন্য','এক','দুই','তিন','চার','পাঁচ','ছয়','সাত','আট','নয়',
    'দশ','এগারো','বারো','তেরো','চৌদ্দ','পনেরো','ষোলো','সতেরো','আঠারো','উনিশ',
    'বিশ','একুশ','বাইশ','তেইশ','চব্বিশ','পঁচিশ','ছাব্বিশ','সাতাশ','আটাশ','উনত্রিশ',
    'ত্রিশ','একত্রিশ','বত্রিশ','তেত্রিশ','চৌত্রিশ','পঁয়ত্রিশ','ছত্রিশ','সাঁইত্রিশ','আটত্রিশ','উনচল্লিশ',
    'চল্লিশ','একচল্লিশ','বিয়াল্লিশ','তেতাল্লিশ','চুয়াল্লিশ','পঁয়তাল্লিশ','ছেচল্লিশ','সাতচল্লিশ','আটচল্লিশ','উনপঞ্চাশ',
    'পঞ্চাশ','একান্ন','বায়ান্ন','তিপ্পান্ন','চুয়ান্ন','পঞ্চান্ন','ছাপ্পান্ন','সাতান্ন','আটান্ন','উনষাট',
    'ষাট','একষট্টি','বাষট্টি','তেষট্টি','চৌষট্টি','পঁয়ষট্টি','ছেষট্টি','সাতষট্টি','আটষট্টি','উনসত্তর',
    'সত্তর','একাত্তর','বাহাত্তর','তিয়াত্তর','চুয়াত্তর','পঁচাত্তর','ছিয়াত্তর','সাতাত্তর','আটাত্তর','উনআশি',
    'আশি','একাশি','বিরাশি','তিরাশি','চুরাশি','পঁচাশি','ছিয়াশি','সাতাশি','আটাশি','উননব্বই',
    'নব্বই','একানব্বই','বিরানব্বই','তিরানব্বই','চুরানব্বই','পঁচানব্বই','ছিয়ানব্বই','সাতানব্বই','আটানব্বই','নিরানব্বই'
  ];

  const bnNumberWord = (n) => {
    n = Math.max(0, Math.floor(Number(n) || 0));
    if (n < 100) return BN_WORDS[n];
    const parts = [];
    const th = Math.floor(n / 1000);
    const hu = Math.floor((n % 1000) / 100);
    const rem = n % 100;
    if (th) parts.push(`${BN_WORDS[th]} হাজার`);
    if (hu) parts.push(`${BN_WORDS[hu]} শত`);
    if (rem) parts.push(BN_WORDS[rem]);
    return parts.join(' ');
  };

  // Independent Abacus language (initialized from page lang, toggled locally via বাংলা | EN pills)
  let abLang = document.documentElement.lang === 'en' ? 'en' : 'bn';
  const abFmt = (v) => (abLang === 'bn' ? toBn(v) : String(v));

  // ---------- Zero-Latency Web Audio Wooden SFX + Pre-warmed Bilingual Speech ----------
  let audioCtx = null;
  let clickNoiseBuf = null;
  let audioMode = 'voice'; // 'voice' | 'click' | 'mute'
  let cachedVoices = [];

  const warmAudio = () => {
    try {
      const AC = window.AudioContext || window.webkitAudioContext;
      if (!AC) return;
      if (!audioCtx) {
        audioCtx = new AC();
        const len = Math.floor(audioCtx.sampleRate * 0.022);
        clickNoiseBuf = audioCtx.createBuffer(1, len, audioCtx.sampleRate);
        const data = clickNoiseBuf.getChannelData(0);
        for (let i = 0; i < len; i++) {
          data[i] = (Math.random() * 2 - 1) * Math.exp(-i / (len * 0.28));
        }
      }
      if (audioCtx.state === 'suspended') audioCtx.resume();
    } catch (_) {}
  };

  const refreshVoices = () => {
    try {
      if ('speechSynthesis' in window) cachedVoices = speechSynthesis.getVoices() || [];
    } catch (_) {}
  };
  refreshVoices();
  if ('speechSynthesis' in window && speechSynthesis.addEventListener) {
    speechSynthesis.addEventListener('voiceschanged', refreshVoices);
  }
  document.addEventListener('pointerdown', warmAudio, { once: true, passive: true });

  const playClick = (win = false) => {
    if (audioMode === 'mute') return;
    warmAudio();
    if (!audioCtx) return;
    try {
      const now = audioCtx.currentTime;
      if (win) {
        [523.25, 659.25, 783.99].forEach((freq, i) => {
          const o = audioCtx.createOscillator(), g = audioCtx.createGain();
          o.type = 'triangle';
          o.frequency.setValueAtTime(freq, now + i * 0.07);
          g.gain.setValueAtTime(0.12, now + i * 0.07);
          g.gain.exponentialRampToValueAtTime(0.001, now + i * 0.07 + 0.22);
          o.connect(g); g.connect(audioCtx.destination);
          o.start(now + i * 0.07); o.stop(now + i * 0.07 + 0.24);
        });
        return;
      }

      // Crisp woody Soroban bead clack (low-latency noise transient + warm wood thock)
      if (clickNoiseBuf) {
        const src = audioCtx.createBufferSource();
        src.buffer = clickNoiseBuf;
        const bp = audioCtx.createBiquadFilter();
        bp.type = 'bandpass'; bp.frequency.value = 1450; bp.Q.value = 1.6;
        const ng = audioCtx.createGain();
        ng.gain.setValueAtTime(0.24, now);
        ng.gain.exponentialRampToValueAtTime(0.001, now + 0.022);
        src.connect(bp); bp.connect(ng); ng.connect(audioCtx.destination);
        src.start(now);
      }
      const o = audioCtx.createOscillator(), g = audioCtx.createGain();
      o.type = 'triangle';
      o.frequency.setValueAtTime(520, now);
      o.frequency.exponentialRampToValueAtTime(190, now + 0.028);
      g.gain.setValueAtTime(0.18, now);
      g.gain.exponentialRampToValueAtTime(0.001, now + 0.032);
      o.connect(g); g.connect(audioCtx.destination);
      o.start(now); o.stop(now + 0.035);
    } catch (_) {}
  };

  const speakAbacus = (bnText, enText) => {
    if (audioMode !== 'voice' || !('speechSynthesis' in window)) return;
    const text = abLang === 'bn' ? bnText : enText;
    if (!text) return;
    try {
      if (!cachedVoices.length) refreshVoices();
      speechSynthesis.cancel();
      const u = new SpeechSynthesisUtterance(text);
      if (abLang === 'bn') {
        u.lang = 'bn-BD';
        u.rate = 1.05;
        const v = cachedVoices.find((x) => /^bn[-_]BD/i.test(x.lang))
          || cachedVoices.find((x) => /^bn/i.test(x.lang));
        if (v) u.voice = v;
      } else {
        u.lang = 'en-US';
        u.rate = 1.08;
        const v = cachedVoices.find((x) => /en[-_](US|GB)/i.test(x.lang) && /(Google|Samantha|Natural|Daniel|Zira)/i.test(x.name))
          || cachedVoices.find((x) => /^en/i.test(x.lang));
        if (v) u.voice = v;
      }
      speechSynthesis.speak(u);
    } catch (_) {}
  };

  const syncSoundButtons = () => {
    const label = audioMode === 'voice' ? '🔊 Voice' : audioMode === 'click' ? '🪵 Click' : '🔇 Mute';
    document.querySelectorAll('[data-sound-btn]').forEach((b) => { b.textContent = label; });
  };
  document.querySelectorAll('[data-sound-btn]').forEach((btn) => {
    btn.addEventListener('click', () => {
      warmAudio();
      audioMode = audioMode === 'voice' ? 'click' : audioMode === 'click' ? 'mute' : 'voice';
      syncSoundButtons();
      if (audioMode !== 'mute') playClick(false);
    });
  });

  // 1. Global Site Bilingual Toggle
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
      setAbacusLang(next);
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

  // ---------- 3B. Interactive Ruled Khata Handwriting Practice Pad ----------
  const khataCanvas = document.getElementById('khataCanvas');
  if (khataCanvas) {
    const ctx = khataCanvas.getContext('2d');
    let guideText = 'অ';
    let penWidth = 5;
    let strokes = [];
    let currentStroke = null;
    let drawing = false;

    const drawKhataBg = (w, h) => {
      ctx.fillStyle = '#ffffff';
      ctx.fillRect(0, 0, w, h);

      ctx.strokeStyle = '#e5e7eb';
      ctx.lineWidth = 1;
      const step = 44;
      for (let y = 44; y < h; y += step) {
        ctx.beginPath();
        ctx.moveTo(0, y);
        ctx.lineTo(w, y);
        ctx.stroke();
      }
      ctx.strokeStyle = '#d1d5db';
      ctx.beginPath();
      ctx.moveTo(54, 0);
      ctx.lineTo(54, h);
      ctx.stroke();

      if (guideText) {
        ctx.save();
        ctx.fillStyle = 'rgba(17, 24, 39, 0.085)';
        const fontSize = guideText.length > 2 ? Math.min(110, w * 0.16) : 148;
        ctx.font = `700 ${fontSize}px "Hind Siliguri", "Plus Jakarta Sans", sans-serif`;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(guideText, w / 2, h / 2 + 6);
        ctx.restore();
      }
    };

    const redrawKhata = () => {
      const rect = khataCanvas.getBoundingClientRect();
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      const w = Math.max(300, Math.round(rect.width));
      const h = Math.max(240, Math.round(rect.height));
      if (khataCanvas.width !== w * dpr || khataCanvas.height !== h * dpr) {
        khataCanvas.width = w * dpr;
        khataCanvas.height = h * dpr;
      }
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      drawKhataBg(w, h);

      ctx.lineCap = 'round';
      ctx.lineJoin = 'round';
      ctx.strokeStyle = '#111827';
      for (const s of strokes) {
        if (s.pts.length < 2) continue;
        ctx.lineWidth = s.w;
        ctx.beginPath();
        ctx.moveTo(s.pts[0].x, s.pts[0].y);
        for (let i = 1; i < s.pts.length - 1; i++) {
          const midX = (s.pts[i].x + s.pts[i + 1].x) / 2;
          const midY = (s.pts[i].y + s.pts[i + 1].y) / 2;
          ctx.quadraticCurveTo(s.pts[i].x, s.pts[i].y, midX, midY);
        }
        const last = s.pts[s.pts.length - 1];
        ctx.lineTo(last.x, last.y);
        ctx.stroke();
      }
    };

    const getPt = (e) => {
      const r = khataCanvas.getBoundingClientRect();
      return { x: e.clientX - r.left, y: e.clientY - r.top };
    };

    khataCanvas.addEventListener('pointerdown', (e) => {
      e.preventDefault();
      khataCanvas.setPointerCapture?.(e.pointerId);
      drawing = true;
      const p = getPt(e);
      currentStroke = { w: penWidth, pts: [p, { x: p.x + 0.2, y: p.y + 0.2 }] };
      strokes.push(currentStroke);
      redrawKhata();
    });

    khataCanvas.addEventListener('pointermove', (e) => {
      if (!drawing || !currentStroke) return;
      e.preventDefault();
      currentStroke.pts.push(getPt(e));
      redrawKhata();
    });

    const endDraw = () => { drawing = false; currentStroke = null; };
    khataCanvas.addEventListener('pointerup', endDraw);
    khataCanvas.addEventListener('pointercancel', endDraw);

    document.querySelectorAll('[data-khata-guide]').forEach((btn) => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('[data-khata-guide]').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        guideText = btn.dataset.khataGuide || '';
        strokes = [];
        redrawKhata();
      });
    });

    document.getElementById('khataPenSize')?.addEventListener('change', (e) => {
      penWidth = Math.max(2, Math.min(12, +e.target.value || 5));
    });
    document.getElementById('khataUndoBtn')?.addEventListener('click', () => {
      strokes.pop();
      redrawKhata();
    });
    document.getElementById('khataClearBtn')?.addEventListener('click', () => {
      strokes = [];
      redrawKhata();
    });
    document.getElementById('khataSaveBtn')?.addEventListener('click', () => {
      const a = document.createElement('a');
      a.download = 'facebookedu-handwriting-practice.png';
      a.href = khataCanvas.toDataURL('image/png');
      a.click();
    });

    window.addEventListener('resize', redrawKhata);
    redrawKhata();
  }

  // 4. Abacus Lab 4-Mode View Switcher (Both / Soroban / Hand / Video) & Video Playlist
  document.querySelectorAll('[data-lab-view]').forEach((tabBtn) => {
    tabBtn.addEventListener('click', () => {
      const mode = tabBtn.dataset.labView;
      document.querySelectorAll('[data-lab-view]').forEach((b) => {
        const on = b.dataset.labView === mode;
        b.classList.toggle('active', on);
        b.setAttribute('aria-selected', String(on));
      });
      const secS = document.getElementById('sectionSoroban');
      const secH = document.getElementById('sectionHand');
      const secV = document.getElementById('sectionVideo');
      if (secS) secS.hidden = !(mode === 'both' || mode === 'soroban');
      if (secH) secH.hidden = !(mode === 'both' || mode === 'hand');
      if (secV) secV.hidden = mode !== 'video';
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

  // Shared cross-sync hooks between Soroban & Hand Abacus
  let syncSorobanFromValue = null;
  let syncHandFromValue = null;
  let refreshHandLang = null;
  let refreshSoroLang = null;
  const isSynced = () => Boolean(document.getElementById('abacusSyncCheck')?.checked);

  // Local Abacus Language Switcher (updates BOTH Soroban & Hand Abacus immediately)
  const setAbacusLang = (next) => {
    abLang = next === 'en' ? 'en' : 'bn';
    document.querySelectorAll('[data-ab-lang]').forEach((b) => {
      b.classList.toggle('active', b.dataset.abLang === abLang);
    });
    document.querySelectorAll('[data-ab-bn][data-ab-en]').forEach((el) => {
      el.textContent = abLang === 'bn' ? el.dataset.abBn : el.dataset.abEn;
    });
    document.querySelectorAll('.rod-lbl[data-bn], .hand-svg [data-bn]').forEach((el) => {
      el.textContent = abLang === 'bn' ? el.dataset.bn : el.dataset.en;
    });
    const ruleHint = document.getElementById('sorobanRuleHint');
    if (ruleHint) ruleHint.textContent = abLang === 'bn' ? 'উপরে ৫ · নিচে ১' : 'Top 5 · Bottom 1';
    if (refreshSoroLang) refreshSoroLang();
    if (refreshHandLang) refreshHandLang();
  };

  document.querySelectorAll('[data-ab-lang]').forEach((btn) => {
    btn.addEventListener('click', () => {
      warmAudio();
      setAbacusLang(btn.dataset.abLang);
      playClick(false);
    });
  });

  // ---------- 5. Improved 0–99 Hand Abacus ----------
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

    const stopHandDemo = () => { if (demoTimer) { clearTimeout(demoTimer); demoTimer = null; } };

    const renderHands = (val, noteBn = '', noteEn = '', sayBn = '', sayEn = '', fromSync = false) => {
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
      if (totalEl) totalEl.textContent = abFmt(handVal);
      if (leftValEl) leftValEl.textContent = abFmt(tens * 10);
      if (rightValEl) rightValEl.textContent = abFmt(ones);
      if (formEl) {
        formEl.textContent = tens > 0 && ones > 0
          ? `${abFmt(tens * 10)} + ${abFmt(ones)} = ${abFmt(handVal)}`
          : abFmt(handVal);
      }
      if (stepEl && (noteBn || noteEn)) {
        stepEl.textContent = abLang === 'bn' ? (noteBn || noteEn) : (noteEn || noteBn);
      }
      if (!fromSync && isSynced() && syncSorobanFromValue) {
        syncSorobanFromValue(handVal);
      }
      if (sayBn || sayEn) {
        playClick(false);
        speakAbacus(sayBn, sayEn);
      }
    };

    syncHandFromValue = (val) => {
      stopHandDemo();
      renderHands(val, '', '', '', '', true);
    };
    refreshHandLang = () => renderHands(handVal, '', '', '', '', true);

    handStage.querySelectorAll('.hf').forEach((g) => {
      const toggle = () => {
        stopHandDemo();
        const prev = handVal;
        let tens = Math.floor(handVal / 10);
        let ones = handVal % 10;
        const side = g.dataset.side, kind = g.dataset.kind, rank = +(g.dataset.rank || 0);
        if (side === 'L') {
          if (kind === 't') tens = tens >= 5 ? tens - 5 : tens + 5;
          else {
            const cur = tens % 5;
            tens = (tens >= 5 ? 5 : 0) + (cur === rank ? rank - 1 : rank);
          }
        } else {
          if (kind === 't') ones = ones >= 5 ? ones - 5 : ones + 5;
          else {
            const cur = ones % 5;
            ones = (ones >= 5 ? 5 : 0) + (cur === rank ? rank - 1 : rank);
          }
        }
        const nextVal = tens * 10 + ones;
        const diff = nextVal - prev;
        let noteBn, noteEn, sayBn, sayEn;
        if (diff > 0 && prev > 0) {
          noteBn = `${toBn(prev)} + ${toBn(diff)} = ${toBn(nextVal)}`;
          noteEn = `${prev} + ${diff} = ${nextVal}`;
          sayBn = `${bnNumberWord(prev)} যোগ ${bnNumberWord(diff)} সমান ${bnNumberWord(nextVal)}`;
          sayEn = `${prev} plus ${diff} equals ${nextVal}`;
        } else if (diff < 0 && nextVal > 0) {
          const d = Math.abs(diff);
          noteBn = `${toBn(prev)} − ${toBn(d)} = ${toBn(nextVal)}`;
          noteEn = `${prev} − ${d} = ${nextVal}`;
          sayBn = `${bnNumberWord(prev)} বিয়োগ ${bnNumberWord(d)} সমান ${bnNumberWord(nextVal)}`;
          sayEn = `${prev} minus ${d} equals ${nextVal}`;
        } else {
          noteBn = `সংখ্যা: ${toBn(nextVal)}`;
          noteEn = `Number: ${nextVal}`;
          sayBn = bnNumberWord(nextVal);
          sayEn = String(nextVal);
        }
        renderHands(nextVal, noteBn, noteEn, sayBn, sayEn);
      };

      g.addEventListener('pointerdown', (e) => { e.preventDefault(); toggle(); });
      g.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); } });
    });

    slider?.addEventListener('input', (e) => {
      stopHandDemo();
      const v = +e.target.value;
      renderHands(v, `স্লাইডার: ${toBn(v)}`, `Slider: ${v}`);
    });
    document.getElementById('handMinusBtn')?.addEventListener('click', () => {
      stopHandDemo();
      const n = Math.max(0, handVal - 1);
      renderHands(n, '১ কমানো হলো', 'Subtracted 1', bnNumberWord(n), String(n));
    });
    document.getElementById('handPlusBtn')?.addEventListener('click', () => {
      stopHandDemo();
      const n = Math.min(99, handVal + 1);
      renderHands(n, '১ বাড়ানো হলো', 'Added 1', bnNumberWord(n), String(n));
    });
    document.querySelectorAll('[data-hand-val]').forEach((b) => {
      b.addEventListener('click', () => {
        stopHandDemo();
        const v = +b.dataset.handVal;
        renderHands(v, 'রিসেট হয়েছে (০)', 'Reset to 0', bnNumberWord(v), 'Zero');
      });
    });

    const HAND_DEMOS = {
      count9: [
        [1, 'ডান তর্জনী তুলুন = ১', 'Raise right index = 1', 'এক', 'One'],
        [2, 'আরও ১ আঙুল = ২', 'Raise 2nd finger = 2', 'দুই', 'Two'],
        [3, '৩টি আঙুল = ৩', '3 fingers up = 3', 'তিন', 'Three'],
        [4, '৪টি আঙুল = ৪', '4 fingers up = 4', 'চার', 'Four'],
        [5, '৪টি নামিয়ে বুড়ো আঙুল = ৫!', 'Fold 4, open thumb = 5!', 'পাঁচ', 'Five'],
        [6, '৫ + ১ = ৬', '5 + 1 = 6', 'ছয়', 'Six'],
        [7, '৫ + ২ = ৭', '5 + 2 = 7', 'সাত', 'Seven'],
        [8, '৫ + ৩ = ৮', '5 + 3 = 8', 'আট', 'Eight'],
        [9, 'সব আঙুল খোলা: ৫ + ৪ = ৯!', 'All open: 5 + 4 = 9!', 'নয়', 'Nine'],
      ],
      add45: [
        [0, 'শুরু: ০', 'Start at 0', 'শূন্য', 'Zero'],
        [4, 'ডান হাতে ৪টি আঙুল তুলুন = ৪', 'Raise 4 right fingers = 4', 'চার', 'Four'],
        [9, 'বুড়ো আঙুল (+৫) খুলুন: ৪ + ৫ = ৯!', 'Open thumb (+5): 4 + 5 = 9!', 'চার যোগ পাঁচ সমান নয়', 'Four plus five equals nine'],
      ],
      add2314: [
        [23, 'শুরু: বাম হাতে ২০ + ডান হাতে ৩ = ২৩', 'Start: Left 20 + Right 3 = 23', 'তেইশ', 'Twenty three'],
        [33, 'বাম হাতে +১০ যোগ করুন = ৩৩', 'Add 10 on Left hand = 33', 'যোগ দশ সমান তেত্রিশ', 'Plus ten equals thirty three'],
        [37, 'ডান হাতে +৪ (+৫, −১) = ৩৭!', 'Add 4 on Right (+5, -1) = 37!', 'যোগ চার সমান সাঁইত্রিশ', 'Plus four equals thirty seven'],
      ],
      add4532: [
        [45, 'শুরু: বাম হাতে ৪০ + ডান হাতে ৫ = ৪৫', 'Start: Left 40 + Right 5 = 45', 'পঁয়তাল্লিশ', 'Forty five'],
        [75, 'বাম হাতে +৩০ (+৫০, −২০) = ৭৫', 'Add 30 on Left (+50, -20) = 75', 'যোগ ত্রিশ সমান পঁচাত্তর', 'Plus thirty equals seventy five'],
        [77, 'ডান হাতে +২ তুলুন = ৭৭!', 'Raise 2 on Right = 77!', 'যোগ দুই সমান সাতাত্তর', 'Plus two equals seventy seven'],
      ],
    };

    document.querySelectorAll('[data-hand-demo]').forEach((btn) => {
      btn.addEventListener('click', () => {
        stopHandDemo();
        const steps = HAND_DEMOS[btn.dataset.handDemo];
        if (!steps) return;
        let idx = 0;
        const run = () => {
          const [val, mBn, mEn, sBn, sEn] = steps[idx];
          renderHands(val, mBn, mEn, sBn, sEn);
          idx++;
          if (idx < steps.length) demoTimer = setTimeout(run, 1300);
        };
        run();
      });
    });

    renderHands(27, '', '', '', '', true);
  }

  // ---------- 6. Redesigned Rounded Soroban + Step-by-Step Animated Demos + Kids Quiz ----------
  const soro = document.getElementById('sorobanWidget');
  if (!soro) return;

  const readout = document.getElementById('sorobanReadout');
  const formula = document.getElementById('sorobanFormulaExpr');
  const targetEl = document.getElementById('sorobanTargetBadge');
  const resetBtn = document.getElementById('sorobanReset');
  const quizPrompt = document.getElementById('quizPrompt');
  const quizStreakEl = document.getElementById('quizStreak');
  const quizScoreEl = document.getElementById('quizScore');
  const rods = [...soro.querySelectorAll('.rod')];
  const state = rods.map(() => ({ h: 0, e: 0 }));

  let target = null, prev = 0, quizLevel = null, streak = 0, score = 0;
  let soroDemoTimer = null;
  const soroChangeListeners = [];
  const notifySoroChange = () => soroChangeListeners.forEach((fn) => { try { fn(); } catch (_) {} });

  const sum = () => rods.reduce((t, r, i) => t + (state[i].h * 5 + state[i].e) * (+r.dataset.place || 1), 0);

  const stopSoroDemo = () => {
    if (soroDemoTimer) { clearTimeout(soroDemoTimer); soroDemoTimer = null; }
    soro.querySelectorAll('.bead.demo-pulse').forEach((b) => b.classList.remove('demo-pulse'));
  };

  const setStateFromNumber = (num) => {
    num = Math.max(0, Math.min(9999, Math.floor(num)));
    rods.forEach((r, i) => {
      const place = +r.dataset.place || 1;
      const d = Math.floor(num / place) % 10;
      state[i].h = d >= 5 ? 1 : 0;
      state[i].e = d % 5;
    });
  };

  const pulseRod = (rodIdx, part = 'bot') => {
    soro.querySelectorAll('.bead.demo-pulse').forEach((b) => b.classList.remove('demo-pulse'));
    const r = rods[rodIdx];
    if (!r) return;
    const targets = part === 'top'
      ? [r.querySelector('.bead.top')]
      : [...r.querySelectorAll('.bead.bot.on')];
    targets.forEach((b) => b && b.classList.add('demo-pulse'));
  };

  const nextQuizQuestion = () => {
    stopSoroDemo();
    const ranges = { easy: [1, 9], medium: [11, 99], pro: [105, 950] };
    const [min, max] = ranges[quizLevel] || [1, 9];
    target = Math.floor(Math.random() * (max - min + 1)) + min;
    state.forEach((s) => { s.h = 0; s.e = 0; });
    prev = 0;
    if (quizPrompt) {
      quizPrompt.textContent = abLang === 'bn' ? `বিডস সরিয়ে বানাও: ${toBn(target)}` : `Build on Soroban: ${target}`;
    }
    render(false);
    speakAbacus(`${bnNumberWord(target)} বানাও`, `Make ${target}`);
  };

  const render = (acted, delta = 0, customMsg = null, fromSync = false) => {
    const total = sum();
    rods.forEach((r, i) => {
      const d = state[i].h * 5 + state[i].e;
      r.querySelector('.rod-val').textContent = abFmt(d);
      const hb = r.querySelector('.bead.top');
      hb.classList.toggle('on', state[i].h === 1);
      hb.setAttribute('aria-pressed', String(state[i].h === 1));
      r.querySelectorAll('.bead.bot').forEach((b, bi) => {
        const on = bi < state[i].e;
        b.classList.toggle('on', on);
        b.setAttribute('aria-pressed', String(on));
      });
    });

    readout.textContent = abFmt(String(total).padStart(4, '0'));
    let sayBn = '', sayEn = '';

    if (customMsg) {
      formula.textContent = customMsg;
    } else if (acted) {
      if (total === 0) {
        formula.textContent = prev > 0 ? `${abFmt(prev)} − ${abFmt(prev)} = ${abFmt(0)}` : abFmt(0);
        sayBn = 'শূন্য'; sayEn = 'Zero';
      } else if (delta === 1 && total <= 4) {
        formula.textContent = abFmt(total);
        sayBn = bnNumberWord(total); sayEn = String(total);
      } else if (prev > 0 && delta !== 0) {
        const sign = delta > 0 ? '+' : '−';
        const d = Math.abs(delta);
        formula.textContent = `${abFmt(prev)} ${sign} ${abFmt(d)} = ${abFmt(total)}`;
        sayBn = `${bnNumberWord(prev)} ${delta > 0 ? 'যোগ' : 'বিয়োগ'} ${bnNumberWord(d)} সমান ${bnNumberWord(total)}`;
        sayEn = `${prev} ${delta > 0 ? 'plus' : 'minus'} ${d} equals ${total}`;
      } else {
        formula.textContent = abFmt(total);
        sayBn = bnNumberWord(total); sayEn = String(total);
      }
    } else {
      formula.textContent = total === 0
        ? (abLang === 'bn' ? '০ · বিডস ট্যাপ করুন বা ডেমো প্লে করুন' : '0 · Tap beads or play a demo')
        : abFmt(total);
    }

    const won = target !== null && total === target;
    readout.classList.toggle('win', won);
    if (targetEl) {
      if (target !== null) {
        targetEl.hidden = false;
        targetEl.classList.toggle('win', won);
        targetEl.textContent = won
          ? (abLang === 'bn' ? `🎉 দারুণ! ${toBn(target)} মিলেছে!` : `🎉 Great! ${target}!`)
          : (abLang === 'bn' ? `লক্ষ্য: ${toBn(target)}` : `Target: ${target}`);
      } else {
        targetEl.hidden = true;
      }
    }

    if (!fromSync && isSynced() && syncHandFromValue && total <= 99) {
      syncHandFromValue(total);
    }
    notifySoroChange();

    if (acted) {
      playClick(won);
      if (won) {
        speakAbacus(`দারুণ! ${bnNumberWord(target)}`, `Awesome! ${target}`);
        if (quizLevel) {
          streak++; score += quizLevel === 'pro' ? 30 : quizLevel === 'medium' ? 20 : 10;
          if (quizStreakEl) quizStreakEl.textContent = abFmt(streak);
          if (quizScoreEl) quizScoreEl.textContent = abFmt(score);
          setTimeout(nextQuizQuestion, 1350);
        }
      } else {
        speakAbacus(sayBn, sayEn);
      }
    }
    prev = total;
  };

  syncSorobanFromValue = (val) => {
    stopSoroDemo();
    target = null; quizLevel = null;
    setStateFromNumber(val);
    render(false, 0, null, true);
  };
  refreshSoroLang = () => {
    if (quizStreakEl) quizStreakEl.textContent = abFmt(streak);
    if (quizScoreEl) quizScoreEl.textContent = abFmt(score);
    if (quizPrompt && quizLevel && target !== null) {
      quizPrompt.textContent = abLang === 'bn' ? `বিডস সরিয়ে বানাও: ${toBn(target)}` : `Build on Soroban: ${target}`;
    }
    render(false, 0, null, true);
  };

  // Zero-latency pointerdown bead interaction + keyboard support
  rods.forEach((r, i) => {
    const topBead = r.querySelector('.bead.top');
    const actTop = () => {
      stopSoroDemo();
      prev = sum(); state[i].h ^= 1; render(true, sum() - prev);
    };
    topBead.addEventListener('pointerdown', (e) => { e.preventDefault(); actTop(); });
    topBead.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); actTop(); } });

    r.querySelectorAll('.bead.bot').forEach((b, bi) => {
      const actBot = () => {
        stopSoroDemo();
        prev = sum(); state[i].e = state[i].e === bi + 1 ? bi : bi + 1; render(true, sum() - prev);
      };
      b.addEventListener('pointerdown', (e) => { e.preventDefault(); actBot(); });
      b.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); actBot(); } });
    });
  });

  resetBtn?.addEventListener('click', () => {
    stopSoroDemo();
    target = null; quizLevel = null;
    document.querySelectorAll('[data-soro-demo],[data-abacus-target],[data-quiz-level]').forEach((x) => x.classList.remove('active'));
    prev = sum(); state.forEach((s) => { s.h = 0; s.e = 0; }); render(true, -prev);
  });

  // Playable Step-by-Step Animated Soroban Demos (Rod indices: 0=1000s, 1=100s, 2=10s, 3=1s)
  const SORO_DEMOS = {
    add45: [
      [0, -1, null, 'ধাপ ১: রিসেট (০)', 'Step 1: Reset to 0', 'শূন্য', 'Zero'],
      [1, 3, 'bot', 'ধাপ ২: এককের ঘরে ১ তুলি', 'Step 2: Lift 1 on Ones', 'এক', 'One'],
      [2, 3, 'bot', 'ধাপ ৩: আরও ১ তুলি = ২', 'Step 3: Lift 1 more = 2', 'দুই', 'Two'],
      [3, 3, 'bot', 'ধাপ ৪: ৩টি বিড = ৩', 'Step 4: 3 beads = 3', 'তিন', 'Three'],
      [4, 3, 'bot', 'ধাপ ৫: নিচে ৪টি বিড = ৪', 'Step 5: 4 earth beads = 4', 'চার', 'Four'],
      [9, 3, 'top', 'ধাপ ৬: উপরে ৫ নামাই — ৪ + ৫ = ৯!', 'Step 6: Drop 5 above — 4 + 5 = 9!', 'চার যোগ পাঁচ সমান নয়', 'Four plus five equals nine'],
    ],
    make27: [
      [0, -1, null, 'ধাপ ১: শুরু ০ থেকে', 'Step 1: Start from 0', 'শূন্য', 'Zero'],
      [20, 2, 'bot', 'ধাপ ২: দশকের ঘরে ২ তুলি = ২০', 'Step 2: Lift 2 on Tens = 20', 'বিশ', 'Twenty'],
      [25, 3, 'top', 'ধাপ ৩: এককে ৫ নামাই: ২০ + ৫ = ২৫', 'Step 3: Drop 5 on Ones: 20 + 5 = 25', 'বিশ যোগ পাঁচ সমান পঁচিশ', 'Twenty plus five equals twenty five'],
      [27, 3, 'bot', 'ধাপ ৪: এককে ২ তুলি: ২৫ + ২ = ২৭!', 'Step 4: Lift 2 on Ones: 25 + 2 = 27!', 'পঁচিশ যোগ দুই সমান সাতাশ', 'Twenty five plus two equals twenty seven'],
    ],
    make158: [
      [0, -1, null, 'ধাপ ১: শুরু ০ থেকে', 'Step 1: Start from 0', 'শূন্য', 'Zero'],
      [100, 1, 'bot', 'ধাপ ২: শতকের ঘরে ১ তুলি = ১০০', 'Step 2: Lift 1 on Hundreds = 100', 'এক শত', 'One hundred'],
      [150, 2, 'top', 'ধাপ ৩: দশকে ৫ নামাই = ১৫০', 'Step 3: Drop 5 on Tens = 150', 'এক শত পঞ্চাশ', 'One hundred fifty'],
      [155, 3, 'top', 'ধাপ ৪: এককে ৫ নামাই = ১৫৫', 'Step 4: Drop 5 on Ones = 155', 'এক শত পঞ্চান্ন', 'One hundred fifty five'],
      [158, 3, 'bot', 'ধাপ ৫: এককে ৩ তুলি = ১৫৮!', 'Step 5: Lift 3 on Ones = 158!', 'এক শত আটান্ন', 'One hundred fifty eight'],
    ],
    add2455: [
      [0, -1, null, 'ধাপ ১: প্রথমে ২৪ বানাই', 'Step 1: First build 24', 'শূন্য', 'Zero'],
      [20, 2, 'bot', 'ধাপ ২: দশকের ঘরে ২ তুলি = ২০', 'Step 2: Lift 2 on Tens = 20', 'বিশ', 'Twenty'],
      [24, 3, 'bot', 'ধাপ ৩: এককে ৪ তুলি = ২৪', 'Step 3: Lift 4 on Ones = 24', 'চব্বিশ', 'Twenty four'],
      [74, 2, 'top', 'ধাপ ৪: +৫০ করতে দশকে ৫ নামাই = ৭৪', 'Step 4: Add 50 by dropping 5 on Tens = 74', 'চব্বিশ যোগ পঞ্চাশ সমান চুয়াত্তর', 'Twenty four plus fifty equals seventy four'],
      [79, 3, 'top', 'ধাপ ৫: +৫ করতে এককে ৫ নামাই = ৭৯!', 'Step 5: Add 5 by dropping 5 on Ones = 79!', 'চুয়াত্তর যোগ পাঁচ সমান উনআশি', 'Seventy four plus five equals seventy nine'],
    ],
  };

  document.querySelectorAll('[data-soro-demo]').forEach((btn) => {
    btn.addEventListener('click', () => {
      warmAudio();
      stopSoroDemo();
      target = null; quizLevel = null;
      document.querySelectorAll('[data-soro-demo],[data-abacus-target],[data-quiz-level]').forEach((x) => x.classList.remove('active'));
      btn.classList.add('active');
      const steps = SORO_DEMOS[btn.dataset.soroDemo];
      if (!steps) return;
      let idx = 0;
      const runStep = () => {
        const [val, rodIdx, part, mBn, mEn, sBn, sEn] = steps[idx];
        const isLast = idx === steps.length - 1;
        setStateFromNumber(val);
        render(false, 0, abLang === 'bn' ? mBn : mEn);
        if (rodIdx >= 0) pulseRod(rodIdx, part);
        playClick(isLast);
        speakAbacus(sBn, sEn);
        idx++;
        if (idx < steps.length) {
          soroDemoTimer = setTimeout(runStep, 1250);
        } else {
          soroDemoTimer = setTimeout(() => {
            soro.querySelectorAll('.bead.demo-pulse').forEach((b) => b.classList.remove('demo-pulse'));
          }, 1400);
        }
      };
      runStep();
    });
  });

  document.querySelectorAll('[data-abacus-target]').forEach((btn) => {
    btn.addEventListener('click', () => {
      warmAudio();
      stopSoroDemo();
      quizLevel = null;
      document.querySelectorAll('[data-soro-demo],[data-abacus-target],[data-quiz-level]').forEach((x) => x.classList.remove('active'));
      btn.classList.add('active');
      const v = btn.dataset.abacusTarget;
      target = v === 'random' ? Math.floor(Math.random() * 88) + 11 : +v;
      state.forEach((s) => { s.h = 0; s.e = 0; });
      prev = 0;
      render(false);
      speakAbacus(`${bnNumberWord(target)} বানাও`, `Make ${target}`);
    });
  });

  document.querySelectorAll('[data-quiz-level]').forEach((btn) => {
    btn.addEventListener('click', () => {
      warmAudio();
      stopSoroDemo();
      document.querySelectorAll('[data-soro-demo],[data-abacus-target],[data-quiz-level]').forEach((x) => x.classList.remove('active'));
      btn.classList.add('active');
      quizLevel = btn.dataset.quizLevel;
      nextQuizQuestion();
    });
  });

  // Expose clean bridge for optional Three.js 3D Soroban renderer
  window.FBEDU_SOROBAN = {
    getState: () => state.map((s) => ({ h: s.h, e: s.e })),
    toggleTop: (i) => {
      if (!state[i]) return;
      warmAudio();
      stopSoroDemo();
      prev = sum(); state[i].h ^= 1; render(true, sum() - prev);
    },
    toggleBot: (i, bi) => {
      if (!state[i]) return;
      warmAudio();
      stopSoroDemo();
      prev = sum(); state[i].e = state[i].e === bi + 1 ? bi : bi + 1; render(true, sum() - prev);
    },
    onChange: (cb) => { if (typeof cb === 'function') soroChangeListeners.push(cb); },
  };

  // Initialize synchronized state (27 on abacus.php when Hand Abacus is present, 0 on homepage)
  if (handStage && isSynced()) {
    setStateFromNumber(27);
  }
  render(false, 0, null, true);
})();
