<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | VoteSecure</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">

    <div class="auth-wrapper register-wrapper">
        <a href="index.php" class="auth-brand">
            <span>🗳️</span> Vote<span>Secure</span>
        </a>

        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-icon">✨</div>
                <h1>Create Account</h1>
                <p>Register to participate in the election securely.</p>
            </div>

            <form id="registerForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="fullname">Full Name</label>
                        <input type="text" id="fullname" placeholder="Enter your name" required>
                    </div>

                    <div class="form-group">
                        <label for="voterid">Voter ID</label>
                        <input type="text" id="voterid" placeholder="Enter voter ID" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" placeholder="Enter your email" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="password-box">
                            <input
                                type="password"
                                id="password"
                                placeholder="Create password"
                                required
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                👁️
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <div class="password-box">
                            <input
                                type="password"
                                id="confirmPassword"
                                placeholder="Confirm password"
                                required
                            >
                        </div>
                    </div>
                </div>

                <label class="checkbox-group">
                    <input type="checkbox" required>
                    <span>I agree to the Terms & Conditions and Privacy Policy.</span>
                </label>

                <button type="submit" class="btn btn-primary auth-submit">
                    Create Account →
                </button>
            </form>

            <p class="auth-footer">
                Already have an account?
                <a href="login.php">Sign In</a>
            </p>
        </div>

        <p class="back-home">
            <a href="index.php">← Back to Home</a>
        </p>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
