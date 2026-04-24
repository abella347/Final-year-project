<?php
require_once 'includes/auth.php';
require_once 'includes/security.php';
require_once 'config/database.php';

redirectIfLoggedIn();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!verifyCSRFToken($csrf_token)) {
        $error = "Invalid request. Please try again.";
    } else {
        $database = new Database();
        $db = $database->getConnection();

        // Check rate limit
        if (!checkRateLimit($db, $_SERVER['REMOTE_ADDR'], 'login_attempt')) {
            $error = "Too many login attempts. Please try again in 15 minutes.";
        } else {
            $query = "SELECT id, name, email, password, role FROM users WHERE email = :email";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['role'] = $user['role'];
                    
                    logAction($db, $user['id'], 'login', 'User logged in successfully');
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $error = "Invalid email or password.";
                    logAction($db, null, 'login_attempt', "Failed login for email: $email");
                }
            } else {
                $error = "Invalid email or password.";
                logAction($db, null, 'login_attempt', "Failed login for email: $email");
            }
        }
    }
}

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PhishGuard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="auth-page">
    <div class="auth-container">
        <a href="index.php" class="back-home-btn">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>
        <div class="auth-split">
            <div class="auth-info">
                <div class="auth-logo">
                    <i class="fas fa-shield-halved"></i>
                    <span>PhishGuard</span>
                </div>
                <h1>Welcome Back</h1>
                <p>Secure your digital life with PhishGuard's advanced threat detection system.</p>
                <div class="auth-graphic">
                    <div class="shield-animation"></div>
                </div>
            </div>
            <div class="auth-form-container">
                <form action="login.php" method="POST" class="auth-form <?php echo $error ? 'shake' : ''; ?>" id="loginForm">
                    <h2>Login to Account</h2>
                    <p class="subtitle">Enter your credentials to access your dashboard</p>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($_GET['registered'])): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            Account created successfully! Please log in.
                        </div>
                    <?php endif; ?>
                    <?php if (isset($_GET['timeout'])): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-clock"></i>
                            Your session expired due to inactivity. Please log in again.
                        </div>
                    <?php endif; ?>

                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" placeholder="name@company.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password" placeholder="••••••••" required>
                            <button type="button" class="toggle-password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="checkbox-container">
                            <input type="checkbox" name="remember">
                            <span class="checkmark"></span>
                            Remember me
                        </label>
                        <a href="#" class="forgot-link">Forgot Password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <span>Login Now</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                    <p class="auth-footer">
                        Don't have an account? <a href="register.php">Create Account</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
    <script src="assets/js/auth.js"></script>
</body>
</html>
