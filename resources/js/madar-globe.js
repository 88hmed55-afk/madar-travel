import * as THREE from './three.module.js';

/**
 * MADAR 3D Planetary Travel Atelier
 * Interactive 3D Globe with real destination waypoints, orbital arcs & HUD card.
 */

export function initMadarGlobe(containerId = 'madar-globe-canvas', cardId = 'madar-globe-hud') {
    const container = document.getElementById(containerId);
    const hudCard = document.getElementById(cardId);
    if (!container) return;

    // Prices are formatted by Laravel so the globe follows the visitor's
    // selected currency instead of carrying hardcoded USD labels.
    let displayPrices = {};
    try {
        displayPrices = JSON.parse(container.dataset.globePrices || '{}');
    } catch (error) {
        displayPrices = {};
    }

    // Reduced motion check
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Destination Data Registry
    const destinations = [
        {
            id: 'santorini',
            nameAr: 'سانتوريني، اليونان',
            nameEn: 'Santorini, Greece',
            lat: 36.3932,
            lon: 25.4615,
            tagAr: 'ملاذ كلاسيكي · استرخاء',
            tagEn: 'Iconic Haven · Relaxation',
            slug: 'santorini',
            color: 0xC2A36B
        },
        {
            id: 'tokyo',
            nameAr: 'طوكيو وكيوتو، اليابان',
            nameEn: 'Tokyo & Kyoto, Japan',
            lat: 35.6762,
            lon: 139.6503,
            tagAr: 'ثقافة واستكشاف مستقبلي',
            tagEn: 'Future Tech & Ancient Zen',
            slug: 'tokyo',
            color: 0xC96F4A
        },
        {
            id: 'alps',
            nameAr: 'جبال الألب، سويسرا',
            nameEn: 'Swiss Alps, Switzerland',
            lat: 45.9765,
            lon: 7.7491,
            tagAr: 'قمم ثلجية وملاذات نقية',
            tagEn: 'Alpine Retreat · Serenity',
            slug: 'swiss-alps',
            color: 0xC2A36B
        },
        {
            id: 'petra',
            nameAr: 'البتراء ووادي رم، الأردن',
            nameEn: 'Petra & Wadi Rum, Jordan',
            lat: 30.3285,
            lon: 35.4444,
            tagAr: 'عبق الحضارات والنجوم',
            tagEn: 'Nabataean Wonder · Heritage',
            slug: 'petra',
            color: 0xC96F4A
        },
        {
            id: 'bali',
            nameAr: 'بالي، إندونيسيا',
            nameEn: 'Bali, Indonesia',
            lat: -8.4095,
            lon: 115.1889,
            tagAr: 'طبيعة استوائية واستجمام',
            tagEn: 'Tropical Sanctuary',
            slug: 'bali',
            color: 0x5B8A78
        },
        {
            id: 'tromso',
            nameAr: 'ترومسو، النرويج',
            nameEn: 'Tromsø, Norway',
            lat: 69.6492,
            lon: 18.9553,
            tagAr: 'شفق قطبي وسحر الشمال',
            tagEn: 'Arctic Aurora Borealis',
            slug: 'tromso',
            color: 0xC2A36B
        },
        {
            id: 'paris',
            nameAr: 'باريس، فرنسا',
            nameEn: 'Paris, France',
            lat: 48.8566,
            lon: 2.3522,
            tagAr: 'فنون وأناقة خالدة',
            tagEn: 'Art & Grandeur',
            slug: 'paris',
            color: 0xC2A36B
        },
        {
            id: 'socotra',
            nameAr: 'سقطرى، اليمن',
            nameEn: 'Socotra, Yemen',
            lat: 12.4634,
            lon: 53.8237,
            tagAr: 'محمية عذرية وتنوع أسطوري',
            tagEn: 'Untouched Island Biosphere',
            slug: 'socotra',
            color: 0x5B8A78
        }
    ];

    destinations.forEach((destination) => {
        destination.price = displayPrices[destination.id] ?? '';
    });

    // Flight route connections
    const routes = [
        ['socotra', 'petra'],
        ['petra', 'santorini'],
        ['santorini', 'paris'],
        ['paris', 'alps'],
        ['paris', 'tromso'],
        ['paris', 'tokyo'],
        ['tokyo', 'bali'],
        ['bali', 'socotra']
    ];

    const width = container.clientWidth || 600;
    const height = container.clientHeight || 500;
    const radius = 100;

    // Scene & Camera
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 1000);
    camera.position.z = 270;

    // Renderer
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({
            canvas: container,
            antialias: true,
            alpha: true,
            powerPreference: 'high-performance'
        });
    } catch (e) {
        console.warn('[MADAR 3D] WebGL not supported, falling back.', e);
        return;
    }

    renderer.setSize(width, height);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

    // Globe Group
    const globeGroup = new THREE.Group();
    scene.add(globeGroup);

    // Initial tilt (Earth's axial tilt ~23.5 deg)
    globeGroup.rotation.x = 0.25;

    // 1. Procedural Dot-Grid Landmass Sphere
    const sphereGeo = new THREE.SphereGeometry(radius, 64, 64);
    
    // Canvas texture with luxury obsidian & gold dot-grid continents
    const canvas = document.createElement('canvas');
    canvas.width = 2048;
    canvas.height = 1024;
    const ctx = canvas.getContext('2d');
    
    // Deep obsidian space base
    ctx.fillStyle = '#141815';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    // Draw latitude & longitude grid lines (celestial orbits)
    ctx.strokeStyle = 'rgba(168, 139, 90, 0.12)';
    ctx.lineWidth = 1;
    for (let x = 0; x <= canvas.width; x += 128) {
        ctx.beginPath();
        ctx.moveTo(x, 0);
        ctx.lineTo(x, canvas.height);
        ctx.stroke();
    }
    for (let y = 0; y <= canvas.height; y += 64) {
        ctx.beginPath();
        ctx.moveTo(0, y);
        ctx.lineTo(canvas.width, y);
        ctx.stroke();
    }

    // Procedural glowing continent clusters (dots)
    const drawLandCluster = (cx, cy, rx, ry, density = 450) => {
        ctx.fillStyle = 'rgba(194, 163, 107, 0.35)';
        for (let i = 0; i < density; i++) {
            const angle = Math.random() * Math.PI * 2;
            const dist = Math.sqrt(Math.random());
            const px = cx + Math.cos(angle) * dist * rx;
            const py = cy + Math.sin(angle) * dist * ry;
            ctx.beginPath();
            ctx.arc(px, py, 1.5 + Math.random() * 1.5, 0, Math.PI * 2);
            ctx.fill();
        }
    };

    // World continent approximations
    drawLandCluster(450, 320, 180, 140, 500); // North America
    drawLandCluster(600, 680, 130, 220, 400); // South America
    drawLandCluster(1050, 300, 140, 100, 450); // Europe
    drawLandCluster(1100, 550, 160, 200, 550); // Africa
    drawLandCluster(1450, 350, 280, 160, 800); // Asia
    drawLandCluster(1650, 720, 140, 110, 350); // Australia
    drawLandCluster(1200, 420, 90, 70, 300);   // Middle East / Arabia

    const globeTexture = new THREE.CanvasTexture(canvas);
    const globeMat = new THREE.MeshPhongMaterial({
        map: globeTexture,
        bumpScale: 0.05,
        specular: new THREE.Color(0x345448),
        shininess: 15,
        transparent: true,
        opacity: 0.96
    });

    const globeMesh = new THREE.Mesh(sphereGeo, globeMat);
    globeGroup.add(globeMesh);

    // 2. Atmospheric Outer Glow
    const atmosGeo = new THREE.SphereGeometry(radius * 1.15, 32, 32);
    const atmosMat = new THREE.ShaderMaterial({
        vertexShader: `
            varying vec3 vNormal;
            void main() {
                vNormal = normalize(normalMatrix * normal);
                gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
            }
        `,
        fragmentShader: `
            varying vec3 vNormal;
            void main() {
                float intensity = pow(0.65 - dot(vNormal, vec3(0, 0, 1.0)), 2.0);
                gl_FragColor = vec4(0.76, 0.64, 0.42, 1.0) * intensity * 0.4;
            }
        `,
        blending: THREE.AdditiveBlending,
        side: THREE.BackSide,
        transparent: true
    });
    const atmosMesh = new THREE.Mesh(atmosGeo, atmosMat);
    globeGroup.add(atmosMesh);

    // Coordinate conversion: Lat/Lon -> Vector3
    const latLonToVector3 = (lat, lon, r) => {
        const phi = (90 - lat) * (Math.PI / 180);
        const theta = (lon + 180) * (Math.PI / 180);
        return new THREE.Vector3(
            -(r * Math.sin(phi) * Math.cos(theta)),
            r * Math.cos(phi),
            r * Math.sin(phi) * Math.sin(theta)
        );
    };

    // 3. Add Destination Waypoints & Interactive Pins
    const pinGroup = new THREE.Group();
    globeGroup.add(pinGroup);

    const pinMeshes = [];
    const pinDict = {};

    destinations.forEach((dest) => {
        const pos = latLonToVector3(dest.lat, dest.lon, radius + 1.5);
        pinDict[dest.id] = pos;

        // Core Pin (glowing brass sphere)
        const pinGeo = new THREE.SphereGeometry(2.5, 16, 16);
        const pinMat = new THREE.MeshBasicMaterial({ color: dest.color });
        const pin = new THREE.Mesh(pinGeo, pinMat);
        pin.position.copy(pos);
        pin.userData = dest;
        pinGroup.add(pin);
        pinMeshes.push(pin);

        // Pulsing Ring around Pin
        const ringGeo = new THREE.RingGeometry(3.5, 5, 24);
        const ringMat = new THREE.MeshBasicMaterial({
            color: dest.color,
            side: THREE.DoubleSide,
            transparent: true,
            opacity: 0.65
        });
        const ring = new THREE.Mesh(ringGeo, ringMat);
        ring.position.copy(pos);
        ring.lookAt(pos.clone().multiplyScalar(2));
        ring.userData = { isRing: true, baseScale: 1, pulseSpeed: 0.03 + Math.random() * 0.02 };
        pinGroup.add(ring);
    });

    // 4. Draw 3D Curved Bezier Flight Routes
    routes.forEach(([fromId, toId]) => {
        const p1 = pinDict[fromId];
        const p2 = pinDict[toId];
        if (!p1 || !p2) return;

        // Calculate mid-point and elevate it above the sphere
        const distance = p1.distanceTo(p2);
        const mid = p1.clone().add(p2).multiplyScalar(0.5);
        const midLength = mid.length();
        mid.normalize().multiplyScalar(radius + distance * 0.35);

        // Create Bezier Curve
        const curve = new THREE.QuadraticBezierCurve3(p1, mid, p2);
        const points = curve.getPoints(50);
        const curveGeo = new THREE.BufferGeometry().setFromPoints(points);

        const curveMat = new THREE.LineBasicMaterial({
            color: 0xA88B5A,
            transparent: true,
            opacity: 0.45,
            linewidth: 1
        });
        const routeLine = new THREE.Line(curveGeo, curveMat);
        globeGroup.add(routeLine);
    });

    // Lights
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.85);
    scene.add(ambientLight);

    const dirLight = new THREE.DirectionalLight(0xF3F0E8, 1.2);
    dirLight.position.set(200, 150, 150);
    scene.add(dirLight);

    // Interactive Drag to Rotate & Hover
    let isDragging = false;
    let previousMousePosition = { x: 0, y: 0 };
    let targetRotationX = 0.25;
    let targetRotationY = 0;
    let autoRotate = !reduceMotion;

    const onPointerDown = (e) => {
        isDragging = true;
        autoRotate = false;
        previousMousePosition = {
            x: e.clientX ?? (e.touches ? e.touches[0].clientX : 0),
            y: e.clientY ?? (e.touches ? e.touches[0].clientY : 0)
        };
    };

    const onPointerMove = (e) => {
        const clientX = e.clientX ?? (e.touches ? e.touches[0].clientX : 0);
        const clientY = e.clientY ?? (e.touches ? e.touches[0].clientY : 0);

        if (isDragging) {
            const deltaX = clientX - previousMousePosition.x;
            const deltaY = clientY - previousMousePosition.y;

            targetRotationY += deltaX * 0.005;
            targetRotationX += deltaY * 0.005;

            // Clamp vertical rotation
            targetRotationX = Math.max(-0.9, Math.min(0.9, targetRotationX));

            previousMousePosition = { x: clientX, y: clientY };
        } else if (e.clientX !== undefined) {
            // Raycasting for pin hover
            checkPinHover(clientX, clientY);
        }
    };

    const onPointerUp = () => {
        isDragging = false;
        // Resume gentle auto-rotate after 3s of inactivity
        if (!reduceMotion) {
            window.clearTimeout(window.__madarRotateTimer);
            window.__madarRotateTimer = window.setTimeout(() => {
                autoRotate = true;
            }, 3000);
        }
    };

    container.addEventListener('mousedown', onPointerDown);
    window.addEventListener('mousemove', onPointerMove);
    window.addEventListener('mouseup', onPointerUp);

    container.addEventListener('touchstart', onPointerDown, { passive: true });
    window.addEventListener('touchmove', onPointerMove, { passive: true });
    window.addEventListener('touchend', onPointerUp);

    // Raycaster for Pin Selection
    const raycaster = new THREE.Raycaster();
    const mouse = new THREE.Vector2();

    const checkPinHover = (clientX, clientY) => {
        const rect = container.getBoundingClientRect();
        mouse.x = ((clientX - rect.left) / rect.width) * 2 - 1;
        mouse.y = -((clientY - rect.top) / rect.height) * 2 + 1;

        raycaster.setFromCamera(mouse, camera);
        const intersects = raycaster.intersectObjects(pinMeshes);

        if (intersects.length > 0) {
            const hit = intersects[0].object;
            container.style.cursor = 'pointer';
            updateHudCard(hit.userData);
        } else {
            container.style.cursor = 'grab';
        }
    };

    // Update Floating HUD Card
    const updateHudCard = (dest) => {
        if (!hudCard || !dest) return;
        const isAr = (document.documentElement.lang || 'ar') === 'ar';
        const nameEl = hudCard.querySelector('[data-hud-name]');
        const tagEl = hudCard.querySelector('[data-hud-tag]');
        const coordsEl = hudCard.querySelector('[data-hud-coords]');
        const priceEl = hudCard.querySelector('[data-hud-price]');
        const linkEl = hudCard.querySelector('[data-hud-link]');

        if (nameEl) nameEl.textContent = isAr ? dest.nameAr : dest.nameEn;
        if (tagEl) tagEl.textContent = isAr ? dest.tagAr : dest.tagEn;
        if (coordsEl) coordsEl.textContent = `${Math.abs(dest.lat).toFixed(4)}° ${dest.lat >= 0 ? 'N' : 'S'}, ${Math.abs(dest.lon).toFixed(4)}° ${dest.lon >= 0 ? 'E' : 'W'}`;
        if (priceEl) priceEl.textContent = dest.price;
        if (linkEl) {
            const prefix = isAr ? '/ar' : '/en';
            linkEl.href = `${prefix}/destinations/${dest.slug}`;
        }
        hudCard.classList.remove('opacity-0', 'pointer-events-none');
        hudCard.classList.add('opacity-100');
    };

    // Set first destination initially
    updateHudCard(destinations[0]);

    // Handle Resize
    const onResize = () => {
        const w = container.clientWidth;
        const h = container.clientHeight;
        if (!w || !h) return;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h);
    };
    window.addEventListener('resize', onResize);

    // IntersectionObserver to pause loop when out of viewport
    let isVisible = true;
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            isVisible = entries[0].isIntersecting;
        }, { threshold: 0.05 });
        observer.observe(container);
    }

    // Animation Render Loop
    let ringPulse = 0;
    const animate = () => {
        requestAnimationFrame(animate);

        if (!isVisible) return;

        if (autoRotate) {
            targetRotationY += 0.002;
        }

        // Smooth inertia interpolation
        globeGroup.rotation.y += (targetRotationY - globeGroup.rotation.y) * 0.08;
        globeGroup.rotation.x += (targetRotationX - globeGroup.rotation.x) * 0.08;

        // Pulse rings
        ringPulse += 0.04;
        pinGroup.children.forEach((child) => {
            if (child.userData?.isRing) {
                const s = 1 + Math.sin(ringPulse * child.userData.pulseSpeed * 20) * 0.25;
                child.scale.set(s, s, s);
            }
        });

        renderer.render(scene, camera);
    };

    animate();
}
