<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoteSecure | Online Voting System</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Navigation -->
    <header class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <span class="logo-icon">🗳️</span>
                Vote<span>Secure</span>
            </a>

            <nav class="nav-links">
                <a href="#home">Home</a>
                <a href="#features">Features</a>
                <a href="#how-it-works">How It Works</a>
                <a href="results.php">Results</a>
            </nav>

            <div class="nav-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
                    <a href="logout.php" class="btn btn-primary">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">Login</a>
                    <a href="register.php" class="btn btn-primary">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <main>
        <section class="hero" id="home">
            <div class="container hero-content">
                <div class="hero-text">
                    <div class="badge">🔒 Secure • Transparent • Simple</div>

                    <h1>Your Voice.<br><span>Your Vote.</span><br>Your Future.</h1>

                    <p>
                        A modern and secure online voting platform designed to make
                        elections simple, accessible, and transparent.
                    </p>

                    <div class="hero-buttons">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="candidates.php" class="btn btn-primary btn-large">
                                View Candidates →
                            </a>
                        <?php else: ?>
                            <a href="register.php" class="btn btn-primary btn-large">
                                Get Started →
                            </a>
                            <a href="#how-it-works" class="btn btn-outline btn-large">
                                Learn More
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="hero-stats">
                        <div>
                            <strong>100%</strong>
                            <span>Digital</span>
                        </div>
                        <div>
                            <strong>24/7</strong>
                            <span>Accessible</span>
                        </div>
                        <div>
                            <strong>1</strong>
                            <span>Vote Per User</span>
                        </div>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="vote-card">
                        <div class="vote-card-top">
                            <span class="live-dot"></span>
                            <span>SECURE VOTING</span>
                            <span>🔒</span>
                        </div>

                        <div class="ballot-icon">🗳️</div>

                        <h3>Cast Your Vote</h3>
                        <p>Your vote is protected and counted securely.</p>

                        <div class="progress-track">
                            <div class="progress-fill"></div>
                        </div>

                        <div class="vote-status">
                            <span>Election Progress</span>
                            <strong>Live</strong>
                        </div>
                    </div>

                    <div class="floating-card card-one">
                        ✓ Verified Voter
                    </div>

                    <div class="floating-card card-two">
                        🔒 Secure System
                    </div>
                </div>
            </div>
        </section>

        <!-- Features -->
        <section class="features section" id="features">
            <div class="container">
                <div class="section-heading">
                    <span class="section-tag">WHY VOTESECURE?</span>
                    <h2>Voting Made Simple & Secure</h2>
                    <p>Everything you need for a smooth and transparent voting experience.</p>
                </div>

                <div class="feature-grid">
                    <article class="feature-card">
                        <div class="feature-icon">🔐</div>
                        <h3>Secure Voting</h3>
                        <p>Your voting process is protected with authentication and secure sessions.</p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon">✓</div>
                        <h3>One Person, One Vote</h3>
                        <p>The system prevents duplicate voting and ensures vote integrity.</p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon">⚡</div>
                        <h3>Fast & Easy</h3>
                        <p>Vote in just a few simple steps from any compatible device.</p>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon">📊</div>
                        <h3>Transparent Results</h3>
                        <p>View election results clearly with organized vote statistics.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="how-it-works section" id="how-it-works">
            <div class="container">
                <div class="section-heading">
                    <span class="section-tag">HOW IT WORKS</span>
                    <h2>Vote in 3 Simple Steps</h2>
                </div>

                <div class="steps">
                    <div class="step">
                        <div class="step-number">01</div>
                        <h3>Create Account</h3>
                        <p>Register with your voter details and create your account.</p>
                    </div>

                    <div class="step-line"></div>

                    <div class="step">
                        <div class="step-number">02</div>
                        <h3>Choose Candidate</h3>
                        <p>Review candidate information and select your preferred candidate.</p>
                    </div>

                    <div class="step-line"></div>

                    <div class="step">
                        <div class="step-number">03</div>
                        <h3>Cast Your Vote</h3>
                        <p>Confirm your choice and securely submit your vote.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="cta">
            <div class="container cta-content">
                <div>
                    <span class="section-tag light-tag">YOUR VOICE MATTERS</span>
                    <h2>Ready to Make Your Vote Count?</h2>
                    <p>Join the platform and participate in a secure digital election.</p>
                </div>

                <a href="register.php" class="btn btn-light btn-large">
                    Register to Vote →
                </a>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-content">
            <div>
                <a href="index.php" class="logo footer-logo">
                    <span class="logo-icon">🗳️</span>
                    Vote<span>Secure</span>
                </a>
                <p>A simple and secure online voting platform.</p>
            </div>

            <div class="footer-links">
                <a href="#home">Home</a>
                <a href="#features">Features</a>
                <a href="#how-it-works">How It Works</a>
                <a href="results.php">Results</a>
            </div>
        </div>

        <div class="container footer-bottom">
            <p>© 2026 VoteSecure. Developed as an Online Voting System Project.</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
