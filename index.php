<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canada Immigration & Visa Portal - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="brand-container">
            <svg class="maple-leaf" viewBox="0 0 24 24" width="40" height="40" fill="currentColor">
                <path d="M12,2A1,1 0 0,1 12.8,2.46L14.28,5.43L17.58,5.18A1,1 0 0,1 18.5,6.5L17.15,9.5L19.96,11.3A1,1 0 0,1 19.96,12.7L17.15,14.5L18.5,17.5A1,1 0 0,1 17.58,18.82L14.28,18.57L12.8,21.54A1,1 0 0,1 11.2,21.54L9.72,18.57L6.42,18.82A1,1 0 0,1 5.5,17.5L6.85,14.5L4.04,12.7A1,1 0 0,1 4.04,11.3L6.85,9.5L5.5,6.5A1,1 0 0,1 6.42,5.18L9.72,5.43L11.2,2.46A1,1 0 0,1 12,2M12,6V16H13.5A0.5,0.5 0 0,0 14,15.5V14H15.5A0.5,0.5 0 0,0 16,13.5V12.5A0.5,0.5 0 0,0 15.5,12H13.5V6H12Z" />
            </svg>
            <h1>Immigration, Refugees and Citizenship Canada</h1>
        </div>
        <p style="margin-bottom: 15px;">Official Online Application Portal - Electronic Travel Authorization (eTA) & Visa Services</p>
        <div class="nav-bar">
            <a href="index.php" class="nav-item active">Portal Home</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="apply.php" class="nav-item">Apply Online</a>
                <a href="dashboard.php" class="nav-item">My Dashboard</a>
                <a href="logout.php" class="nav-item btn-outline">Log Out</a>
            <?php else: ?>
                <a href="login.php" class="nav-item">Log In</a>
                <a href="register.php" class="nav-item btn-outline">Register</a>
            <?php endif; ?>
        </div>
    </header>

    <!-- Homepage Container -->
    <main class="home-container" style="width: 100%; max-width: 980px; animation: fadeInUp 0.7s cubic-bezier(0.16, 1, 0.3, 1);">
        
        <!-- Hero Section Banner -->
        <section class="hero-section">
            <div class="hero-content">
                <span class="hero-badge">Electronic Travel Authorization (eTA)</span>
                <h2>Apply Online for Canada Travel and Visas</h2>
                <p>Welcome to the official portal for submitting visitor applications, student authorizations, and business visa records. Get your entry validation processed safely and digitally.</p>
                <div class="hero-buttons">
                    <a href="apply.php" class="btn btn-submit btn-hero-apply">
                        Start Application Form
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                            <path d="M4,11V13H16L10.5,18.5L11.92,19.92L19.84,12L11.92,4.08L10.5,5.5L16,11H4Z" />
                        </svg>
                    </a>
                </div>
            </div>
            <div class="hero-graphics">
                <svg viewBox="0 0 200 200" width="150" height="150" fill="none" stroke="currentColor">
                    <circle cx="100" cy="100" r="80" stroke-width="2" stroke-dasharray="6,6" class="spin-ring" />
                    <path d="M50,100 L150,100 M100,50 L100,150" stroke-width="1.5" />
                    <!-- Airplane SVG shape inside the circle -->
                    <path d="M125,95 L110,95 L95,70 L85,70 L95,95 L80,95 L75,85 L68,85 L73,100 L68,115 L75,115 L80,105 L95,105 L85,130 L95,130 L110,105 L125,105 C130,105 135,102 135,100 C135,98 130,95 125,95 Z" fill="var(--primary-red)" />
                </svg>
            </div>
        </section>

        <!-- Portal Stats / Overview Cards -->
        <section class="stats-section">
            <div class="stat-card">
                <div class="stat-icon-wrapper" style="background-color: rgba(197, 26, 37, 0.08); color: var(--primary-red);">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="currentColor">
                        <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A2,2 0 0,1 14,6A2,2 0 0,1 12,8A2,2 0 0,1 10,6A2,2 0 0,1 12,4M12,18C8.69,18 6,15.31 6,12C6,8.69 8.69,6 12,6C15.31,6 18,8.69 18,12C18,15.31 15.31,18 12,18Z" />
                    </svg>
                </div>
                <h3>24-Hour Process</h3>
                <p>Applications are reviewed and reference statuses issued within a day of submission.</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon-wrapper" style="background-color: rgba(197, 160, 89, 0.08); color: var(--accent-gold);">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="currentColor">
                        <path d="M12,1L3,5V11C3,16.55 6.84,21.74 12,23C17.16,21.74 21,16.55 21,11V5L12,1M12,5A3,3 0 0,1 15,8C15,9.37 14.07,10.5 12.8,10.9L13.8,14H10.2L11.2,10.9C9.93,10.5 9,9.37 9,8C9,6.34 10.34,5 12,5M12,16C14.76,16 17,17.12 17,18.5V19H7V18.5C7,17.12 9.24,16 12,16Z" />
                    </svg>
                </div>
                <h3>100% Encrypted</h3>
                <p>All travel document values and personal details are handled under SSL grade encryption protocols.</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon-wrapper" style="background-color: rgba(16, 185, 129, 0.08); color: var(--success-color);">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="currentColor">
                        <path d="M19,3H5C3.89,3 3,3.89 3,5V19C3,20.1 3.9,21 5,21H19C20.1,21 21,20.1 21,19V5C21,3.89 20.1,3 19,3M10,17L5,12L6.41,10.58L10,14.17L17.59,6.58L19,8L10,17Z" />
                    </svg>
                </div>
                <h3>Simple Tracking</h3>
                <p>Submit and get instant application reference codes to easily track progress.</p>
            </div>
        </section>

        <!-- ===== AMHARIC PROMO VIDEO SECTION ===== -->
        <section class="portal-card video-section-card" style="margin-bottom: 30px; overflow: hidden;">
            <div class="card-top-bar" style="background: linear-gradient(90deg, var(--primary-red), #8B0000);"></div>
            <div class="card-body" style="padding: 0;">

                <!-- Video Section Header -->
                <div style="padding: 28px 30px 20px; background: linear-gradient(135deg, #1a0a0a 0%, #2d0d0d 100%); color: white; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                            <span style="background: var(--primary-red); color: white; font-size: 0.7rem; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 1px; animation: pulse 2s infinite;">● LIVE</span>
                            <span style="color: rgba(255,255,255,0.5); font-size: 0.8rem;">ቪዛ ፖርታል ማስተዋወቂያ</span>
                        </div>
                        <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.4rem; margin: 0; color: white;">የካናዳ ቪዛ አፕሊኬሽን ማስተዋወቂያ</h3>
                        <p style="color: rgba(255,255,255,0.6); font-size: 0.85rem; margin-top: 5px;">ካናዳ ለመሄድ ቪዛ እንዴት ማመልከት እንደሚቻል ይወቁ</p>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <span style="background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.8); font-size: 0.75rem; padding: 6px 12px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.2);">🇨🇦 አማርኛ</span>
                        <span style="background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.8); font-size: 0.75rem; padding: 6px 12px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.2);">HD</span>
                    </div>
                </div>

                <!-- Video Player Area -->
                <div class="video-player-wrapper" id="videoWrapper">
                    
                    <!-- This shows when NO video is uploaded yet -->
                    <div class="video-placeholder" id="videoPlaceholder">
                        <div class="video-placeholder-inner">
                            <div class="video-play-icon" id="demoPlayBtn">
                                <svg viewBox="0 0 24 24" width="48" height="48" fill="currentColor">
                                    <path d="M8,5.14V19.14L19,12.14L8,5.14Z" />
                                </svg>
                            </div>
                            <h4>ቪዲዮ ለመጫን እዚህ ጠቅ ያድርጉ</h4>
                            <p>MP4, WebM, or OGG ፎርማት ይጫኑ</p>
                            <label for="videoUploadInput" class="btn btn-primary" style="cursor: pointer; margin-top: 15px; display: inline-block;">
                                📁 ቪዲዮ ይምረጡ
                            </label>
                            <input type="file" id="videoUploadInput" accept="video/mp4,video/webm,video/ogg" style="display:none;">
                        </div>
                    </div>

                    <!-- The actual HTML5 Video Player (hidden until video is loaded) -->
                    <video id="promoVideo" controls style="display: none; width: 100%; max-height: 480px; background: #000; object-fit: contain;">
                        <!-- If you have uploaded a video to the /videos/ folder, set src here -->
                        <!-- <source src="videos/promo.mp4" type="video/mp4"> -->
                        Your browser does not support the HTML5 video tag.
                    </video>

                </div>

                <!-- Video Bottom Info Bar -->
                <div style="padding: 18px 30px; background: #111; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 20px;">
                        <div style="display: flex; align-items: center; gap: 6px; color: rgba(255,255,255,0.6); font-size: 0.82rem;">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M17,13H11V7H12.5V11.5H17V13Z" /></svg>
                            ቪዲዮ ርዝማኔ
                        </div>
                        <div style="display: flex; align-items: center; gap: 6px; color: rgba(255,255,255,0.6); font-size: 0.82rem;">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z" /></svg>
                            Immigration, Refugees and Citizenship Canada
                        </div>
                    </div>
                    <div>
                        <span style="color: rgba(255,255,255,0.4); font-size: 0.75rem;">© 2026 IRCC Official Portal</span>
                    </div>
                </div>

            </div>
        </section>
        <!-- ===== END VIDEO SECTION ===== -->



        <!-- Process Guide Timeline -->
        <section class="portal-card" style="margin-bottom: 30px;">
            <div class="card-top-bar"></div>
            <div class="card-body">
                <h3 class="section-title">Application Flow Guide</h3>
                
                <div class="guide-grid">
                    <div class="guide-step">
                        <div class="step-num">01</div>
                        <h4>Fill Application</h4>
                        <p>Provide your personal details, travel history, and contact coordinates in our secure multi-step wizard.</p>
                    </div>
                    
                    <div class="guide-step">
                        <div class="step-num">02</div>
                        <h4>Submit & Insert</h4>
                        <p>Your inputs are verified and safely logged into the database, generating a unique tracking identifier.</p>
                    </div>

                    <div class="guide-step">
                        <div class="step-num">03</div>
                        <h4>Print Receipt</h4>
                        <p>Download or print your registration receipt for reference during border clearance inspections.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Accordion -->
        <section class="portal-card" style="margin-bottom: 40px;">
            <div class="card-top-bar" style="background: var(--accent-gold);"></div>
            <div class="card-body">
                <h3 class="section-title">Frequently Asked Questions</h3>
                
                <div class="accordion-container">
                    <div class="accordion-item">
                        <button class="accordion-header">
                            <span>Who requires an Electronic Travel Authorization (eTA)?</span>
                            <span class="icon">+</span>
                        </button>
                        <div class="accordion-body">
                            <p>Visa-exempt foreign nationals traveling to Canada by air require a pre-approved Electronic Travel Authorization (eTA) prior to boarding. This includes transiting travelers.</p>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <button class="accordion-header">
                            <span>How long is an Electronic Visa or eTA valid?</span>
                            <span class="icon">+</span>
                        </button>
                        <div class="accordion-body">
                            <p>An eTA is typically valid for up to 5 years, or until the passport you used to apply expires—whichever comes first. It permits multiple short entries (usually up to 6 months at a time).</p>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <button class="accordion-header">
                            <span>What documents do I need to prepare before filling the form?</span>
                            <span class="icon">+</span>
                        </button>
                        <div class="accordion-body">
                            <p>You need a valid international travel passport, an active email address for receipt retrieval, your permanent residential address, and your target travel date details.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer style="text-align: center; color: var(--text-muted); font-size: 0.82rem; line-height: 1.6; padding: 20px 0;">
            <p>© 2026 Government of Canada - Immigration Portal Simulator.</p>
            <p style="margin-top: 5px;">Created for educational demo demonstration. All rights reserved.</p>
        </footer>

    </main>

    <script>
        // ===== VIDEO UPLOAD & PLAYER LOGIC =====
        const videoInput = document.getElementById('videoUploadInput');
        const promoVideo = document.getElementById('promoVideo');
        const placeholder = document.getElementById('videoPlaceholder');

        if (videoInput) {
            videoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file && file.type.startsWith('video/')) {
                    const url = URL.createObjectURL(file);
                    promoVideo.src = url;
                    promoVideo.style.display = 'block';
                    placeholder.style.display = 'none';
                    promoVideo.play();
                }
            });
        }

        // FAQ Accordion Script
        document.querySelectorAll('.accordion-header').forEach(button => {
            button.addEventListener('click', () => {
                const item = button.parentElement;
                const body = item.querySelector('.accordion-body');
                const icon = button.querySelector('.icon');
                
                // Toggle active class
                const isActive = item.classList.contains('active');
                
                // Close all accordion items
                document.querySelectorAll('.accordion-item').forEach(el => {
                    el.classList.remove('active');
                    el.querySelector('.accordion-body').style.maxHeight = null;
                    el.querySelector('.icon').textContent = '+';
                });
                
                if (!isActive) {
                    item.classList.add('active');
                    body.style.maxHeight = body.scrollHeight + "px";
                    icon.textContent = '−';
                }
            });
        });
    </script>
</body>
</html>
