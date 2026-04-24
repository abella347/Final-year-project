<?php
require_once 'includes/auth.php';
if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhishGuard - Outsmart Phishing Attacks</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="landing-page">
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">
                <i class="fas fa-shield-halved"></i>
                <span>PhishGuard</span>
            </a>
            <div class="nav-links">
                <a href="#features" class="a-tags">Features</a>
                <a href="#how-it-works" class="a-tags">How it Works</a>
                <a href="login.php" class="btn-login">Login</a>
                <a href="register.php" class="btn btn-primary">Get Started</a>
            </div>
        </div>
    </nav>

    <header class="hero">
        <canvas id="particle-canvas"></canvas>
        <div class="container">
            <div class="hero-content">
                <span class="hero-badge">⚡ AI-Powered Protection</span>
                <h1 class="gradient-text">Outsmart Phishing Attacks Before They Outsmart You</h1>
                <p>The most advanced web-based phishing awareness and detection system designed to protect you from modern cyber threats.</p>
                <div class="hero-btns">
                    <a href="register.php" class="btn btn-primary">Get Started Free</a>
                    <a href="#how-it-works" class="btn btn-outline">See How It Works</a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-stat-card">
                    <div class="hero-stat-icon"><i class="fas fa-globe"></i></div>
                    <div class="hero-stat-info">
                        <h3 class="counter" data-target="150000">0</h3>
                        <p>URLs Scanned</p>
                    </div>
                </div>
                <div class="hero-stat-card">
                    <div class="hero-stat-icon"><i class="fas fa-bug"></i></div>
                    <div class="hero-stat-info">
                        <h3 class="counter" data-target="12400">0</h3>
                        <p>Threats Blocked</p>
                    </div>
                </div>
                <div class="hero-stat-card">
                    <div class="hero-stat-icon"><i class="fas fa-users"></i></div>
                    <div class="hero-stat-info">
                        <h3 class="counter" data-target="8500">0</h3>
                        <p>Active Users</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section id="how-it-works" class="how-it-works">
        <div class="container">
            <div class="section-header">
                <h2>How It Works</h2>
                <p>Stay protected in three simple steps</p>
            </div>
            <div class="steps-grid">
                <div class="step-card reveal">
                    <div class="step-icon"><i class="fas fa-search"></i></div>
                    <h3>1. Scan</h3>
                    <p>Paste any suspicious URL or email content into our scanner for immediate analysis.</p>
                </div>
                <div class="step-card reveal">
                    <div class="step-icon"><i class="fas fa-microchip"></i></div>
                    <h3>2. Analyze</h3>
                    <p>Our advanced algorithms check for over 50 different phishing indicators and threat patterns.</p>
                </div>
                <div class="step-card reveal">
                    <div class="step-icon"><i class="fas fa-shield-check"></i></div>
                    <h3>3. Stay Safe</h3>
                    <p>Get a detailed risk score and recommendations to keep your personal data secure.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="features">
        <div class="container">
            <div class="section-header">
                <h2>Why PhishGuard?</h2>
                <p>Powerful features to keep you one step ahead of attackers</p>
            </div>
            <div class="features-grid">
                <div class="feature-card glass reveal">
                    <i class="fas fa-link"></i>
                    <h3>URL Analysis</h3>
                    <p>Deep inspection of URL structure, TLDs, and suspicious keywords.</p>
                </div>
                <div class="feature-card glass reveal">
                    <i class="fas fa-envelope-open-text"></i>
                    <h3>Email Defense</h3>
                    <p>Scan emails for urgency language, spoofed headers, and malicious links.</p>
                </div>
                <div class="feature-card glass reveal">
                    <i class="fas fa-graduation-cap"></i>
                    <h3>Awareness Training</h3>
                    <p>Interactive quizzes to help you spot phishing attempts in the wild.</p>
                </div>
                <div class="feature-card glass reveal">
                    <i class="fas fa-chart-line"></i>
                    <h3>Real-time Stats</h3>
                    <p>Track your scan history and see global threat trends as they happen.</p>
                </div>
                <div class="feature-card glass reveal">
                    <i class="fas fa-bolt"></i>
                    <h3>Instant Results</h3>
                    <p>Get comprehensive analysis reports in less than 2 seconds.</p>
                </div>
                <div class="feature-card glass reveal">
                    <i class="fas fa-lock"></i>
                    <h3>Privacy First</h3>
                    <p>Your scanned data is encrypted and never shared with third parties.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="testimonials">
        <div class="container">
            <div class="section-header">
                <h2>Trusted by Users</h2>
                <p>What our community says about PhishGuard</p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card glass reveal">
                    <p>"PhishGuard helped me identify a fake bank login page that looked identical to the real one. Saved me from a huge disaster!"</p>
                    <div class="user">
                        <img src="https://i.pravatar.cc/150?u=sarah" alt="Sarah J.">
                        <div>
                            <h4>Sarah Jenkins</h4>
                            <span>IT Manager</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card glass reveal">
                    <p>"The awareness quizzes are excellent. I thought I knew everything about phishing, but I learned so much more."</p>
                    <div class="user">
                        <img src="https://i.pravatar.cc/150?u=mike" alt="Mike T.">
                        <div>
                            <h4>Mike Thompson</h4>
                            <span>Student</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-brand">
                    <div class="logo">
                        <i class="fas fa-shield-halved"></i>
                        <span>PhishGuard</span>
                    </div>
                    <p>Protecting the digital world, one scan at a time.</p>
                </div>
                <div class="footer-links">
                    <h4>Platform</h4>
                    <a href="#features">Features</a>
                    <a href="#how-it-works">How it Works</a>
                    <a href="register.php">Register</a>
                </div>
                <div class="footer-links">
                    <h4>Legal</h4>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">Cookie Policy</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 PhishGuard System. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/landing.js"></script>
</body>
</html>
