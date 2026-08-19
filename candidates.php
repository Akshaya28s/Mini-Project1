<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidates | VoteSecure</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-page">

<div class="dashboard-layout">

    <aside class="sidebar">
        <a href="index.php" class="dashboard-logo">
            <span>🗳️</span> Vote<span>Secure</span>
        </a>

        <div class="sidebar-user">
            <div class="user-avatar">A</div>
            <div>
                <strong>Akshaya</strong>
                <span>Verified Voter</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.php">⌂ Dashboard</a>
            <a href="candidates.php" class="active">👥 Candidates</a>
            <a href="vote.php">🗳️ Cast Vote</a>
            <a href="results.php">📊 Results</a>
        </nav>

        <div class="sidebar-bottom">
            <a href="index.php">← Back to Home</a>
            <a href="logout.php" class="logout-link">↪ Logout</a>
        </div>
    </aside>

    <main class="dashboard-main">

        <header class="page-header">
            <div>
                <span class="section-tag">STUDENT COUNCIL ELECTION 2026</span>
                <h1>Meet the Candidates</h1>
                <p>Review the candidates before making your decision.</p>
            </div>

            <a href="vote.php" class="btn btn-primary">
                Cast Your Vote →
            </a>
        </header>

        <section class="candidate-info-banner">
            <div class="candidate-info-icon">ℹ️</div>
            <div>
                <strong>Make an informed decision</strong>
                <p>Review each candidate's position and profile before casting your one and only vote.</p>
            </div>
        </section>

        <section class="candidate-grid">

            <article class="candidate-card">
                <div class="candidate-avatar">RK</div>
                <div class="candidate-number">Candidate 01</div>
                <h2>Rahul Kumar</h2>
                <span class="candidate-position">President</span>
                <p>Focused on improving student representation and building a stronger campus community.</p>
                <div class="candidate-footer">
                    <span>🎓 CSE Department</span>
                    <a href="vote.php">Select →</a>
                </div>
            </article>

            <article class="candidate-card">
                <div class="candidate-avatar avatar-alt">PS</div>
                <div class="candidate-number">Candidate 02</div>
                <h2>Priya Sharma</h2>
                <span class="candidate-position">President</span>
                <p>Committed to student welfare, innovation, and creating better opportunities for everyone.</p>
                <div class="candidate-footer">
                    <span>🎓 IT Department</span>
                    <a href="vote.php">Select →</a>
                </div>
            </article>

            <article class="candidate-card">
                <div class="candidate-avatar avatar-green">AS</div>
                <div class="candidate-number">Candidate 03</div>
                <h2>Arjun Singh</h2>
                <span class="candidate-position">Vice President</span>
                <p>Working toward stronger communication between students and the administration.</p>
                <div class="candidate-footer">
                    <span>🎓 ECE Department</span>
                    <a href="vote.php">Select →</a>
                </div>
            </article>

            <article class="candidate-card">
                <div class="candidate-avatar avatar-orange">NM</div>
                <div class="candidate-number">Candidate 04</div>
                <h2>Neha Reddy</h2>
                <span class="candidate-position">Vice President</span>
                <p>Passionate about inclusive student initiatives and improving campus life.</p>
                <div class="candidate-footer">
                    <span>🎓 CSE Department</span>
                    <a href="vote.php">Select →</a>
                </div>
            </article>

            <article class="candidate-card">
                <div class="candidate-avatar avatar-pink">VK</div>
                <div class="candidate-number">Candidate 05</div>
                <h2>Vikram Patel</h2>
                <span class="candidate-position">Secretary</span>
                <p>Dedicated to transparency, efficient coordination, and better student engagement.</p>
                <div class="candidate-footer">
                    <span>🎓 Mechanical</span>
                    <a href="vote.php">Select →</a>
                </div>
            </article>

            <article class="candidate-card">
                <div class="candidate-avatar avatar-cyan">SD</div>
                <div class="candidate-number">Candidate 06</div>
                <h2>Sneha Das</h2>
                <span class="candidate-position">Secretary</span>
                <p>Focused on organizing impactful events and strengthening the student community.</p>
                <div class="candidate-footer">
                    <span>🎓 Civil Department</span>
                    <a href="vote.php">Select →</a>
                </div>
            </article>

        </section>

    </main>
</div>

</body>
</html>
