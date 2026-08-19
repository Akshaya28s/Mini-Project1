<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | VoteSecure</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-page">

    <div class="dashboard-layout">

        <!-- Sidebar -->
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
                <a href="dashboard.php" class="active">
                    <span>⌂</span> Dashboard
                </a>
                <a href="candidates.php">
                    <span>👥</span> Candidates
                </a>
                <a href="vote.php">
                    <span>🗳️</span> Cast Vote
                </a>
                <a href="results.php">
                    <span>📊</span> Results
                </a>
            </nav>

            <div class="sidebar-bottom">
                <a href="index.php">
                    <span>←</span> Back to Home
                </a>
                <a href="logout.php" class="logout-link">
                    <span>↪</span> Logout
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="dashboard-main">

            <header class="dashboard-header">
                <div>
                    <p class="dashboard-greeting">Wednesday, August 19</p>
                    <h1>Good Morning, Akshaya 👋</h1>
                    <p class="dashboard-subtitle">
                        Welcome back! Here's what's happening with the election.
                    </p>
                </div>

                <div class="header-actions">
                    <button class="notification-btn">🔔</button>
                    <div class="header-avatar">A</div>
                </div>
            </header>

            <!-- Voting Alert -->
            <section class="voting-alert">
                <div class="alert-icon">🗳️</div>
                <div>
                    <span class="alert-label">ELECTION IS LIVE</span>
                    <h2>Your Vote Matters!</h2>
                    <p>
                        The Student Council Election 2026 is currently active.
                        Cast your vote before the deadline.
                    </p>
                </div>

                <a href="vote.php" class="btn btn-primary">
                    Vote Now →
                </a>
            </section>

            <!-- Stats -->
            <section class="dashboard-stats">

                <div class="stat-card">
                    <div class="stat-icon purple">🗳️</div>
                    <div>
                        <span>Voting Status</span>
                        <h3>Not Voted</h3>
                        <small>Cast your vote now</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">✓</div>
                    <div>
                        <span>Account Status</span>
                        <h3>Verified</h3>
                        <small>Your account is active</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">👥</div>
                    <div>
                        <span>Candidates</span>
                        <h3>6</h3>
                        <small>Available to review</small>
                    </div>
                </div>

            </section>

            <!-- Main Dashboard Grid -->
            <section class="dashboard-grid">

                <div class="dashboard-panel election-panel">
                    <div class="panel-header">
                        <div>
                            <span class="panel-tag">ACTIVE ELECTION</span>
                            <h2>Student Council Election 2026</h2>
                        </div>

                        <span class="status-live">
                            <i></i> Live
                        </span>
                    </div>

                    <p class="panel-description">
                        Choose your preferred candidate and make your voice heard.
                        Each verified voter can cast only one vote.
                    </p>

                    <div class="election-info">
                        <div>
                            <span>📅</span>
                            <div>
                                <small>Voting Ends</small>
                                <strong>August 25, 2026</strong>
                            </div>
                        </div>

                        <div>
                            <span>⏱️</span>
                            <div>
                                <small>Time Remaining</small>
                                <strong>6 Days Left</strong>
                            </div>
                        </div>
                    </div>

                    <div class="panel-actions">
                        <a href="candidates.php" class="btn btn-outline">
                            View Candidates
                        </a>
                        <a href="vote.php" class="btn btn-primary">
                            Cast Your Vote →
                        </a>
                    </div>
                </div>

                <!-- Right Panel -->
                <div class="dashboard-panel quick-panel">
                    <div class="panel-header">
                        <div>
                            <span class="panel-tag">QUICK ACTIONS</span>
                            <h2>Explore</h2>
                        </div>
                    </div>

                    <a href="candidates.php" class="quick-action">
                        <div class="quick-icon">👥</div>
                        <div>
                            <strong>View Candidates</strong>
                            <span>Know who you're voting for</span>
                        </div>
                        <b>→</b>
                    </a>

                    <a href="results.php" class="quick-action">
                        <div class="quick-icon">📊</div>
                        <div>
                            <strong>Election Results</strong>
                            <span>View current vote statistics</span>
                        </div>
                        <b>→</b>
                    </a>

                    <a href="index.php" class="quick-action">
                        <div class="quick-icon">ℹ️</div>
                        <div>
                            <strong>How It Works</strong>
                            <span>Learn about the voting process</span>
                        </div>
                        <b>→</b>
                    </a>
                </div>

            </section>

        </main>
    </div>

</body>
</html>
