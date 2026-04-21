<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Birthday, Sweet Darling</title>
    <style>
        body { margin: 0; background: #fafafa; font-family: sans-serif; overflow-x: hidden; }
        
        #ui {
            position: fixed; top: 20px; width: 100%; text-align: center;
            color: #e7568b; pointer-events: none; z-index: 10;
            text-transform: uppercase; letter-spacing: 2px;
            /* Smoother UI transition */
            transition: opacity 0.5s ease-out, transform 0.5s ease-out;
        }

        #container { 
            position: fixed; top: 0; left: 0; 
            /* Added blur transition for a "dreamy" fade */
            transition: opacity 1.2s cubic-bezier(0.4, 0, 0.2, 1), filter 1.2s ease; 
        }

        .spacer { height: 300vh; pointer-events: none; }

        /* Smoothed Poem Section */
        #poem-wrap {
            position: relative;
            margin-top: 180vh;
            padding: 10vh 20px;
            text-align: center;
            z-index: 20;
            background: rgba(255, 255, 255, 0.95);
            min-height: 100vh;
            /* Soft top edge */
            box-shadow: 0 -50px 100px rgba(255, 255, 255, 1);
        }

        .poem-line {
            font-size: 1.8rem;
            color: #e7568b;
            margin: 40px 0;
            opacity: 0;
            filter: blur(5px);
            transform: translateY(40px);
            /* Staggered entrance feel */
            transition: opacity 1.2s ease, transform 1.2s cubic-bezier(0.16, 1, 0.3, 1), filter 1.2s ease;
        }

        .poem-line.visible { 
            opacity: 1; 
            transform: translateY(0); 
            filter: blur(0px);
        }
    </style>
</head>
<body>
    <div id="ui">
        <h1>Happy 21st Birthday</h1>
        <p style="color: #e91e63;">Scroll down to read your poem</p>
    </div>
    <div id="container"></div>

    <div id="poem-wrap">
        <div class="poem-line">I remember when I first met you.</div>
        <div class="poem-line">I was captivated by your beauty and over time your heart.</div>
        <div class="poem-line">I learned of a woman who tried her best.</div>
        <div class="poem-line">Who is creative with a loving soul, who would eventually care for me, then become deeply loved by me.</div>
        <div class="poem-line">The time we spend together creates echoes in time.</div>
        <div class="poem-line">Echoes that become memories. </div>
        <div class="poem-line">Forming the story of us.</div>
        <div class="poem-line">As your birthday approaches, we have another chapter in our beautiful story.</div>
        <div class="poem-line">Our book is still being written.</div>
        <div class="poem-line">It is filled with many things that will make you happy.</div>
        <div class="poem-line">The future of you laughing with friends.</div>
        <div class="poem-line">Wearing beautiful pink gowns.</div>
        <div class="poem-line">Swimming and camping with those closest to you.</div>
        <div class="poem-line">Kissing me and holding my hand.</div>
        <div class="poem-line">You writing poetry and making designs.</div>
        <div class="poem-line">It is your story and how you build a life of happiness.</div>
        <div class="poem-line">Happy birthday my sweet darling.</div>
        <div class="poem-line">And remember to make 21 wishes.</div>
    </div>

    <div class="spacer"></div>

    <script type="importmap">
        { "imports": { "three": "https://unpkg.com/three@0.160.0/build/three.module.js" } }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <script type="module">
        import * as THREE from 'three';

        const scene = new THREE.Scene();
        scene.background = new THREE.Color(0xfafafa);
        const camera = new THREE.PerspectiveCamera(50, window.innerWidth / window.innerHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ antialias: true });
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.setPixelRatio(window.devicePixelRatio);
        document.getElementById('container').appendChild(renderer.domElement);

        const group = new THREE.Group();
        scene.add(group);

        scene.add(new THREE.AmbientLight(0xffffff, 1.3));
        const light = new THREE.DirectionalLight(0xffffff, 0.8);
        light.position.set(5, 10, 7);
        scene.add(light);

        // --- Your Exact Materials ---
        const CAKE_PINK = 0xf8adc9;
        const ICING_CREAM = 0xfff0f1;
        const ROSETTE_PINK = 0xf48fb1;

        const cakeMat = new THREE.MeshStandardMaterial({ color: CAKE_PINK, roughness: 0.8 });
        const icingMat = new THREE.MeshStandardMaterial({ color: ICING_CREAM, roughness: 0.9 });

        function applyJitter(geometry, amount = 0.03) {
            const pos = geometry.attributes.position;
            for (let i = 0; i < pos.count; i++) {
                pos.setXYZ(i, pos.getX(i) + (Math.random() - 0.5) * amount, pos.getY(i) + (Math.random() - 0.5) * amount, pos.getZ(i) + (Math.random() - 0.5) * amount);
            }
            geometry.computeVertexNormals();
        }

        const cake = new THREE.Mesh(new THREE.CylinderGeometry(2.5, 2.5, 4, 64), [cakeMat, new THREE.MeshStandardMaterial({ color: ICING_CREAM, roughness: 0.4 }), cakeMat]);
        group.add(cake);

        // Piped Ring
        const ringGeo = new THREE.TorusGeometry(2.5, 0.12, 20, 100);
        applyJitter(ringGeo, 0.05);
        const pipedRing = new THREE.Mesh(ringGeo, icingMat);
        pipedRing.rotation.x = Math.PI / 2; pipedRing.position.y = 2; group.add(pipedRing);

        // Rosettes
        function createPipedRosette(x, z) {
            const pts = [];
            for (let i = 0; i < 16; i++) {
                const r = i % 2 === 0 ? 0.35 : 0.22;
                const a = (i / 16) * Math.PI * 2;
                pts.push(new THREE.Vector2(Math.cos(a) * r, Math.sin(a) * r));
            }
            const sShape = new THREE.Shape(pts);
            const rosMat = new THREE.MeshStandardMaterial({ color: ROSETTE_PINK, roughness: 0.9 });
            const rGroup = new THREE.Group();
            for(let j=0; j<3; j++) {
                const geo = new THREE.ExtrudeGeometry(sShape, {depth: 0.15, bevelEnabled: true});
                applyJitter(geo, 0.04);
                const layer = new THREE.Mesh(geo, rosMat);
                layer.rotation.x = Math.PI/2; layer.rotation.y = j * 0.8; layer.position.y = j * 0.1;
                layer.scale.set(1 - j*0.2, 1, 1 - j*0.2); rGroup.add(layer);
            }
            rGroup.position.set(x, 2.05, z); group.add(rGroup);
        }
        for (let i = 0; i < 10; i++) {
            const a = (i / 10) * Math.PI * 2;
            createPipedRosette(Math.cos(a) * 1.7, Math.sin(a) * 1.7);
        }

        // Candles
        const flames = [];
        for (let i = 0; i < 4; i++) {
            const a = (i / 4) * Math.PI * 2 + 0.5;
            const c = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.04, 1.2), new THREE.MeshStandardMaterial({color: 0xffffff}));
            c.position.set(Math.cos(a) * 1, 2.6, Math.sin(a) * 1);
            const f = new THREE.Mesh(new THREE.SphereGeometry(0.12), new THREE.MeshBasicMaterial({color: 0xffaa00}));
            f.position.y = 0.7; c.add(f); flames.push(f); group.add(c);
        }

        camera.position.set(0, 8, 11);
        camera.lookAt(0, 0, 0);

        // --- Smoothed Animation Loop ---
        function animate() {
            requestAnimationFrame(animate);
            group.rotation.y += 0.005;
            flames.forEach(f => f.scale.set(1, 1 + Math.random() * 0.5, 1));
            renderer.render(scene, camera);
        }
        animate();

        // --- Advanced Transition Logic ---
        const ui = document.getElementById('ui');
        const canvasContainer = document.getElementById('container');
        const lines = document.querySelectorAll('.poem-line');
        let fired = false;

        window.addEventListener('scroll', () => {
            const y = window.scrollY;
            const h = window.innerHeight;

            // 1. Precise Confetti Trigger
            if (y > 400 && !fired) {
                confetti({ particleCount: 180, spread: 80, origin: { y: 0.6 }, colors: ['#e91e63', '#ffffff', '#d4af37'] });
                fired = true;
            }

            // 2. Parallax and Cinematic Fade
            if (y > h * 0.4) {
                const progress = Math.min(1, (y - h * 0.4) / (h * 0.8));
                
                // Fade and Blur
                canvasContainer.style.opacity = 1 - progress;
                canvasContainer.style.filter = `blur(${progress * 15}px)`;
                
                // UI Lift and Fade
                ui.style.opacity = 1 - (progress * 1.5);
                ui.style.transform = `translateY(-${progress * 100}px)`;
                
                // Subtle camera pushback
                camera.position.z = 11 + (progress * 5);
            } else {
                canvasContainer.style.opacity = 1;
                canvasContainer.style.filter = 'blur(0px)';
                ui.style.opacity = 1;
                ui.style.transform = 'translateY(0)';
                camera.position.z = 11;
            }

            // 3. Staggered Poem Reveal
            lines.forEach(line => {
                const rect = line.getBoundingClientRect();
                if (rect.top < h * 0.8) {
                    line.classList.add('visible');
                }
            });

            if (y < 100) fired = false;
        });

        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });
    </script>
</body>
</html>