<?php
session_start();
require_once "db_connect.php";
$message = "";
$simulation_link = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);

    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            // Check if user exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user) {
                // Generate a 6-digit OTP and expiry (15 minutes)
                $otp = rand(100000, 999999);
                $expires = date("Y-m-d H:i:s", strtotime('+15 minutes'));

                $update = $conn->prepare("UPDATE users SET reset_token = :token, reset_expires = :expires WHERE id = :id");
                $update->execute([
                    ':token' => $otp,
                    ':expires' => $expires,
                    ':id' => $user['id']
                ]);

                // Store email in session to carry over to verification page
                $_SESSION['reset_email'] = $email;

                // Simulate Email Sending (Localhost Demo)
                $simulation_link = "
                <div style='background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: var(--border-radius-md); padding: 20px; margin-top: 25px; text-align: left;'>
                    <h4 style='color: var(--primary-red); margin-bottom: 10px; font-size: 0.9rem;'>[DEVELOPER SIMULATION] Email Dispatched!</h4>
                    <p style='font-size: 0.85rem; color: var(--text-main); line-height: 1.5;'>
                        <strong>To:</strong> {$email}<br>
                        <strong>Subject:</strong> Your Password Reset OTP<br><br>
                        We received a request to reset your password. Here is your 6-digit OTP verification code:<br><br>
                        <span style='font-size: 1.5rem; letter-spacing: 5px; color: var(--primary-red); font-weight: 800; background: #fee2e2; padding: 5px 15px; border-radius: 5px; display: inline-block; margin: 10px 0;'>{$otp}</span><br><br>
                        <em>This code expires in 15 minutes. Do not share it with anyone.</em>
                    </p>
                    <a href='verify_otp.php' class='btn btn-primary' style='display: block; text-align: center; margin-top: 15px;'>Go to Verification Page</a>
                </div>";
                
                // If it were a live server, we would send the email here, then do:
                // header("Location: verify_otp.php");
                // exit();
            } else {
                // If email doesn't exist, generic message
                $message = "If that email address is registered, we have sent an OTP code to it.";
            }
            
        } catch (PDOException $e) {
            $message = "Database Error: " . $e->getMessage();
        }
    } else {
        $message = "Please enter a valid email address.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Canada Immigration Portal</title>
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
        <div class="nav-bar">
            <a href="index.php" class="nav-item">Portal Home</a>
            <a href="login.php" class="nav-item active">Log In</a>
            <a href="register.php" class="nav-item btn-outline">Register Profile</a>
        </div>
    </header>

    <main class="form-card auth-card" style="margin-top: 40px; animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);">
        <div class="card-top-bar"></div>
        <div class="card-body">
            <div class="auth-header">
                <h2>Account Recovery</h2>
                <p>Enter your registered email address to receive a secure 6-digit OTP code.</p>
            </div>

            <?php if (!empty($message) && empty($simulation_link)): ?>
                <div style="background-color: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: var(--border-radius-md); padding: 12px; margin-bottom: 20px; color: var(--success-color); font-size: 0.88rem; text-align: center;">
                    ℹ <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if (empty($simulation_link)): ?>
                <form action="forgot_password.php" method="POST" id="forgotForm" novalidate>
                    <div class="form-group" style="margin-bottom: 25px;">
                        <label for="email">Primary Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" placeholder="example@email.com" required>
                        <span class="error-message">Valid email address is required.</span>
                    </div>

                    <button type="submit" class="btn btn-submit" style="width: 100%;">
                        Send Verification Code
                    </button>
                </form>
            <?php else: ?>
                <?php echo $simulation_link; ?>
            <?php endif; ?>

            <div class="auth-footer" style="margin-top: 30px;">
                Remember your password? <a href="login.php">Return to Log In</a>
            </div>
        </div>
    </main>
</body>
</html>
