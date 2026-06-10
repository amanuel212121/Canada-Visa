<?php
session_start();
require_once "db_connect.php";
$error = "";
$success = "";

// Ensure user has passed OTP verification
if (!isset($_SESSION['verified_reset_user'])) {
    header("Location: forgot_password.php");
    exit();
}

$user_id = $_SESSION['verified_reset_user'];

// Handle Password Reset Submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];

    if (strlen($new_password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        try {
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Update password and invalidate OTP token
            $update = $conn->prepare("UPDATE users SET password = :password, reset_token = NULL, reset_expires = NULL WHERE id = :id");
            $update->execute([
                ':password' => $hashedPassword,
                ':id' => $user_id
            ]);
            
            $success = "Your password has been successfully reset! You can now log in.";
            
            // Clear the secure verification flags
            unset($_SESSION['verified_reset_user']);
            unset($_SESSION['reset_email']);
            
            header("Refresh: 3; URL=login.php");
        } catch (PDOException $e) {
            $error = "Failed to update password: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password - Canada Immigration Portal</title>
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
    </header>

    <main class="form-card auth-card" style="margin-top: 40px; animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);">
        <div class="card-top-bar" style="background: var(--primary-red);"></div>
        <div class="card-body">
            <div class="auth-header">
                <h2>Set New Password</h2>
                <p>Create a strong new password for your applicant portal account.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div style="background-color: #fef2f2; border: 1px solid #fee2e2; border-radius: var(--border-radius-md); padding: 12px; margin-bottom: 20px; color: var(--error-color); font-size: 0.88rem; text-align: center;">
                    ✕ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div style="background-color: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: var(--border-radius-md); padding: 12px; margin-bottom: 20px; color: var(--success-color); font-size: 0.88rem; text-align: center;">
                    ✓ <?php echo htmlspecialchars($success); ?>
                </div>
                <div style="text-align: center; margin-top: 20px;">
                    <a href="login.php" class="btn btn-primary">Return to Log In</a>
                </div>
            <?php endif; ?>

            <?php if (empty($success)): ?>
                <form action="reset_password.php" method="POST" id="resetForm" novalidate>
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label for="new_password">New Password <span class="required">*</span></label>
                        <input type="password" id="new_password" name="new_password" placeholder="Min. 6 characters" required>
                        <span class="error-message">Password (at least 6 characters) is required.</span>
                    </div>

                    <div class="form-group" style="margin-bottom: 25px;">
                        <label for="confirm_password">Confirm New Password <span class="required">*</span></label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Retype new password" required>
                        <span class="error-message">Passwords must match.</span>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        Save New Password
                    </button>
                </form>
            <?php endif; ?>

        </div>
    </main>

    <script>
        if (document.getElementById('resetForm')) {
            document.getElementById('resetForm').addEventListener('submit', function(e) {
                let isValid = true;
                const newPass = document.getElementById('new_password');
                const confPass = document.getElementById('confirm_password');
                
                // Clear previous errors
                this.querySelectorAll('.has-error').forEach(el => el.classList.remove('has-error'));

                if (!newPass.value || newPass.value.length < 6) {
                    isValid = false;
                    newPass.closest('.form-group').classList.add('has-error');
                }

                if (!confPass.value || confPass.value !== newPass.value) {
                    isValid = false;
                    confPass.closest('.form-group').classList.add('has-error');
                    confPass.nextElementSibling.innerText = "Passwords do not match.";
                }

                if (!isValid) {
                    e.preventDefault();
                }
            });
            
            document.querySelectorAll('input').forEach(input => {
                input.addEventListener('input', function() {
                    const group = this.closest('.form-group');
                    if (group && group.classList.contains('has-error')) {
                        group.classList.remove('has-error');
                    }
                });
            });
        }
    </script>
</body>
</html>
