<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | VoteSecure</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">

    <div class="auth-wrapper">
        <a href="../index.php" class="auth-brand">
            <span>🛡️</span> Vote<span>Secure</span>
        </a>

        <div class="auth-card admin-login-card">
            <div class="auth-header">
                <div class="auth-icon">🛡️</div>
                <h1>Admin Portal</h1>
                <p>Sign in to manage the election securely.</p>
            </div>

            <form id="adminLoginForm">
                <div class="form-group">
                    <label for="adminEmail">Admin Email</label>
                    <input type="email" id="adminEmail"
                           placeholder="admin@votesecure.com" required>
                </div>

                <div class="form-group">
                    <label for="adminPassword">Password</label>
                    <div class="password-box">
                        <input type="password" id="adminPassword"
                               placeholder="Enter admin password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary auth-submit">
                    Login to Admin Panel →
                </button>
            </form>

            <p class="auth-footer">
                <a href="../index.php">← Back to Website</a>
            </p>
        </div>
    </div>

    <script>
        document.getElementById("adminLoginForm").addEventListener("submit", function(e) {
            e.preventDefault();
            window.location.href = "dashboard.php";
        });
    </script>

</body>
</html>
