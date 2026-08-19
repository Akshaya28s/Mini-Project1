<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cast Vote | VoteSecure</title>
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
            <a href="dashboard.php">⌂ Dashboard</a>
            <a href="candidates.php">👥 Candidates</a>
            <a href="vote.php" class="active">🗳️ Cast Vote</a>
            <a href="results.php">📊 Results</a>
        </nav>

        <div class="sidebar-bottom">
            <a href="index.php">← Back to Home</a>
            <a href="logout.php" class="logout-link">↪ Logout</a>
        </div>
    </aside>

    <!-- Main -->
    <main class="dashboard-main">

        <header class="page-header">
            <div>
                <span class="section-tag">STUDENT COUNCIL ELECTION 2026</span>
                <h1>Cast Your Vote</h1>
                <p>Select one candidate carefully. Your vote cannot be changed after confirmation.</p>
            </div>

            <div class="secure-vote">
                🔒 Secure Voting
            </div>
        </header>

        <!-- Warning -->
        <section class="vote-warning">
            <span>⚠️</span>
            <div>
                <strong>Please choose carefully</strong>
                <p>You can cast only one vote. Once your vote is submitted, it cannot be changed.</p>
            </div>
        </section>

        <!-- Vote Form -->
        <form id="voteForm">

            <section class="vote-section">
                <div class="vote-section-header">
                    <div>
                        <span class="step-label">STEP 1 OF 2</span>
                        <h2>Select Your Candidate</h2>
                    </div>
                    <span class="selection-count" id="selectionCount">0 Selected</span>
                </div>

                <div class="vote-candidate-grid">

                    <label class="vote-candidate">
                        <input type="radio" name="candidate" value="Rahul Kumar">
                        <span class="vote-card-content">
                            <span class="vote-avatar">RK</span>
                            <span class="vote-details">
                                <strong>Rahul Kumar</strong>
                                <small>President • CSE Department</small>
                            </span>
                            <span class="radio-mark"></span>
                        </span>
                    </label>

                    <label class="vote-candidate">
                        <input type="radio" name="candidate" value="Priya Sharma">
                        <span class="vote-card-content">
                            <span class="vote-avatar alt">PS</span>
                            <span class="vote-details">
                                <strong>Priya Sharma</strong>
                                <small>President • IT Department</small>
                            </span>
                            <span class="radio-mark"></span>
                        </span>
                    </label>

                    <label class="vote-candidate">
                        <input type="radio" name="candidate" value="Arjun Singh">
                        <span class="vote-card-content">
                            <span class="vote-avatar green">AS</span>
                            <span class="vote-details">
                                <strong>Arjun Singh</strong>
                                <small>Vice President • ECE</small>
                            </span>
                            <span class="radio-mark"></span>
                        </span>
                    </label>

                    <label class="vote-candidate">
                        <input type="radio" name="candidate" value="Neha Reddy">
                        <span class="vote-card-content">
                            <span class="vote-avatar orange">NR</span>
                            <span class="vote-details">
                                <strong>Neha Reddy</strong>
                                <small>Vice President • CSE</small>
                            </span>
                            <span class="radio-mark"></span>
                        </span>
                    </label>

                    <label class="vote-candidate">
                        <input type="radio" name="candidate" value="Vikram Patel">
                        <span class="vote-card-content">
                            <span class="vote-avatar pink">VP</span>
                            <span class="vote-details">
                                <strong>Vikram Patel</strong>
                                <small>Secretary • Mechanical</small>
                            </span>
                            <span class="radio-mark"></span>
                        </span>
                    </label>

                    <label class="vote-candidate">
                        <input type="radio" name="candidate" value="Sneha Das">
                        <span class="vote-card-content">
                            <span class="vote-avatar cyan">SD</span>
                            <span class="vote-details">
                                <strong>Sneha Das</strong>
                                <small>Secretary • Civil</small>
                            </span>
                            <span class="radio-mark"></span>
                        </span>
                    </label>

                </div>
            </section>

            <!-- Confirmation -->
            <section class="vote-confirmation" id="voteConfirmation">
                <div>
                    <span class="step-label">STEP 2 OF 2</span>
                    <h2>Confirm Your Vote</h2>
                    <p>You selected: <strong id="selectedCandidate">No candidate selected</strong></p>
                </div>

                <button type="submit" class="btn btn-primary btn-large" id="submitVote" disabled>
                    Confirm & Cast Vote →
                </button>
            </section>

        </form>

    </main>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
