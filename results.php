<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Results | VoteSecure</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-page">

<div class="dashboard-layout">

    <aside class="sidebar">
        <a href="index.php" class="dashboard-logo">🗳️ Vote<span>Secure</span></a>

        <div class="sidebar-user">
            <div class="user-avatar">A</div>
            <div>
                <strong>Akshaya</strong>
                <span>Verified Voter</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.php">⌂ Dashboard</a>
            <a href="candidates.php">👥 Candidates</a>
            <a href="vote.php">🗳️ Cast Vote</a>
            <a href="results.php" class="active">📊 Results</a>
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
                <h1>Election Results</h1>
                <p>Live-style voting statistics and candidate performance.</p>
            </div>
            <div class="results-live">● Results Updated</div>
        </header>

        <section class="results-summary">
            <div class="result-summary-card">
                <span>Registered Voters</span>
                <strong>1,248</strong>
            </div>
            <div class="result-summary-card">
                <span>Votes Cast</span>
                <strong>892</strong>
            </div>
            <div class="result-summary-card">
                <span>Voter Turnout</span>
                <strong>71.5%</strong>
            </div>
        </section>

        <section class="results-grid">

            <article class="results-panel">
                <div class="results-panel-header">
                    <div>
                        <span class="panel-tag">PRESIDENT</span>
                        <h2>Presidential Election</h2>
                    </div>
                    <span class="total-votes">450 Votes</span>
                </div>

                <div class="result-candidate winner">
                    <div class="result-avatar">RK</div>
                    <div class="result-details">
                        <div class="result-name">
                            <strong>Rahul Kumar 🏆</strong>
                            <span>246 votes</span>
                        </div>
                        <div class="result-progress"><div style="width:55%;"></div></div>
                        <small>55%</small>
                    </div>
                </div>

                <div class="result-candidate">
                    <div class="result-avatar result-alt">PS</div>
                    <div class="result-details">
                        <div class="result-name">
                            <strong>Priya Sharma</strong>
                            <span>204 votes</span>
                        </div>
                        <div class="result-progress"><div style="width:45%;"></div></div>
                        <small>45%</small>
                    </div>
                </div>
            </article>

            <article class="results-panel">
                <div class="results-panel-header">
                    <div>
                        <span class="panel-tag">VICE PRESIDENT</span>
                        <h2>Vice Presidential Election</h2>
                    </div>
                    <span class="total-votes">442 Votes</span>
                </div>

                <div class="result-candidate winner">
                    <div class="result-avatar result-green">AS</div>
                    <div class="result-details">
                        <div class="result-name">
                            <strong>Arjun Singh 🏆</strong>
                            <span>261 votes</span>
                        </div>
                        <div class="result-progress"><div style="width:59%;"></div></div>
                        <small>59%</small>
                    </div>
                </div>

                <div class="result-candidate">
                    <div class="result-avatar result-orange">NR</div>
                    <div class="result-details">
                        <div class="result-name">
                            <strong>Neha Reddy</strong>
                            <span>181 votes</span>
                        </div>
                        <div class="result-progress"><div style="width:41%;"></div></div>
                        <small>41%</small>
                    </div>
                </div>
            </article>

        </section>

    </main>
</div>

</body>
</html>
