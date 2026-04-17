@extends('layouts.app')

@push('styles')
<style>
    /* HERO SECTION */
    .hero {
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding-top: 80px;
        position: relative;
        overflow: hidden;
    }
    
    .hero-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
    }

    .hero-text h1 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: clamp(3rem, 6vw, 5rem);
        line-height: 1.1;
        font-weight: 700;
        letter-spacing: -2px;
        margin-bottom: 1.5rem;
    }
    .hero-sub {
        font-size: 1.2rem;
        color: var(--text-muted);
        margin-bottom: 2.5rem;
        line-height: 1.8;
    }

    /* Floating Image Decoration */
    .hero-image-wrapper {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    
    .gradient-blur {
        position: absolute;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, var(--accent) 0%, rgba(37,99,235,0) 70%);
        filter: blur(60px);
        opacity: 0.3;
        z-index: -1;
        animation: pulse 4s infinite alternate;
    }

    .profile-photo {
        width: 100%;
        max-width: 400px;
        object-fit: cover;
        border-radius: 30px;
        background: transparent;
        box-shadow: 0 20px 50px rgba(37,99,235,0.15);
        animation: float 6s ease-in-out infinite;
        border: 1px solid rgba(255,255,255,0.5);
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }
    @keyframes pulse {
        0% { transform: scale(1); opacity: 0.2; }
        100% { transform: scale(1.1); opacity: 0.4; }
    }

    /* BENTO GRID ABOUT */
    .about-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
    }
    .bento-card {
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        padding: 2.5rem;
        border-radius: 24px;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .bento-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border-color: var(--accent-soft);
    }
    .card-large { grid-column: span 2; }
    
    /* SKILLS CATEGORIES */
    .skills-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }
    .skill-category {
        background: white;
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 2rem;
        transition: 0.3s;
    }
    .skill-category:hover {
        border-color: var(--accent);
        box-shadow: 0 10px 20px rgba(37,99,235,0.05);
    }
    .skill-category h3 {
        font-family: 'Space Grotesk', sans-serif;
        margin-bottom: 1.5rem;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--text-main);
    }
    .skill-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .skill-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        font-weight: 500;
        transition: 0.2s;
    }
    .skill-item:hover { color: var(--accent); transform: translateX(5px); }
    .skill-icon {
        width: 40px; height: 40px;
        display: flex; align-items: center; justify-content: center;
        background: var(--bg-secondary);
        border-radius: 10px;
        color: var(--accent);
        font-size: 1.2rem;
    }

    /* BADGES */
    .badges-container {
        display: flex; flex-wrap: wrap; gap: 0.8rem; margin-top: 1.5rem;
    }
    .badge {
        font-family: var(--mono);
        padding: 0.5rem 1rem;
        background: white;
        border: 1px solid var(--border);
        border-radius: 50px;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: 0.3s;
    }
    .badge:hover { background: var(--accent-soft); border-color: var(--accent); color: var(--accent); }

    /* PROJECT GRID STYLES */
    .project-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 2.5rem;
        margin-top: 2rem;
    }

    .project-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 24px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
    }

    .project-card:hover {
        transform: translateY(-10px);
        border-color: var(--accent);
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
    }

    .project-img {
        width: 100%;
        height: 240px;
        background-color: var(--bg-secondary);
        position: relative;
        border-bottom: 1px solid var(--border);
        overflow: hidden;
    }

    .project-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    /* Hover Overlay */
    .project-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(15, 23, 42, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        opacity: 0;
        transition: all 0.3s ease;
        backdrop-filter: blur(4px);
    }
    
    .project-card:hover .project-overlay { opacity: 1; }
    .project-card:hover .project-img img { transform: scale(1.1); }

    .btn-outline {
        padding: 0.6rem 1.2rem;
        border: 1px solid white;
        color: white;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        transition: 0.3s;
    }
    .btn-outline:hover { background: white; color: var(--text-main); }
    .btn-primary-small {
        padding: 0.6rem 1.2rem;
        background: var(--accent);
        color: white;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        transition: 0.3s;
        border: 1px solid var(--accent);
    }
    .btn-primary-small:hover { opacity: 0.9; transform: translateY(-2px); }

    .project-content { padding: 1.5rem; }
    .project-content h3 { font-family: 'Space Grotesk', sans-serif; font-size: 1.5rem; margin-bottom: 0.5rem; }
    .project-meta { display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; border-top: 1px solid var(--border); padding-top: 1rem;}
    
    /* Tags inside project */
    .tech-stack-container { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1rem; }
    .tech-tag {
        font-size: 0.75rem; background: var(--bg-secondary); padding: 0.3rem 0.6rem; border-radius: 4px; color: var(--text-muted); font-family: var(--mono);
    }

    /* CONTACT FORM */
    .form-minimal input, .form-minimal textarea {
        width: 100%;
        padding: 1.5rem 0;
        border: none;
        border-bottom: 1px solid var(--border);
        background: transparent;
        font-size: 1rem;
        margin-bottom: 2rem;
        outline: none;
        transition: 0.3s;
        font-family: inherit;
    }
    .form-minimal input:focus, .form-minimal textarea:focus { border-color: var(--accent); }
    
    .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; }
    
    .contact-actions { display: flex; gap: 1rem; margin-top: 2rem; }
    .btn-whatsapp {
        background: #25D366; color: white; padding: 1rem 2rem; border-radius: 50px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: 0.3s;
    }
    .btn-whatsapp:hover { background: #20bd5a; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(37, 211, 102, 0.2); }
    
    .btn-copy {
        background: var(--bg-secondary); color: var(--text-main); padding: 1rem 2rem; border-radius: 50px; border: 1px solid var(--border); cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: 0.3s;
    }
    .btn-copy:hover { background: var(--border); }

    @media (max-width: 900px) {
        .hero-grid, .about-grid, .contact-grid { grid-template-columns: 1fr; gap: 2rem; }
        .card-large { grid-column: span 1; }
        .hero { text-align: center; }
        .hero-image-wrapper { order: -1; } /* Image on top in mobile */
    }
</style>
@endpush

@section('content')

<!-- HERO SECTION -->
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-text" data-aos="fade-up">
            <span class="label"><i class="fas fa-terminal"></i> HELLO, I'M</span>
            <h1>I GEDE SAKA<br>ARTHUR D.</h1>
            <p class="hero-sub">{{ $settings['hero_text'] ?? 'Fokus dalam pengembangan full-stack dan implementasi kecerdasan buatan.' }}</p>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="#work" class="btn-submit">View Projects <i class="fas fa-arrow-right"></i></a>
                <a href="#contact" class="btn-copy" style="text-decoration:none;">Contact Me</a>
            </div>
        </div>
        <div class="hero-image-wrapper" data-aos="zoom-in" data-aos-delay="200">
            <div class="gradient-blur"></div>
            @php $photo = $settings['profile_photo'] ?? 'https://placehold.co/400x500/2563eb/ffffff?text=Arthur'; @endphp
            <img src="{{ str_starts_with($photo, 'http') ? $photo : asset($photo) }}" alt="Arthur Dewantara" class="profile-photo">
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="about" style="background-color: white;">
    <div class="container">
        <div class="section-header" data-aos="fade-right">
            <span class="label">About Me</span>
            <h2 style="font-family:'Space Grotesk'; font-size:2.5rem;">Who am I?</h2>
        </div>
        <div class="about-grid">
            <div class="bento-card card-large" data-aos="fade-up">
                <p style="font-size: 1.15rem; color: var(--text-muted); margin-bottom: 1.5rem;">
                    {{ $settings['about_text'] ?? 'Saya adalah mahasiswa BINUS University dan seorang Full Stack Developer dengan fokus pada AI, system design, dan web development.' }}
                </p>
                <div class="badges-container">
                    <span class="badge"><i class="fas fa-brain"></i> Problem Solver</span>
                    <span class="badge"><i class="fas fa-rocket"></i> Fast Learner</span>
                    <span class="badge"><i class="fas fa-users"></i> Team Collaboration</span>
                    <span class="badge"><i class="fas fa-paint-roller"></i> UI/UX Oriented</span>
                </div>
            </div>
            <div class="bento-card" data-aos="fade-up" data-aos-delay="100">
                <span class="label" style="background: white; border: 1px solid var(--border);">Education</span>
                <p style="font-size: 1.1rem; margin-top: 1rem;"><strong>Computer Science</strong></p>
                <p style="color: var(--text-muted);">Universitas Bina Nusantara</p>
                <div style="margin-top: 1.5rem;">
                    <i class="fas fa-graduation-cap fa-2x" style="color:var(--accent); opacity:0.2;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SKILLS SECTION -->
<section id="skills">
    <div class="container">
        <div class="section-header" data-aos="fade-right">
            <span class="label">Expertise</span>
            <h2 style="font-family:'Space Grotesk'; font-size:2.5rem;">My Skills & Tools</h2>
        </div>
        
        <div class="skills-container">
            @foreach($skills as $category => $categorySkills)
                <div class="skill-category" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <h3>
                        @if($category == 'Frontend') <i class="fas fa-laptop-code"></i>
                        @elseif($category == 'Backend') <i class="fas fa-server"></i>
                        @elseif($category == 'Database') <i class="fas fa-database"></i>
                        @elseif($category == 'AI/Machine Learning') <i class="fas fa-robot"></i>
                        @else <i class="fas fa-tools"></i>
                        @endif
                        {{ $category }}
                    </h3>
                    <div class="skill-list">
                        @foreach($categorySkills as $skill)
                            <div class="skill-item">
                                <div class="skill-icon">
                                    <i class="{{ $skill->icon ?? 'fas fa-check' }}"></i>
                                </div>
                                <span>{{ $skill->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- PROJECTS SECTION -->
<section id="work" style="background-color: white;">
    <div class="container">
        <div class="section-header" data-aos="fade-right">
            <span class="label">Portfolio</span>
            <h2 style="font-family:'Space Grotesk'; font-size:2.5rem;">Selected Projects</h2>
        </div>
        
        <div class="project-grid">
            @foreach($projects as $project)
            <div class="project-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="project-img">
                    @php $thumb = $project->thumbnail ?? 'https://placehold.co/600x400/f8fafc/2563eb?text=No+Image'; @endphp
                    <img src="{{ str_starts_with($thumb, 'http') ? $thumb : asset($thumb) }}" alt="{{ $project->title }}">
                    <div class="project-overlay">
                        @if($project->detail_link)
                            <a href="{{ $project->detail_link }}" class="btn-outline" target="_blank">View Detail</a>
                        @endif
                        @if($project->live_link)
                            <a href="{{ $project->live_link }}" class="btn-primary-small" target="_blank"><i class="fas fa-external-link-alt"></i> Live Demo</a>
                        @endif
                    </div>
                </div>
                <div class="project-content">
                    <h3>{{ $project->title }}</h3>
                    <p style="color:var(--text-muted); font-size: 0.95rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $project->description }}
                    </p>
                    
                    <div class="tech-stack-container">
                        @if(is_array($project->tech_stack))
                            @foreach($project->tech_stack as $tech)
                                <span class="tech-tag">{{ trim($tech) }}</span>
                            @endforeach
                        @endif
                    </div>

                    <div class="project-meta">
                        <span style="color:var(--text-muted); font-size:0.85rem;"><i class="far fa-calendar-alt"></i> {{ $project->year }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section id="contact">
    <div class="container">
        <div class="contact-grid">
            <div data-aos="fade-right">
                <span class="label">Let's Connect</span>
                <h2 style="font-size: 3rem; font-family: 'Space Grotesk'; margin-bottom: 1rem; line-height: 1.1;">Punya ide proyek? Mari berdiskusi.</h2>
                <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 2rem;">Saya terbuka untuk peluang magang, freelance, atau sekadar ngobrol seputar teknologi. Jangan ragu menghubungi saya!</p>
                
                <div class="contact-actions">
                    @if(isset($settings['contact_whatsapp']))
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['contact_whatsapp']) }}" class="btn-whatsapp" target="_blank">
                            <i class="fab fa-whatsapp fa-lg"></i> WhatsApp Me
                        </a>
                    @endif
                    @if(isset($settings['contact_email']))
                        <button class="btn-copy" onclick="copyEmail('{{ $settings['contact_email'] }}')" id="copyBtn">
                            <i class="far fa-copy"></i> Copy Email
                        </button>
                    @endif
                </div>

                <div class="social-links" style="margin-top: 3rem; display: flex; flex-direction: row; gap: 1rem;">
                    @if(isset($settings['contact_email']))
                        <a href="mailto:{{ $settings['contact_email'] }}" class="social-icon" title="Email"><i class="fas fa-envelope"></i></a>
                    @endif
                    <a href="https://linkedin.com/in/arthurdewantara" class="social-icon" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://github.com/arthurdewantara" class="social-icon" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
                    <a href="https://instagram.com/arthurdewantara" class="social-icon" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            
            <div data-aos="fade-left" style="background: white; padding: 3rem; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); border: 1px solid var(--border);">
                @if(session('success'))
                    <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST" class="form-minimal" id="contactForm" onsubmit="return handleFormSubmit()">
                    @csrf
                    <input type="text" name="name" id="name" placeholder="Full Name" required>
                    <input type="email" name="email" id="email" placeholder="Email Address" required>
                    <textarea name="message" id="message" rows="4" placeholder="Your Message" required></textarea>
                    
                    <button type="submit" class="btn-submit" id="submitBtn" style="width: 100%; justify-content: center;">
                        <span>Kirim Pesan</span> <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Copy Email Feature
    function copyEmail(email) {
        navigator.clipboard.writeText(email).then(() => {
            const btn = document.getElementById('copyBtn');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            btn.style.color = 'var(--accent)';
            btn.style.borderColor = 'var(--accent)';
            
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.style.color = '';
                btn.style.borderColor = '';
            }, 2000);
        });
    }

    // Form Validation & Submit Animation
    function handleFormSubmit() {
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const message = document.getElementById('message').value.trim();
        
        if(!name || !email || !message) {
            alert('Harap isi semua kolom!');
            return false;
        }
        
        const btn = document.getElementById('submitBtn');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
        btn.style.opacity = '0.7';
        btn.disabled = true;
        
        return true;
    }
</script>
@endpush