(function () {
    'use strict';

    const start = () => {
        const canvas = document.getElementById('ml-three-canvas');
        const hero = canvas?.closest('.ml-spotlight__stage') || document.getElementById('ml-hero');
        const scrollSection = canvas?.closest('[data-ml-layered-hero]') || document.querySelector('[data-ml-spotlight]') || hero;
        if (!canvas || !hero || !window.THREE || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const THREE = window.THREE;
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(38, 1, 0.1, 100);
        camera.position.set(0, 0, 8);

        let renderer;
        try {
            renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true, preserveDrawingBuffer: true, powerPreference: 'high-performance' });
        } catch (_) {
            // The photographic hero remains complete when WebGL is unavailable.
            canvas.hidden = true;
            return;
        }
        renderer.setClearColor(0x000000, 0);
        if ('outputColorSpace' in renderer && THREE.SRGBColorSpace) renderer.outputColorSpace = THREE.SRGBColorSpace;
        else if (THREE.sRGBEncoding) renderer.outputEncoding = THREE.sRGBEncoding;
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.6));

        const group = new THREE.Group();
        scene.add(group);

        const gold = new THREE.MeshStandardMaterial({ color: 0xd9ae63, metalness: 0.78, roughness: 0.25 });
        const violet = new THREE.MeshPhysicalMaterial({ color: 0x8b55b4, roughness: 0.2, metalness: 0.05, transmission: 0.22, transparent: true, opacity: 0.68 });
        // A dimensional sprig echoes the leaves in the original brand wreath.
        const stemCurve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(0, -1.8, 0), new THREE.Vector3(-0.15, -0.5, 0.12),
            new THREE.Vector3(0.3, 0.7, 0), new THREE.Vector3(0.2, 1.7, 0.15),
        ]);
        group.add(new THREE.Mesh(new THREE.TubeGeometry(stemCurve, 48, 0.012, 6, false), gold));
        const leafShape = new THREE.Shape();
        leafShape.moveTo(0, 0);
        leafShape.bezierCurveTo(-0.42, 0.34, -0.3, 0.78, 0, 1);
        leafShape.bezierCurveTo(0.3, 0.78, 0.42, 0.34, 0, 0);
        const leafGeometry = new THREE.ExtrudeGeometry(leafShape, { depth: 0.028, bevelEnabled: true, bevelSegments: 2, steps: 1, bevelSize: 0.02, bevelThickness: 0.015 });
        const leaves = [];
        for (let index = 0; index < 8; index += 1) {
            const leaf = new THREE.Mesh(leafGeometry, index % 3 === 0 ? violet : gold);
            const anchor = stemCurve.getPoint(0.15 + index * 0.095);
            leaf.position.copy(anchor);
            leaf.rotation.set(0.3, index % 2 ? 0.4 : -0.4, index % 2 ? -0.9 : 0.9);
            leaf.scale.setScalar(0.6 + (index % 3) * 0.08);
            leaf.userData.baseRotation = leaf.rotation.z;
            leaves.push(leaf);
            group.add(leaf);
        }

        const ambient = new THREE.AmbientLight(0xf8f4ec, 1.8);
        const key = new THREE.DirectionalLight(0xffe0a1, 4.2);
        key.position.set(4, 4, 5);
        const fill = new THREE.PointLight(0x8b55b4, 8, 12);
        fill.position.set(-3, 1, 3);
        scene.add(ambient, key, fill);

        const pointer = { x: 0, y: 0 };
        let active = true;
        let animationFrame = 0;
        const clock = new THREE.Clock();

        const positionScene = () => {
            const width = hero.clientWidth;
            const height = hero.clientHeight;
            renderer.setSize(width, height, false);
            camera.aspect = width / Math.max(height, 1);
            camera.updateProjectionMatrix();
            group.position.set(width < 900 ? -1.2 : 4.5, width < 900 ? -1.1 : -0.65, 0);
            group.scale.setScalar(width < 900 ? 0.32 : 0.7);
        };

        const render = () => {
            animationFrame = window.requestAnimationFrame(render);
            if (!active) return;
            const time = clock.getElapsedTime();
            group.rotation.y += ((pointer.x * 0.12) - group.rotation.y) * 0.025;
            group.rotation.x += ((pointer.y * 0.08) - group.rotation.x) * 0.025;
            leaves.forEach((leaf, index) => {
                leaf.rotation.z = leaf.userData.baseRotation + Math.sin(time * 0.7 + index) * 0.04;
                leaf.rotation.y = Math.sin(time * 0.4 + index) * 0.2;
            });
            renderer.render(scene, camera);
        };

        hero.addEventListener('pointermove', (event) => {
            const bounds = hero.getBoundingClientRect();
            pointer.x = ((event.clientX - bounds.left) / bounds.width) * 2 - 1;
            pointer.y = -(((event.clientY - bounds.top) / bounds.height) * 2 - 1);
        }, { passive: true });

        const observer = new IntersectionObserver((entries) => {
            active = entries[0]?.isIntersecting ?? false;
        }, { threshold: 0.05 });
        observer.observe(hero);

        if (window.gsap && window.ScrollTrigger) {
            window.gsap.registerPlugin(window.ScrollTrigger);
            window.gsap.to(group.rotation, {
                z: 0.34,
                ease: 'none',
                scrollTrigger: { trigger: scrollSection, start: 'top top', end: 'bottom top', scrub: 0.7 },
            });
            window.gsap.to(group.position, {
                y: -0.38,
                ease: 'none',
                scrollTrigger: { trigger: scrollSection, start: 'top top', end: 'bottom top', scrub: 0.7 },
            });
        }

        const dispose = () => {
            window.cancelAnimationFrame(animationFrame);
            observer.disconnect();
            group.traverse((object) => {
                object.geometry?.dispose();
                if (Array.isArray(object.material)) object.material.forEach((material) => material.dispose());
                else object.material?.dispose();
            });
            renderer.dispose();
        };

        window.addEventListener('resize', positionScene, { passive: true });
        window.addEventListener('pagehide', (event) => { if (!event.persisted) dispose(); else active = false; });
        window.addEventListener('pageshow', (event) => { if (event.persisted) active = true; });
        positionScene();
        render();
    };

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
    else start();
})();
