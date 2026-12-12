import * as T from './vendor/three-149.js';

const tau = Math.PI*2;
function mesh(parent,geometry,material,y=0) {
    const child = new T.Mesh(geometry,material);
    child.position.y = y;
    parent.add(child);
    return child;
}
function bloom(root) {
    const petals = [];
    const silk = new T.MeshStandardMaterial({vertexColors:true,side:T.DoubleSide,roughness:.63});
    const gold = new T.MeshStandardMaterial({color:0xffbc39,roughness:.37,metalness:.18});
    // Curl each petal around its own radial axis. Fine folds run from the throat to the edge.
    for (let k=0;k<5;k++) {
        const g = new T.PlaneGeometry(2,1,64,42);
        const v = g.attributes.position, colors = [];
        for (let i=0;i<v.count;i++) {
            const x = v.getX(i), t = v.getY(i)+.5;
            const wave = Math.cos(27*x + 2*t + k);
            const width = .008+.88*Math.pow(Math.sin(t*Math.PI),.49)*(.63+.51*t);
            const z = .14*x*x + .22*Math.sin(t*3.9) + (.022+.045*t*t)*wave;
            v.setXYZ(i,x*width,t*(1.68+.11*Math.sin(k*4))+.024*t*(1-t)*Math.sin(x*12),z*t*Math.min(1,(1-t)*9));
            const color = new T.Color(0xffdf8c).lerp(new T.Color(0x542171), Math.min(1,t*3.9));
            color.lerp(new T.Color(k%2 ? 0xdeacfb : 0xc783ed),t*t).multiplyScalar(.84+.14*wave);
            colors.push(color.r,color.g,color.b);
        }
        g.setAttribute('color',new T.Float32BufferAttribute(colors,3));
        g.computeVertexNormals();
        const joint = new T.Group();
        root.add(joint);
        joint.rotation.z = k*tau/5;
        joint.position.z = k*.029;
        petals.push(mesh(joint,g,silk));
    }
    for(let i=0;i<38;i++) {
        const bead = mesh(root,new T.SphereGeometry(.042,10,8),gold);
        const r = .21*Math.sqrt(i/38);
        bead.position.set(Math.cos(i*2.4)*r,Math.sin(i*2.4)*r,.29-r*.54);
        bead.scale.z = 1.6;
    }
    return p => {
        petals.forEach((petal,i) => petal.rotation.x = 1.32*Math.pow(1-p,3)+.15*Math.sin(i*4+p*5));
        root.rotation.set(.45-p*.72,p-.52,p*1.2);
    };
}

function jar(root) {
    const glaze = new T.MeshPhongMaterial({color:0xbadeff,transparent:true,opacity:.24,shininess:95,specular:0xffffff});
    const silver = new T.MeshPhongMaterial({color:0xc8d1de,specular:0xffffff,shininess:32});
    const salt = new T.MeshStandardMaterial({color:0x3673ac,roughness:.45});
    const profile = [[.02,-1.09],[.85,-1.09],[.98,-1.04],[1,-.95],[1,.72],[.97,.81],[.91,.84],[.91,.97]];
    mesh(root,new T.LatheGeometry(profile.map(pt=>new T.Vector2(...pt)),96),glaze);
    mesh(root,new T.CylinderGeometry(.945,.945,1.76,80),salt,-.09);
    const lid = new T.Group();
    root.add(lid);
    mesh(lid,new T.CylinderGeometry(.99,.99,.25,96),silver);
    for (const y of [-.13,.13]) mesh(lid,new T.TorusGeometry(.965,.037,10,96),silver,y).rotation.x = Math.PI/2;
    const ribs = new T.InstancedMesh(new T.CylinderGeometry(.014,.014,.18,6),silver,150);
    for(let i=0;i<150;i++) ribs.setMatrixAt(i,new T.Matrix4().makeTranslation(.991*Math.cos(i*tau/150),.02,.991*Math.sin(i*tau/150)));
    lid.add(ribs);

    const label = document.createElement('canvas');
    label.width=1024; label.height=512;
    const ctx=label.getContext('2d');
    ctx.fillStyle='#181424'; ctx.fillRect(0,0,1024,512);
    ctx.fillStyle='#f4d6a0'; ctx.textAlign='center';
    ctx.font='italic 102px Georgia'; ctx.fillText('Mell Luxe',512,146);
    ctx.fillRect(0,195,1024,4);
    ctx.font='60px Georgia'; ctx.fillText('LUXURY BATH SALTS',512,302);
    ctx.font='italic 73px Georgia'; ctx.fillText('Muscle Soak',512,423);
    const print=new T.CanvasTexture(label);
    print.encoding=T.sRGBEncoding;
    mesh(root,new T.CylinderGeometry(1.005,1.005,1.19,96,1,true,-1.2,2.4),
        new T.MeshStandardMaterial({map:print,roughness:.52}),-.16);
    const crystals = new T.InstancedMesh(new T.DodecahedronGeometry(1),new T.MeshPhongMaterial({flatShading:true,shininess:24}),900);
    const temp = new T.Object3D();
    for(let i=0;i<900;i++) {
        const angle=i*2.4;
        const r=i<700?.907:.89*Math.sqrt((i-700)/200);
        temp.position.set(r*Math.cos(angle),i<700?-.89+1.69*i/700:.81+.04*Math.cos(i),r*Math.sin(angle));
        temp.rotation.set(i,angle,0);
        temp.scale.set(.077,.08+.03*Math.sin(i),.066);
        temp.updateMatrix();
        crystals.setMatrixAt(i,temp.matrix);
        crystals.setColorAt(i,new T.Color().setHSL(.585,.68,.24+.53*(i%13)/13));
    }
    root.add(crystals);
    const spray = Array.from({length:44},(_,i)=>mesh(root,new T.IcosahedronGeometry(.024+.043*(i%7)/7),
        new T.MeshPhongMaterial({color:i%2?0x98d3ff:0xf2fafc,flatShading:true})));
    return p => {
        const lift = Math.sin(Math.PI*p)**3;
        lid.position.y=.99+.92*lift;
        lid.rotation.set(lift*.19,p*5,-lift*.23);
        root.position.y=-.34*lift;
        root.rotation.set(.12,.98*(p-.5),.36*(p-.5));
        spray.forEach((shard,i)=>{
            const a=i*2.4+2*p, r=.65+lift*(.56+i%9*.064);
            shard.position.set(Math.sin(a)*r,.68+lift*(.77-.053*(i%33)),Math.cos(a)*r);
            shard.rotation.set(a,p*7,i);
        });
    };
}

export function sculpture(canvas) {
    const renderer = new T.WebGLRenderer({canvas,alpha:true,antialias:true,powerPreference:'low-power'});
    renderer.outputEncoding = T.sRGBEncoding;
    const scene = new T.Scene(), root = new T.Group();
    const camera = new T.PerspectiveCamera(38,1,.1,30);
    const key = new T.DirectionalLight(0xfff0da,.98);
    key.position.set(-3,4,4);
    const rim = new T.DirectionalLight(0xc5dfff,1.6);
    rim.position.set(4,2,-2);
    scene.add(root,key,rim,new T.HemisphereLight(0xfffaff,0xbdb0cf,.65));
    const pose = canvas.dataset.sculpture==='bloom' ? bloom(root) : jar(root);
    let lost = false;
    canvas.addEventListener('webglcontextlost',()=>{
        lost=true;
        canvas.parentElement.classList.remove('field-ready');
    });
    return (p,x) => {
        if (lost || !canvas.clientWidth) return;
        const size = Math.min(1050,Math.round(canvas.clientWidth*devicePixelRatio));
        if (size!==canvas.width) renderer.setSize(size,size,false);
        camera.position.set(1.65*(.5-p)+x*.93,1.45-p*1.62,7.65-1.9*Math.sin(p*Math.PI));
        camera.lookAt(0,0,0);
        pose(p);
        renderer.render(scene,camera);
        canvas.parentElement.classList.add('field-ready');
    };
}
