import * as THREE from 'three';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';

/**
 * Helper: Build a tapered circular tube geometry along a 3D curve
 */
function createVariableTubeGeometry(curve, tubularSegments, radialSegments, radiusFn) {
    const frames = curve.computeFrenetFrames(tubularSegments, false);
    const positions = [];
    const normals = [];
    const uvs = [];
    const indices = [];

    const vertex = new THREE.Vector3();
    const normal = new THREE.Vector3();
    const p = new THREE.Vector3();

    for (let i = 0; i <= tubularSegments; i++) {
        const u = i / tubularSegments;
        curve.getPointAt(u, p);
        const N = frames.normals[i];
        const B = frames.binormals[i];
        const r = radiusFn(u);

        for (let j = 0; j <= radialSegments; j++) {
            const v = (j / radialSegments) * Math.PI * 2;
            const sin = Math.sin(v);
            const cos = -Math.cos(v);

            normal.x = cos * N.x + sin * B.x;
            normal.y = cos * N.y + sin * B.y;
            normal.z = cos * N.z + sin * B.z;
            normal.normalize();

            vertex.x = p.x + r * normal.x;
            vertex.y = p.y + r * normal.y;
            vertex.z = p.z + r * normal.z;

            positions.push(vertex.x, vertex.y, vertex.z);
            normals.push(normal.x, normal.y, normal.z);
            uvs.push(u, j / radialSegments);
        }
    }

    const stride = radialSegments + 1;
    for (let i = 0; i < tubularSegments; i++) {
        for (let j = 0; j < radialSegments; j++) {
            const a = i * stride + j;
            const b = (i + 1) * stride + j;
            const c = (i + 1) * stride + (j + 1);
            const d = i * stride + (j + 1);
            indices.push(a, b, d);
            indices.push(b, c, d);
        }
    }

    const geo = new THREE.BufferGeometry();
    geo.setIndex(indices);
    geo.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    geo.setAttribute('normal', new THREE.Float32BufferAttribute(normals, 3));
    geo.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
    geo.computeVertexNormals();
    return geo;
}

function smoothstep(edge0, edge1, x) {
    const t = Math.max(0, Math.min(1, (x - edge0) / (edge1 - edge0)));
    return t * t * (3 - 2 * t);
}

/**
 * Build sculpted 3D Uterus + Coronal Cutaway Endometrial Cavity + Cervix + Ribbed Vaginal Canal
 */
function createSculptedUterusGeometry() {
    const uSegs = 112;
    const vSegs = 96;
    const yMin = -1.22;
    const yMax = 0.94;

    const positions = [];
    const colors = [];
    const indices = [];

    const outerColor = new THREE.Color(0xe87b86);
    const wallLipColor = new THREE.Color(0xf0959e);
    const cavityDeepColor = new THREE.Color(0x7c1c2b);
    const cavityMidColor = new THREE.Color(0xa62f40);
    const rugaeValleyColor = new THREE.Color(0x9e2c3c);
    const rugaeRidgeColor = new THREE.Color(0xd96876);
    const cTemp = new THREE.Color();

    for (let iu = 0; iu <= uSegs; iu++) {
        const u = iu / uSegs;
        const y = yMin + u * (yMax - yMin);

        // Outer half-width profile rx(y)
        let rx;
        let rz;

        if (y < -0.46) {
            // Standing vaginal canal
            const t = (y - yMin) / (-0.46 - yMin); // 0 at base -> 1 near cervix
            rx = 0.275 - 0.025 * Math.sin(t * Math.PI) + 0.025 * smoothstep(0.75, 1.0, t);
            rz = 0.21 + 0.02 * t;
        } else if (y < -0.30) {
            // Cervix / isthmus waist
            const t = (y - -0.46) / 0.16;
            rx = 0.295 - 0.03 * Math.sin(t * Math.PI);
            rz = 0.23 + 0.03 * t;
        } else if (y <= 0.56) {
            // Pear-shaped uterine body flaring up to cornual shoulders
            const t = (y - -0.30) / 0.86;
            const flare = Math.pow(t, 1.15);
            rx = 0.28 + 0.44 * flare + 0.035 * Math.sin(t * Math.PI);
            rz = 0.26 + 0.11 * Math.sin(t * Math.PI * 0.85);
        } else {
            // Broad rounded fundus dome at top
            const t = Math.min(1, (y - 0.56) / (yMax - 0.56));
            const dome = Math.sqrt(Math.max(0.0004, 1 - t * t));
            rx = 0.72 * dome;
            rz = 0.34 * dome;
        }

        for (let iv = 0; iv <= vSegs; iv++) {
            const theta = (iv / vSegs) * Math.PI * 2; // 0 = +x, pi/2 = +z (front), -pi/2 = -z (back)
            const cosT = Math.cos(theta);
            const sinT = Math.sin(theta);

            // Organic micro-texture on muscular wall
            const muscleWave = 1 + 0.012 * Math.sin(y * 14 + cosT * 5);
            let x = rx * cosT * muscleWave;
            let z = rz * sinT * muscleWave;

            cTemp.copy(outerColor);

            // Front coronal cutaway recess (sinT > 0 means front +z face)
            if (sinT > 0.05) {
                const frontFactor = smoothstep(0.08, 0.45, sinT);
                const absX = Math.abs(x);

                // 1) Upper Uterine Endometrial Cavity (funnel triangle with curved fundus arch)
                if (y >= -0.38 && y <= 0.62) {
                    const ty = (y - -0.38) / 1.0; // 0 at cervical internal os -> 1 at top of cavity
                    // Arching roof dips slightly in center, rises toward fallopian horns
                    const hornArch = 0.56 + 0.06 * smoothstep(0.12, 0.52, absX);
                    if (y <= hornArch) {
                        const cavityHalfW = 0.032 + 0.48 * Math.pow(Math.max(0, (y - -0.38) / (hornArch - -0.38)), 1.32);
                        const rimWidth = 0.075;

                        if (absX < cavityHalfW + rimWidth) {
                            const inside = 1 - smoothstep(cavityHalfW - 0.03, cavityHalfW + rimWidth, absX);
                            const roofFade = 1 - smoothstep(hornArch - 0.08, hornArch, y);
                            const depthMask = inside * roofFade * frontFactor;

                            // Indent front surface inward to carve hollow triangular lumen
                            const targetZ = -0.02 + 0.04 * (1 - ty);
                            z = THREE.MathUtils.lerp(z, targetZ, depthMask * 0.92);

                            // Color transition: muscular lip -> crimson endometrium -> deep lumen shadow
                            if (depthMask > 0.12) {
                                const lumenBlend = smoothstep(0.15, 0.78, depthMask);
                                cTemp.copy(wallLipColor).lerp(cavityMidColor, smoothstep(0.05, 0.45, depthMask));
                                cTemp.lerp(cavityDeepColor, lumenBlend);
                            }
                        }
                    }
                }

                // 2) Cervical Os & Ribbed Vaginal Canal Cutaway (y from -1.22 to -0.38)
                if (y < -0.36) {
                    const canalHalfW = y > -0.48 ? 0.055 : 0.155;
                    const rimW = 0.045;

                    if (absX < canalHalfW + rimW) {
                        const insideCanal = (1 - smoothstep(canalHalfW - 0.02, canalHalfW + rimW, absX)) * frontFactor;

                        // Horizontal transverse mucosal ridges (rugae) inside vaginal canal
                        const rugaeWave = y < -0.50 ? Math.sin((y + 1.22) * 44.0) : -0.6;
                        const targetCanalZ = 0.015 + (y < -0.50 ? 0.022 * rugaeWave : -0.02);

                        z = THREE.MathUtils.lerp(z, targetCanalZ, insideCanal * 0.9);

                        if (insideCanal > 0.12) {
                            const ridgeT = 0.5 + 0.5 * rugaeWave;
                            cTemp.copy(rugaeValleyColor).lerp(rugaeRidgeColor, ridgeT * 0.85);
                            cTemp.lerp(wallLipColor, 1 - smoothstep(0.12, 0.55, insideCanal));
                        }
                    } else if (y >= -0.54 && y <= -0.38 && absX < 0.20) {
                        // Rounded projecting cervical lips (portio vaginalis)
                        const lipBump = Math.sin(((y - -0.54) / 0.16) * Math.PI) * frontFactor;
                        z += 0.025 * lipBump;
                        cTemp.lerp(wallLipColor, 0.45 * lipBump);
                    }
                }
            }

            positions.push(x, y, z);
            colors.push(cTemp.r, cTemp.g, cTemp.b);
        }
    }

    const stride = vSegs + 1;
    for (let iu = 0; iu < uSegs; iu++) {
        for (let iv = 0; iv < vSegs; iv++) {
            const a = iu * stride + iv;
            const b = (iu + 1) * stride + iv;
            const c = (iu + 1) * stride + (iv + 1);
            const d = iu * stride + (iv + 1);
            indices.push(a, d, b);
            indices.push(b, d, c);
        }
    }

    const geo = new THREE.BufferGeometry();
    geo.setIndex(indices);
    geo.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    geo.setAttribute('color', new THREE.Float32BufferAttribute(colors, 3));
    geo.computeVertexNormals();
    return geo;
}

export async function mountOvaryViewer(stageEl) {
    if (!stageEl || stageEl.dataset.mounted === '1') return;
    stageEl.dataset.mounted = '1';

    const canvasWrap = stageEl.querySelector('[data-ovary-canvas-wrap]');
    const fallbackEl = stageEl.querySelector('[data-ovary-fallback]');
    const hotspotLayer = stageEl.querySelector('[data-ovary-hotspots]');
    const resetBtn = stageEl.querySelector('[data-ovary-reset]');
    const fullscreenBtn = stageEl.querySelector('[data-ovary-fullscreen]');
    const fullscreenLabel = stageEl.querySelector('[data-ovary-fullscreen-label]');
    const glbUrl = stageEl.dataset.glbUrl || '';

    if (!canvasWrap) return;

    // Test WebGL support gracefully
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha: true,
            powerPreference: 'high-performance',
        });
    } catch {
        if (fallbackEl) fallbackEl.classList.remove('hidden');
        return;
    }

    const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    let reducedMotion = reducedMotionQuery.matches;

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.1;
    renderer.domElement.className = 'w-full h-full block cursor-grab active:cursor-grabbing touch-none';
    canvasWrap.appendChild(renderer.domElement);

    const scene = new THREE.Scene();

    const camera = new THREE.PerspectiveCamera(36, 1, 0.1, 50);
    const defaultCamPos = new THREE.Vector3(0.0, 0.06, 5.15);
    const defaultTarget = new THREE.Vector3(0, -0.1, 0);
    camera.position.copy(defaultCamPos);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.target.copy(defaultTarget);
    controls.enableDamping = true;
    controls.dampingFactor = 0.065;
    controls.enablePan = false;
    // Full 360-degree freedom in all axes
    controls.minPolarAngle = 0;
    controls.maxPolarAngle = Math.PI;
    controls.minDistance = 2.8;
    controls.maxDistance = 8.2;
    controls.autoRotate = !reducedMotion;
    controls.autoRotateSpeed = 0.65;

    let idleTimer = null;
    controls.addEventListener('start', () => {
        controls.autoRotate = false;
        if (idleTimer) clearTimeout(idleTimer);
    });
    controls.addEventListener('end', () => {
        if (idleTimer) clearTimeout(idleTimer);
        if (!reducedMotion) {
            idleTimer = setTimeout(() => {
                controls.autoRotate = true;
            }, 3400);
        }
    });

    // Studio & Pedestal Lighting (matches soft rose anatomical photograph lighting)
    const ambientLight = new THREE.AmbientLight(0xfff2f5, 1.45);
    scene.add(ambientLight);

    const keyLight = new THREE.SpotLight(0xffffff, 9.5, 18, Math.PI / 3.4, 0.65, 1.15);
    keyLight.position.set(0.8, 3.8, 4.2);
    keyLight.target.position.set(0, -0.1, 0);
    scene.add(keyLight);
    scene.add(keyLight.target);

    const rimLightLeft = new THREE.PointLight(0xffd6e2, 3.2, 11);
    rimLightLeft.position.set(-3.2, 1.4, -2.2);
    scene.add(rimLightLeft);

    const rimLightRight = new THREE.PointLight(0xf06292, 3.4, 11);
    rimLightRight.position.set(3.2, 1.0, -2.0);
    scene.add(rimLightRight);

    const frontFill = new THREE.DirectionalLight(0xfff7f9, 0.85);
    frontFill.position.set(-0.6, -0.5, 3.5);
    scene.add(frontFill);

    // Pedestal Group (Digital Exhibition Base)
    const pedestalGroup = new THREE.Group();
    scene.add(pedestalGroup);

    const topPlinthGeo = new THREE.CylinderGeometry(1.55, 1.64, 0.14, 72);
    const basePlinthGeo = new THREE.CylinderGeometry(1.72, 1.80, 0.11, 72);
    const pedestalMat = new THREE.MeshStandardMaterial({
        color: 0xfff5f8,
        roughness: 0.48,
        metalness: 0.05,
    });
    const trimMat = new THREE.MeshStandardMaterial({
        color: 0xd81b60,
        roughness: 0.34,
        metalness: 0.42,
    });

    const topPlinth = new THREE.Mesh(topPlinthGeo, pedestalMat);
    topPlinth.position.y = -1.29;
    pedestalGroup.add(topPlinth);

    const basePlinth = new THREE.Mesh(basePlinthGeo, pedestalMat);
    basePlinth.position.y = -1.41;
    pedestalGroup.add(basePlinth);

    const trimRing = new THREE.Mesh(new THREE.TorusGeometry(1.59, 0.013, 16, 100), trimMat);
    trimRing.rotation.x = Math.PI / 2;
    trimRing.position.y = -1.22;
    pedestalGroup.add(trimRing);

    // Soft radial contact shadow on pedestal surface
    const shadowCanvas = document.createElement('canvas');
    shadowCanvas.width = 128;
    shadowCanvas.height = 128;
    const sctx = shadowCanvas.getContext('2d');
    if (sctx) {
        const grad = sctx.createRadialGradient(64, 64, 6, 64, 64, 60);
        grad.addColorStop(0, 'rgba(72, 14, 30, 0.32)');
        grad.addColorStop(0.55, 'rgba(72, 14, 30, 0.11)');
        grad.addColorStop(1, 'rgba(72, 14, 30, 0)');
        sctx.fillStyle = grad;
        sctx.fillRect(0, 0, 128, 128);
    }
    const shadowTex = new THREE.CanvasTexture(shadowCanvas);
    const shadowPlane = new THREE.Mesh(
        new THREE.PlaneGeometry(2.5, 1.5),
        new THREE.MeshBasicMaterial({ map: shadowTex, transparent: true, depthWrite: false })
    );
    shadowPlane.rotation.x = -Math.PI / 2;
    shadowPlane.position.y = -1.215;
    pedestalGroup.add(shadowPlane);

    // Main 3D Specimen Group: Uterus + Fallopian Tubes + Left Normal Ovary + Right PCOS Ovary
    const specimenGroup = new THREE.Group();
    scene.add(specimenGroup);

    const shimmerFollicles = [];
    let uterusMat = null;
    let tubeMat = null;
    let normalOvaryMat = null;
    let pcosOvaryMat = null;

    function buildAnatomicalComparisonModel() {
        // 1. Central Uterus + Coronal Cutaway Endometrial Cavity + Ribbed Vaginal Canal
        const uterusGeo = createSculptedUterusGeometry();
        uterusMat = new THREE.MeshPhysicalMaterial({
            vertexColors: true,
            roughness: 0.35,
            metalness: 0.02,
            clearcoat: 0.48,
            clearcoatRoughness: 0.28,
        });
        const uterusMesh = new THREE.Mesh(uterusGeo, uterusMat);
        specimenGroup.add(uterusMesh);

        // Shared flesh material for Fallopian tubes, Fimbriae & Ovarian ligaments
        tubeMat = new THREE.MeshPhysicalMaterial({
            color: 0xe9828d,
            roughness: 0.34,
            metalness: 0.02,
            clearcoat: 0.52,
            clearcoatRoughness: 0.26,
        });

        // 2. Build Left (side = -1) & Right (side = +1) Fallopian Tubes, Fimbriae & Ligaments
        for (const side of [-1, 1]) {
            const isPcosSide = side === 1;
            const ovaryCenter = isPcosSide
                ? new THREE.Vector3(1.15, -0.02, 0.02)
                : new THREE.Vector3(-1.13, 0.0, 0.02);

            // Arching Fallopian Tube curve from uterine cornua around outer pole of ovary
            const tubeCurve = new THREE.CatmullRomCurve3([
                new THREE.Vector3(side * 0.58, 0.56, 0.0),
                new THREE.Vector3(side * 0.90, 0.63, 0.01),
                new THREE.Vector3(side * 1.28, 0.67, 0.01),
                new THREE.Vector3(side * 1.56, 0.52, 0.0),
                new THREE.Vector3(side * 1.64, 0.22, 0.02),
                new THREE.Vector3(side * (isPcosSide ? 1.56 : 1.50), 0.01, 0.04),
            ]);

            const tubeGeo = createVariableTubeGeometry(tubeCurve, 52, 20, (u) => {
                // Narrow isthmus near uterus -> wider ampulla arch -> flared infundibulum
                return 0.064 + 0.044 * smoothstep(0.15, 0.78, u) + 0.022 * smoothstep(0.82, 1.0, u);
            });
            specimenGroup.add(new THREE.Mesh(tubeGeo, tubeMat));

            // Sculpted finger-like Fimbriae draping around outer pole of the ovary
            const infundibulumOrigin = new THREE.Vector3(
                side * (isPcosSide ? 1.55 : 1.49),
                0.02,
                0.04
            );
            const fimbriaAngles = [-0.75, -0.45, -0.18, 0.08, 0.35, 0.62, -0.32, 0.22, 0.48];
            fimbriaAngles.forEach((ang, idx) => {
                const zSpread = ((idx % 3) - 1) * 0.11 + (idx > 5 ? 0.06 : 0);
                const reachX = ovaryCenter.x + side * (isPcosSide ? 0.24 : 0.20) + side * Math.cos(ang) * 0.06;
                const reachY = ovaryCenter.y - 0.12 + Math.sin(ang) * 0.18;

                const fimCurve = new THREE.CatmullRomCurve3([
                    infundibulumOrigin.clone(),
                    new THREE.Vector3(
                        (infundibulumOrigin.x + reachX) * 0.5 + side * 0.05,
                        (infundibulumOrigin.y + reachY) * 0.5 + 0.03,
                        zSpread * 0.7
                    ),
                    new THREE.Vector3(reachX, reachY, zSpread),
                ]);

                const fimGeo = createVariableTubeGeometry(fimCurve, 16, 10, (u) => {
                    return 0.038 * (1 - 0.72 * Math.pow(u, 1.3));
                });
                specimenGroup.add(new THREE.Mesh(fimGeo, tubeMat));
            });

            // Utero-ovarian ligament (thin fleshy cord from uterine lateral wall to medial ovary pole)
            const ligCurve = new THREE.CatmullRomCurve3([
                new THREE.Vector3(side * 0.50, 0.35, 0.0),
                new THREE.Vector3(side * 0.68, 0.16, 0.01),
                new THREE.Vector3(
                    ovaryCenter.x - side * (isPcosSide ? 0.34 : 0.29),
                    ovaryCenter.y + 0.05,
                    0.02
                ),
            ]);
            const ligGeo = createVariableTubeGeometry(ligCurve, 20, 12, (u) => {
                return 0.034 - 0.008 * Math.sin(u * Math.PI);
            });
            specimenGroup.add(new THREE.Mesh(ligGeo, tubeMat));
        }

        // 3. LEFT OVARY (Viewer's Left, x = -1.13) — Smooth Normal Healthy Ovary
        const normalGeo = new THREE.SphereGeometry(1, 48, 36);
        const nPos = normalGeo.attributes.position;
        const nv = new THREE.Vector3();
        for (let i = 0; i < nPos.count; i++) {
            nv.fromBufferAttribute(nPos, i);
            // Subtle healthy natural ovarian texture (smooth almond ovoid)
            const gentle =
                1 +
                0.022 * Math.sin(nv.x * 5.0 + nv.y * 4.0) +
                0.016 * Math.cos(nv.z * 6.0 - nv.x * 3.0);
            nv.x *= 0.34 * gentle;
            nv.y *= 0.255 * gentle;
            nv.z *= 0.23 * gentle;
            nPos.setXYZ(i, nv.x, nv.y, nv.z);
        }
        normalGeo.computeVertexNormals();

        normalOvaryMat = new THREE.MeshPhysicalMaterial({
            color: 0xf4c8cf,
            emissive: 0x5a1828,
            emissiveIntensity: 0.06,
            roughness: 0.30,
            metalness: 0.01,
            clearcoat: 0.52,
            clearcoatRoughness: 0.24,
        });

        const normalOvaryMesh = new THREE.Mesh(normalGeo, normalOvaryMat);
        normalOvaryMesh.position.set(-1.13, 0.0, 0.02);
        normalOvaryMesh.rotation.z = 0.20;
        specimenGroup.add(normalOvaryMesh);

        // 4. RIGHT OVARY (Viewer's Right, x = +1.15) — Enlarged Polycystic (PCOS) Ovary with Raised Follicles
        const pcosGroup = new THREE.Group();
        pcosGroup.position.set(1.15, -0.02, 0.02);
        pcosGroup.rotation.z = -0.16;
        specimenGroup.add(pcosGroup);

        const rxP = 0.39;
        const ryP = 0.31;
        const rzP = 0.28;

        const pcosCoreGeo = new THREE.SphereGeometry(1, 48, 36);
        const pPos = pcosCoreGeo.attributes.position;
        const pv = new THREE.Vector3();
        for (let i = 0; i < pPos.count; i++) {
            pv.fromBufferAttribute(pPos, i);
            const lobule =
                1 +
                0.03 * Math.sin(pv.x * 7.0 + pv.y * 6.0) +
                0.025 * Math.cos(pv.z * 7.0 - pv.y * 5.0);
            pv.x *= rxP * lobule;
            pv.y *= ryP * lobule;
            pv.z *= rzP * lobule;
            pPos.setXYZ(i, pv.x, pv.y, pv.z);
        }
        pcosCoreGeo.computeVertexNormals();

        pcosOvaryMat = new THREE.MeshPhysicalMaterial({
            color: 0xe5969f,
            emissive: 0x5c1626,
            emissiveIntensity: 0.09,
            roughness: 0.34,
            metalness: 0.02,
            clearcoat: 0.55,
            clearcoatRoughness: 0.22,
        });
        pcosGroup.add(new THREE.Mesh(pcosCoreGeo, pcosOvaryMat));

        // Raised Polycystic Follicle Nodules across 360° surface (Fibonacci sphere distribution)
        const collarMat = new THREE.MeshStandardMaterial({
            color: 0xd4737e,
            roughness: 0.38,
            metalness: 0.02,
        });

        const follicleDomeBaseMat = new THREE.MeshPhysicalMaterial({
            color: 0xfff0e4,
            emissive: 0xd97b6c,
            emissiveIntensity: 0.16,
            roughness: 0.15,
            metalness: 0.02,
            transmission: 0.28,
            transparent: true,
            opacity: 0.95,
            clearcoat: 0.92,
            clearcoatRoughness: 0.1,
        });

        const innerFluidMat = new THREE.MeshBasicMaterial({
            color: 0xb84a58,
            transparent: true,
            opacity: 0.45,
        });

        const cystCount = 30;
        const goldenAngle = Math.PI * (3 - Math.sqrt(5));

        for (let i = 0; i < cystCount; i++) {
            const yNorm = 1 - (i / (cystCount - 1)) * 2; // 1 to -1
            const radAtY = Math.sqrt(Math.max(0, 1 - yNorm * yNorm));
            const theta = goldenAngle * i;

            const dir = new THREE.Vector3(
                Math.cos(theta) * radAtY,
                yNorm,
                Math.sin(theta) * radAtY
            );

            // Skip immediate medial ligament attachment point
            if (dir.x < -0.86 && Math.abs(dir.y) < 0.35) continue;

            const surfPos = new THREE.Vector3(dir.x * rxP, dir.y * ryP, dir.z * rzP);
            const cystR = 0.056 + (i % 4) * 0.011;

            const cystHolder = new THREE.Group();
            cystHolder.position.copy(surfPos);
            // Align outward normal of ellipsoid
            const outNormal = new THREE.Vector3(
                dir.x / rxP,
                dir.y / ryP,
                dir.z / rzP
            ).normalize();
            cystHolder.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), outNormal);

            // Warm rose vascular rim around base of follicle blister
            const collar = new THREE.Mesh(
                new THREE.TorusGeometry(cystR * 0.84, cystR * 0.24, 10, 20),
                collarMat
            );
            collar.rotation.x = Math.PI / 2;
            collar.position.y = -cystR * 0.12;
            cystHolder.add(collar);

            // Protruding creamy-pearl follicle blister
            const domeMat = i % 3 === 0 ? follicleDomeBaseMat.clone() : follicleDomeBaseMat;
            const dome = new THREE.Mesh(new THREE.SphereGeometry(cystR, 20, 16), domeMat);
            dome.scale.set(1, 0.78, 1);
            dome.position.y = cystR * 0.16;
            cystHolder.add(dome);

            // Subtle darker fluid core visible beneath translucent dome
            const fluidCore = new THREE.Mesh(
                new THREE.SphereGeometry(cystR * 0.46, 12, 10),
                innerFluidMat
            );
            fluidCore.position.y = cystR * 0.12;
            cystHolder.add(fluidCore);

            pcosGroup.add(cystHolder);

            if (i % 3 === 0) {
                shimmerFollicles.push({
                    mat: domeMat,
                    phase: i * 0.75,
                });
            }
        }
    }

    if (glbUrl) {
        try {
            const { GLTFLoader } = await import('three/examples/jsm/loaders/GLTFLoader.js');
            const loader = new GLTFLoader();
            const gltf = await loader.loadAsync(glbUrl);
            const model = gltf.scene;
            const box = new THREE.Box3().setFromObject(model);
            const size = box.getSize(new THREE.Vector3());
            const center = box.getCenter(new THREE.Vector3());
            const maxDim = Math.max(size.x, size.y, size.z) || 1;
            const scale = 2.9 / maxDim;
            model.scale.setScalar(scale);
            model.position.sub(center.multiplyScalar(scale));
            specimenGroup.add(model);
        } catch {
            buildAnatomicalComparisonModel();
        }
    } else {
        buildAnatomicalComparisonModel();
    }

    // Theme synchronization (Light & Dark modes)
    function applyThemeColors() {
        const isDark = document.documentElement.classList.contains('dark');
        if (isDark) {
            pedestalMat.color.setHex(0x2d131c);
            trimMat.color.setHex(0xf0508a);
            ambientLight.intensity = 1.15;
            keyLight.intensity = 11.2;
            rimLightRight.color.setHex(0xf0508a);
            rimLightRight.intensity = 4.5;
        } else {
            pedestalMat.color.setHex(0xfff5f8);
            trimMat.color.setHex(0xd81b60);
            ambientLight.intensity = 1.48;
            keyLight.intensity = 9.5;
            rimLightRight.color.setHex(0xf06292);
            rimLightRight.intensity = 3.2;
        }
    }

    applyThemeColors();
    window.addEventListener('ovara:theme-changed', applyThemeColors);

    // Hotspot 3D anchors matched to the anatomical comparison model:
    // 1. follicles -> Right Polycystic (PCOS) Ovary
    // 2. stroma -> Central Uterus & Endometrial Cavity / Fallopian Tubes
    // 3. hormone_signal -> Left Normal Healthy Ovary (comparison)
    const hotspotAnchors = {
        follicles: new THREE.Vector3(1.18, 0.08, 0.30),
        stroma: new THREE.Vector3(0.0, 0.32, 0.28),
        hormone_signal: new THREE.Vector3(-1.14, 0.06, 0.26),
    };

    const hotspotButtons = hotspotLayer
        ? Array.from(hotspotLayer.querySelectorAll('[data-hotspot-id]'))
        : [];

    const tempVec = new THREE.Vector3();

    function updateHotspots(rectWidth, rectHeight) {
        if (!hotspotButtons.length || rectWidth === 0 || rectHeight === 0) return;

        for (const btn of hotspotButtons) {
            const id = btn.dataset.hotspotId;
            const localAnchor = hotspotAnchors[id];
            if (!localAnchor) continue;

            tempVec.copy(localAnchor);
            specimenGroup.localToWorld(tempVec);
            tempVec.project(camera);

            const isBehind = tempVec.z > 1;
            const x = (tempVec.x * 0.5 + 0.5) * rectWidth;
            const y = (-tempVec.y * 0.5 + 0.5) * rectHeight;

            if (isBehind || x < 16 || x > rectWidth - 16 || y < 16 || y > rectHeight - 16) {
                btn.style.opacity = '0';
                btn.style.pointerEvents = 'none';
            } else {
                btn.style.opacity = '1';
                btn.style.pointerEvents = 'auto';
                btn.style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, 0) translate(-50%, -50%)`;
            }
        }
    }

    // Resize handling
    let viewW = 0;
    let viewH = 0;

    function handleResize() {
        const rect = canvasWrap.getBoundingClientRect();
        viewW = Math.max(1, rect.width);
        viewH = Math.max(1, rect.height);
        camera.aspect = viewW / viewH;
        camera.updateProjectionMatrix();
        renderer.setSize(viewW, viewH, false);
    }

    const resizeObserver = new ResizeObserver(handleResize);
    resizeObserver.observe(canvasWrap);
    handleResize();

    // Reset camera smoothly
    let resetting = false;
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            resetting = true;
            if (!reducedMotion) {
                setTimeout(() => {
                    resetting = false;
                    controls.autoRotate = true;
                }, 550);
            } else {
                camera.position.copy(defaultCamPos);
                controls.target.copy(defaultTarget);
                controls.update();
                resetting = false;
            }
        });
    }

    // Fullscreen toggle
    if (fullscreenBtn) {
        const enterText = fullscreenBtn.dataset.enterLabel || '';
        const exitText = fullscreenBtn.dataset.exitLabel || '';

        fullscreenBtn.addEventListener('click', async () => {
            try {
                if (!document.fullscreenElement) {
                    await stageEl.requestFullscreen();
                } else {
                    await document.exitFullscreen();
                }
            } catch {
                // Ignore fullscreen rejection on restricted mobile browsers
            }
        });

        document.addEventListener('fullscreenchange', () => {
            const active = document.fullscreenElement === stageEl;
            if (fullscreenLabel && enterText && exitText) {
                fullscreenLabel.textContent = active ? exitText : enterText;
            }
            handleResize();
        });
    }

    reducedMotionQuery.addEventListener('change', (e) => {
        reducedMotion = e.matches;
        controls.autoRotate = !reducedMotion;
    });

    // Render loop (paused when tab is hidden)
    let rafId = null;
    const clock = new THREE.Clock();

    function animate() {
        if (document.hidden) {
            rafId = null;
            return;
        }

        const elapsed = clock.getElapsedTime();

        if (resetting) {
            camera.position.lerp(defaultCamPos, 0.14);
            controls.target.lerp(defaultTarget, 0.14);
        }

        if (!reducedMotion) {
            // Very gentle living micro-shimmer on the PCOS follicles while standing grounded on pedestal
            for (const f of shimmerFollicles) {
                const pulse = 0.12 + 0.12 * (0.5 + 0.5 * Math.sin(elapsed * 2.0 + f.phase));
                f.mat.emissiveIntensity = pulse;
            }
        }

        controls.update();
        updateHotspots(viewW, viewH);
        renderer.render(scene, camera);
        rafId = requestAnimationFrame(animate);
    }

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden && !rafId) {
            clock.getDelta();
            rafId = requestAnimationFrame(animate);
        }
    });

    rafId = requestAnimationFrame(animate);
}
