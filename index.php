<!DOCTYPE html>
<html lang="en" class="dark"> <!-- Default to dark mode -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Shortcut Dashboard</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        // Tailwind dark mode config
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <style>
        /* Custom styles for the interactive background and card effects */
        body {
            font-family: 'Inter', sans-serif;
            transition: background-color 0.3s ease;
        }

        /* Light Mode styles */
        body {
            background-color: #F3F4F6; /* gray-100 */
            color: #1F2937; /* gray-800 */
        }

        /* Dark Mode styles */
        .dark body {
            background-color: #0A0A0A;
            color: #E5E7EB; /* gray-200 */
        }
        
        #animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1; /* Place canvas behind everything */
        }

        /* Camera Flare Effect */
        #flare-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            pointer-events: none;
            overflow: hidden;
        }

        .flare {
            position: absolute;
            border-radius: 50%;
            mix-blend-mode: overlay;
            opacity: 0.8;
            animation-iteration-count: infinite;
            animation-timing-function: linear;
        }

        /* Light mode flare */
        .flare {
            background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, rgba(255, 255, 255, 0) 70%);
        }

        /* Dark mode flare */
        .dark .flare {
            background: radial-gradient(circle, rgba(167, 139, 250, 0.15) 0%, rgba(139, 92, 246, 0) 70%);
        }

        .flare1 {
            width: 70vmax;
            height: 70vmax;
            animation-name: move-flare1;
            animation-duration: 20s;
        }

        .flare2 {
            width: 50vmax;
            height: 50vmax;
            animation-name: move-flare2;
            animation-duration: 25s;
            animation-delay: -5s; /* Stagger the animation */
        }

        @keyframes move-flare1 {
            0% { transform: translate(-30%, -30%) rotate(0deg); }
            50% { transform: translate(30%, 40%) rotate(180deg); }
            100% { transform: translate(-30%, -30%) rotate(360deg); }
        }

        @keyframes move-flare2 {
            0% { transform: translate(40%, 50%) rotate(0deg); }
            50% { transform: translate(-20%, -10%) rotate(-180deg); }
            100% { transform: translate(40%, 50%) rotate(-360deg); }
        }

        /* Styling for the glowing border effect on cards */
        .bento-card {
            position: relative;
            transition: transform 0.3s ease, background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            overflow: hidden;
        }

        /* Light mode card */
        .bento-card {
            border: 1px solid #E5E7EB; /* gray-200 */
        }
        /* Dark mode card */
        .dark .bento-card {
            border: 1px solid #222222;
        }
        
        .bento-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: inherit;
            pointer-events: none;
            background-image: radial-gradient(
                800px circle at var(--mouse-x) var(--mouse-y),
                rgba(255, 255, 255, 0.1),
                transparent 40%
            );
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        
        .bento-card:hover::before {
            opacity: 1;
        }

        .bento-card:hover {
            transform: translateY(-6px) scale(1.02);
            border-color: var(--glow-color, #9CA3AF);
            background-color: var(--bg-hover-color);
            box-shadow: 0 0 20px 0px var(--glow-color);
        }

        /* Unique Color Styles for Bento Cards */
        /* Light Mode */
        .card-color-1 { --glow-color: #3B82F6; background-color: rgba(59, 130, 246, 0.05); --bg-hover-color: rgba(59, 130, 246, 0.1); }
        .card-color-2 { --glow-color: #10B981; background-color: rgba(16, 185, 129, 0.05); --bg-hover-color: rgba(16, 185, 129, 0.1); }
        .card-color-3 { --glow-color: #8B5CF6; background-color: rgba(139, 92, 246, 0.05); --bg-hover-color: rgba(139, 92, 246, 0.1); }
        .card-color-4 { --glow-color: #F97316; background-color: rgba(249, 115, 22, 0.05); --bg-hover-color: rgba(249, 115, 22, 0.1); }
        .card-color-5 { --glow-color: #EF4444; background-color: rgba(239, 68, 68, 0.05); --bg-hover-color: rgba(239, 68, 68, 0.1); }
        .card-color-6 { --glow-color: #EC4899; background-color: rgba(236, 72, 153, 0.05); --bg-hover-color: rgba(236, 72, 153, 0.1); }
        .card-color-7 { --glow-color: #FBBF24; background-color: rgba(251, 191, 36, 0.05); --bg-hover-color: rgba(251, 191, 36, 0.1); }
        
        /* Dark Mode */
        .dark .card-color-1 { background-color: rgba(59, 130, 246, 0.1); --bg-hover-color: rgba(59, 130, 246, 0.15); }
        .dark .card-color-2 { background-color: rgba(16, 185, 129, 0.1); --bg-hover-color: rgba(16, 185, 129, 0.15); }
        .dark .card-color-3 { background-color: rgba(139, 92, 246, 0.1); --bg-hover-color: rgba(139, 92, 246, 0.15); }
        .dark .card-color-4 { background-color: rgba(249, 115, 22, 0.1); --bg-hover-color: rgba(249, 115, 22, 0.15); }
        .dark .card-color-5 { background-color: rgba(239, 68, 68, 0.1); --bg-hover-color: rgba(239, 68, 68, 0.15); }
        .dark .card-color-6 { background-color: rgba(236, 72, 153, 0.1); --bg-hover-color: rgba(236, 72, 153, 0.15); }
        .dark .card-color-7 { background-color: rgba(251, 191, 36, 0.1); --bg-hover-color: rgba(251, 191, 36, 0.15); }

    </style>
</head>
<body class="text-white">
    
    <div id="flare-container">
        <div class="flare flare1"></div>
        <div class="flare flare2"></div>
    </div>
    <canvas id="animated-bg"></canvas>

    <!-- Dark Mode Toggle -->
    <div class="fixed top-6 right-6 z-50">
        <button id="theme-toggle-btn" class="p-2 rounded-full text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors">
            <svg id="theme-toggle-sun-icon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg id="theme-toggle-moon-icon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
        </button>
    </div>

    <main class="w-full h-screen flex items-center justify-center p-4 sm:p-6 md:p-8 relative z-10">
        <div class="w-full max-w-6xl mx-auto">
            
            <!-- Bento Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-6 gap-4" id="bento-grid">
                
                <!-- 1. Google Build Approval System -->
                <a href="#" class="bento-card card-color-1 rounded-2xl p-6 col-span-1 md:col-span-2 lg:col-span-3 flex flex-col justify-between">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <h2 class="text-xl font-semibold dark:text-gray-100 text-gray-800">Google Build Approval</h2>
                        <p class="dark:text-gray-400 text-gray-600 mt-2 text-sm">Streamline your build approval process with efficiency and clarity.</p>
                    </div>
                </a>

                <!-- 2. Companion Release Reference Sheet -->
                <a href="#" class="bento-card card-color-2 rounded-2xl p-6 col-span-1 md:col-span-2 lg:col-span-3 flex flex-col justify-between">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V7a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        <h2 class="text-xl font-semibold dark:text-gray-100 text-gray-800">Companion Release Sheet</h2>
                        <p class="dark:text-gray-400 text-gray-600 mt-2 text-sm">Your go-to reference for all companion release details and schedules.</p>
                    </div>
                </a>
                
                <!-- 3. Boot Image Manager -->
                <a href="#" class="bento-card card-color-3 rounded-2xl p-6 col-span-1 md:col-span-2 lg:col-span-2 md:row-span-2 flex flex-col justify-between">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-4 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" /></svg>
                        <h2 class="text-xl font-semibold dark:text-gray-100 text-gray-800">Boot Image Manager</h2>
                        <p class="dark:text-gray-400 text-gray-600 mt-2 text-sm">Effortlessly manage, organize, and deploy boot images across all devices.</p>
                    </div>
                </a>
                
                <!-- 4. CTS Verifier Wizard -->
                <a href="#" class="bento-card card-color-4 rounded-2xl p-6 col-span-1 md:col-span-2 lg:col-span-2 flex flex-col justify-between">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-4 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z" /></svg>
                        <h2 class="text-xl font-semibold dark:text-gray-100 text-gray-800">CTS Verifier Wizard</h2>
                        <p class="dark:text-gray-400 text-gray-600 mt-2 text-sm">A guided tool to simplify CTS verification and ensure compliance.</p>
                    </div>
                </a>

                <!-- 5. Smart Filter GBA -->
                <a href="#" class="bento-card card-color-5 rounded-2xl p-6 col-span-1 md:col-span-2 lg:col-span-2 flex flex-col justify-between">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-4 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L12 14.414l-8.707-8.707A1 1 0 013 6V4z" /></svg>
                        <h2 class="text-xl font-semibold dark:text-gray-100 text-gray-800">Smart Filter GBA</h2>
                        <p class="dark:text-gray-400 text-gray-600 mt-2 text-sm">Intelligently filter and find specific build approvals in seconds.</p>
                    </div>
                </a>

                <!-- 6. App-Compare - Filter Daily Releases -->
                <a href="#" class="bento-card card-color-6 rounded-2xl p-6 col-span-1 md:col-span-2 lg:col-span-3 flex flex-col justify-between">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-4 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>
                        <h2 class="text-xl font-semibold dark:text-gray-100 text-gray-800">App-Compare Daily</h2>
                        <p class="dark:text-gray-400 text-gray-600 mt-2 text-sm">Quickly compare daily app releases to track critical changes and metrics.</p>
                    </div>
                </a>

                <!-- 7. Portal Data Best Practice -->
                <a href="#" class="bento-card card-color-7 rounded-2xl p-6 col-span-1 md:col-span-2 lg:col-span-3 flex flex-col justify-between">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                        <h2 class="text-xl font-semibold dark:text-gray-100 text-gray-800">Data Best Practice Portal</h2>
                        <p class="dark:text-gray-400 text-gray-600 mt-2 text-sm">Access curated best practices and documentation for optimal data management.</p>
                    </div>
                </a>
            </div>
        </div>
    </main>

    <script>
        // --- Interactive Card Glow Effect ---
        const bentoGrid = document.getElementById('bento-grid');
        if (bentoGrid) {
            bentoGrid.addEventListener('mousemove', e => {
                const target = e.target.closest('.bento-card');
                if (target) {
                    const rect = target.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    target.style.setProperty('--mouse-x', `${x}px`);
                    target.style.setProperty('--mouse-y', `${y}px`);
                }
            });
        }

        // --- Dark Mode Toggle ---
        const themeToggleButton = document.getElementById('theme-toggle-btn');
        const sunIcon = document.getElementById('theme-toggle-sun-icon');
        const moonIcon = document.getElementById('theme-toggle-moon-icon');
        const docElement = document.documentElement;

        const applyTheme = (theme) => {
            if (theme === 'dark') {
                docElement.classList.add('dark');
                moonIcon.classList.remove('hidden');
                sunIcon.classList.add('hidden');
            } else {
                docElement.classList.remove('dark');
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            }
        };

        // Apply theme on initial load
        const savedTheme = localStorage.getItem('theme') || 'dark';
        applyTheme(savedTheme);

        themeToggleButton.addEventListener('click', () => {
            const isDarkMode = docElement.classList.contains('dark');
            const newTheme = isDarkMode ? 'light' : 'dark';
            localStorage.setItem('theme', newTheme);
            applyTheme(newTheme);
            // Re-initialize particles to update color
            initParticles(); 
        });


        // --- New Particle Background Animation ---
        const canvas=document.getElementById("animated-bg"),ctx=canvas.getContext("2d");canvas.width=window.innerWidth;canvas.height=window.innerHeight;let particles=[],particleCount=150,mouse={x:null,y:null,radius:100};
        window.addEventListener("mousemove",e=>{mouse.x=e.x,mouse.y=e.y});
        window.addEventListener("mouseout",()=>{mouse.x=null,mouse.y=null});
        
        class Particle{
            constructor(){
                this.x=Math.random()*canvas.width;
                this.y=Math.random()*canvas.height;
                this.size=Math.random()*2.5+1;
                this.baseX=this.x;
                this.baseY=this.y;
                this.density=30*Math.random()+1;
                this.speedX=.4*Math.random()-.2;
                this.speedY=.4*Math.random()-.2;
                this.color=document.documentElement.classList.contains("dark")?"rgba(229, 231, 235, 0.5)":"rgba(75, 85, 99, 0.4)";
            }
            update(){
                // Mouse interaction logic
                let dx = mouse.x - this.x;
                let dy = mouse.y - this.y;
                let distance = Math.sqrt(dx * dx + dy * dy);
                
                if (distance < mouse.radius) {
                    let forceDirectionX = dx / distance;
                    let forceDirectionY = dy / distance;
                    let maxDistance = mouse.radius;
                    let force = (maxDistance - distance) / maxDistance;
                    let directionX = forceDirectionX * force * this.density * 0.5;
                    let directionY = forceDirectionY * force * this.density * 0.5;
                    this.x -= directionX;
                    this.y -= directionY;
                }
                
                // Free movement
                this.x += this.speedX;
                this.y += this.speedY;
                
                // Edge wrap around logic for free movement
                if (this.x > canvas.width) { this.x = 0; }
                if (this.x < 0) { this.x = canvas.width; }
                if (this.y > canvas.height) { this.y = 0; }
                if (this.y < 0) { this.y = canvas.height; }
            }
            draw(){
                ctx.fillStyle=this.color;
                ctx.beginPath();
                ctx.arc(this.x,this.y,this.size,0,2*Math.PI);
                ctx.fill()
            }
        }
        function initParticles(){
            particles = []; // Clear old particles
            for(let e=0;e<particleCount;e++)particles.push(new Particle)
        }
        function animateParticles(){
            ctx.clearRect(0,0,canvas.width,canvas.height);
            particles.forEach(e=>{e.update(),e.draw()});
            requestAnimationFrame(animateParticles)
        }
        initParticles();
        animateParticles();
        window.addEventListener("resize",()=>{
            canvas.width=window.innerWidth;
            canvas.height=window.innerHeight;
            initParticles();
        });
    </script>
</body>
</html>

<!-- yay bento UI made it myself -->

