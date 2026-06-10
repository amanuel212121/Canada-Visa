<?php
session_start();
require_once "db_connect.php";
$error = "";

// Ensure user came from the forgot password flow
if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $otp = trim($_POST["otp"]);

    if (empty($otp) || strlen($otp) !== 6 || !is_numeric($otp)) {
        $error = "Please enter a valid 6-digit OTP code.";
    } else {
        try {
            // Verify token is valid and not expired
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email AND reset_token = :token AND reset_expires > NOW()");
            $stmt->execute([':email' => $email, ':token' => $otp]);
            $user = $stmt->fetch();

            if ($user) {
                // Success! Set a secure flag to allow them to reset their password
                $_SESSION['verified_reset_user'] = $user['id'];
                header("Location: reset_password.php");
                exit();
            } else {
                $error = "Invalid or expired OTP code. Please try again or request a new code.";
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
    <title>Verify OTP - Canada Immigration Portal</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .otp-input-container {
            text-align: center;
            margin-bottom: 30px;
        }
        .otp-input {
            width: 100%;
            max-width: 250px;
            font-size: 2rem;
            letter-spacing: 15px;
            text-align: center;
            padding: 15px;
            font-weight: 700;
            color: var(--text-main);
            border: 2px solid var(--border-color);
            border-radius: var(--border-radius-md);
            transition: var(--transition);
        }
        .otp-input:focus {
            outline: none;
            border-color: var(--primary-red);
            box-shadow: 0 0 0 4px rgba(197, 26, 37, 0.1);
        }
    </style>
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
                <h2>Security Verification</h2>
                <p>We've sent a 6-digit code to <strong><?php echo htmlspecialchars($email); ?></strong>. Please enter it below.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div style="background-color: #fef2f2; border: 1px solid #fee2e2; border-radius: var(--border-radius-md); padding: 12px; margin-bottom: 20px; color: var(--error-color); font-size: 0.88rem; text-align: center;">
                    ✕ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="verify_otp.php" method="POST" id="otpForm" novalidate>
                <div class="otp-input-container">
                    <input type="text" id="otp" name="otp" class="otp-input" maxlength="6" pattern="\d{6}" placeholder="------" required autocomplete="off">
                    <div style="font-size: 0.8rem; color: var(--error-color); display: none; margin-top: 8px;" id="otpError">Enter exactly 6 digits.</div>
                </div>

                <button type="submit" class="btn btn-submit" style="width: 100%;">
                    Verify Code
                </button>
            </form>

            <div class="auth-footer" style="margin-top: 30px;">
                Didn't receive the code? <a href="forgot_password.php">Request a new one</a>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('otpForm').addEventListener('submit', function(e) {
            const otpField = document.getElementById('otp');
            const errorMsg = document.getElementById('otpError');
            const val = otpField.value.trim();
            
            if (val.length !== 6 || isNaN(val)) {
                e.preventDefault();
                otpField.style.borderColor = 'var(--error-color)';
                errorMsg.style.display = 'block';
            }
        });
        
        document.getElementById('otp').addEventListener('input', function() {
            // Only allow numbers
            this.value = this.value.replace(/[^0-9]/g, '');
            this.style.borderColor = 'var(--border-color)';
            document.getElementById('otpError').style.display = 'none';
        });
    </script>
</body>
</html>
