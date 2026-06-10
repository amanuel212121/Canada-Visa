<?php
session_start();
require_once "db_connect.php";
$error = "";

// Redirect if already logged in
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}

$registered = isset($_GET["registered"]) ? true : false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if (empty($username) || empty($password)) {
        $error = "Both fields are required.";
    } else {
        try {
            $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user["password"])) {
                // Set Session Values
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["full_name"] = trim($user["first_name"] . " " . $user["last_name"]);
                $_SESSION["role"] = $user["role"];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid username or password.";
            }
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Canada Immigration Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="brand-container">
            <svg class="maple-leaf" viewBox="0 0 24 24" width="40" height="40" fill="currentColor">
                <path d="M12,2A1,1 0 0,1 12.8,2.46L14.28,5.43L17.58,5.18A1,1 0 0,1 18.5,6.5L17.15,9.5L19.96,11.3A1,1 0 0,1 19.96,12.7L17.15,14.5L18.5,17.5A1,1 0 0,1 17.58,18.82L14.28,18.57L12.8,21.54A1,1 0 0,1 11.2,21.54L9.72,18.57L6.42,18.82A1,1 0 0,1 5.5,17.5L6.85,14.5L4.04,12.7A1,1 0 0,1 4.04,11.3L6.85,9.5L5.5,6.5A1,1 0 0,1 6.42,5.18L9.72,5.43L11.2,2.46A1,1 0 0,1 12,2M12,6V16H13.5A0.5,0.5 0 0,0 14,15.5V14H15.5A0.5,0.5 0 0,0 16,13.5V12.5A0.5,0.5 0 0,0 15.5,12H13.5V6H12Z" />
            </svg>
            <h1>Immigration, Refugees and Citizenship Canada</h1>
        </div>
        <p>Official Online Application Portal - Electronic Travel Authorization (eTA) & Visa Services</p>
    </header>

    <main class="form-card auth-card" style="animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);">
        <div class="card-top-bar"></div>
        <div class="card-body">
            <div class="auth-header">
                <h2>Account Login</h2>
                <p>Sign in to view your applications and portal notifications.</p>
            </div>

            <?php if ($registered): ?>
                <div style="background-color: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: var(--border-radius-md); padding: 12px; margin-bottom: 20px; color: var(--success-color); font-size: 0.88rem; text-align: center;">
                    ✓ Registration successful! Please log in below.
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background-color: #fef2f2; border: 1px solid #fee2e2; border-radius: var(--border-radius-md); padding: 12px; margin-bottom: 20px; color: var(--error-color); font-size: 0.88rem; text-align: center;">
                    ✕ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" id="loginForm" novalidate>
                <div class="form-group" style="margin-bottom: 18px;">
                    <label for="username">Username <span class="required">*</span></label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" required>
                    <span class="error-message">Username is required.</span>
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <div style="display: flex; justify-content: space-between; align-items: baseline;">
                        <label for="password" style="margin-bottom: 0;">Password <span class="required">*</span></label>
                        <a href="forgot_password.php" style="font-size: 0.82rem; color: var(--primary-red); text-decoration: none; font-weight: 600;">Forgot Password?</a>
                    </div>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required style="margin-top: 6px;">
                    <span class="error-message">Password is required.</span>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 5px;">
                    Log In
                </button>
            </form>

            <div class="auth-footer" style="display: flex; flex-direction: column; gap: 8px;">
                <div>Don't have an account? <a href="register.php">Register here</a></div>
                <div style="font-size: 0.78rem; opacity: 0.8; margin-top: 10px; border-top: 1px solid var(--border-color); padding-top: 12px;">
                    Demo logins: <strong>user</strong> / <strong>user</strong> &nbsp;|&nbsp; <strong>admin</strong> / <strong>admin</strong>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            let isValid = true;
            const fields = this.querySelectorAll('[required]');
            
            fields.forEach(field => {
                const group = field.closest('.form-group');
                if (!field.value || field.value.trim() === '') {
                    isValid = false;
                    group.classList.add('has-error');
                } else {
                    group.classList.remove('has-error');
                }
            });

            if (!isValid) {
                e.preventDefault();
            }
        });

        // Clear error on input
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('input', function() {
                const group = this.closest('.form-group');
                if (group && group.classList.contains('has-error')) {
                    group.classList.remove('has-error');
                }
            });
        });
    </script>

</body>
</html>
