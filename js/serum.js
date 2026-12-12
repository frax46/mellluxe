/* Real-time product and botanical geometry. The camera path is driven by page scroll. */
import * as T from './vendor/three-149.js';

export async function createWorld(canvas) {
    const tau = Math.PI * 2;
    const logo = new Image();
    logo.src = canvas.dataset.logo;
    await logo.decode();

    function texture(width, height, draw) {
        const sheet = document.createElement('canvas');
        sheet.width = width;
        sheet.height = height;
        draw(sheet.getContext('2d'));
        const map = new T.CanvasTexture(sheet);
        map.encoding = T.sRGBEncoding;
        return map;
    }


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
        ctx.fillStyle = '#202516';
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
        color:0xd7970f,metalness:.64,roughness:.17,clearcoat:1,clearcoatRoughness:.09
    });
    const rubber = standard({color:0xede9da,roughness:.58,envMapIntensity:.42});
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
        ctx.fillStyle = '#111329';
        ctx.fillRect(0,0,2048,768);
        ctx.drawImage(logo,739,-20,570,570);
        ctx.fillStyle = '#f9da9b';
        ctx.textAlign = 'center';
        ctx.font = '56px Georgia';
        ctx.fillText('BEARD OIL',1024,551);
        ctx.fillRect(967,598,114,2);
        ctx.font = '27px Arial';
        ctx.fillText('ARGAN + JOJOBA + HEMP',1024,675);
    });
    print.anisotropy = Math.min(8,renderer.capabilities.getMaxAnisotropy());
    const label = mesh(product,new T.CylinderGeometry(.793,.793,1.87,96,1,true),
        standard({map:print,roughness:.57,envMapIntensity:.36}));
    label.position.y = -.87;
    label.rotation.y = Math.PI;
    for (const y of [-1.81,-1.766,.026,.07]) ring(product,gold,.794,.007,y);
    const bamboo = standard({color:0xb07b48,roughness:.68,envMapIntensity:.24});
    turn(lid,bamboo,[[0,.55],[.47,.55],[.495,.57],[.495,1.29],[.48,1.32],[0,1.32]]);
    ring(lid,gold,.49,.015,.62);
    ring(lid,gold,.49,.012,1.26);
    // Machined fluting catches the strip lights as the collar unscrews.
    const ridges = new T.InstancedMesh(new T.CylinderGeometry(.009,.009,.59,5),bamboo,112);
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
    const key = new T.DirectionalLight(0xffedd6,1.12);
    key.position.set(-4,5,5);
    const edge = new T.DirectionalLight(0xffeec1,1.6);
    edge.position.set(3,3,-4);
    scene.add(key,edge,new T.HemisphereLight(0xfff1ed,0xb9a685,.48));

    // Each petal fans out from the flower centre and curls along both edges.
    const petal = new T.PlaneGeometry(1,1,28,24);
    const {position,uv} = petal.attributes;
    const tones = [];
    for (let i=0;i<position.count;i++) {
        const u = uv.getX(i)*2-1, v = uv.getY(i);
        const h = v*(1-.23*u*u+.026*Math.sin(u*10));
        const width = (.56*Math.sin(v*2.3)+.045)*u;
        position.setXYZ(i,width,h,.16*u*u*v+.13*Math.sin(v*4)+.05*v*Math.cos(u*7));
        const color = new T.Color(0x2d0f46).lerp(new T.Color(0x9864c0),h*h);
        const veins = Math.pow(Math.abs(Math.sin(u*18+v*1.3)),10);
        color.multiplyScalar(1-veins*.52*(1-v));
        color.lerp(new T.Color(0xffdd8b),Math.max(0,1-v*4));
        tones.push(color.r,color.g,color.b);
    }
    petal.setAttribute('color',new T.Float32BufferAttribute(tones,3));
    petal.computeVertexNormals();
    const velvet = standard({vertexColors:true,side:T.DoubleSide,roughness:.96,envMapIntensity:.085});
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
    const pearls = [];
    for(let i=0;i<15;i++) {
        const pearl = mesh(scene,bead,oil);
        pearl.scale.setScalar(i%4===0 ? .072 : .018+(i%3)*.008);
        pearls.push(pearl);
    }

    // Bent leaves with a raised midrib and finer diagonal veins.
    const blade = new T.PlaneGeometry(1, 1, 20, 46);
    const green = [];
    const points = blade.attributes.position;
    for (let i = 0; i < points.count; i++) {
        const u = blade.attributes.uv.getX(i) * 2 - 1;
        const v = blade.attributes.uv.getY(i);
        const arc = Math.sin(Math.PI * v);
        points.setXYZ(i, u * .32 * arc + v*v*.2, v*1.7, arc*(.22-.15*Math.abs(u)) + .25*v*v*u);
        const tone = new T.Color(0x10270f).lerp(new T.Color(0x6d8324), v * .72);
        const vein = Math.pow(Math.cos(38*v - 4*Math.abs(u)), 14);
        tone.multiplyScalar(1 + .22*vein + (Math.abs(u)<.05 ? .7 : 0));
        green.push(tone.r, tone.g, tone.b);
    }
    blade.setAttribute('color', new T.Float32BufferAttribute(green, 3));
    blade.computeVertexNormals();
    const leafMaterial = standard({vertexColors:true, side:T.DoubleSide, roughness:.81, envMapIntensity:.09});
    const leaves = [
        [-2.9,-2.6,.4,1.45,-.47],[-2.7,-2.3,.1,1.14,-1.18],
        [2.8,2.2,-1,1.4,2.63],[2.8,2,-.3,1.1,1.8],
        [1.25,-3.1,1.2,1.5,-.78],[-2.65,1.4,-.8,.97,-1.33],
        [-3.1,.1,1.9,.78,-.5],[3.4,-1.7,1.6,1.17,1.2]
    ].map(([a,b,z,s,angle]) => {
        const model = mesh(scene, blade, leafMaterial);
        model.scale.setScalar(s);
        return {model,a,b,z,angle};
    });

    // A separate plane of pollen catches backlight behind the glass.
    const motes = [];
    for (let i = 0; i < 100; i++) {
        motes.push(5*Math.sin(i*77), 4*Math.cos(i*11.73), -1 - (i%13)*.27);
    }
    const dust = new T.Points(
        new T.BufferGeometry().setAttribute('position',new T.Float32BufferAttribute(motes,3)),
        new T.PointsMaterial({color:0xffdfa1,size:.034,transparent:true,opacity:.59,depthWrite:false})
    );
    scene.add(dust);
    const resize = () => {
        const width = canvas.clientWidth, height = canvas.clientHeight;
        if (!width || !height) return;
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
        renderer.setSize(width,height,false);
    };
    const smooth = T.MathUtils.smoothstep;
    function draw(t, x, y) {
        const open = smooth(t,.21,.74);
        const sweep = Math.sin(Math.PI*t);
        const azimuth = -.46 + .85*smooth(t,0,.75) - .42*smooth(t,.75,1) + x*.055;
        const elevation = .04 + .16*sweep - y*.032;
        const distance = Math.max(9.85 + open*4.75 - .56*sweep, 7.3/camera.aspect);
        camera.position.setFromSphericalCoords(distance, Math.PI/2-elevation, azimuth);
        camera.lookAt(0,0,0);
        product.position.y = -.05 - 1.24*open;
        product.rotation.set(.05*y, -.08+.21*sweep, -.22*(1-open)+.035*x);
        lid.rotation.y = -tau * smooth(t,.13,.45);
        lid.position.y = 2.53*open;
        const falling = T.MathUtils.clamp((t-.8)/.16,0,1);
        drop.scale.setScalar(smooth(t,.65,.8)*(1-smooth(t,.94,.965))+.69*smooth(t,.97,1));
        drop.position.y = -.78 - (falling < 1 ? .85*falling*falling : 0);
        petals.forEach(({obj,x:a,y:b,z,tilt}, i) => {
            const angle = .55*t*(i%2 ? 1 : -1);
            const radius = 1 + .37*open;
            obj.position.set(radius*(a*Math.cos(angle)-b*Math.sin(angle))+.1*x,
                radius*(b*Math.cos(angle)+a*Math.sin(angle))+.05*y, z+.3*sweep);
            obj.rotation.z = tilt + angle;
            obj.rotation.y = azimuth + .34*Math.cos(i+t*4) + angle*(i < 2 ? .32 : 3);
        });
        leaves.forEach(({model,a,b,z,angle},i) => {
            model.position.set(a*(1+.32*open)+x*.17, b*(1+.24*open)+.24*Math.sin(5*t+i),z);
            model.rotation.set(.32*Math.cos(i+4*t),azimuth+.41*Math.sin(i+t*3),angle+.23*sweep+.22*Math.sin(i*3.7+t*2));
        });
        pearls.forEach((pearl,i) => {
            const angle = i*2.4 + t*2.1;
            const radius = (1.5+(i%5)*.24)*(1+.32*open);
            pearl.position.set(radius*Math.cos(angle), radius*Math.sin(angle), Math.sin(angle*3)*.78);
        });
        dust.rotation.z = -.46*t;
        dust.position.y = .62*t;
        renderer.render(scene,camera);
    }
    return {draw,resize};
}
