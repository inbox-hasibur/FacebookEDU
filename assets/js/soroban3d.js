/**
 * FacebookEDU — Interactive 3D Walnut Soroban Abacus (Three.js)
 * Loaded only on abacus.php as an ES module for zero homepage bloat.
 * - Real lathe-turned beveled wooden beads, procedural wood grain, soft shadows
 * - Direct 3D bead raycasting + smooth drag-to-orbit camera + 60fps spring glide
 * - 100% synced with 2D Soroban, Hand Abacus, Animated Demos & Quiz Mode
 */
import * as THREE from 'https://unpkg.com/three@0.160.0/build/three.module.js';

const host = document.getElementById('soroban3dHost');
if (host) {
  let initialized = false;
  let running = false;
  let rafId = 0;
  let renderer, scene, camera, rig;
  const beadMeshes = []; // [rodIdx] => { top, bot: [0..3], topTargetY, botTargetY: [0..3] }
  const interactiveMeshes = [];

  // Procedural subtle wood texture (zero external image downloads)
  const makeWoodTexture = (baseHex, grainHex) => {
    const c = document.createElement('canvas');
    c.width = 256; c.height = 128;
    const ctx = c.getContext('2d');
    ctx.fillStyle = baseHex;
    ctx.fillRect(0, 0, 256, 128);
    ctx.strokeStyle = grainHex;
    for (let i = 0; i < 42; i++) {
      ctx.globalAlpha = 0.08 + Math.random() * 0.14;
      ctx.lineWidth = 1 + Math.random() * 2;
      ctx.beginPath();
      const y = (i / 42) * 128;
      ctx.moveTo(0, y);
      ctx.bezierCurveTo(85, y + (Math.random() - 0.5) * 8, 170, y + (Math.random() - 0.5) * 8, 256, y);
      ctx.stroke();
    }
    const tex = new THREE.CanvasTexture(c);
    tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
  };

  // Smooth lathe-turned traditional Soroban bead profile (rounded biconical)
  const createBeadGeometry = () => {
    const pts = [
      new THREE.Vector2(0.09, -0.22),
      new THREE.Vector2(0.24, -0.21),
      new THREE.Vector2(0.42, -0.09),
      new THREE.Vector2(0.46, 0.0),
      new THREE.Vector2(0.42, 0.09),
      new THREE.Vector2(0.24, 0.21),
      new THREE.Vector2(0.09, 0.22),
    ];
    return new THREE.LatheGeometry(pts, 32);
  };

  // Vertical layout constants
  const ROD_X = [-2.25, -0.75, 0.75, 2.25];
  const TOP_OFF_Y = 1.62;
  const TOP_ON_Y = 0.94;
  const BOT_OFF_Y = [-0.52, -1.00, -1.48, -1.96];
  const BOT_ON_Y = [0.06, -0.42, -0.90, -1.38];

  let targetRotX = 0.14;
  let targetRotY = 0;

  const syncTargetsFromBridge = () => {
    const api = window.FBEDU_SOROBAN;
    if (!api || !beadMeshes.length) return;
    const st = api.getState();
    st.forEach((rodState, i) => {
      const m = beadMeshes[i];
      if (!m) return;
      m.topTargetY = rodState.h === 1 ? TOP_ON_Y : TOP_OFF_Y;
      for (let bi = 0; bi < 4; bi++) {
        m.botTargetY[bi] = bi < rodState.e ? BOT_ON_Y[bi] : BOT_OFF_Y[bi];
      }
    });
  };

  const initScene = () => {
    if (initialized) return;
    initialized = true;

    try {
      renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
    } catch (_) {
      host.innerHTML = '<div class="soro3d-fallback">WebGL 3D is unavailable on this browser. Switch to 2D mode.</div>';
      return;
    }

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.08;
    host.innerHTML = '';
    host.appendChild(renderer.domElement);

    scene = new THREE.Scene();
    camera = new THREE.PerspectiveCamera(34, 16 / 10, 0.1, 40);
    camera.position.set(0, 0.5, 9.1);
    camera.lookAt(0, -0.05, 0);

    // Studio 3-point lighting
    scene.add(new THREE.HemisphereLight(0xffffff, 0xd8dce3, 0.95));
    const key = new THREE.DirectionalLight(0xfff9f0, 1.35);
    key.position.set(4.5, 6.5, 7.5);
    key.castShadow = true;
    key.shadow.mapSize.set(1024, 1024);
    key.shadow.camera.near = 1;
    key.shadow.camera.far = 22;
    key.shadow.camera.left = -5; key.shadow.camera.right = 5;
    key.shadow.camera.top = 4; key.shadow.camera.bottom = -4;
    key.shadow.bias = -0.0005;
    scene.add(key);

    const rim = new THREE.DirectionalLight(0xe2e8f0, 0.55);
    rim.position.set(-5, -2, 4);
    scene.add(rim);

    rig = new THREE.Group();
    scene.add(rig);

    // Materials (Strict cohesive walnut + charcoal + single slate-teal accent)
    const frameMat = new THREE.MeshStandardMaterial({
      map: makeWoodTexture('#2e1c11', '#1a0f08'),
      roughness: 0.42, metalness: 0.06,
    });
    const backMat = new THREE.MeshStandardMaterial({
      color: 0xf4f2ec, roughness: 0.85, metalness: 0.0,
    });
    const rodMat = new THREE.MeshStandardMaterial({
      color: 0xd9c7a8, roughness: 0.35, metalness: 0.25,
    });
    const earthBeadMat = new THREE.MeshStandardMaterial({
      map: makeWoodTexture('#a8632d', '#6e3a13'),
      roughness: 0.34, metalness: 0.05,
    });
    const heavenBeadMat = new THREE.MeshStandardMaterial({
      map: makeWoodTexture('#0f766e', '#0a4d47'),
      roughness: 0.3, metalness: 0.08,
    });
    const dotMat = new THREE.MeshStandardMaterial({ color: 0xfafaf9, roughness: 0.25 });

    // Backboard
    const back = new THREE.Mesh(new THREE.BoxGeometry(6.6, 4.7, 0.16), backMat);
    back.position.set(0, -0.08, -0.34);
    back.receiveShadow = true;
    rig.add(back);

    // Sculpted Frame Rails
    const addBar = (w, h, d, x, y, z) => {
      const m = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), frameMat);
      m.position.set(x, y, z);
      m.castShadow = true; m.receiveShadow = true;
      rig.add(m);
    };
    addBar(7.05, 0.34, 0.72, 0, 2.26, 0);    // Top rail
    addBar(7.05, 0.34, 0.72, 0, -2.42, 0);   // Bottom rail
    addBar(0.34, 5.02, 0.72, -3.35, -0.08, 0); // Left rail
    addBar(0.34, 5.02, 0.72, 3.35, -0.08, 0);  // Right rail
    addBar(6.5, 0.24, 0.56, 0, 0.52, 0.04);  // Center Divider Beam

    // Unit dots on 1000s (index 0) and 1s (index 3)
    [0, 3].forEach((ri) => {
      const dot = new THREE.Mesh(new THREE.SphereGeometry(0.055, 16, 16), dotMat);
      dot.position.set(ROD_X[ri], 0.52, 0.33);
      rig.add(dot);
    });

    // 4 Rods & Beveled Beads
    const beadGeo = createBeadGeometry();
    const rodGeo = new THREE.CylinderGeometry(0.068, 0.068, 4.42, 18);

    ROD_X.forEach((x, ri) => {
      const rod = new THREE.Mesh(rodGeo, rodMat);
      rod.position.set(x, -0.08, 0);
      rod.castShadow = true;
      rig.add(rod);

      const topMesh = new THREE.Mesh(beadGeo, heavenBeadMat.clone());
      topMesh.position.set(x, TOP_OFF_Y, 0);
      topMesh.castShadow = true; topMesh.receiveShadow = true;
      topMesh.userData = { rod: ri, kind: 'top' };
      rig.add(topMesh);
      interactiveMeshes.push(topMesh);

      const bots = [];
      for (let bi = 0; bi < 4; bi++) {
        const bm = new THREE.Mesh(beadGeo, earthBeadMat.clone());
        bm.position.set(x, BOT_OFF_Y[bi], 0);
        bm.castShadow = true; bm.receiveShadow = true;
        bm.userData = { rod: ri, kind: 'bot', idx: bi };
        rig.add(bm);
        interactiveMeshes.push(bm);
        bots.push(bm);
      }

      beadMeshes.push({
        top: topMesh,
        bot: bots,
        topTargetY: TOP_OFF_Y,
        botTargetY: [...BOT_OFF_Y],
      });
    });

    // Raycaster + Pointer Drag-to-Orbit + Direct Bead Tap
    const raycaster = new THREE.Raycaster();
    const pointer = new THREE.Vector2();
    let dragging = false;
    let dragged = false;
    let downX = 0, downY = 0;

    const getHit = (e) => {
      const rect = renderer.domElement.getBoundingClientRect();
      pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
      pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
      raycaster.setFromCamera(pointer, camera);
      const hits = raycaster.intersectObjects(interactiveMeshes, false);
      return hits.length ? hits[0].object : null;
    };

    renderer.domElement.addEventListener('pointerdown', (e) => {
      const hit = getHit(e);
      if (hit && window.FBEDU_SOROBAN) {
        e.preventDefault();
        const { rod, kind, idx } = hit.userData;
        if (kind === 'top') window.FBEDU_SOROBAN.toggleTop(rod);
        else window.FBEDU_SOROBAN.toggleBot(rod, idx);
        // Subtle tactile pop feedback
        hit.scale.set(1.09, 1.09, 1.09);
        return;
      }
      dragging = true;
      dragged = false;
      downX = e.clientX;
      downY = e.clientY;
    });

    window.addEventListener('pointermove', (e) => {
      if (!dragging) return;
      const dx = e.clientX - downX;
      const dy = e.clientY - downY;
      if (Math.abs(dx) > 3 || Math.abs(dy) > 3) dragged = true;
      downX = e.clientX;
      downY = e.clientY;
      targetRotY = Math.max(-0.48, Math.min(0.48, targetRotY + dx * 0.0055));
      targetRotX = Math.max(-0.18, Math.min(0.55, targetRotX + dy * 0.005));
    });

    window.addEventListener('pointerup', () => { dragging = false; });

    renderer.domElement.addEventListener('dblclick', () => {
      targetRotX = 0.14;
      targetRotY = 0;
    });

    // Resize observer
    const fit = () => {
      if (!renderer || !host.clientWidth) return;
      const w = host.clientWidth;
      const h = Math.max(270, Math.min(360, Math.round(w * 0.62)));
      renderer.setSize(w, h, false);
      camera.aspect = w / h;
      camera.updateProjectionMatrix();
    };
    const ro = new ResizeObserver(fit);
    ro.observe(host);
    fit();

    if (window.FBEDU_SOROBAN) {
      window.FBEDU_SOROBAN.onChange(syncTargetsFromBridge);
    }
    syncTargetsFromBridge();
  };

  const animate = () => {
    if (!running) return;
    rafId = requestAnimationFrame(animate);
    if (!rig || !renderer) return;

    rig.rotation.x += (targetRotX - rig.rotation.x) * 0.12;
    rig.rotation.y += (targetRotY - rig.rotation.y) * 0.12;

    for (let i = 0; i < beadMeshes.length; i++) {
      const m = beadMeshes[i];
      m.top.position.y += (m.topTargetY - m.top.position.y) * 0.28;
      m.top.scale.lerp(new THREE.Vector3(1, 1, 1), 0.2);
      for (let bi = 0; bi < 4; bi++) {
        const b = m.bot[bi];
        b.position.y += (m.botTargetY[bi] - b.position.y) * 0.28;
        b.scale.lerp(new THREE.Vector3(1, 1, 1), 0.2);
      }
    }
    renderer.render(scene, camera);
  };

  const start3D = () => {
    initScene();
    syncTargetsFromBridge();
    if (!running) {
      running = true;
      animate();
    }
  };

  const stop3D = () => {
    running = false;
    if (rafId) cancelAnimationFrame(rafId);
  };

  // Toggle 2D <-> 3D buttons inside soroban widget
  const board2d = document.getElementById('soroban2dBoard');
  const stage3d = document.getElementById('soroban3dStage');
  const setMode = (mode) => {
    const is3d = mode === '3d';
    document.querySelectorAll('[data-soro-mode]').forEach((b) => {
      b.classList.toggle('active', b.dataset.soroMode === mode);
    });
    if (board2d) board2d.hidden = is3d;
    if (stage3d) stage3d.hidden = !is3d;
    if (is3d) start3D();
    else stop3D();
  };

  document.querySelectorAll('[data-soro-mode]').forEach((btn) => {
    btn.addEventListener('click', () => setMode(btn.dataset.soroMode));
  });

  // Auto-start 3D if stage is visible by default
  if (stage3d && !stage3d.hidden) {
    start3D();
  }
}
