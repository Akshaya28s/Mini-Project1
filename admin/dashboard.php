<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | VoteSecure</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard-page">

<div class="dashboard-layout">

    <!-- Admin Sidebar -->
    <aside class="sidebar admin-sidebar">

        <a href="../index.php" class="dashboard-logo">
            🛡️ Vote<span>Secure</span>
        </a>

        <div class="sidebar-user">
            <div class="user-avatar admin-avatar">A</div>
            <div>
                <strong>Administrator</strong>
                <span>Election Manager</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.php" class="active">📊 Dashboard</a>
            <a href="candidates.php">👥 Manage Candidates</a>
            <a href="results.php">📈 Election Results</a>
        </nav>

        <div class="sidebar-bottom">
            <a href="../index.php">← View Website</a>
            <a href="../logout.php" class="logout-link">↪ Logout</a>
        </div>

    </aside>

    <!-- Main Content -->
    <main class="dashboard-main">

        <header class="page-header">
            <div>
                <span class="section-tag">ADMIN CONTROL PANEL</span>
                <h1>Election Dashboard</h1>
                <p>Manage candidates, monitor votes, and view election activity.</p>
            </div>

            <div class="admin-status">● Election Live</div>
        </header>

        <!-- Statistics -->
        <section class="admin-stats">

            <div class="admin-stat-card">
                <div class="admin-stat-icon">👥</div>
                <div>
                    <span>Total Voters</span>
                    <strong>1,248</strong>
                    <small>Registered users</small>
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-icon">🗳️</div>
                <div>
                    <span>Votes Cast</span>
                    <strong>892</strong>
                    <small>71.5% turnout</small>
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-icon">👤</div>
                <div>
                    <span>Candidates</span>
                    <strong>6</strong>
                    <small>Across 3 positions</small>
                </div>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-icon">⏳</div>
                <div>
                    <span>Voting Ends</span>
                    <strong>6 Days</strong>
                    <small>August 25, 2026</small>
                </div>
            </div>

        </section>

        <!-- Dashboard Grid -->
        <section class="admin-dashboard-grid">

            <div class="dashboard-panel admin-activity">
                <div class="panel-header">
                    <div>
                        <span class="panel-tag">RECENT ACTIVITY</span>
                        <h2>Latest Election Activity</h2>
                    </div>
                </div>

                <div class="activity-item">
                    <span class="activity-icon">🗳️</span>
                    <div>
                        <strong>New vote submitted</strong>
                        <small>A verified voter successfully cast a vote.</small>
                    </div>
                    <time>2 min ago</time>
                </div>

                <div class="activity-item">
                    <span class="activity-icon">👤</span>
                    <div>
                        <strong>New voter registered</strong>
                        <small>A new account was created and verified.</small>
                    </div>
                    <time>18 min ago</time>
                </div>

                <div class="activity-item">
                    <span class="activity-icon">👥</span>
                    <div>
                        <strong>Candidate profile updated</strong>
                        <small>Candidate information was updated.</small>
                    </div>
                    <time>1 hour ago</time>
                </div>
            </div>

            <div class="dashboard-panel admin-actions-panel">
                <div class="panel-header">
                    <div>
                        <span class="panel-tag">QUICK ACTIONS</span>
                        <h2>Manage Election</h2>
                    </div>
                </div>

                <a href="candidates.php" class="admin-action">
                    <span>👥</span>
                    <div>
                        <strong>Manage Candidates</strong>
                        <small>Add, edit or remove candidates</small>
                    </div>
                    <b>→</b>
                </a>

                <a href="results.php" class="admin-action">
                    <span>📈</span>
                    <div>
                        <strong>View Results</strong>
                        <small>Monitor election statistics</small>
                    </div>
                    <b>→</b>
                </a>

            </div>

        </section>

    </main>
</div>

</body>
</html>
