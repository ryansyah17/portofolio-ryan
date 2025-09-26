<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curriculum Vitae - {{ $cv->personal_info['name'] ?? 'Nama Anda' }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #FF6B6B;
            --primary-glow: #FF6B6B80;
            --secondary: #4ECDC4;
            --secondary-glow: #4ECDC480;
            --accent: #FFE66D;
            --accent-glow: #FFE66D80;             --dark: #292F36;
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
            min-height: 100vh;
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
        
        /* Back Button dengan Pixel Style */
        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 100;
        }
        
        .back-button .btn {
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
            border: 2px solid transparent;
            font-family: inherit;
            font-size: 0.9rem;
        }
        
        .back-button .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 107, 107, 0.4);
            background: linear-gradient(45deg, var(--accent), var(--primary));
            border: 2px solid var(--secondary);
        }
        
        /* CV Container dengan Pixel Style */
        .cv-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 40px;
            background: rgba(41, 47, 54, 0.9);
            border-radius: 0;
            position: relative;
            z-index: 1;
            border: 3px solid rgba(255, 107, 107, 0.5);
            backdrop-filter: blur(5px);
            box-shadow: 0 0 30px var(--primary-glow);
        }
        
        .cv-container::before {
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
        
        .cv-container::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--darker);
            z-index: -1;
        }
        
        /* CV Header dengan Pixel Style */
        .cv-header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 3px solid var(--primary);
            padding-bottom: 20px;
            position: relative;
        }
        
        .cv-header::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            box-shadow: 0 0 10px var(--primary-glow);
        }
        
        .cv-name {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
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
        
        .cv-title {
            font-size: 1.2rem;
            color: var(--secondary);
            font-weight: 500;
            text-shadow: 0 0 5px var(--secondary-glow);
            margin-bottom: 15px;
        }
        
        .contact-info {
            margin-top: 15px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            font-size: 0.95rem;
            color: var(--text-secondary);
        }
        
        .contact-item i {
            margin-right: 6px;
            color: var(--secondary);
        }
        
        .social-links {
            margin-top: 15px;
        }
        
        .social-links a {
            margin: 0 8px;
            color: var(--secondary);
            font-size: 1.2rem;
            transition: color 0.2s ease;
        }
        
        .social-links a:hover {
            color: var(--primary);
            transform: translateY(-2px);
            text-shadow: 0 0 10px var(--primary-glow);
        }
        
        /* CV Section dengan Pixel Style */
        .cv-section {
            margin-bottom: 30px;
            padding: 20px;
            background: rgba(255, 107, 107, 0.05);
            border-radius: 0;
            border-left: 4px solid var(--primary);
            position: relative;
        }
        
        .cv-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 107, 107, 0.1), transparent);
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .cv-section:hover::before {
            opacity: 1;
        }
        
        .section-title {
            font-size: 1.4rem;
            font-weight: bold;
            color: var(--primary);
            border-bottom: 2px solid var(--secondary);
            padding-bottom: 6px;
            margin-bottom: 15px;
            text-shadow: 0 0 8px var(--primary-glow);
            letter-spacing: 1px;
        }
        
        /* Timeline Item dengan Pixel Style */
        .timeline-item {
            background: rgba(41, 47, 54, 0.7);
            padding: 15px 20px;
            margin-bottom: 15px;
            border-left: 4px solid var(--secondary);
            border-radius: 0;
            position: relative;
            transition: all 0.3s;
        }
        
        .timeline-item:hover {
            transform: translateX(5px);
            box-shadow: 0 0 10px var(--secondary-glow);
        }
        
        .item-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 8px;
        }
        
        .item-title {
            font-weight: 600;
            color: var(--primary);
            text-shadow: 0 0 5px var(--primary-glow);
        }
        
        .item-subtitle {
            font-size: 0.95rem;
            color: var(--text-secondary);
        }
        
        .item-date {
            font-size: 0.85rem;
            color: var(--text-secondary);
            background: rgba(255, 107, 107, 0.1);
            padding: 2px 8px;
            border-radius: 0;
        }
        
        .item-description {
            font-size: 0.95rem;
            color: var(--text);
            line-height: 1.5;
        }
        
        /* Skills Grid dengan Pixel Style */
        .skills-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .skill-category h4 {
            margin-bottom: 10px;
            color: var(--secondary);
            text-shadow: 0 0 5px var(--secondary-glow);
        }
        
        .skill-list {
            list-style: none;
            padding-left: 0;
        }
        
        .skill-list li {
            margin-bottom: 8px;
            padding: 5px 10px;
            background: rgba(255, 107, 107, 0.1);
            border-radius: 0;
            border-left: 3px solid var(--accent);
            transition: all 0.3s;
        }
        
        .skill-list li:hover {
            transform: translateX(5px);
            background: rgba(255, 107, 107, 0.2);
        }
        
        .skill-list li::before {
            content: "> ";
            color: var(--accent);
            margin-right: 6px;
            font-weight: bold;
        }
        
        /* Achievements Grid dengan Pixel Style */
        .achievements-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 15px;
        }
        
        .achievement-item {
            padding: 15px;
            background: rgba(41, 47, 54, 0.7);
            border-radius: 0;
            border: 2px solid rgba(78, 205, 196, 0.3);
            transition: all 0.3s;
        }
        
        .achievement-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 10px var(--secondary-glow);
            border-color: var(--secondary);
        }
        
        .achievement-title {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 5px;
            text-shadow: 0 0 5px var(--primary-glow);
        }
        
        .achievement-year {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-bottom: 5px;
            background: rgba(255, 107, 107, 0.1);
            padding: 2px 8px;
            display: inline-block;
            border-radius: 0;
        }
        
        /* Download Section dengan Pixel Style */
        .download-section {
            margin-top: 20px;
            text-align: center;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: var(--darker);
            text-decoration: none;
            border-radius: 0;
            font-weight: bold;
            transition: all 0.3s;
            border: 2px solid transparent;
            cursor: pointer;
            font-family: inherit;
            font-size: 0.95rem;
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
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .cv-container {
                padding: 20px;
                margin: 20px;
            }
            
            .cv-name {
                font-size: 1.8rem;
            }
            
            .section-title {
                font-size: 1.2rem;
            }
            
            .item-header {
                flex-direction: column;
                gap: 5px;
            }
            
            .achievements-grid {
                grid-template-columns: 1fr;
            }
            
            .back-button {
                position: relative;
                top: 0;
                left: 0;
                margin: 10px 0 20px 20px;
            }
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

    <!-- Back Button -->
    <div class="back-button">
        <a href="{{ route('portfolio.index') }}" class="btn">
            <i class="fas fa-arrow-left"></i> KEMBALI_KE_PORTFOLIO
        </a>
    </div>

    <div class="cv-container">
        @if($cv)
            <!-- Header Section -->
            <div class="cv-header">
                <h1 class="cv-name">{{ $cv->personal_info['name'] ?? 'Nama Lengkap' }}</h1>
                <div class="cv-title">{{ $cv->personal_info['title'] ?? 'Professional Title' }}</div>
                
                <div class="contact-info">
                    @if($cv->personal_info['email'] ?? false)
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>{{ $cv->personal_info['email'] }}</span>
                    </div>
                    @endif
                    
                    @if($cv->personal_info['phone'] ?? false)
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>{{ $cv->personal_info['phone'] }}</span>
                    </div>
                    @endif
                    
                    @if($cv->personal_info['address'] ?? false)
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>{{ $cv->personal_info['address'] }}</span>
                    </div>
                    @endif
                </div>
                
                <div class="social-links">
                    @if($cv->personal_info['linkedin'] ?? false)
                    <a href="{{ $cv->personal_info['linkedin'] }}" target="_blank" title="LinkedIn">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    @endif
                    
                    @if($cv->personal_info['github'] ?? false)
                    <a href="{{ $cv->personal_info['github'] }}" target="_blank" title="GitHub">
                        <i class="fab fa-github"></i>
                    </a>
                    @endif
                    
                    @if($cv->personal_info['website'] ?? false)
                    <a href="{{ $cv->personal_info['website'] }}" target="_blank" title="Website">
                        <i class="fas fa-globe"></i>
                    </a>
                    @endif
                </div>
            </div>

            <!-- About Me Section -->
            @if($cv->about_me)
            <div class="cv-section">
                <h2 class="section-title">> TENTANG_SAYA</h2>
                <div class="about-me">
                    {{ $cv->about_me }}
                </div>
            </div>
            @endif

            <!-- Work Experience Section -->
            @if($cv->work_experiences && count($cv->work_experiences) > 0)
            <div class="cv-section">
                <h2 class="section-title">> PENGALAMAN_KERJA_[{{ count($cv->work_experiences) }}]</h2>
                @foreach($cv->work_experiences as $experience)
                <div class="timeline-item">
                    <div class="item-header">
                        <div>
                            <div class="item-title">{{ $experience['position'] }}</div>
                            <div class="item-subtitle">{{ $experience['company'] }}</div>
                        </div>
                        <div class="item-date">
                            {{ \Carbon\Carbon::parse($experience['start_date'])->format('M Y') }} - 
                            {{ $experience['current'] ? 'SEKARANG' : (\Carbon\Carbon::parse($experience['end_date'])->format('M Y')) }}
                        </div>
                    </div>
                    @if($experience['description'])
                    <div class="item-description">
                        {{ $experience['description'] }}
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            <!-- Education Section -->
            @if($cv->educations && count($cv->educations) > 0)
            <div class="cv-section">
                <h2 class="section-title">> PENDIDIKAN_[{{ count($cv->educations) }}]</h2>
                @foreach($cv->educations as $education)
                <div class="timeline-item">
                    <div class="item-header">
                        <div>
                            <div class="item-title">{{ $education['degree'] }} - {{ $education['major'] }}</div>
                            <div class="item-subtitle">{{ $education['institution'] }}{{ $education['location'] ? ', ' . $education['location'] : '' }}</div>
                            @if($education['gpa'])
                            <div style="color: var(--text-secondary); font-size: 0.9rem; margin-top: 5px;">
                                IPK/GPA: {{ $education['gpa'] }}
                            </div>
                            @endif
                        </div>
                        <div class="item-date">
                            {{ $education['start_date'] }} - {{ $education['end_date'] }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Organizations Section -->
            @if($cv->organizations && count($cv->organizations) > 0)
            <div class="cv-section">
                <h2 class="section-title">> PENGALAMAN_ORGANISASI_[{{ count($cv->organizations) }}]</h2>
                @foreach($cv->organizations as $org)
                <div class="timeline-item">
                    <div class="item-header">
                        <div>
                            <div class="item-title">{{ $org['position'] }}</div>
                            <div class="item-subtitle">{{ $org['name'] }}</div>
                        </div>
                        <div class="item-date">
                            {{ $org['start_date'] }} - {{ $org['end_date'] ?? 'SEKARANG' }}
                        </div>
                    </div>
                    @if($org['description'])
                    <div class="item-description">
                        {{ $org['description'] }}
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif

            <!-- Skills Section -->
            @if($cv->skills && count($cv->skills) > 0)
            <div class="cv-section">
                <h2 class="section-title">> SKILLS_&_KEMAMPUAN_[{{ count($cv->skills) }}]</h2>
                <div class="skills-grid">
                    <div class="skill-category">
                        <h4>> TECHNICAL_SKILLS</h4>
                        <ul class="skill-list">
                            @foreach($cv->skills as $skill)
                            <li>{{ $skill }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            <!-- Achievements Section -->
            @if($cv->achievements && count($cv->achievements) > 0)
            <div class="cv-section">
                <h2 class="section-title">> PENCAPAIAN_&_SERTIFIKASI_[{{ count($cv->achievements) }}]</h2>
                <div class="achievements-grid">
                    @foreach($cv->achievements as $achievement)
                    <div class="achievement-item">
                        <div class="achievement-title">{{ $achievement['title'] }}</div>
                        @if($achievement['year'])
                        <div class="achievement-year">{{ $achievement['year'] }}</div>
                        @endif
                        @if($achievement['description'])
                        <div class="item-description">{{ $achievement['description'] }}</div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Download Section -->
            @if($cv->file_path)
            <div class="download-section">
                <a href="{{ asset('storage/' . $cv->file_path) }}" class="btn" target="_blank">
                    <i class="fas fa-download"></i> DOWNLOAD_CV_PDF
                </a>
            </div>
            @endif

        @else
            <!-- Fallback jika CV belum ada -->
            <div class="cv-header">
                <h1 class="cv-name">CV_BELUM_TERSEDIA</h1>
                <p style="color: var(--text-secondary); margin-top: 10px;">System initializing...</p>
                <a href="{{ route('portfolio.index') }}" class="btn" style="margin-top: 20px;">
                    <i class="fas fa-arrow-left"></i> KEMBALI_KE_PORTFOLIO
                </a>
            </div>
        @endif
    </div>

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
        
        // Initialize effects when page loads
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            addParallax();
            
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
        
        function printCV() {
            window.print();
        }
    </script>
</body>
</html>