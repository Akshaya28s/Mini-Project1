<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Candidates | VoteSecure</title>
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
            <a href="candidates.php" class="active">👥 Manage Candidates</a>
            <a href="results.php">📈 Election Results</a>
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
                <h1>Manage Candidates</h1>
                <p>Add, review and manage candidates participating in the election.</p>
            </div>

            <button class="btn btn-primary" onclick="showCandidateForm()">
                + Add Candidate
            </button>
        </header>

        <!-- Add Candidate Form -->
        <section class="candidate-form-panel" id="candidateFormPanel">
            <div class="form-panel-header">
                <div>
                    <span class="panel-tag">NEW CANDIDATE</span>
                    <h2>Add Candidate</h2>
                </div>
                <button class="close-form" onclick="hideCandidateForm()">×</button>
            </div>

            <form id="candidateForm">
                <div class="admin-form-grid">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" placeholder="Enter candidate name" required>
                    </div>

                    <div class="form-group">
                        <label>Position</label>
                        <select required>
                            <option value="">Select position</option>
                            <option>President</option>
                            <option>Vice President</option>
                            <option>Secretary</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Department</label>
                        <input type="text" placeholder="e.g. CSE Department" required>
                    </div>

                    <div class="form-group">
                        <label>Candidate ID</label>
                        <input type="text" placeholder="e.g. CAND-007" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Candidate Description</label>
                    <textarea rows="4"
                        placeholder="Write a short candidate profile..." required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Add Candidate →
                </button>
            </form>
        </section>

        <!-- Candidates Table -->
        <section class="admin-table-panel">
            <div class="table-header">
                <div>
                    <span class="panel-tag">ALL CANDIDATES</span>
                    <h2>6 Candidates</h2>
                </div>
                <input type="text" placeholder="🔍 Search candidates...">
            </div>

            <div class="table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Candidate</th>
                            <th>Position</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td><strong>Rahul Kumar</strong></td>
                            <td>President</td>
                            <td>CSE</td>
                            <td><span class="status-badge active-status">Active</span></td>
                            <td class="table-actions">
                                <button>✏️</button>
                                <button>🗑️</button>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Priya Sharma</strong></td>
                            <td>President</td>
                            <td>IT</td>
                            <td><span class="status-badge active-status">Active</span></td>
                            <td class="table-actions">
                                <button>✏️</button>
                                <button>🗑️</button>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Arjun Singh</strong></td>
                            <td>Vice President</td>
                            <td>ECE</td>
                            <td><span class="status-badge active-status">Active</span></td>
                            <td class="table-actions">
                                <button>✏️</button>
                                <button>🗑️</button>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Neha Reddy</strong></td>
                            <td>Vice President</td>
                            <td>CSE</td>
                            <td><span class="status-badge active-status">Active</span></td>
                            <td class="table-actions">
                                <button>✏️</button>
                                <button>🗑️</button>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Vikram Patel</strong></td>
                            <td>Secretary</td>
                            <td>Mechanical</td>
                            <td><span class="status-badge active-status">Active</span></td>
                            <td class="table-actions">
                                <button>✏️</button>
                                <button>🗑️</button>
                            </td>
                        </tr>

                        <tr>
                            <td><strong>Sneha Das</strong></td>
                            <td>Secretary</td>
                            <td>Civil</td>
                            <td><span class="status-badge active-status">Active</span></td>
                            <td class="table-actions">
                                <button>✏️</button>
                                <button>🗑️</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</div>

<script>
function showCandidateForm() {
    document.getElementById("candidateFormPanel").classList.add("show");
}

function hideCandidateForm() {
    document.getElementById("candidateFormPanel").classList.remove("show");
}

document.getElementById("candidateForm").addEventListener("submit", function(e) {
    e.preventDefault();
    alert("Demo: Candidate added successfully!");
    hideCandidateForm();
});
</script>

</body>
</html>
