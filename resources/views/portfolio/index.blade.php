<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Nama Anda</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #FF6B6B;
            --primary-glow: #FF6B6B80;
            --secondary: #4ECDC4;
            --secondary-glow: #4ECDC480;
            --accent: #FFE66D;
            --accent-glow: #FFE66D80;
            --dark: #292F36;
            --darker: #1A1F25;
            --text: #F7FFF7;
            --text-secondary: #C7D3D3;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Press Start 2P', 'Courier New', monospace;
            background: var(--darker);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
            position: relative;
        }
        
        /* Pixel Background dengan Parallax */
        .pixel-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -3;
            background: 
                radial-gradient(circle at 20% 50%, var(--primary-glow) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, var(--secondary-glow) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, var(--accent-glow) 0%, transparent 50%),
                linear-gradient(45deg, var(--darker) 0%, var(--dark) 100%);
        }
        
        .pixel-grid {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(255, 107, 107, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 107, 107, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            z-index: -2;
            animation: pixelMove 30s linear infinite;
        }
        
        @keyframes pixelMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(20px, 20px); }
        }
        
        .parallax-layer {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background-size: contain;
            background-repeat: repeat;
            opacity: 0.1;
        }
        
        .layer-1 {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect x="10" y="10" width="10" height="10" fill="%23FF6B6B"/><rect x="40" y="40" width="10" height="10" fill="%234ECDC4"/><rect x="70" y="70" width="10" height="10" fill="%23FFE66D"/></svg>');
            animation: parallax1 40s linear infinite;
        }
        
        .layer-2 {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 200 200"><rect x="30" y="30" width="15" height="15" fill="%234ECDC4"/><rect x="80" y="80" width="15" height="15" fill="%23FFE66D"/><rect x="130" y="130" width="15" height="15" fill="%23FF6B6B"/></svg>');
            animation: parallax2 60s linear infinite;
        }
        
        @keyframes parallax1 {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-100px, -100px); }
        }
        
        @keyframes parallax2 {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-200px, -200px); }
        }
        
        .pixel-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        
        .pixel-particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: var(--primary);
            animation: pixelFloat 8s infinite linear;
        }
        
        @keyframes pixelFloat {
            0% { transform: translateY(100vh) translateX(0); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) translateX(100px); opacity: 0; }
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }
        
        /* Header Styles dengan Pixel Effect */
        header {
            background: rgba(41, 47, 54, 0.9);
            backdrop-filter: blur(5px);
            padding: 120px 0;
            text-align: center;
            position: relative;
            border-bottom: 3px solid var(--primary);
            box-shadow: 0 0 30px var(--primary-glow);
        }
        
        .profile-container {
            position: relative;
            display: inline-block;
        }
        
        .profile-img {
            width: 180px;
            height: 180px;
            border-radius: 0;
            object-fit: cover;
            border: 4px solid var(--primary);
            box-shadow: 
                0 0 20px var(--primary-glow),
                inset 0 0 10px var(--primary-glow);
            position: relative;
            z-index: 2;
            image-rendering: pixelated;
            animation: pixelGlow 3s ease-in-out infinite;
        }
        
        @keyframes pixelGlow {
            0%, 100% { box-shadow: 0 0 20px var(--primary-glow), inset 0 0 10px var(--primary-glow); }
            50% { box-shadow: 0 0 30px var(--primary), inset 0 0 15px var(--primary); }
        }
        
        .profile-img::before {
            content: '';
            position: absolute;
            top: -8px;
            left: -8px;
            right: -8px;
            bottom: -8px;
            border: 2px solid var(--secondary);
            animation: pixelRotate 15s linear infinite;
        }
        
        @keyframes pixelRotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        h1 {
            font-size: 3.5rem;
            margin-bottom: 15px;
            background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 20px var(--primary-glow);
            animation: textPixel 3s ease-in-out infinite;
            letter-spacing: 2px;
        }
        
        @keyframes textPixel {
            0%, 100% { filter: brightness(1); transform: translateY(0); }
            50% { filter: brightness(1.3); transform: translateY(-2px); }
        }
        
        .tagline {
            font-size: 1.2rem;
            color: var(--text-secondary);
            margin-bottom: 30px;
            text-shadow: 0 0 5px currentColor;
            letter-spacing: 1px;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
        }
        
        .social-links a {
            color: var(--text);
            font-size: 1.5rem;
            transition: all 0.3s;
            padding: 8px;
            border-radius: 0;
            background: rgba(255, 107, 107, 0.1);
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--primary);
        }
        
        .social-links a:hover {
            color: var(--primary);
            transform: translateY(-3px) scale(1.1);
            box-shadow: 0 0 15px var(--primary-glow);
            background: rgba(255, 107, 107, 0.3);
        }
        
        /* Section Styles dengan Pixel Card */
        section {
            padding: 100px 0;
            position: relative;
        }
        
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 60px;
            position: relative;
            color: var(--primary);
            text-shadow: 0 0 15px var(--primary-glow);
            letter-spacing: 3px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 4px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            box-shadow: 0 0 10px var(--primary-glow);
        }
        
        /* Projects Grid dengan Hover Effect */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
        }
        
        .project-card {
            background: rgba(41, 47, 54, 0.8);
            border-radius: 0;
            overflow: hidden;
            transition: all 0.3s;
            border: 3px solid rgba(255, 107, 107, 0.5);
            position: relative;
            backdrop-filter: blur(5px);
        }
        
        .project-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 107, 107, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .project-card:hover::before {
            left: 100%;
        }
        
        .project-card:hover {
            transform: translateY(-8px);
            box-shadow: 
                0 0 25px var(--primary-glow),
                0 8px 20px rgba(0, 0, 0, 0.5);
            border-color: var(--primary);
        }
        
        .project-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            filter: contrast(1.2) brightness(0.9);
            transition: filter 0.3s;
            image-rendering: pixelated;
        }
        
        .project-card:hover .project-image {
            filter: contrast(1) brightness(1.1);
        }
        
        .project-content {
            padding: 20px;
            position: relative;
        }
        
        .project-title {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: var(--primary);
            text-shadow: 0 0 8px var(--primary-glow);
        }
        
        .project-description {
            color: var(--text-secondary);
            margin-bottom: 15px;
            line-height: 1.6;
            font-size: 0.9rem;
        }
        
        .project-links {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: var(--darker);
            text-decoration: none;
            border-radius: 0;
            font-weight: bold;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 0.9rem;
            border: 2px solid transparent;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 107, 107, 0.4);
            background: linear-gradient(45deg, var(--accent), var(--primary));
            border: 2px solid var(--secondary);
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }
        
        .btn-outline:hover {
            background: var(--primary);
            color: var(--darker);
        }
        
        /* CV Section dengan Pixel Effect */
        .cv-preview {
            background: rgba(41, 47, 54, 0.8);
            border-radius: 0;
            padding: 30px;
            border: 3px solid rgba(255, 107, 107, 0.5);
            backdrop-filter: blur(5px);
            position: relative;
            overflow: hidden;
        }
        
        .cv-preview::before {
            content: '';
            position: absolute;
            top: -3px;
            left: -3px;
            right: -3px;
            bottom: -3px;
            background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent), var(--primary));
            z-index: -1;
            animation: pixelBorderGlow 4s linear infinite;
        }
        
        @keyframes pixelBorderGlow {
            0% { filter: hue-rotate(0deg) blur(5px); }
            100% { filter: hue-rotate(360deg) blur(5px); }
        }
        
        .cv-preview::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--darker);
            z-index: -1;
        }
        
        .cv-preview-header {
            text-align: center;
            margin-bottom: 25px;
        }
        
        .cv-preview-header h3 {
            font-size: 1.8rem;
            color: var(--primary);
            margin-bottom: 8px;
            text-shadow: 0 0 8px var(--primary-glow);
        }
        
        .preview-title {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }
        
        .preview-section {
            margin-bottom: 20px;
            padding: 15px;
            background: rgba(255, 107, 107, 0.05);
            border-radius: 0;
            border-left: 4px solid var(--primary);
        }
        
        .skills-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .skill-tag {
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: var(--darker);
            padding: 4px 12px;
            border-radius: 0;
            font-size: 0.8rem;
            font-weight: bold;
            border: 1px solid var(--secondary);
        }
        
        .cv-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 25px;
        }
        
        /* Footer dengan Pixel Scan Line */
        footer {
            background: rgba(26, 31, 37, 0.9);
            padding: 30px 0;
            text-align: center;
            position: relative;
            border-top: 3px solid var(--primary);
        }
        
        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            animation: pixelScanLine 3s linear infinite;
        }
        
        @keyframes pixelScanLine {
            0% { transform: translateY(0); }
            100% { transform: translateY(100%); }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }
            
            .projects-grid {
                grid-template-columns: 1fr;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .cv-actions {
                flex-direction: column;
            }
            
            .social-links {
                flex-wrap: wrap;
            }
        }
        
        /* Pixel Effect untuk Text */
        .pixel-text {
            border-right: 3px solid var(--primary);
            animation: pixelBlink 1s infinite;
            display: inline-block;
        }
        
        @keyframes pixelBlink {
            0%, 50% { border-color: var(--primary); }
            51%, 100% { border-color: transparent; }
        }
        
        /* Pixel Cursor */
        .pixel-cursor {
            position: fixed;
            width: 6px;
            height: 6px;
            background: var(--primary);
            pointer-events: none;
            z-index: 1000;
            animation: pixelCursor 1s ease-out forwards;
        }
        
        @keyframes pixelCursor {
            0% { transform: scale(1); opacity: 1; }
            100% { transform: scale(2); opacity: 0; }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Pixel Background dengan Parallax -->
    <div class="pixel-bg"></div>
    <div class="pixel-grid"></div>
    <div class="parallax-layer layer-1"></div>
    <div class="parallax-layer layer-2"></div>
    <div class="pixel-particles" id="particles"></div>

    <!-- Header Section -->
    <header>
        <div class="container">
            <div class="profile-container">
                <img src="{{ asset('images/profile.png') }}" alt="Profile" class="profile-img">
            </div>
            <h1>Ryansyah <span class="pixel-text">Putra</span></h1>
            <p class="tagline">Mobile Developer & UI/UX Designer</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-github"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </header>

    <!-- Projects Section -->
    <section id="projects">
        <div class="container">
            <h2 class="section-title">PROYEK<span style="color: var(--secondary);">_</span></h2>
            <div class="projects-grid">
                @foreach($projects as $project)
                <div class="project-card">
                    <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="project-image">
                    <div class="project-content">
                        <h3 class="project-title">{{ $project->title }}</h3>
                        <p class="project-description">{{ $project->description }}</p>
                        <div class="project-links">
                            @if($project->playstore_link)
                            <a href="{{ $project->playstore_link }}" class="btn" target="_blank">
                                <i class="fab fa-google-play"></i> Play Store
                            </a>
                            @endif
                            @if($project->appstore_link)
                            <a href="{{ $project->appstore_link }}" class="btn" target="_blank">
                                <i class="fab fa-apple"></i> App Store
                            </a>
                            @endif
                            @if($project->web_link)
                            <a href="{{ $project->web_link }}" class="btn btn-outline" target="_blank">
                                <i class="fas fa-external-link-alt"></i> Website
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CV Section -->
    <section id="cv">
        <div class="container">
            <h2 class="section-title">CURRICULUM<span style="color: var(--secondary);">_</span>VITAE</h2>
            <div class="cv-preview">
                @if($cv)
                    <!-- Personal Info Preview -->
                    <div class="cv-preview-header">
                        <h3>{{ $cv->personal_info['name'] ?? 'Nama Lengkap' }}</h3>
                        <p class="preview-title">{{ $cv->personal_info['title'] ?? 'Professional Title' }}</p>
                    </div>

                    <!-- About Me Preview -->
                    @if($cv->about_me)
                    <div class="preview-section">
                        <h4>> TENTANG_SAYA</h4>
                        <p>{{ Str::limit(strip_tags($cv->about_me), 150) }}...</p>
                    </div>
                    @endif

                    <!-- Skills Preview -->
                    @if($cv->skills && count($cv->skills) > 0)
                    <div class="preview-section">
                        <h4>> SKILLS_[{{ count($cv->skills) }}]</h4>
                        <div class="skills-preview">
                            @foreach(array_slice($cv->skills, 0, 6) as $skill)
                            <span class="skill-tag">{{ $skill }}</span>
                            @endforeach
                            @if(count($cv->skills) > 6)
                            <span class="skill-tag">+{{ count($cv->skills) - 6 }}</span>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- View Full CV Button -->
                    <div class="cv-actions">
                        <a href="{{ route('portfolio.cv') }}" class="btn">
                            <i class="fas fa-terminal"></i> VIEW_FULL_CV
                        </a>
                        
                        @if($cv->file_path)
                        <a href="{{ asset('storage/' . $cv->file_path) }}" class="btn btn-outline" target="_blank">
                            <i class="fas fa-download"></i> DOWNLOAD_PDF
                        </a>
                        @endif
                    </div>
                @else
                    <div style="text-align: center; padding: 40px;">
                        <h4>> CV_NOT_FOUND</h4>
                        <p>System initializing...</p>
                        <a href="{{ route('portfolio.cv') }}" class="btn" style="margin-top: 20px;">
                            <i class="fas fa-sync-alt"></i> RETRY_CONNECTION
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; {{ date('Y') }} <span style="color: var(--primary);">Ryansyah_Putra</span>. All rights reserved.</p>
            <p style="color: var(--text-secondary); margin-top: 10px; font-size: 0.8rem;">
                System_Status: <span style="color: var(--accent);">ONLINE</span>
            </p>
        </div>
    </footer>

    <script>
        // Create floating pixel particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 40;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'pixel-particle';
                particle.style.left = Math.random() * 100 + 'vw';
                particle.style.animationDelay = Math.random() * 8 + 's';
                particle.style.animationDuration = (4 + Math.random() * 5) + 's';
                particlesContainer.appendChild(particle);
            }
        }
        
        // Add parallax effect to background layers
        function addParallax() {
            const layers = document.querySelectorAll('.parallax-layer');
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                
                layers.forEach((layer, index) => {
                    const speed = 0.5 * (index + 1);
                    const yPos = -(scrolled * speed);
                    layer.style.transform = `translateY(${yPos}px)`;
                });
            });
        }
        
        // Add pixel cursor trail effect
        document.addEventListener('mousemove', function(e) {
            const trail = document.createElement('div');
            trail.className = 'pixel-cursor';
            trail.style.left = e.pageX + 'px';
            trail.style.top = e.pageY + 'px';
            document.body.appendChild(trail);
            
            setTimeout(() => {
                trail.remove();
            }, 1000);
        });
        
        // Add pixel sound effects on hover (placeholder)
        function addPixelSounds() {
            const buttons = document.querySelectorAll('.btn, .social-links a, .project-card');
            
            buttons.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    // Placeholder for pixel sound effect
                    // You can add actual sound effects here
                    console.log('Pixel sound effect!');
                });
            });
        }
        
        // Initialize effects when page loads
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            addParallax();
            addPixelSounds();
            
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
        });
    </script>
</body>
</html>