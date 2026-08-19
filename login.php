<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | VoteSecure</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">

    <div class="auth-wrapper">
        <a href="index.php" class="auth-brand">
            <span>🗳️</span> Vote<span>Secure</span>
        </a>

        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-icon">🔐</div>
                <h1>Welcome Back!</h1>
                <p>Sign in to access your voting dashboard.</p>
            </div>

            <form>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >
                </div>

                <div class="form-group">
                    <div class="label-row">
                        <label for="password">Password</label>
                        <a href="#">Forgot Password?</a>
                    </div>

                    <div class="password-box">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            👁️
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary auth-submit">
                    Sign In →
                </button>
            </form>

            <div class="auth-divider">
                <span>OR</span>
            </div>

            <p class="auth-footer">
                Don't have an account?
                <a href="register.php">Create Account</a>
            </p>
        </div>

        <p class="back-home">
            <a href="index.php">← Back to Home</a>
        </p>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
