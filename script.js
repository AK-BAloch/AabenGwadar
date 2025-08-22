// script-3d.js
// Basic three.js scene: a blue cylinder that floats/rotates.
// If three.js not loaded, fail silently.
(function(){
  // init tilt on all cards
  document.addEventListener('DOMContentLoaded', () => {
    const tiltEls = document.querySelectorAll('.tilt-card');
    if (window.VanillaTilt) VanillaTilt.init(tiltEls, { glare: true, "max-glare": 0.12, speed: 400 });

    // Attempt to start three.js scene
    try { initThree(); } catch(e){ console.warn('3D init failed', e); }
  });

  function initThree(){
    const container = document.getElementById('three-root');
    if (!container || !window.THREE) return;

    // scene
    const scene = new THREE.Scene();
    scene.fog = new THREE.FogExp2(0x071021, 0.02);

    // camera
    const w = container.clientWidth, h = container.clientHeight;
    const camera = new THREE.PerspectiveCamera(35, w/h, 0.1, 1000);
    camera.position.set(0, 0.6, 3);

    // renderer
    const renderer = new THREE.WebGLRenderer({ antialias:true, alpha:true });
    renderer.setSize(w, h);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    container.appendChild(renderer.domElement);

    // light
    const hemi = new THREE.HemisphereLight(0xffffff, 0x222233, 0.9);
    scene.add(hemi);
    const dir = new THREE.DirectionalLight(0xffffff, 0.7);
    dir.position.set(3, 4, 2);
    scene.add(dir);

    // bottle-like geometry (cylinder + rounded cap)
    const material = new THREE.MeshStandardMaterial({ color: 0x2fc3e6, metalness:0.15, roughness:0.35, transparent:true, opacity:0.95 });
    const body = new THREE.Mesh(new THREE.CylinderGeometry(0.55,0.5,1.6,48,1,true), material);
    body.position.y = 0;
    scene.add(body);

    // cap
    const capMat = new THREE.MeshStandardMaterial({ color: 0xffffff, metalness:0.2, roughness:0.4 });
    const cap = new THREE.Mesh(new THREE.CylinderGeometry(0.32,0.32,0.18,32), capMat);
    cap.position.y = 0.9;
    scene.add(cap);

    // subtle water surface inside - thin plane with gradient
    const innerMat = new THREE.MeshPhongMaterial({ color:0x9fe9ff, opacity:0.18, transparent:true });
    const inner = new THREE.Mesh(new THREE.CircleGeometry(0.45, 32), innerMat);
    inner.rotation.x = -Math.PI/2;
    inner.position.y = -0.3;
    scene.add(inner);

    // base small shadow plane
    const shadowMat = new THREE.ShadowMaterial({ opacity:0.25 });
    const shadow = new THREE.Mesh(new THREE.PlaneGeometry(3.5,3.5), shadowMat);
    shadow.rotation.x = -Math.PI/2;
    shadow.position.y = -1.4;
    scene.add(shadow);

    // group for animation
    const group = new THREE.Group();
    group.add(body); group.add(cap); group.add(inner);
    scene.add(group);

    // animate
    let clock = new THREE.Clock();
    function animate(){
      requestAnimationFrame(animate);
      const t = clock.getElapsedTime();
      group.rotation.y = Math.sin(t*0.6) * 0.25;
      group.position.y = Math.sin(t*1.1) * 0.08;
      renderer.render(scene, camera);
    }
    animate();

    // handle resize
    window.addEventListener('resize', () => {
      const W = container.clientWidth, H = container.clientHeight;
      camera.aspect = W/H;
      camera.updateProjectionMatrix();
      renderer.setSize(W,H);
    });
  }
})();
