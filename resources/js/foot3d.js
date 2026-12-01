import * as THREE from 'three';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';
import { DRACOLoader } from 'three/examples/jsm/loaders/DRACOLoader.js';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';
import gsap from 'gsap';

const BONE_FILES = [
    { id: 'calcaneus', file: 'mysegmenter_calcaneus_b-l-nih3d.glb', mirrorX: false },
    { id: 'cuboid', file: 'mysegmenter_cuboid_b-l-nih3d.glb', mirrorX: false },
    { id: 'navicular', file: 'mysegmenter_navicular_b-l_-nih3d.glb', mirrorX: false },
    { id: 'medial_cuneiform', file: 'mysegmenter_medial_cuneiform-r_-nih3d.glb', mirrorX: true },
    { id: 'intermediate_cuneiform', file: 'mysegmenter_intermediate_cuneiform-l-nih3d.glb', mirrorX: false },
    { id: 'lateral_cuneiform', file: 'mysegmenter_lateral_cuneiform-l-nih3d.glb', mirrorX: false },
    { id: 'metatarsal1', file: 'mysegmenter_metatarsal1-r_-nih3d.glb', mirrorX: true },
    { id: 'metatarsal2', file: 'mysegmenter_metatarsal2-l_-nih3d.glb', mirrorX: false },
    { id: 'metatarsal3', file: 'mysegmenter_metatarsal3-l-nih3d.glb', mirrorX: false },
    { id: 'metatarsal4', file: 'mysegmenter_metatarsal4-r_-nih3d.glb', mirrorX: true },
    { id: 'metatarsal5', file: 'mysegmenter_metatarsal5-r_-nih3d.glb', mirrorX: true },
    { id: 'proximal_phalanx_great_toe', file: 'mysegmenter_proximal_phalanx_great_toe-l_-nih3d.glb', mirrorX: false },
    { id: 'distal_phalanx_great_toe', file: 'mysegmenter_distal_phalanx_great_toe-l-nih3d.glb', mirrorX: false },
    { id: 'proximal_phalanx2', file: 'mysegmenter_proximal_phalanx2-l_-nih3d.glb', mirrorX: false },
    { id: 'distal_phalanx2', file: 'mysegmenter_distal_phalanx2-l-nih3d.glb', mirrorX: false },
    { id: 'proximal_phalanx4', file: 'mysegmenter_proximal_phalanx4-l_-nih3d.glb', mirrorX: false },
    { id: 'distal_phalanx5', file: 'mysegmenter_distal_phalanx5-l-nih3d.glb', mirrorX: false },
];

const PATHOLOGY_BONES = {
    'onicocriptosi': ['distal_phalanx_great_toe'],
    'alluce-valgo': ['metatarsal1', 'proximal_phalanx_great_toe', 'distal_phalanx_great_toe', 'medial_cuneiform'],
    'alluce-rigido': ['metatarsal1', 'proximal_phalanx_great_toe'],
    'dito-a-martello': [
        'proximal_phalanx2', 'distal_phalanx2',
        'proximal_phalanx3', 'distal_phalanx3',
        'proximal_phalanx4', 'distal_phalanx4',
    ],
    'piede-piatto': ['navicular', 'medial_cuneiform', 'intermediate_cuneiform', 'calcaneus'],
    'piede-cavo': ['calcaneus', 'cuboid', 'navicular', 'medial_cuneiform', 'lateral_cuneiform', 'metatarsal1', 'metatarsal5'],
    'metatarsalgia': ['metatarsal1', 'metatarsal2', 'metatarsal3', 'metatarsal4', 'metatarsal5'],
    'fascite-plantare': ['calcaneus', 'cuboid', 'navicular', 'medial_cuneiform', 'intermediate_cuneiform', 'lateral_cuneiform'],
    'neuroma-di-morton': ['metatarsal3', 'metatarsal4'],
    'quinto-dito-varo': ['metatarsal5', 'proximal_phalanx5', 'distal_phalanx5'],
};

// Direzione ideale della camera (relativa al centro delle ossa selezionate)
const PATHOLOGY_VIEW_DIR = {
    'onicocriptosi': [1.2, 1.4, 2.2],
    'alluce-valgo': [1.8, 1.5, 1.8],
    'alluce-rigido': [1.9, 1.4, 1.6],
    'dito-a-martello': [0.4, 1.5, 2.5],
    'piede-piatto': [2.6, 0.5, 0.3],
    'piede-cavo': [2.5, 0.4, 0.6],
    'metatarsalgia': [0.5, 2.3, 1.8],
    'fascite-plantare': [1.6, -0.4, -2.2],
    'neuroma-di-morton': [0.35, 2.4, 2.1],
    'quinto-dito-varo': [2.2, 1.0, 1.4],
};

const PATHOLOGY_ANATOMY_LABEL = {
    'onicocriptosi': 'Ossa evidenziate: Falange distale dell’alluce',
    'alluce-valgo': 'Ossa evidenziate: 1° Metatarso • Falangi dell’alluce • Cuneiforme mediale',
    'alluce-rigido': 'Ossa evidenziate: 1° Metatarso • Falange prossimale dell’alluce',
    'dito-a-martello': 'Ossa evidenziate: Falangi del 2°, 3° e 4° dito',
    'piede-piatto': 'Ossa evidenziate: Scafoide • Cuneiformi • Calcagno',
    'piede-cavo': 'Ossa evidenziate: Volta plantare • Calcagno • Cuboide',
    'metatarsalgia': 'Ossa evidenziate: 1°–5° Metatarso',
    'fascite-plantare': 'Ossa evidenziate: Calcagno • Arco plantare',
    'neuroma-di-morton': 'Ossa evidenziate: 3° e 4° Metatarso (spazio intermetatarsale)',
    'quinto-dito-varo': 'Ossa evidenziate: 5° Metatarso • Falangi del 5° dito',
};

const BONE_TO_PATHOLOGY = {
    distal_phalanx_great_toe: 'onicocriptosi',
    proximal_phalanx_great_toe: 'alluce-valgo',
    metatarsal1: 'alluce-valgo',
    medial_cuneiform: 'fascite-plantare',
    intermediate_cuneiform: 'fascite-plantare',
    lateral_cuneiform: 'fascite-plantare',
    navicular: 'fascite-plantare',
    cuboid: 'fascite-plantare',
    calcaneus: 'fascite-plantare',
    proximal_phalanx2: 'dito-a-martello',
    distal_phalanx2: 'dito-a-martello',
    proximal_phalanx3: 'dito-a-martello',
    distal_phalanx3: 'dito-a-martello',
    proximal_phalanx4: 'dito-a-martello',
    distal_phalanx4: 'dito-a-martello',
    metatarsal2: 'metatarsalgia',
    metatarsal3: 'neuroma-di-morton',
    metatarsal4: 'neuroma-di-morton',
    metatarsal5: 'quinto-dito-varo',
    proximal_phalanx5: 'quinto-dito-varo',
    distal_phalanx5: 'quinto-dito-varo',
};

// Matrice rigida 3D (riflessione X + rototraslazione Kabsch calcolata sulle 6 coppie di ossa L/R, errore RMS 2.96mm)
const RIGHT_TO_LEFT_MATRIX = new THREE.Matrix4().fromArray([
    -0.982767,  0.091303, -0.160728, 0,
     0.078506,  0.993346,  0.084259, 0,
    -0.167352, -0.070189,  0.983396, 0,
    -5.722198, 10.774297, -29.488271, 1,
]);

function flipGeometryWinding(geometry) {
    const index = geometry.index;
    if (index) {
        const arr = index.array;
        for (let i = 0; i < arr.length; i += 3) {
            const tmp = arr[i + 1];
            arr[i + 1] = arr[i + 2];
            arr[i + 2] = tmp;
        }
        index.needsUpdate = true;
    }
    geometry.computeVertexNormals();
}

function completeMissingPhalanges(footGroup, boneMap, { boneColor, roughness, metalness }, onBoneAdded) {
    // Tutte le geometrie (incluse le -r trasformate) sono ora nello stesso spazio metrico TC (mm) con nodi identità
    const getGeomStats = (id) => {
        const meshes = boneMap.get(id);
        if (!meshes || !meshes.length) return null;
        const box = new THREE.Box3();
        meshes.forEach((m) => {
            m.geometry.computeBoundingBox();
            box.union(m.geometry.boundingBox);
        });
        return box.isEmpty() ? null : box.getCenter(new THREE.Vector3());
    };

    const makeClonedPhalanx = (sourceId, newId, targetCenter, scaleScalar, fromDir, toDir) => {
        const srcMeshes = boneMap.get(sourceId);
        const srcCenter = getGeomStats(sourceId);
        if (!srcMeshes || !srcMeshes.length || !srcCenter) return;

        const rotQ = new THREE.Quaternion();
        if (fromDir && toDir) {
            rotQ.setFromUnitVectors(fromDir.clone().normalize(), toDir.clone().normalize());
        }
        const rotMat = new THREE.Matrix4().makeRotationFromQuaternion(rotQ);
        const scaleMat = new THREE.Matrix4().makeScale(scaleScalar, scaleScalar, scaleScalar);

        const newMeshes = [];
        srcMeshes.forEach((srcMesh) => {
            const geom = srcMesh.geometry.clone();
            geom.translate(-srcCenter.x, -srcCenter.y, -srcCenter.z);
            geom.applyMatrix4(scaleMat);
            geom.applyMatrix4(rotMat);
            geom.translate(targetCenter.x, targetCenter.y, targetCenter.z);
            geom.computeVertexNormals();

            const cloned = new THREE.Mesh(
                geom,
                new THREE.MeshStandardMaterial({
                    color: boneColor.clone(),
                    roughness,
                    metalness,
                })
            );
            cloned.userData.boneId = newId;
            footGroup.add(cloned);
            newMeshes.push(cloned);
        });

        boneMap.set(newId, newMeshes);
        if (onBoneAdded) onBoneAdded(newId, newMeshes);
    };

    // Assi anatomici reali misurati nello spazio TC (mm)
    const axisProx2 = new THREE.Vector3(0.9, -3.4, 25.4);
    const axisDist2 = new THREE.Vector3(3.4, -5.9, 15.5);
    const axisProx4 = new THREE.Vector3(6.0, -4.2, 22.3);

    // 3° dito (2 segmenti come in Lfoot1.png / Lfoot3.png, interpolati tra 2° e 4° raggio)
    const axis3 = new THREE.Vector3(3.5, -3.8, 23.8);
    makeClonedPhalanx('proximal_phalanx2', 'proximal_phalanx3', new THREE.Vector3(60.7, 243.5, 161.5), 0.94, axisProx2, axis3);
    makeClonedPhalanx('distal_phalanx2', 'distal_phalanx3', new THREE.Vector3(64.0, 236.5, 181.2), 0.92, axisDist2, axis3);

    // 4° dito: proximal_phalanx4 reale traslata sul centro della testa di metatarsal4 + distal_phalanx4 in asse senza sovrapposizione
    makeClonedPhalanx('distal_phalanx2', 'distal_phalanx4', new THREE.Vector3(75.8, 234.0, 172.2), 0.85, axisDist2, axisProx4);

    // 5° dito: parallelo al 4° raggio dalla testa di metatarsal5 (78.6, 237.0, 129.5) -> prox5 (78.1, 234.5, 139.0) -> dist5 (77.3, 230.4, 153.8)
    const axis5 = new THREE.Vector3(-1.0, -4.8, 18.0);
    makeClonedPhalanx('proximal_phalanx2', 'proximal_phalanx5', new THREE.Vector3(78.1, 234.5, 139.0), 0.75, axisProx2, axis5);
}

function loadFootBones(footGroup, { boneColor, roughness = 0.48, metalness = 0.05 }, onBoneLoaded, onAllLoaded) {
    const loader = new GLTFLoader();
    const dracoLoader = new DRACOLoader();
    dracoLoader.setDecoderPath('/draco/');
    loader.setDRACOLoader(dracoLoader);
    let loadedCount = 0;
    let completed = false;
    const boneMap = new Map();

    const finish = () => {
        if (completed) return;
        completed = true;
        clearTimeout(safetyTimer);
        completeMissingPhalanges(footGroup, boneMap, { boneColor, roughness, metalness }, onBoneLoaded);
        if (onAllLoaded) onAllLoaded();
    };

    // Fallback di sicurezza: sblocca sempre il loader entro 4 secondi
    const safetyTimer = setTimeout(finish, 4000);

    BONE_FILES.forEach(({ id, file, mirrorX }) => {
        const doneOne = () => {
            loadedCount++;
            if (loadedCount >= BONE_FILES.length) {
                finish();
            }
        };

        loader.load(
            `/models/foot/${file}`,
            (gltf) => {
                const model = gltf.scene;
                const meshes = [];
                model.traverse((child) => {
                    if (child.isMesh) {
                        if (mirrorX) {
                            child.geometry = child.geometry.clone();
                            child.geometry.applyMatrix4(RIGHT_TO_LEFT_MATRIX);
                            if (id === 'metatarsal5') {
                                child.geometry.translate(2.0, -5.0, 1.0);
                            } else if (id === 'metatarsal4') {
                                child.geometry.translate(1.5, -2.5, 0);
                            }
                            flipGeometryWinding(child.geometry);
                        } else if (id === 'proximal_phalanx4') {
                            child.geometry = child.geometry.clone();
                            child.geometry.translate(-1.6, 3.2, 0.5);
                        } else if (id === 'distal_phalanx5') {
                            child.geometry = child.geometry.clone();
                            child.geometry.translate(-5.8, 5.2, 3.4);
                        }
                        child.material = new THREE.MeshStandardMaterial({
                            color: boneColor.clone(),
                            roughness,
                            metalness,
                        });
                        child.userData.boneId = id;
                        meshes.push(child);
                    }
                });
                boneMap.set(id, meshes);
                if (onBoneLoaded) onBoneLoaded(id, meshes);
                footGroup.add(model);
                doneOne();
            },
            undefined,
            doneOne
        );
    });
}

function fitFootGroup(footGroup, targetSize = 1.8, yOffset = 0.08) {
    const box = new THREE.Box3().setFromObject(footGroup);
    if (box.isEmpty()) return;
    const center = new THREE.Vector3();
    const size = new THREE.Vector3();
    box.getCenter(center);
    box.getSize(size);

    const maxDim = Math.max(size.x, size.y, size.z) || 1;
    const scale = targetSize / maxDim;
    footGroup.scale.setScalar(scale);
    footGroup.position.set(-center.x * scale, -center.y * scale + yOffset, -center.z * scale);
    footGroup.updateMatrixWorld(true);
}

export function initHomeFoot3D({ onReady } = {}) {
    const container = document.getElementById('home-foot-3d');
    if (!container) {
        if (onReady) onReady();
        return;
    }

    const width = window.innerWidth;
    const height = window.innerHeight;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(42, width / height, 0.1, 2000);
    camera.position.set(1.9, 1.0, 2.7);
    camera.lookAt(0, 0, 0);

    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setSize(width, height);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    container.appendChild(renderer.domElement);

    scene.add(new THREE.AmbientLight(0xfff8ee, 1.35));
    const keyLight = new THREE.DirectionalLight(0xffffff, 1.5);
    keyLight.position.set(4, 6, 5);
    scene.add(keyLight);

    const rimLight = new THREE.DirectionalLight(0x7e939c, 1.1);
    rimLight.position.set(-5, 2, -4);
    scene.add(rimLight);

    const footGroup = new THREE.Group();
    scene.add(footGroup);

    const boneColor = new THREE.Color(0xebe4d8);
    let readyCalled = false;
    const triggerReady = () => {
        if (readyCalled) return;
        readyCalled = true;
        fitFootGroup(footGroup, 2.6, 0);
        if (onReady) onReady();
    };

    // Fallback di sicurezza: nasconde il loader anche se la rete è molto lenta
    const fallbackTimer = setTimeout(triggerReady, 6000);

    loadFootBones(footGroup, { boneColor, roughness: 0.52, metalness: 0.04 }, null, () => {
        clearTimeout(fallbackTimer);
        triggerReady();
    });

    // Pose coreografate lungo lo scroll della Home (da Slide 2 a Slide 6)
    const poses = [
        { p: 0.0, rx: 0.25, ry: 0.55, rz: -0.05, px: 0.0, py: 0.0 },
        { p: 0.2, rx: 0.28, ry: 0.65, rz: -0.04, px: 0.12, py: 0.04 },
        { p: 0.4, rx: 0.12, ry: 1.65, rz: 0.08, px: -0.15, py: 0.02 },
        { p: 0.6, rx: 0.45, ry: 2.55, rz: -0.06, px: 0.1, py: -0.04 },
        { p: 0.8, rx: 0.18, ry: 3.45, rz: 0.07, px: -0.12, py: 0.03 },
        { p: 1.0, rx: 0.32, ry: 4.35, rz: -0.04, px: 0.0, py: 0.0 },
    ];

    let targetRotX = poses[0].rx;
    let targetRotY = poses[0].ry;
    let targetRotZ = poses[0].rz;
    let targetPosX = poses[0].px;
    let targetPosY = poses[0].py;

    const lerp = (a, b, t) => a + (b - a) * t;

    const updateScrollTarget = () => {
        const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
        const progress = Math.min(1, Math.max(0, window.scrollY / maxScroll));

        let a = poses[0];
        let b = poses[poses.length - 1];
        for (let i = 0; i < poses.length - 1; i++) {
            if (progress >= poses[i].p && progress <= poses[i + 1].p) {
                a = poses[i];
                b = poses[i + 1];
                break;
            }
        }
        const span = b.p - a.p || 1;
        const t = (progress - a.p) / span;
        const smoothT = t * t * (3 - 2 * t);

        targetRotX = lerp(a.rx, b.rx, smoothT);
        targetRotY = lerp(a.ry, b.ry, smoothT);
        targetRotZ = lerp(a.rz, b.rz, smoothT);
        targetPosX = lerp(a.px, b.px, smoothT);
        targetPosY = lerp(a.py, b.py, smoothT);
    };

    window.addEventListener('scroll', updateScrollTarget, { passive: true });
    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });

    const pivotGroup = new THREE.Group();
    scene.remove(footGroup);
    pivotGroup.add(footGroup);
    scene.add(pivotGroup);

    const clock = new THREE.Clock();
    const animate = () => {
        requestAnimationFrame(animate);
        const t = clock.getElapsedTime();

        const floatY = Math.sin(t * 0.8) * 0.035;
        const floatRz = Math.cos(t * 0.55) * 0.025;

        pivotGroup.rotation.x += (targetRotX - pivotGroup.rotation.x) * 0.05;
        pivotGroup.rotation.y += (targetRotY - pivotGroup.rotation.y) * 0.05;
        pivotGroup.rotation.z += (targetRotZ + floatRz - pivotGroup.rotation.z) * 0.05;
        pivotGroup.position.x += (targetPosX - pivotGroup.position.x) * 0.05;
        pivotGroup.position.y += (targetPosY + floatY - pivotGroup.position.y) * 0.05;

        renderer.render(scene, camera);
    };
    animate();
}

export function initFoot3D({ mode = 'index' } = {}) {
    const container = document.getElementById('foot-3d-canvas');
    if (!container) return;

    const isDetail = mode === 'detail';
    const initialSlug = container.dataset.initialSlug || null;

    const width = container.clientWidth || 500;
    const height = container.clientHeight || 460;

    const scene = new THREE.Scene();

    const camera = new THREE.PerspectiveCamera(40, width / height, 0.1, 2000);
    camera.position.set(1.6, 1.1, 2.2);

    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setSize(width, height);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    container.appendChild(renderer.domElement);

    // Luci calde e morbide coerenti con lo sfondo beige
    const ambientLight = new THREE.AmbientLight(0xfff8ee, 1.3);
    scene.add(ambientLight);

    const keyLight = new THREE.DirectionalLight(0xffffff, 1.6);
    keyLight.position.set(4, 6, 5);
    scene.add(keyLight);

    const rimLight = new THREE.DirectionalLight(0x7e939c, 0.9);
    rimLight.position.set(-5, 2, -4);
    scene.add(rimLight);

    const fillLight = new THREE.DirectionalLight(0xf5efe6, 0.7);
    fillLight.position.set(0, -4, 3);
    scene.add(fillLight);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.07;
    controls.enableZoom = false;
    controls.enablePan = false;

    const footGroup = new THREE.Group();
    scene.add(footGroup);

    const boneColor = new THREE.Color(0xebe4d8);
    const highlightColor = new THREE.Color(0x7e939c);
    const boneMeshes = new Map();
    const raycastMeshes = [];

    const loadingEl = document.getElementById('foot-3d-loading');

    loadFootBones(
        footGroup,
        { boneColor },
        (id, meshes) => {
            boneMeshes.set(id, meshes);
            raycastMeshes.push(...meshes);
        },
        () => {
            fitFootGroup(footGroup, 1.8, 0.08);
            updateBoneHighlights();
            if (isDetail && activeSlug) {
                focusCameraOnPathology(activeSlug, { immediate: true });
            }
            container.classList.remove('is-loading');
            if (loadingEl) {
                loadingEl.classList.add('is-done');
                setTimeout(() => loadingEl.classList.add('d-none'), 400);
            }
        }
    );

    let activeSlug = null;
    let hoveredSlug = null;
    const hoverColor = new THREE.Color(0x9fb3bc);
    const hoverBadge = document.getElementById('foot-3d-hover-badge');

    const updateBoneHighlights = () => {
        const activeBones = new Set(PATHOLOGY_BONES[activeSlug] || []);
        const hoveredBones = new Set(PATHOLOGY_BONES[hoveredSlug] || []);

        boneMeshes.forEach((meshes, boneId) => {
            const isActive = activeBones.has(boneId);
            const isHovered = hoveredBones.has(boneId);

            meshes.forEach((mesh) => {
                if (isHovered) {
                    mesh.material.color.copy(hoverColor);
                    mesh.material.emissive.setHex(0x334b55);
                    mesh.material.emissiveIntensity = 0.6;
                } else if (isActive) {
                    mesh.material.color.copy(highlightColor);
                    mesh.material.emissive.setHex(0x263840);
                    mesh.material.emissiveIntensity = 0.45;
                } else {
                    mesh.material.color.copy(boneColor);
                    mesh.material.emissive.setHex(0x000000);
                    mesh.material.emissiveIntensity = 0;
                }
            });
        });
    };

    const focusCameraOnPathology = (slug, { immediate = false } = {}) => {
        const targetBones = PATHOLOGY_BONES[slug] || [];
        const targetCenter = new THREE.Vector3(0, 0, 0);

        if (targetBones.length > 0) {
            const box = new THREE.Box3();
            targetBones.forEach((boneId) => {
                const meshes = boneMeshes.get(boneId);
                if (meshes) {
                    meshes.forEach((m) => box.expandByObject(m));
                }
            });
            if (!box.isEmpty()) {
                box.getCenter(targetCenter);
                targetCenter.multiplyScalar(0.55);
            }
        }

        const dirArr = PATHOLOGY_VIEW_DIR[slug] || [1.6, 1.1, 2.2];
        const baseDist = slug === 'neuroma-di-morton' || slug === 'metatarsalgia' ? 3.25 : 2.95;
        const aspectBoost = camera.aspect < 1 ? Math.min(1.45, 1 / (camera.aspect * 0.95)) : 1;
        const dist = (isDetail ? baseDist * 0.96 : baseDist) * aspectBoost;
        const offset = new THREE.Vector3(dirArr[0], dirArr[1], dirArr[2]).normalize().multiplyScalar(dist);
        const targetCamPos = targetCenter.clone().add(offset);

        gsap.killTweensOf(camera.position);
        gsap.killTweensOf(controls.target);

        if (immediate) {
            controls.target.copy(targetCenter);
            camera.position.copy(targetCamPos);
            controls.update();
            return;
        }

        gsap.to(controls.target, {
            x: targetCenter.x,
            y: targetCenter.y,
            z: targetCenter.z,
            duration: 0.85,
            ease: 'power3.out',
        });
        gsap.to(camera.position, {
            x: targetCamPos.x,
            y: targetCamPos.y,
            z: targetCamPos.z,
            duration: 0.85,
            ease: 'power3.out',
        });
    };

    const selectPathology = (slug, { focusCamera = false } = {}) => {
        if (!slug) return;
        activeSlug = slug;
        updateBoneHighlights();
        if (focusCamera) {
            focusCameraOnPathology(slug);
        }

        document.querySelectorAll('.pathology-pill').forEach((pill) => {
            const isMatch = pill.dataset.slug === slug;
            pill.classList.toggle('active', isMatch);
            if (pill.tagName === 'BUTTON') {
                pill.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
            }
            if (isMatch && focusCamera) {
                pill.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            }
        });

        const anatomyLabelEl = document.getElementById('foot-3d-anatomy-label');
        if (anatomyLabelEl && PATHOLOGY_ANATOMY_LABEL[slug]) {
            anatomyLabelEl.textContent = PATHOLOGY_ANATOMY_LABEL[slug];
            anatomyLabelEl.classList.remove('d-none');
        }

        const dataEl = document.querySelector(`.pathology-data[data-slug="${slug}"]`);
        if (dataEl) {
            const titleEl = document.getElementById('pathology-preview-title');
            const descEl = document.getElementById('pathology-preview-desc');
            const linkEl = document.getElementById('pathology-preview-link');

            if (titleEl) titleEl.textContent = dataEl.dataset.name;
            if (descEl) descEl.textContent = dataEl.dataset.desc;
            if (linkEl) {
                linkEl.href = dataEl.dataset.url;
                linkEl.setAttribute('aria-label', `Scopri di più su ${dataEl.dataset.name}`);
            }
        }
    };

    // Se l'utente inizia a trascinare con OrbitControls, ferma eventuali rotazioni automatiche
    controls.addEventListener('start', () => {
        gsap.killTweensOf(camera.position);
        gsap.killTweensOf(controls.target);
    });

    // Collega i pulsanti delle patologie (su index selezionano senza reload; su detail sono normali link <a>)
    document.querySelectorAll('button.pathology-pill').forEach((pill) => {
        pill.addEventListener('click', () => selectPathology(pill.dataset.slug, { focusCamera: true }));
    });

    // Indicatore scorrimento barra patologie su mobile
    const pillsBar = document.querySelector('.pathology-pills');
    const pillsHintBtn = document.querySelector('.pills-scroll-hint');
    if (pillsBar && pillsHintBtn) {
        const updatePillsScrollUI = () => {
            const atEnd = pillsBar.scrollLeft + pillsBar.clientWidth >= pillsBar.scrollWidth - 12;
            pillsHintBtn.classList.toggle('is-hidden', atEnd);
            pillsBar.classList.toggle('scrolled-end', atEnd);
        };
        pillsBar.addEventListener('scroll', updatePillsScrollUI, { passive: true });
        pillsHintBtn.addEventListener('click', () => {
            pillsBar.scrollBy({ left: 180, behavior: 'smooth' });
        });
        window.addEventListener('resize', updatePillsScrollUI);
        updatePillsScrollUI();
    }

    // Raycasting sul modello 3D: nessun movimento all'hover, solo cursore + click per ruotare e mostrare la patologia
    const raycaster = new THREE.Raycaster();
    const mouse = new THREE.Vector2();
    let pointerDownPos = { x: 0, y: 0 };

    container.addEventListener('pointerdown', (e) => {
        pointerDownPos = { x: e.clientX, y: e.clientY };
    });

    container.addEventListener('mousemove', (e) => {
        const rect = container.getBoundingClientRect();
        mouse.set(
            ((e.clientX - rect.left) / rect.width) * 2 - 1,
            -(((e.clientY - rect.top) / rect.height) * 2 - 1)
        );
        raycaster.setFromCamera(mouse, camera);
        const hits = raycaster.intersectObjects(raycastMeshes, false);
        const hitBone = hits.length > 0 ? hits[0].object.userData.boneId : null;
        const nextHover = hitBone ? BONE_TO_PATHOLOGY[hitBone] : null;
        container.style.cursor = nextHover && (!isDetail || nextHover !== activeSlug) ? 'pointer' : 'grab';

        if (nextHover !== hoveredSlug) {
            hoveredSlug = nextHover;
            updateBoneHighlights();
            if (hoverBadge) {
                if (hoveredSlug) {
                    const dataEl = document.querySelector(`.pathology-data[data-slug="${hoveredSlug}"]`);
                    if (dataEl) {
                        hoverBadge.textContent = isDetail && hoveredSlug !== activeSlug
                            ? `Vai a: ${dataEl.dataset.name} →`
                            : dataEl.dataset.name;
                        hoverBadge.classList.remove('d-none');
                    } else {
                        hoverBadge.classList.add('d-none');
                    }
                } else {
                    hoverBadge.classList.add('d-none');
                }
            }
        }
    });

    container.addEventListener('mouseleave', () => {
        if (hoveredSlug !== null) {
            hoveredSlug = null;
            updateBoneHighlights();
        }
        if (hoverBadge) hoverBadge.classList.add('d-none');
    });

    container.addEventListener('click', (e) => {
        // Ignora il click se l'utente ha appena fatto un drag per ruotare
        const dist = Math.hypot(e.clientX - pointerDownPos.x, e.clientY - pointerDownPos.y);
        if (dist > 6) return;

        const rect = container.getBoundingClientRect();
        mouse.set(
            ((e.clientX - rect.left) / rect.width) * 2 - 1,
            -(((e.clientY - rect.top) / rect.height) * 2 - 1)
        );
        raycaster.setFromCamera(mouse, camera);
        const hits = raycaster.intersectObjects(raycastMeshes, false);
        if (hits.length > 0) {
            const boneId = hits[0].object.userData.boneId;
            const slug = BONE_TO_PATHOLOGY[boneId];
            if (slug) {
                if (isDetail) {
                    if (slug !== activeSlug) {
                        window.location.href = `/patologie/${slug}`;
                    } else {
                        focusCameraOnPathology(slug);
                    }
                } else {
                    selectPathology(slug, { focusCamera: true });
                }
            }
        }
    });

    // Resize responsive (anche quando la card a fianco cambia altezza)
    const onResize = () => {
        const w = container.clientWidth || 500;
        const h = container.clientHeight || 440;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h);
    };
    window.addEventListener('resize', onResize);
    if (typeof ResizeObserver !== 'undefined') {
        new ResizeObserver(onResize).observe(container);
    }

    // Loop render statico (il piede si muove solo su drag o su click di una zona/patologia)
    const animate = () => {
        requestAnimationFrame(animate);
        controls.update();
        renderer.render(scene, camera);
    };
    animate();

    // Seleziona la patologia iniziale
    if (initialSlug) {
        selectPathology(initialSlug);
    } else {
        const firstPill = document.querySelector('.pathology-pill');
        if (firstPill) {
            selectPathology(firstPill.dataset.slug);
        }
    }
}
