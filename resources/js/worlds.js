// The "one house, three versions" demo. Three players build one house in one shared world, and every window
// draws that same world as its client would. The substitutes are the ones Basalt's own translation tables give
// Java 1.8: basalt -> stone and cherry planks -> birch planks. Do not add a pair without checking those tables.

const SUBSTITUTES = { legacy: { basalt: 'stone', cherry: 'birch' } };
const W = 508, H = 398, U = 22, RISE = 24, SX = 11, SZ = 11, TOP = 7;
const STEP = 170; // ms between two blocks of the house

// base, dark, light, and how speckled the face is
const LOOK = {
    grass: { top: ['#56775a', '#486650', '#66886a'], side: ['#4d4038', '#40352f', '#5a4b42'], lip: '#56775a' },
    dirt: { top: ['#4d4038', '#40352f', '#5a4b42'], side: ['#4d4038', '#40352f', '#5a4b42'] },
    stone: { top: ['#80838a', '#6f7279', '#92959c'], side: ['#74777e', '#63666d', '#858890'] },
    basalt: { top: ['#55565b', '#424347', '#6b6c72'], side: ['#44454a', '#2f3034', '#5a5b61'], streaks: true },
    cherry: { top: ['#dca3a6', '#c78a90', '#e9bcbd'], side: ['#d3979b', '#b97b82', '#e3b0b2'], planks: true },
    birch: { top: ['#cdbb85', '#b5a26d', '#dccd9f'], side: ['#c3b07a', '#a59260', '#d4c493'], planks: true },
    glowstone: { top: ['#e0ab5c', '#a8743a', '#ffe0a0'], side: ['#d8a254', '#9c6a35', '#fbd890'] },
    log: { top: ['#8a7454', '#6e5a3f', '#a08a68'], side: ['#54432f', '#433524', '#65523b'], streaks: true },
    leaves: { top: ['#3f6248', '#304d39', '#527a5b'], side: ['#38583f', '#2a4432', '#486d51'] },
    path: { top: ['#6b5a49', '#5a4b3d', '#7c6a57'], side: ['#4d4038', '#40352f', '#5a4b42'] },
    sand: { top: ['#b9a67c', '#a39069', '#cbb98f'], side: ['#4d4038', '#40352f', '#5a4b42'] },
    water: { top: ['#2dd4bf', '#25ad9c', '#52dfcd'], side: ['#25ad9c', '#1b7f73', '#2dd4bf'] },
};

// Everyone works along the two sides of the house that face the camera: `along` is the axis they walk on.
const PLAYERS = [
    { id: 'java', x: 3.5, z: 9.5, along: 'x', from: 2.5, to: 5.4, idle: '+z', work: '-z', colour: '#ef5569' },
    { id: 'legacy', x: 7.5, z: 9.5, along: 'x', from: 7.2, to: 9.5, idle: '+z', work: '-z', colour: '#f2b84b' },
    { id: 'bedrock', x: 10.5, z: 6.5, along: 'z', from: 3.5, to: 7.6, idle: '+x', work: '-x', colour: '#2dd4bf' },
];

const FLOWERS = [[1, 10, '#ef5569'], [10, 1, '#f2b84b'], [4, 10, '#e9e4da'], [0, 6, '#e9e4da'], [10, 9, '#ef5569'], [8, 10, '#f2b84b'], [6, 1, '#e9e4da']];

/** The house, bottom to top: [x, y, z, block, who places it]. */
const HOUSE = (() => {
    const list = [];
    const add = (x, y, z, block) => list.push([x, y, z, block, x === 8 ? 'bedrock' : x >= 6 ? 'legacy' : 'java']);
    for (let y = 1; y <= 3; y++) {
        for (let z = 4; z <= 7; z++) {
            for (let x = 4; x <= 8; x++) {
                const sideX = x === 4 || x === 8, sideZ = z === 4 || z === 7;
                if (!sideX && !sideZ) continue;
                if (z === 7 && x === 6 && y < 3) continue; // door
                if (y === 2 && ((z === 7 && x === 5) || (z === 7 && x === 7) || (x === 8 && z === 5))) continue; // windows
                add(x, y, z, sideX && sideZ ? 'basalt' : 'cherry');
            }
        }
        if (y === 1) add(6, 1, 5, 'glowstone');
    }
    for (let z = 4; z <= 7; z++) for (let x = 4; x <= 8; x++) add(x, 4, z, (x === 4 || x === 8) && z === 7 ? 'glowstone' : 'basalt');
    for (let z = 5; z <= 6; z++) for (let x = 5; x <= 7; x++) add(x, 5, z, 'cherry');
    return list;
})();

// Where the button puts blocks: a low wall in front of the house, then on top of it.
const SPOTS = [[2, 10], [3, 10], [4, 10], [8, 10], [9, 10], [10, 10]];

function random(seed) {
    let s = seed >>> 0;
    return () => {
        s = (s + 0x6d2b79f5) >>> 0;
        let t = Math.imul(s ^ (s >>> 15), 1 | s);
        t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
        return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
}

const shade = (hex, k) => `rgb(${[1, 3, 5].map((i) => Math.round(parseInt(hex.slice(i, i + 2), 16) * k)).join()})`;

const textures = new Map();

/** A 16 x 16 face, drawn once. `k` darkens the right-hand side. */
function texture(name, face, variant) {
    const key = `${name}|${face}|${variant}`;
    if (textures.has(key)) return textures.get(key);

    const look = LOOK[name];
    const [base, dark, light] = face === 'top' ? look.top : look.side;
    const k = face === 'right' ? 0.72 : 1;
    const canvas = document.createElement('canvas');
    canvas.width = canvas.height = 16;
    const g = canvas.getContext('2d');
    const put = (colour, x, y, w = 1, h = 1) => {
        g.fillStyle = shade(colour, k);
        g.fillRect(x, y, w, h);
    };
    const r = random(name.length * 977 + name.charCodeAt(0) * 31 + variant * 7 + (face === 'top' ? 3 : 0));
    const at = (n) => Math.floor(r() * n);

    put(base, 0, 0, 16, 16);
    if (look.planks) {
        for (let row = 0; row < 4; row++) {
            for (let i = 0; i < 5; i++) put(r() < 0.5 ? light : dark, at(12), row * 4 + at(3), 2 + at(4), 1);
            put(dark, 0, row * 4 + 3, 16, 1);
            put(dark, (row * 7 + 3) % 16, row * 4, 1, 3);
        }
    } else if (look.streaks && face !== 'top') {
        for (let i = 0; i < 26; i++) put(r() < 0.6 ? dark : light, at(16), at(14), 1, 2 + at(5));
    } else {
        for (let i = 0; i < 44; i++) put(r() < 0.55 ? dark : light, at(16), at(16), 1 + at(2), 1);
    }
    if (look.lip && face !== 'top') for (let x = 0; x < 16; x++) put(look.lip, x, 0, 1, 3 + at(3));

    textures.set(key, canvas);
    return canvas;
}

function startingWorld() {
    const world = new Map();
    const set = (x, y, z, block) => world.set(`${x},${y},${z}`, block);
    for (let x = 0; x < SX; x++) {
        for (let z = 0; z < SZ; z++) {
            const pond = x >= 1 && x <= 2 && z >= 5 && z <= 7;
            const shore = x <= 3 && z >= 4 && z <= 8;
            set(x, 0, z, pond ? 'water' : shore ? 'sand' : x === 6 && z >= 8 ? 'path' : 'grass');
            set(x, -1, z, 'dirt');
            set(x, -2, z, 'stone');
        }
    }
    for (let y = 1; y <= 3; y++) set(2, y, 2, 'log');
    for (let x = 1; x <= 3; x++) for (let z = 1; z <= 3; z++) if (x !== 2 || z !== 2) set(x, 3, z, 'leaves');
    for (const [x, z] of [[2, 2], [1, 2], [3, 2], [2, 1], [2, 3]]) set(x, 4, z, 'leaves');
    return world;
}

const project = (x, y, z) => [W / 2 + (x - z) * U, 76 + (x + z) * U * 0.5 - y * RISE];

function heightAt(world, x, z) {
    for (let y = TOP; y >= -2; y--) if (world.has(`${x},${y},${z}`)) return y;
    return null;
}

const near = (at, x, z) => Object.values(at).some((p) => Math.abs(p.x - x - 0.5) < 0.8 && Math.abs(p.z - z - 0.5) < 0.8);

const canPlace = (world, at, x, z) => {
    const y = heightAt(world, x, z);
    return y !== null && y < TOP - 1 && !near(at, x, z) && world.get(`${x},${y},${z}`) !== 'water';
};

function drawFace(g, image, [ox, oy], ax, ay, bx, by) {
    g.save();
    g.transform(ax / 16, ay / 16, bx / 16, by / 16, ox, oy);
    g.drawImage(image, 0, 0, 16.4, 16.4);
    g.restore();
}

/** One box of a player, in block units: a flat colour per side. */
function drawBox(g, x, y, z, w, h, d, colour) {
    const quad = (points, k) => {
        g.beginPath();
        points.forEach((p, i) => g[i ? 'lineTo' : 'moveTo'](...project(...p)));
        g.closePath();
        g.fillStyle = shade(colour, k);
        g.fill();
    };
    quad([[x, y, z + d], [x + w, y, z + d], [x + w, y + h, z + d], [x, y + h, z + d]], 0.86);
    quad([[x + w, y, z], [x + w, y, z + d], [x + w, y + h, z + d], [x + w, y + h, z]], 0.62);
    quad([[x, y + h, z], [x + w, y + h, z], [x + w, y + h, z + d], [x, y + h, z + d]], 1);
}

// The three characters, painted here texel by texel: [colour, x, y, width, height]. They are original, not
// Mojang skins. A head is 8 x 8, a torso 8 x 12 (4 x 12 from the side), arms and legs 4 x 12.
const SKINS = {
    // Auburn hair, goggles and a hoodie.
    java: {
        front: [['#dba685', 0, 0, 8, 8], ['#8a4030', 0, 0, 8, 2], ['#8a4030', 0, 2, 2, 1], ['#a35240', 3, 0, 3, 1], ['#8a4030', 0, 3, 1, 4], ['#8a4030', 7, 2, 1, 5], ['#c98d6d', 3, 5, 2, 1], ['#b2574f', 3, 6, 2, 1], ['#e08d80', 1, 5, 1, 1], ['#e08d80', 6, 5, 1, 1]],
        eyes: [['#ffffff', 1, 4, 1, 1], ['#3f7a55', 2, 4, 1, 1], ['#3f7a55', 5, 4, 1, 1], ['#ffffff', 6, 4, 1, 1]],
        lids: [['#c98d6d', 1, 4, 2, 1], ['#c98d6d', 5, 4, 2, 1]],
        back: [['#8a4030', 0, 0, 8, 8], ['#a35240', 1, 1, 2, 4], ['#6f3226', 5, 2, 1, 6], ['#6f3226', 3, 5, 1, 3]],
        side: [['#dba685', 0, 0, 8, 8], ['#8a4030', 0, 0, 8, 3], ['#8a4030', 4, 3, 4, 5], ['#a35240', 5, 1, 2, 4], ['#c98d6d', 3, 4, 1, 2]],
        top: [['#8a4030', 0, 0, 8, 8], ['#a35240', 2, 1, 1, 6], ['#6f3226', 5, 1, 1, 6]],
        chest: [['#ef5569', 0, 0, 8, 12], ['#c43f52', 0, 0, 8, 1], ['#ffffff', 3, 1, 1, 3], ['#ffffff', 5, 1, 1, 2], ['#c43f52', 1, 7, 6, 3], ['#d64a5d', 2, 7, 4, 1], ['#a93445', 0, 11, 8, 1]],
        spine: [['#ef5569', 0, 0, 8, 12], ['#c43f52', 1, 0, 6, 4], ['#a93445', 2, 1, 4, 2], ['#a93445', 0, 11, 8, 1]],
        flank: [['#e04c60', 0, 0, 4, 12], ['#a93445', 0, 11, 4, 1]],
        arm: [['#ef5569', 0, 0, 4, 12], ['#d64a5d', 3, 0, 1, 9], ['#a93445', 0, 8, 4, 1], ['#dba685', 0, 9, 4, 3]],
        leg: [['#3b4a72', 0, 0, 4, 12], ['#2f3b5c', 3, 0, 1, 9], ['#4a5c8a', 1, 4, 2, 2], ['#f1f1f1', 0, 9, 4, 2], ['#ef5569', 0, 11, 4, 1]],
        hat: [[-4.3, 5.4, -4.4, 8.6, 1.9, 8.8, '#3a2f2b'], [-3.4, 5.6, 4.2, 2.8, 1.5, 0.7, '#8fe3ee'], [0.6, 5.6, 4.2, 2.8, 1.5, 0.7, '#8fe3ee']],
    },
    // Straw hat, beard, checked shirt and dungarees.
    legacy: {
        front: [['#cf9a78', 0, 0, 8, 8], ['#5b3b26', 0, 0, 8, 2], ['#5b3b26', 0, 2, 1, 6], ['#5b3b26', 7, 2, 1, 6], ['#5b3b26', 0, 5, 8, 3], ['#4a2f1e', 1, 3, 2, 1], ['#4a2f1e', 5, 3, 2, 1], ['#bb8464', 3, 4, 2, 1], ['#74502f', 2, 6, 1, 2], ['#74502f', 5, 5, 1, 2], ['#a4564b', 3, 6, 2, 1]],
        eyes: [['#ffffff', 1, 4, 1, 1], ['#3a5f8f', 2, 4, 1, 1], ['#3a5f8f', 5, 4, 1, 1], ['#ffffff', 6, 4, 1, 1]],
        lids: [['#bb8464', 1, 4, 2, 1], ['#bb8464', 5, 4, 2, 1]],
        back: [['#5b3b26', 0, 0, 8, 7], ['#74502f', 2, 2, 1, 4], ['#4a2f1e', 5, 1, 1, 5], ['#cf9a78', 0, 7, 8, 1]],
        side: [['#cf9a78', 0, 0, 8, 8], ['#5b3b26', 0, 0, 8, 2], ['#5b3b26', 5, 2, 3, 5], ['#5b3b26', 0, 5, 5, 3], ['#bb8464', 3, 3, 1, 2]],
        top: [['#5b3b26', 0, 0, 8, 8]],
        chest: [['#f2b84b', 0, 0, 8, 12], ['#c98f2f', 1, 0, 1, 6], ['#c98f2f', 6, 0, 1, 6], ['#d9a23c', 0, 2, 8, 1], ['#3f5f93', 1, 4, 6, 8], ['#3f5f93', 1, 0, 1, 4], ['#3f5f93', 6, 0, 1, 4], ['#f3d37a', 1, 4, 1, 1], ['#f3d37a', 6, 4, 1, 1], ['#334e7a', 3, 6, 2, 2], ['#3f5f93', 0, 9, 8, 3]],
        spine: [['#f2b84b', 0, 0, 8, 12], ['#d9a23c', 0, 2, 8, 1], ['#3f5f93', 1, 0, 1, 7], ['#3f5f93', 6, 0, 1, 7], ['#3f5f93', 0, 7, 8, 5], ['#334e7a', 1, 9, 2, 2], ['#334e7a', 5, 9, 2, 2]],
        flank: [['#f2b84b', 0, 0, 4, 8], ['#d9a23c', 0, 2, 4, 1], ['#3f5f93', 0, 7, 4, 5]],
        arm: [['#f2b84b', 0, 0, 4, 6], ['#d9a23c', 0, 2, 4, 1], ['#c98f2f', 1, 0, 1, 5], ['#c98f2f', 0, 5, 4, 1], ['#cf9a78', 0, 6, 4, 6]],
        leg: [['#3f5f93', 0, 0, 4, 12], ['#334e7a', 3, 0, 1, 8], ['#6b4427', 0, 8, 4, 3], ['#4a2f1e', 0, 11, 4, 1]],
        hat: [[-6.6, 6.6, -6.6, 13.2, 0.9, 13.2, '#d9b765'], [-4.3, 7.5, -4.3, 8.6, 0.9, 8.6, '#a5483f'], [-4.2, 8.4, -4.2, 8.4, 2, 8.4, '#e3c47a']],
    },
    // Woolly hat, an open jacket and a white shirt.
    bedrock: {
        front: [['#8f5d40', 0, 0, 8, 8], ['#1f1a1c', 0, 0, 8, 2], ['#1f1a1c', 0, 2, 1, 2], ['#1f1a1c', 7, 2, 1, 2], ['#1f1a1c', 5, 2, 2, 1], ['#784a32', 3, 5, 2, 1], ['#f2ece6', 3, 6, 3, 1]],
        eyes: [['#ffffff', 1, 4, 1, 1], ['#2b1d18', 2, 4, 1, 1], ['#2b1d18', 5, 4, 1, 1], ['#ffffff', 6, 4, 1, 1]],
        lids: [['#784a32', 1, 4, 2, 1], ['#784a32', 5, 4, 2, 1]],
        back: [['#1f1a1c', 0, 0, 8, 6], ['#332b2e', 2, 1, 1, 4], ['#332b2e', 5, 2, 1, 3], ['#8f5d40', 1, 6, 6, 2]],
        side: [['#8f5d40', 0, 0, 8, 8], ['#1f1a1c', 0, 0, 8, 2], ['#1f1a1c', 4, 2, 4, 3]],
        top: [['#1f1a1c', 0, 0, 8, 8], ['#332b2e', 1, 2, 6, 1], ['#332b2e', 2, 5, 5, 1]],
        chest: [['#2dd4bf', 0, 0, 8, 12], ['#f1f1f1', 3, 0, 2, 11], ['#d6d8dc', 3, 6, 2, 1], ['#1b8f81', 2, 0, 1, 12], ['#1b8f81', 5, 0, 1, 12], ['#1b8f81', 0, 8, 2, 1], ['#1b8f81', 6, 8, 2, 1], ['#17786d', 0, 11, 2, 1], ['#17786d', 6, 11, 2, 1]],
        spine: [['#2dd4bf', 0, 0, 8, 12], ['#f1f1f1', 2, 3, 4, 1], ['#f1f1f1', 3, 4, 2, 3], ['#1b8f81', 0, 0, 8, 1], ['#17786d', 0, 11, 8, 1]],
        flank: [['#27bfac', 0, 0, 4, 12], ['#17786d', 0, 11, 4, 1]],
        arm: [['#2dd4bf', 0, 0, 4, 9], ['#f1f1f1', 0, 3, 4, 1], ['#17786d', 0, 8, 4, 1], ['#8f5d40', 0, 9, 4, 3]],
        leg: [['#2d3038', 0, 0, 4, 12], ['#23252c', 3, 0, 1, 9], ['#f1f1f1', 0, 9, 4, 1], ['#2dd4bf', 0, 10, 4, 1], ['#f1f1f1', 0, 11, 4, 1]],
        hat: [[-4.7, 5.2, -4.7, 9.4, 1.7, 9.4, '#f1f1f1'], [-4.5, 6.9, -4.5, 9, 2.4, 9, '#2dd4bf'], [-1.3, 9.3, -1.3, 2.6, 1.9, 2.6, '#f1f1f1']],
    },
};

const PIXEL = 0.07; // one texel, in blocks: a player is 32 of them tall
const cloth = new Map();

function painted(id, part, dark, shut = false) {
    const key = `${id}|${part}|${dark}|${shut}`;
    if (cloth.has(key)) return cloth.get(key);

    const canvas = document.createElement('canvas');
    const head = ['front', 'back', 'side', 'top'].includes(part);
    canvas.width = head || part === 'chest' || part === 'spine' ? 8 : 4;
    canvas.height = head ? 8 : 12;
    const g = canvas.getContext('2d');
    const layers = [...SKINS[id][part], ...(part === 'front' ? SKINS[id][shut ? 'lids' : 'eyes'] : [])];
    for (const [colour, x, y, w, h] of layers) {
        g.fillStyle = shade(colour, dark ? 0.74 : 1);
        g.fillRect(x, y, w, h);
    }
    cloth.set(key, canvas);
    return canvas;
}

/** A box with a picture on each of the three sides the camera sees. */
function drawPart(g, x, y, z, w, h, d, left, right, top) {
    const face = (image, [ox, oy], ax, ay, bx, by) => {
        g.save();
        g.transform(ax / image.width, ay / image.width, bx / image.height, by / image.height, ox, oy);
        g.drawImage(image, 0, 0, image.width + 0.15, image.height + 0.15);
        g.restore();
    };
    face(left, project(x, y + h, z + d), w * U, w * U / 2, 0, h * RISE);
    face(right, project(x + w, y + h, z + d), d * U, -d * U / 2, 0, h * RISE);
    if (top) face(top, project(x, y + h, z), w * U, w * U / 2, -d * U, d * U / 2);
}

const FACING = { '+z': [0, 1], '-z': [0, -1], '+x': [1, 0], '-x': [-1, 0] };

/** pose: 'rest', 'reach' (the arm holds a block out) or 'wave'. */
function drawPlayer(g, player, { x, z, swing, dir }, y, pose, shut, holding, now) {
    const p = PIXEL, { id } = player, [fx, fz] = FACING[dir];
    const [cx, cy] = project(x, 1, z);
    g.beginPath();
    g.ellipse(cx, cy, U * 0.66, U * 0.33, 0, 0, Math.PI * 2);
    g.fillStyle = 'rgba(0,0,0,.36)';
    g.fill();

    // `across` is the axis the shoulders are on. A side is what the camera sees of it: front, back or profile.
    const wide = fz !== 0;
    const on = (nx, nz, front, back, side) => (fx === nx && fz === nz ? front : fx === -nx && fz === -nz ? back : side);
    const box = (across, up, ahead, w, h, d, parts, top) => {
        const s = wide ? fz : -fx, a = ahead * (wide ? fz : fx), sizeX = wide ? w : d, sizeZ = wide ? d : w;
        const midX = x + (wide ? across * s : a) * p, midZ = z + (wide ? a : across * s) * p;
        drawPart(g, midX - sizeX * p / 2, y + up * p, midZ - sizeZ * p / 2, sizeX * p, h * p, sizeZ * p,
            painted(id, on(0, 1, ...parts), false, shut), painted(id, on(1, 0, ...parts), true, shut), top && painted(id, top, false));
    };
    const limb = (part) => [part, part, part];

    // The camera is at +x +z, so of each pair the one with the larger coordinate is drawn last.
    const near = (wide ? fz : -fx) > 0 ? 1 : -1;
    const stride = swing * 30;
    const arm = (side) => {
        if (side === 1 && pose === 'reach') {
            const hold = () => {
                const [bx, bz] = [x + (wide ? 6 * fz : 14 * fx) * p, z + (wide ? 14 * fz : -6 * fx) * p];
                const image = (f) => texture(holding, f, 1);
                drawPart(g, bx - 0.17, y + 19 * p, bz - 0.17, 0.34, 0.34, 0.34, image('left'), image('right'), image('top'));
            };
            const away = fx < 0 || fz < 0;
            if (away) hold();
            box(6, 19, 4, 4, 4, 12, limb('arm'), 'arm');
            if (!away) hold();
        } else if (side === 1 && pose === 'wave') {
            box(6 + Math.sin(now / 75) * 1.4, 22, 0, 4, 12, 4, limb('arm'), 'arm');
        } else {
            box(6 * side, 12, -stride * side * 0.8, 4, 12, 4, limb('arm'), 'arm');
        }
    };
    const leg = (side) => box(2 * side, 0, stride * side, 4, 12, 4, limb('leg'));

    leg(-near);
    leg(near);
    arm(-near);
    box(0, 12, 0, 8, 12, 4, ['chest', 'spine', 'flank'], 'arm');
    arm(near);
    box(0, 24, 0, 8.6, 8.6, 8.6, ['front', 'back', 'side'], 'top');

    for (const [ax, up, az, w, h, d, colour] of SKINS[id].hat) {
        const [mx, mz] = [ax + w / 2, az + d / 2], s = wide ? fz : -fx, a = mz * (wide ? fz : fx);
        const [sx, sz] = wide ? [w, d] : [d, w];
        const flush = mz > 4 && (fx < 0 || fz < 0); // goggles, from behind
        if (flush) continue;
        drawBox(g, x + ((wide ? mx * s : a) - sx / 2) * p, y + (24 + up) * p, z + ((wide ? a : mx * s) - sz / 2) * p, sx * p, h * p, sz * p, colour);
    }
}

function drawName(g, text, colour, x, y, z) {
    const [cx, cy] = project(x, y + 2.75, z);
    g.font = '600 11px "Instrument Sans", sans-serif';
    const w = g.measureText(text).width + 12;
    g.fillStyle = 'rgba(12,13,16,.82)';
    g.fillRect(cx - w / 2, cy - 15, w, 17);
    g.fillStyle = colour;
    g.textAlign = 'center';
    g.fillText(text, cx, cy - 2.5);
}

function mount(root) {
    const world = startingWorld();
    const strings = JSON.parse(root.dataset.strings);
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const windows = [...root.querySelectorAll('[data-client]')].map((el) => ({
        el,
        id: el.dataset.client,
        canvas: el.querySelector('canvas'),
        sees: el.querySelector('[data-sees]'),
        look: el.querySelector('[data-look]'),
        hover: null,
        faces: [],
    }));
    const status = root.querySelector('[data-status]');
    let block = root.querySelector('[data-block][aria-pressed="true"]').dataset.block;
    let main = root.querySelector('[data-main]').dataset.client;
    let cells = null, frame = 0, last = 0, spot = 0;
    let queue = [], nextStep = 0, building = false;
    let drops = []; // blocks still falling in: { key, start, from }
    let at = {}, goal = {}, jumps = {}, visible = false;

    const shown = (client, name) => SUBSTITUTES[client]?.[name] ?? name;
    const put = (x, y, z, name) => { world.set(`${x},${y},${z}`, name); cells = null; };

    /** What can be seen, parsed once per change: ground first, then everything standing on it, back to front. */
    function visibleCells() {
        const list = [];
        for (const [key, name] of world) {
            const [x, y, z] = key.split(',').map(Number);
            const solid = (i, j, k) => { const n = world.get(`${i},${j},${k}`); return n && (n !== 'water' || name === 'water'); };
            const top = !world.has(`${x},${y + 1},${z}`), left = !solid(x, y, z + 1), right = !solid(x + 1, y, z);
            if (top || left || right) list.push({ key, x, y, z, name, top, left, right, depth: x + z + 1, highest: heightAt(world, x, z) === y });
        }
        const order = (a, b) => a.depth - b.depth || a.y - b.y;
        return { ground: list.filter((c) => c.y <= 0).sort((a, b) => a.y - b.y || order(a, b)), above: list.filter((c) => c.y > 0).sort(order) };
    }

    function drawCell(g, view, cell, now) {
        const { x, y, z, name } = cell;
        const drop = drops.find((d) => d.key === cell.key);
        let lift = name === 'water' ? -0.18 : 0, falling = false;
        if (drop) {
            const t = (now - drop.start - (drop.from === view.id ? 0 : 120)) / 200;
            if (t < 0) return;
            falling = t < 1;
            if (falling) lift = (1 - t) ** 2 * 0.9;
        }
        const look = shown(view.id, name), v = (x * 7 + z * 3 + y * 5 + 40) % 3, h = y + lift;
        const a = project(x, h, z), b = project(x, h, z + 1), c = project(x + 1, h, z + 1), e = project(x + 1, h, z);
        if (cell.top || falling) {
            drawFace(g, texture(look, 'top', v), a, U, U / 2, -U, U / 2);
            view.faces.push({ x, z, points: [a, e, c, b] });
        }
        if (cell.left || falling) {
            drawFace(g, texture(look, 'left', v), b, U, U / 2, 0, RISE);
            view.faces.push({ x, z, points: [b, c, [c[0], c[1] + RISE], [b[0], b[1] + RISE]] });
        }
        if (cell.right || falling) {
            drawFace(g, texture(look, 'right', v), c, U, -U / 2, 0, RISE);
            view.faces.push({ x, z, points: [c, e, [e[0], e[1] + RISE], [c[0], c[1] + RISE]] });
        }
        if (view.hover && view.hover.x === x && view.hover.z === z && cell.highest) {
            g.beginPath();
            [a, e, c, b].forEach((p, i) => g[i ? 'lineTo' : 'moveTo'](...p));
            g.closePath();
            g.fillStyle = 'rgba(255,255,255,.22)';
            g.strokeStyle = '#fff';
            g.fill();
            g.stroke();
        }
    }

    function draw(view, now) {
        const { canvas } = view;
        const ratio = Math.min(devicePixelRatio || 1, 2);
        const width = Math.round(canvas.clientWidth * ratio);
        if (!width) return;
        const height = Math.round(width * H / W);
        if (canvas.width !== width || canvas.height !== height) Object.assign(canvas, { width, height });
        const g = canvas.getContext('2d');
        g.setTransform(width / W, 0, 0, width / W, 0, 0);
        g.clearRect(0, 0, W, H);
        g.imageSmoothingEnabled = false;
        view.faces = [];

        cells ??= visibleCells();
        cells.ground.forEach((cell) => drawCell(g, view, cell, now));
        for (const [x, z, colour] of FLOWERS) {
            if (world.has(`${x},1,${z}`)) continue;
            drawBox(g, x + 0.47, 1, z + 0.47, 0.06, 0.16, 0.06, '#48704f');
            drawBox(g, x + 0.41, 1.16, z + 0.41, 0.18, 0.1, 0.18, colour);
        }

        const people = PLAYERS.map((player) => ({ player, depth: at[player.id].x + at[player.id].z })).sort((a, b) => a.depth - b.depth);
        const feet = (id) => {
            const t = jumps[id] === undefined ? 1 : (now - jumps[id]) / 320;
            return 1 + (t > 0 && t < 1 ? Math.sin(t * Math.PI) * 0.4 : 0);
        };
        const drawNext = () => { const { player } = people.shift(); {
                const me = at[player.id];
                const pose = now < me.until ? me.pose : building ? 'reach' : 'rest';
                drawPlayer(g, player, me, feet(player.id), pose, now < me.shut, shown(view.id, me.holding), now);
            } };
        for (const cell of cells.above) {
            while (people.length && people[0].depth < cell.depth) drawNext();
            drawCell(g, view, cell, now);
        }
        while (people.length) drawNext();

        g.globalCompositeOperation = 'lighter';
        for (const { x, y, z, name } of cells.above) {
            if (name !== 'glowstone') continue;
            const [cx, cy] = project(x + 0.5, y - 0.5, z + 0.5);
            const glow = g.createRadialGradient(cx, cy, 0, cx, cy, 58);
            glow.addColorStop(0, 'rgba(255,176,84,.34)');
            glow.addColorStop(1, 'rgba(255,176,84,0)');
            g.fillStyle = glow;
            g.fillRect(cx - 58, cy - 58, 116, 116);
        }
        g.globalCompositeOperation = 'source-over';

        if (view.id === main) for (const p of PLAYERS) drawName(g, strings.clients[p.id], p.colour, at[p.id].x, feet(p.id), at[p.id].z);
    }

    /** Moves everyone toward the block they are working on. Returns whether somebody is still walking. */
    function walk(elapsed) {
        let walking = false;
        for (const { id, along } of PLAYERS) {
            const me = at[id], left = goal[id] - me[along], step = elapsed * 0.0042;
            if (Math.abs(left) < 0.02) { me.swing = 0; if (building) me.dir = PLAYERS.find((p) => p.id === id).work; continue; }
            if (Math.abs(left) > 0.7) me.dir = (left > 0 ? '+' : '-') + along;
            me[along] += Math.sign(left) * Math.min(Math.abs(left), step);
            me.swing = Math.sin(me[along] * 7) * 0.13;
            walking = true;
        }
        return walking;
    }

    function build(now) {
        if (!building || now < nextStep) return;
        nextStep = now + STEP;
        let step;
        do step = queue.shift(); while (step && world.has(step.slice(0, 3).join()));
        if (!step) {
            building = false;
            PLAYERS.forEach(({ id, idle }, i) => {
                Object.assign(at[id], { dir: idle, pose: 'wave', until: now + 1900 + i * 140 });
                goal[id] = at[id][PLAYERS[i].along];
                jumps[id] = now + 200 + i * 140;
            });
            return;
        }
        const [x, y, z, name, id] = step;
        const player = PLAYERS.find((p) => p.id === id);
        goal[id] = Math.min(player.to, Math.max(player.from, (player.along === 'x' ? x : z) + 0.5));
        put(x, y, z, name);
        at[id].holding = name;
        drops.push({ key: `${x},${y},${z}`, start: now, from: id });
    }

    function render(now) {
        frame = 0;
        const elapsed = Math.min(now - (last || now), 50);
        last = now;
        build(now);
        const walking = walk(elapsed);
        drops = drops.filter((d) => now - d.start < 340);
        windows.forEach((view) => draw(view, now));
        if (building || walking || drops.length || Object.values(jumps).some((t) => now - t < 320) || Object.values(at).some((me) => now < me.until || now < me.shut)) schedule();
        else last = 0;
    }

    const schedule = () => { frame ||= requestAnimationFrame(render); };

    function start() {
        if (still) return finish();
        building = true;
        nextStep = 0;
        PLAYERS.forEach(({ id, work }) => { at[id].dir = work; });
        schedule();
    }

    function finish() {
        for (const [x, y, z, name] of queue) if (!world.has(`${x},${y},${z}`)) put(x, y, z, name);
        queue = [];
        schedule();
    }

    function reset() {
        world.clear();
        startingWorld().forEach((name, key) => world.set(key, name));
        cells = null;
        queue = [...HOUSE];
        building = false;
        spot = 0;
        drops = [];
        jumps = {};
        PLAYERS.forEach(({ id, x, z, along, idle }) => {
            at[id] = { x, z, swing: 0, dir: idle, pose: 'rest', until: 0, shut: 0, holding: 'cherry' };
            goal[id] = along === 'x' ? x : z;
        });
        status.textContent = '';
        schedule();
    }

    function describe() {
        windows.forEach(({ id, sees }) => { sees.textContent = strings.sees.replace(':block', strings.blocks[shown(id, block)]); });
    }

    function place(client, x, z) {
        if (!canPlace(world, at, x, z)) return;
        const y = heightAt(world, x, z) + 1, now = performance.now();
        put(x, y, z, block);
        if (!still) {
            drops.push({ key: `${x},${y},${z}`, start: now, from: client });
            jumps[client] = now;
            Object.assign(at[client], { pose: 'reach', until: now + 450, holding: block });
        }
        status.textContent = strings.placed.replace(':client', strings.clients[client]).replace(':block', strings.blocks[block]);
        schedule();
    }

    function show(client) {
        main = client;
        windows.forEach(({ el, id, look }) => {
            el.toggleAttribute('data-main', id === client);
            look.hidden = id === client;
        });
        schedule();
    }

    const inside = ([px, py], points) => points.every(([x1, y1], i) => {
        const [x2, y2] = points[(i + 1) % points.length];
        return (x2 - x1) * (py - y1) - (y2 - y1) * (px - x1) >= 0;
    });

    function pick(view, event) {
        const box = view.canvas.getBoundingClientRect();
        const point = [(event.clientX - box.left) * W / box.width, (event.clientY - box.top) * W / box.width];
        for (let i = view.faces.length - 1; i >= 0; i--) {
            const face = view.faces[i];
            if (inside(point, face.points) || inside(point, [...face.points].reverse())) {
                return canPlace(world, at, face.x, face.z) ? { x: face.x, z: face.z } : null;
            }
        }
        return null;
    }

    for (const view of windows) {
        view.canvas.addEventListener('pointermove', (event) => {
            if (event.pointerType !== 'mouse') return;
            view.hover = pick(view, event);
            view.canvas.style.cursor = view.hover ? 'pointer' : '';
            schedule();
        });
        view.canvas.addEventListener('pointerleave', () => { view.hover = null; schedule(); });
        view.canvas.addEventListener('click', (event) => {
            const cell = pick(view, event);
            if (cell) place(view.id, cell.x, cell.z);
        });
        view.look.addEventListener('click', () => show(view.id));
    }

    root.querySelector('[data-place]').addEventListener('click', () => {
        for (let i = 0; i < SPOTS.length; i++) {
            const [x, z] = SPOTS[spot++ % SPOTS.length];
            if (canPlace(world, at, x, z)) return place(main, x, z);
        }
    });
    root.querySelectorAll('[data-block]').forEach((button) => button.addEventListener('click', () => {
        block = button.dataset.block;
        root.querySelectorAll('[data-block]').forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
        describe();
    }));
    root.querySelector('[data-reset]').addEventListener('click', () => { reset(); start(); });

    const resize = new ResizeObserver(schedule);
    windows.forEach(({ canvas }) => resize.observe(canvas));

    // The building starts when the demo comes into view, so nobody has to click to get the idea.
    const seen = new IntersectionObserver((entries) => {
        if (!entries.some((entry) => entry.isIntersecting)) return;
        seen.disconnect();
        setTimeout(() => { if (root.isConnected) start(); }, still ? 0 : 400);
    }, { threshold: 0.5 });
    seen.observe(root.querySelector('[data-main] canvas'));

    // Small signs of life while nothing else happens: a blink, a look to the side or a wave.
    if (!still) {
        new IntersectionObserver((entries) => { visible = entries.at(-1).isIntersecting; }).observe(root);
        const live = () => {
            if (!root.isConnected) return;
            if (visible && !building && !document.hidden) {
                const now = performance.now(), player = PLAYERS[Math.floor(Math.random() * 3)], me = at[player.id], what = Math.random();
                if (what < 0.65) me.shut = now + 150;
                else if (what < 0.88) me.dir = me.dir === '+z' ? '+x' : '+z';
                else Object.assign(me, { pose: 'wave', until: now + 1100 });
                schedule();
            }
            setTimeout(live, 700 + Math.random() * 1500);
        };
        setTimeout(live, 1500);
    }

    reset();
    show(main);
    describe();
}

// Not an attribute: Livewire's history snapshot would keep it, and the demo would stay dead after "back".
const mounted = new WeakSet();

export function initWorlds() {
    document.querySelectorAll('[data-worlds]').forEach((root) => {
        if (mounted.has(root)) return;
        mounted.add(root);
        mount(root);
    });
}
