<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Results | VoteSecure</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard-page">

<div class="dashboard-layout">

    <aside class="sidebar">
        <a href="../index.php" class="dashboard-logo">
            🛡️ Vote<span>Secure</span>
        </a>

        <div class="sidebar-user">
            <div class="user-avatar">A</div>
            <div>
                <strong>Administrator</strong>
                <span>Election Manager</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.php">📊 Dashboard</a>
            <a href="candidates.php">👥 Manage Candidates</a>
            <a href="results.php" class="active">📈 Election Results</a>
        </nav>

        <div class="sidebar-bottom">
            <a href="../index.php">← View Website</a>
            <a href="../logout.php" class="logout-link">↪ Logout</a>
        </div>
    </aside>

    <main class="dashboard-main">

        <header class="page-header">
            <div>
                <span class="section-tag">ADMIN CONTROL PANEL</span>
                <h1>Election Results</h1>
                <p>Monitor vote counts and election performance.</p>
            </div>

            <button class="btn btn-outline" onclick="alert('Demo: Results exported successfully!')">
                ⬇ Export Results
            </button>
        </header>

        <section class="results-summary">
            <div class="result-summary-card">
                <span>Total Voters</span>
                <strong>1,248</strong>
            </div>

            <div class="result-summary-card">
                <span>Votes Cast</span>
                <strong>892</strong>
            </div>

            <div class="result-summary-card">
                <span>Turnout</span>
                <strong>71.5%</strong>
            </div>
        </section>

        <section class="admin-results-table-panel">
            <div class="table-header">
                <div>
                    <span class="panel-tag">LIVE VOTE COUNTS</span>
                    <h2>Candidate Performance</h2>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Candidate</th>
                            <th>Position</th>
                            <th>Votes</th>
                            <th>Percentage</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td><strong>Rahul Kumar</strong></td>
                            <td>President</td>
                            <td>246</td>
                            <td>55%</td>
                            <td><span class="status-badge winner-status">Leading 🏆</span></td>
                        </tr>

                        <tr>
                            <td><strong>Priya Sharma</strong></td>
                            <td>President</td>
                            <td>204</td>
                            <td>45%</td>
                            <td><span class="status-badge active-status">Running</span></td>
                        </tr>

                        <tr>
                            <td><strong>Arjun Singh</strong></td>
                            <td>Vice President</td>
                            <td>261</td>
                            <td>59%</td>
                            <td><span class="status-badge winner-status">Leading 🏆</span></td>
                        </tr>

                        <tr>
                            <td><strong>Neha Reddy</strong></td>
                            <td>Vice President</td>
                            <td>181</td>
                            <td>41%</td>
                            <td><span class="status-badge active-status">Running</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</div>

</body>
</html>
