/* Mell Luxe botanical oil. The scene is decorative, all links stay in the DOM. */
(() => {
    'use strict';
    const stage = document.querySelector('.me-stage');
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    const T = window.THREE;
    if (!stage || !T || !window.gsap || !window.ScrollTrigger || motion.matches) return;
    const canvas = stage.querySelector('canvas');
    const studio = canvas.parentElement;
    const hero = stage.querySelector('.me-hero');
    const header = document.querySelector('#masthead');
    const tau = Math.PI * 2;
    const logo = new Image();
    logo.onload = () => {
        try { build(); } catch (error) {
            stage.classList.remove('is-lit');
            console.warn('Mell Luxe is using the still hero.', error);
        }
    };
    logo.src = canvas.dataset.logo;

    function texture(width, height, draw) {
        const sheet = document.createElement('canvas');
        sheet.width = width;
        sheet.height = height;
        draw(sheet.getContext('2d'));
        const map = new T.CanvasTexture(sheet);
        map.encoding = T.sRGBEncoding;
        return map;
    }

    function build() {
        const renderer = new T.WebGLRenderer({ canvas, alpha:true, antialias:true, powerPreference:'low-power' });
        renderer.outputEncoding = T.sRGBEncoding;
        renderer.setPixelRatio(Math.min(devicePixelRatio, 1.65));
        const scene = new T.Scene();
        const camera = new T.PerspectiveCamera(30, 1, .1, 40);
        const product = new T.Group();
        const lid = new T.Group();
        product.add(lid);
        scene.add(product);
        // Rectangular softboxes and warm rim lights reflected in the curved surfaces.
        const studioMap = texture(1024, 512, ctx => {
            ctx.fillStyle = '#251527';
            ctx.fillRect(0,0,1024,512);
            for (const [x,w,y,h,color] of [
                [18,115,25,340,'#fff6e2'],[170,13,80,330,'#ffe9bc'],
                [235,200,50,260,'#d2b6d6'],[460,50,0,440,'#fff6d9'],
                [620,85,100,300,'#ffe0bf'],[735,14,56,380,'#fff'],
                [800,118,20,370,'#fff8ee'],[962,21,20,380,'#cc93dd']
            ]) {
                ctx.fillStyle = color;
                ctx.fillRect(x,y,w,h);
            }
        });
        studioMap.mapping = T.EquirectangularReflectionMapping;
        scene.environment = studioMap;
        const standard = opts => new T.MeshStandardMaterial(opts);
        const gold = standard({color:0xe6b365,metalness:.94,roughness:.22});
        const glass = new T.MeshPhysicalMaterial({
            color:0x321539,metalness:.38,roughness:.17,clearcoat:1,clearcoatRoughness:.09
        });
        const rubber = standard({color:0xfffaef,roughness:.48});
        const tube = standard({color:0xffefcd,transparent:true,opacity:.57,roughness:.12,metalness:.58});
        const oil = standard({color:0xffb94c,metalness:.76,roughness:.14});
        function mesh(parent, geometry, material) {
            const obj = new T.Mesh(geometry,material);
            parent.add(obj);
            return obj;
        }
        function turn(parent, material, points) {
            return mesh(parent, new T.LatheGeometry(points.map(([r,y]) => new T.Vector2(r,y)),96), material);
        }
        function ring(parent, material, r, thickness, y) {
            const item = mesh(parent,new T.TorusGeometry(r,thickness,8,96),material);
            item.rotation.x = Math.PI/2;
            item.position.y = y;
            return item;
        }
        turn(product,glass,[[0,-2.08],[.6,-2.08],[.72,-2.06],[.77,-2.01],[.79,-1.94],
            [.79,.21],[.78,.29],[.74,.36],[.67,.42],[.47,.48],[.37,.51],[.33,.58],
            [.33,.93],[.31,.96],[.245,.96],[.24,.9],[.24,.44],[0,.4]]);
        for (const y of [.66,.78,.9]) ring(product,glass,.337,.022,y);
        ring(product,gold,.776,.012,-2);
        const print = texture(2048, 768, ctx => {
            ctx.fillStyle = '#22112e';
            ctx.fillRect(0,0,2048,768);
            ctx.drawImage(logo,739,-20,570,570);
            ctx.fillStyle = '#f9da9b';
            ctx.textAlign = 'center';
            ctx.font = '43px Georgia';
            ctx.fillText('BOTANICAL  OIL',1024,551);
            ctx.fillRect(967,598,114,2);
            ctx.font = '27px Arial';
            ctx.fillText('M E L L   L U X E',1024,675);
        });
        print.anisotropy = Math.min(8,renderer.capabilities.getMaxAnisotropy());
        const label = mesh(product,new T.CylinderGeometry(.793,.793,1.87,96,1,true),
            standard({map:print,roughness:.57,envMapIntensity:.36}));
        label.position.y = -.87;
        label.rotation.y = Math.PI;
        for (const y of [-1.81,-1.766,.026,.07]) ring(product,gold,.794,.007,y);
        turn(lid,gold,[[0,.55],[.47,.55],[.495,.57],[.495,1.29],[.48,1.32],[0,1.32]]);
        ring(lid,gold,.49,.015,.62);
        ring(lid,gold,.49,.012,1.26);
        // Machined fluting catches the strip lights as the collar unscrews.
        const ridges = new T.InstancedMesh(new T.CylinderGeometry(.009,.009,.59,5),gold,112);
        for (let i=0; i<112; i++) {
            const a = tau*i/112;
            ridges.setMatrixAt(i,new T.Matrix4().makeTranslation(.495*Math.cos(a),.94,.495*Math.sin(a)));
        }
        lid.add(ridges);
        turn(lid,rubber,[[0,1.3],[.31,1.3],[.29,1.36],[.255,1.4],[.255,1.94],
            [.244,2.01],[.21,2.07],[.15,2.12],[.075,2.15],[0,2.16]]);
        turn(lid,tube,[[0,-.79],[.048,-.78],[.06,-.7],[.105,-.51],[.105,.55],[0,.55]]);
        turn(lid,oil,[[0,-.77],[.032,-.76],[.072,-.5],[.072,.08],[0,.08]]);
        const drop = turn(lid,oil,[[0,-.23],[.06,-.214],[.085,-.18],[.09,-.13],[.07,-.08],[.015,0],[0,.035]]);
        drop.position.y = -.78;
        const key = new T.DirectionalLight(0xffedd6,1.75);
        key.position.set(-4,5,5);
        const edge = new T.DirectionalLight(0xf6c1ff,2.1);
        edge.position.set(3,3,-4);
        scene.add(key,edge,new T.HemisphereLight(0xfff1ed,0x937984,.56));

        // Each petal fans out from the flower centre and curls along both edges.
        const petal = new T.PlaneGeometry(1,1,28,24);
        const {position,uv} = petal.attributes;
        const tones = [];
        for (let i=0;i<position.count;i++) {
            const u = uv.getX(i)*2-1, v = uv.getY(i);
            const h = v*(1-.23*u*u+.026*Math.sin(u*10));
            const width = (.56*Math.sin(v*2.3)+.045)*u;
            position.setXYZ(i,width,h,.16*u*u*v+.13*Math.sin(v*4)+.05*v*Math.cos(u*7));
            const color = new T.Color(0x270d3f).lerp(new T.Color(0xa463db),h*h);
            const veins = Math.pow(Math.abs(Math.sin(u*18+v*1.3)),10);
            color.multiplyScalar(1-veins*.52*(1-v));
            color.lerp(new T.Color(0xffdd8b),Math.max(0,1-v*4));
            tones.push(color.r,color.g,color.b);
        }
        petal.setAttribute('color',new T.Float32BufferAttribute(tones,3));
        petal.computeVertexNormals();
        const velvet = standard({vertexColors:true,side:T.DoubleSide,roughness:.96,envMapIntensity:.19});
        const bead = new T.SphereGeometry(1,24,16);
        const petals = [];
        function violet(x,y,z,size,tilt) {
            const flower = new T.Group();
            for(let i=0;i<5;i++) {
                const leaf = mesh(flower,petal,velvet);
                leaf.rotation.z = i*tau/5+.42;
                leaf.rotation.x = .1*i;
                leaf.position.z = i*.028;
            }
            for(let i=0;i<6;i++) {
                const seed = mesh(flower,bead,gold);
                seed.scale.setScalar(.069);
                seed.position.set(.086*Math.cos(i*tau/6),.086*Math.sin(i*tau/6),.19);
            }
            flower.rotation.set(tilt,.32,tilt);
            flower.scale.setScalar(size);
            scene.add(flower);
            petals.push({obj:flower,x,y,z,tilt});
        }
        violet(-1.64,-1.34,.8,.72,-.38);
        violet(1.62,.93,-.45,.58,.56);
        for (const [x,y,z,s,a] of [[-1.9,1.47,0,.42,1.9],[1.85,-1.46,-.9,.49,-.7],
            [-1.66,.19,-.6,.36,.8],[2.03,-.29,.4,.28,-1.2],[-.94,2.02,.1,.19,2.6]]) {
            const obj = mesh(scene,petal,velvet);
            obj.rotation.x = a*.72;
            obj.scale.setScalar(s);
            petals.push({obj,x,y,z,tilt:a});
        }
        const halo = mesh(scene,new T.TorusGeometry(2.06,.009,8,160),gold);
        halo.position.z = -1.65;
        const pearls = [];
        for(let i=0;i<15;i++) {
            const pearl = mesh(scene,bead,oil);
            pearl.scale.setScalar(i%4===0 ? .072 : .018+(i%3)*.008);
            pearls.push(pearl);
        }

        const {gsap,ScrollTrigger} = window;
        gsap.registerPlugin(ScrollTrigger);
        let progress=0, target=0, cursorX=0, cursorY=0, visible=true, frame=0;
        let trigger, paused=false, elapsed=0, lastTime=0;
        const pointer = {x:0,y:0};
        const ease = gsap.parseEase("power1.inOut");
        function draw(time) {
            if (!paused) progress += (target-progress)*.18;
            const p = progress;
            const open = ease(gsap.utils.clamp(0,1,(p-.23)/.69));
            if (!paused) elapsed += Math.min(50,time-lastTime);
            lastTime=time;
            const t = elapsed*.001;
            cursorX += (pointer.x-cursorX)*.06;
            cursorY += (pointer.y-cursorY)*.06;
            product.rotation.set(.075+cursorY*.09, -.18+.48*Math.sin(p*Math.PI)+cursorX*.28,
                -.22*(1-open)+.018*Math.sin(t*.86));
            product.scale.setScalar(1-.31*open);
            product.position.y = -.05-.77*open+.06*Math.sin(t*1.1);
            lid.position.y = 2.53*open;
            lid.rotation.y = -tau*Math.min(1,p*2.3);
            drop.scale.setScalar(gsap.utils.clamp(0,1,(p-.7)*7));
            drop.position.y = -.78-.47*Math.pow(Math.max(0,(p-.86)/.14),2);
            halo.rotation.set(.38+.24*p,.28+.69*p,-.32);
            petals.forEach(({obj,x,y,z,tilt},i) => {
                const angle = i===0 ? -.30*p : .54*p*(i%2 ? -1:1);
                obj.position.set(x*Math.cos(angle)-y*Math.sin(angle)+.07*Math.sin(t+i)+cursorX*.12,
                    y*Math.cos(angle)+x*Math.sin(angle)+.09*Math.cos(t*.75+i),z+.25*Math.sin(t*.6+i));
                obj.rotation.z = tilt+angle+.11*Math.sin(t*.8+i);
                obj.rotation.y = .3*Math.cos(i+t*.65)+angle*(i<2?1:4);
            });
            pearls.forEach((pearl,i) => {
                const a = i*2.4+t*.055+p*1.34;
                const r = 1.48+(i%5)*.21;
                pearl.position.set(r*Math.cos(a),r*Math.sin(a),Math.sin(a*3)*.86);
            });
            renderer.render(scene,camera);
        }
        function tick(time) {
            if (paused || !visible || document.hidden || motion.matches) { frame=0; return; }
            draw(time);
            frame=requestAnimationFrame(tick);
        }
        function resume() {
            if (!frame) frame=requestAnimationFrame(tick);
        }
        function resize() {
            const {clientWidth:w,clientHeight:h} = studio;
            if (!w || !h) return;
            camera.aspect=w/h;
            camera.position.z=Math.max(10.1,9.9/camera.aspect);
            camera.updateProjectionMatrix();
            renderer.setSize(w,h,false);
            if (paused) draw(performance.now());
            stage.style.setProperty('--bar',(header?.offsetHeight || 0)+'px');
        }
        function setup() {
            trigger?.kill();
            stage.classList.toggle('is-lit',!motion.matches);
            if (motion.matches) return;
            resize();
            draw(performance.now());
            trigger=ScrollTrigger.create({
                trigger:stage,
                start:()=>'top '+getComputedStyle(hero).top,
                end:()=>'+='+(stage.offsetHeight-hero.offsetHeight),
                onUpdate:self=>{target=self.progress;}
            });
            target=progress=trigger.progress;
            resume();
        }
        const control = stage.querySelector('.me-pause');
        control.addEventListener('click', () => {
            paused = !paused;
            control.setAttribute('aria-label', paused ? 'Play animation' : 'Pause animation');
            control.classList.toggle('paused',paused);
            if (!paused) resume();
        });
        setup();
        const observer=new ResizeObserver(resize);
        observer.observe(studio);
        if (header) observer.observe(header);
        new IntersectionObserver(([entry])=>{
            visible=entry.isIntersecting;
            if (visible) resume();
        }).observe(stage);
        hero.addEventListener('pointermove',event=>{
            if(event.pointerType!=='mouse') return;
            const bounds=hero.getBoundingClientRect();
            pointer.x=2*(event.clientX-bounds.left)/bounds.width-1;
            pointer.y=2*(event.clientY-bounds.top)/bounds.height-1;
        });
        hero.addEventListener('pointerleave',()=>{pointer.x=pointer.y=0;});
        document.addEventListener('visibilitychange',resume);
        motion.addEventListener('change',setup);
        canvas.addEventListener('webglcontextlost',()=>{
            visible=false;
            trigger?.kill();
            stage.classList.remove('is-lit');
        });
    }
})();
