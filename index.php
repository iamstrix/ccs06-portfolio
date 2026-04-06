<?php
require_once 'includes/data.php';
$page = $pages['introduction'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($page['meta_description']); ?>">
    <title><?php echo htmlspecialchars($page['meta_title']); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap">
    <!-- Bootstrap CSS — used ONLY for button classes -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div id="blinding-shine" style="position:fixed; inset:0; background:white; opacity:0; pointer-events:none; transition:opacity 1s ease; z-index:9999;"></div>
<div id="gacha-splash" class="gacha-container">
    <!-- Canvas for Three.js Background -->
    <canvas id="bg-canvas" style="position: absolute; top:0; left:0; width:100%; height:100%; z-index:0;"></canvas>

    <!-- Post-Crack Reveal UI -->
    <div id="reveal-ui" style="position:absolute; inset:0; z-index:100; display:none; align-items:center; justify-content:center; flex-direction:column; color:white;">
        <div id="reveal-content" style="position:relative; width: 600px; height: 300px;">
            <div id="img-wrapper" style="position:absolute; top:50%; left:50%; width:250px; height:250px; margin-top:-125px; margin-left:-125px; transition: transform 1s ease;">
                <img id="reveal-img" src="assets/jose.png" alt="Jose" style="width:100%; height:100%; border-radius:50%; object-fit:cover; border:6px solid #facc15; box-shadow: 0 0 50px rgba(250,204,21,0.6); transform:scale(0); transition: transform 1s cubic-bezier(0.175, 0.885, 0.32, 1.25);">
            </div>
            
            <div id="reveal-text" style="position:absolute; top:50%; left:50%; margin-top:-50px; margin-left:-20px; opacity:0; transition: opacity 1s, transform 1s ease; transform: translateX(50px); white-space: nowrap;">
                <h1 style="font-size:5rem; font-weight:800; margin:0; line-height: 1; text-shadow:0 4px 15px rgba(0,0,0,0.6);">Jose</h1>
                <h3 style="color:#facc15; margin:0; font-size:1.75rem; letter-spacing:3px; text-shadow:0 2px 8px rgba(0,0,0,0.6);">Web Developer</h3>
            </div>
        </div>
        
        <button id="btn-continue" class="btn btn-outline-light btn-lg mt-4" style="opacity:0; transition:opacity 1s ease; cursor:pointer; padding: 0.75rem 3rem; font-weight: 600; font-size: 1.1rem; border-radius: 30px;" onclick="exitGacha()">
            Continue to Website &rarr;
        </button>
    </div>
    
    <div class="gacha-ui">
        <!-- Top Bar -->
        <div class="gacha-top">
            <div class="gacha-top-left">
                <span class="star" style="color: #facc15; font-size: 1.5rem;">✦</span> Wish
            </div>
            <div class="gacha-top-right">
                <div class="gacha-currency">
                    <span class="star" style="color: #fed7aa;">✦</span> 1997
                </div>
                <button class="gacha-close" onclick="closeGacha()" title="Close">&times;</button>
            </div>
        </div>

        <!-- Banner -->
        <div class="gacha-middle">
            <div class="gacha-banner">
                <div class="gacha-subbanner" style="font-weight: 600; letter-spacing: 1px;">Character Event Wish</div>
                <h2>Dance of<br>Introduction</h2>
                <div style="background: rgba(80, 50, 150, 0.6); padding: 0.5rem 1rem; border-left: 4px solid #c4b5fd; margin-top: 1rem; max-width: 400px; border-radius: 4px;">
                    <strong style="color: #c4b5fd;">Probability increased!</strong><br>
                    <span style="font-size: 0.85rem; opacity: 0.9;">Every 10 wishes is guaranteed to include at least one 4-star or higher item. View Details for more.</span>
                </div>
                
                <div class="character">
                    <h1>Jose</h1>
                    <p style="text-align: right; margin-top: -5px;"><span style="background: #222; padding: 0.2rem 0.5rem; font-size: 0.8rem; border-radius: 12px; color: #fde047; font-weight: 600;">Web Developer</span></p>
                    <p style="color: #facc15; font-size: 1.5rem; letter-spacing: 5px; margin-top: 5px; text-align: right;">★★★★★</p>
                </div>
            </div>
        </div>

        <!-- Bottom Buttons -->
        <div class="gacha-bottom">
            <button class="wish-btn" onclick="closeGacha()">
                Wish &times;1
                <div class="wish-cost"><span class="star" style="color: #a78bfa;">✦</span> 160</div>
            </button>
            <button class="wish-btn wish-btn-gold" onclick="closeGacha()">
                Wish &times;10
                <div class="wish-cost"><span class="star" style="color: #a78bfa;">✦</span> 1600</div>
            </button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script>
let isRevealing = false;
let animationState = 'idle'; // idle, shaking, cracking, shining
let animStartTime = 0;

function closeGacha() {
    if (isRevealing) return;
    isRevealing = true;
    
    document.querySelector('.gacha-ui').style.display = 'none';
    eggGroup.visible = true;
    animationState = 'shaking';
    animStartTime = performance.now();
    
    // 2 seconds: shaking complete, start cracking
    setTimeout(() => {
        animationState = 'cracking';
    }, 2000);
    
    // 3 seconds: cracking complete, start blinding light (1 second for cracking)
    setTimeout(() => {
        animationState = 'shining';
        document.getElementById('blinding-shine').style.opacity = '1';
    }, 3000);
    
    // 5 seconds: Screen is completely white, swap UI out
    setTimeout(() => {
        document.getElementById('bg-canvas').style.display = 'none'; // hide 3D
        document.getElementById('reveal-ui').style.display = 'flex'; // show newly arranged div
        
        // Start fading shine OUT
        document.getElementById('blinding-shine').style.opacity = '0';
        
        // Same time, scale José's image up!
        setTimeout(() => {
            document.getElementById('reveal-img').style.transform = 'scale(1)';
        }, 50); // slight delay to allow flex to compute layout
    }, 5000);
    
    // 6.5 seconds: Image moves left, text fades in
    setTimeout(() => {
        document.getElementById('img-wrapper').style.transform = 'translateX(-180px)';
        
        const text = document.getElementById('reveal-text');
        text.style.opacity = '1';
        text.style.transform = 'translateX(0)';
    }, 6500);

    // 8 seconds: Show "Continue" button
    setTimeout(() => {
        document.getElementById('btn-continue').style.opacity = '1';
    }, 8000);
}

function exitGacha() {
    const splash = document.getElementById('gacha-splash');
    splash.classList.add('hidden');
    setTimeout(() => splash.style.display = 'none', 800);
}

// -------------------------------------------------------------
// Three.js Scene: 3D sky plane looking upward with orbiting clouds
// -------------------------------------------------------------
const canvas = document.getElementById('bg-canvas');
const scene = new THREE.Scene();
// Bright heavenly sky blue scheme
scene.background = new THREE.Color(0x87CEEB); 
scene.fog = new THREE.FogExp2(0x87CEEB, 0.002);

// Camera looking UP (camera at y=0, looking towards y=100)
const camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.1, 1000);
camera.position.set(0, -30, 0);
camera.lookAt(0, 100, 0);

const renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: false });
renderer.setSize(window.innerWidth, window.innerHeight);
renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

// Add a glowing central sun light
const sunLight = new THREE.PointLight(0xffffff, 2, 800);
sunLight.position.set(0, 150, 0);
scene.add(sunLight);
scene.add(new THREE.AmbientLight(0xffffff, 0.8));

// Remove single pivot and use 3 distinct layers of swirling clouds
const pivot1 = new THREE.Group(); pivot1.position.y = 50;  // closest
const pivot2 = new THREE.Group(); pivot2.position.y = 120; // middle
const pivot3 = new THREE.Group(); pivot3.position.y = 200; // farthest
scene.add(pivot1);
scene.add(pivot2);
scene.add(pivot3);

// Helper function to create a more defined, huge cumulus cloud texture
function createCloudTexture() {
    const cvs = document.createElement('canvas');
    cvs.width = 256; cvs.height = 256;
    const ctx = cvs.getContext('2d');
    
    const drawPuff = (x, y, r) => {
        const grad = ctx.createRadialGradient(x, y, 0, x, y, r);
        grad.addColorStop(0, 'rgba(255, 255, 255, 1)');
        grad.addColorStop(0.5, 'rgba(255, 255, 255, 0.7)');
        grad.addColorStop(1, 'rgba(255, 255, 255, 0)');
        ctx.fillStyle = grad;
        ctx.fillRect(x - r, y - r, r * 2, r * 2);
    };

    drawPuff(128, 128, 70);
    drawPuff(90, 140, 50);
    drawPuff(160, 150, 55);
    drawPuff(80, 100, 45);
    drawPuff(170, 110, 50);
    drawPuff(128, 90, 60);
    
    return new THREE.CanvasTexture(cvs);
}

const cloudTexture = createCloudTexture();
const cloudGeo = new THREE.PlaneGeometry(60, 60); // huge defined clouds
const cloudMat = new THREE.MeshLambertMaterial({
    map: cloudTexture,
    transparent: true,
    opacity: 0.6,
    depthWrite: false,
    color: 0xffffff,
    side: THREE.DoubleSide
});

// Distribute huge clouds across the three layers
for (let i = 0; i < 150; i++) {
    let mat = cloudMat;
    
    if (Math.random() > 0.5) {
        mat = cloudMat.clone();
        mat.color.setHex(Math.random() > 0.5 ? 0x60a5fa : 0xfde047);
        mat.opacity = 0.5;
    }

    const mesh = new THREE.Mesh(cloudGeo, mat);
    
    const radius = 30 + Math.random() * 300;
    const angle = Math.random() * Math.PI * 2;
    mesh.position.x = Math.cos(angle) * radius;
    mesh.position.z = Math.sin(angle) * radius;
    mesh.position.y = (Math.random() - 0.5) * 30; 
    
    mesh.rotation.x = -Math.PI / 2;
    mesh.rotation.z = Math.random() * Math.PI * 2;
    
    const scale = 1.5 + Math.random() * 2;
    mesh.scale.set(scale, scale, scale);
    
    const layerId = Math.floor(Math.random() * 3);
    if (layerId === 0) pivot1.add(mesh);
    else if (layerId === 1) pivot2.add(mesh);
    else pivot3.add(mesh);
}

// Generate huge sun glare effect
function createGlareTexture() {
    const cvs = document.createElement('canvas');
    cvs.width = 512; cvs.height = 512;
    const ctx = cvs.getContext('2d');
    const grad = ctx.createRadialGradient(256, 256, 20, 256, 256, 256);
    grad.addColorStop(0, 'rgba(255, 255, 255, 1)');
    grad.addColorStop(0.2, 'rgba(255, 240, 200, 0.9)');
    grad.addColorStop(0.5, 'rgba(255, 180, 80, 0.4)');
    grad.addColorStop(1, 'rgba(255, 180, 80, 0)');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, 512, 512);
    return new THREE.CanvasTexture(cvs);
}

const glareMat = new THREE.MeshBasicMaterial({
    map: createGlareTexture(),
    transparent: true,
    blending: THREE.AdditiveBlending,
    depthWrite: false,
    color: 0xffffff
});
const glare = new THREE.Mesh(new THREE.PlaneGeometry(800, 800), glareMat);
glare.position.set(0, 250, 0); 
glare.rotation.x = Math.PI / 2; // Flat plane facing camera
scene.add(glare);

// Add Egg Group center frame
const eggGroup = new THREE.Group();
eggGroup.position.set(0, 30, 0); 
eggGroup.visible = false;
// Point scene towards the camera a bit to display better
eggGroup.rotation.x = Math.PI / 8;
scene.add(eggGroup);

const eggTopGeo = new THREE.SphereGeometry(20, 32, 32, 0, Math.PI * 2, 0, Math.PI / 2);
const eggBotGeo = new THREE.SphereGeometry(20, 32, 32, 0, Math.PI * 2, Math.PI / 2, Math.PI / 2);
const eggMat = new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.1, metalness: 0.1 });

const eggTop = new THREE.Mesh(eggTopGeo, eggMat);
eggTop.scale.set(1, 1.3, 1);
const eggBot = new THREE.Mesh(eggBotGeo, eggMat);
eggBot.scale.set(1, 1.2, 1);

eggGroup.add(eggTop);
eggGroup.add(eggBot);

// Inner glow inside the cracking egg
const eggGlow = new THREE.PointLight(0xfff0b4, 0, 300);
eggGlow.position.set(0, 0, 0);
eggGroup.add(eggGlow);

// Default ambient light for egg
const eggAmbient = new THREE.AmbientLight(0xffffff, 0.5);
eggGroup.add(eggAmbient);

// Animation Loop
function animate() {
    requestAnimationFrame(animate);
    
    // Multi-layer dynamic swirling
    pivot1.rotation.y += 0.001;
    pivot2.rotation.y -= 0.0015;
    pivot3.rotation.y += 0.0005;
    
    // Egg Animation Logic
    if (animationState !== 'idle') {
        const elapsed = performance.now() - animStartTime;
        
        if (animationState === 'shaking') {
            // Shake for 2 seconds
            eggGroup.position.x = (Math.random() - 0.5) * 3.5;
            eggGroup.position.y = 30 + (Math.random() - 0.5) * 3.5;
            eggGroup.position.z = (Math.random() - 0.5) * 3.5;
            eggGroup.rotation.z = (Math.random() - 0.5) * 0.2;
        } 
        else if (animationState === 'cracking') {
            // Crack for 1 second
            eggGroup.position.set(0, 30, 0);
            eggGroup.rotation.set(Math.PI / 8, 0, 0);
            
            const progress = (elapsed - 2000) / 1000;
            eggTop.position.y = progress * 6;
            eggTop.rotation.x = progress * -0.25;
            eggBot.position.y = -progress * 2;
            eggBot.rotation.x = progress * 0.15;
            
            eggGlow.intensity = progress * 5; // Start to glow inside
        } 
        else if (animationState === 'shining') {
            // Shine for 2 seconds
            const progress = (elapsed - 3000) / 2000;
            eggTop.position.y = 6 + progress * 30;
            eggTop.rotation.x = -0.25 - progress * 1;
            eggBot.position.y = -2 - progress * 20;
            eggBot.rotation.x = 0.15 + progress * 0.8;
            
            eggGlow.intensity = 5 + progress * 30; // Maximum glow
        }
    }
    
    renderer.render(scene, camera);
}
animate();

// Handle window resizing
window.addEventListener('resize', () => {
    camera.aspect = window.innerWidth / window.innerHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(window.innerWidth, window.innerHeight);
});
</script>

<?php include 'includes/nav.php'; ?>

<main class="page-wrap">
    <section class="intro-hero">
        <h1><?php echo htmlspecialchars($page['heading']); ?></h1>
        <p class="subheading"><?php echo htmlspecialchars($page['subheading']); ?></p>
        <hr class="divider">
        <?php foreach ($page['paragraphs'] as $para): ?>
            <p><?php echo htmlspecialchars($para); ?></p>
        <?php endforeach; ?>
        <a href="<?php echo htmlspecialchars($page['cta_href']); ?>"
           id="btn-intro-cta"
           class="btn btn-dark mt-2">
            <?php echo htmlspecialchars($page['cta_label']); ?>
        </a>
    </section>
</main>

<footer class="site-footer">
    <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site['title']); ?>. All rights reserved.</p>
</footer>

</body>
</html>
