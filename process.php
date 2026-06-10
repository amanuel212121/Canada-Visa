<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Ensure this is a POST request and user is logged in
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_SESSION["user_id"])) {
    header("Location: apply.php");
    exit();
}

// Include database connection
require_once "db_connect.php";

$errors = [];
$data = [];

// Fetch Verified User Profile
try {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute([':id' => $_SESSION["user_id"]]);
    $userProfile = $stmt->fetch();
    
    if (!$userProfile) {
        $errors[] = "Secure session invalid. Please log out and log in again.";
    }
} catch (PDOException $e) {
    $errors[] = "Database Profile Error: " . $e->getMessage();
}

// Form Fields to check & sanitize (Only trip details are POSTed now)
$fields = [
    'purpose' => FILTER_SANITIZE_SPECIAL_CHARS,
    'arrival_date' => FILTER_DEFAULT,
    'length_of_stay' => FILTER_SANITIZE_SPECIAL_CHARS,
    'declaration' => FILTER_DEFAULT
];

// Sanitize inputs
foreach ($fields as $field => $filter) {
    if (isset($_POST[$field])) {
        $data[$field] = trim($_POST[$field]);
    } else {
        $data[$field] = '';
    }
}

// Basic server-side validations for Trip details
$required_fields = ['purpose', 'arrival_date', 'length_of_stay', 'declaration'];
foreach ($required_fields as $req) {
    if (empty($data[$req])) {
        $errors[] = "The field " . ucwords(str_replace('_', ' ', $req)) . " is required.";
    }
}

// Arrival Date logic validation
if (!empty($data['arrival_date'])) {
    $arrivalDate = new DateTime($data['arrival_date']);
    $today = new DateTime();
    $today->setTime(0, 0, 0); // Date-only check
    if ($arrivalDate < $today) {
        $errors[] = "Intended Arrival Date cannot be in the past.";
    }
}

// If errors exist, show error card
if (!empty($errors)) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Application Error</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <main class="form-card" style="max-width: 600px; margin-top: 50px;">
            <div class="card-top-bar" style="background: var(--error-color);"></div>
            <div class="card-body" style="text-align: center;">
                <div class="success-icon-container" style="background-color: rgba(239, 68, 68, 0.1); color: var(--error-color);">
                    ✕
                </div>
                <h2 class="receipt-title" style="color: var(--error-color);">Validation Error</h2>
                <p style="color: var(--text-muted); margin-bottom: 20px;">We encountered issues processing your application itinerary:</p>
                
                <div style="text-align: left; background-color: #fffafb; border: 1px solid #fecdd3; border-radius: var(--border-radius-md); padding: 20px; margin-bottom: 30px; color: #991b1b; line-height: 1.6;">
                    <ul style="list-style-type: square; padding-left: 20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <a href="javascript:history.back()" class="btn btn-primary">Go Back and Correct Form</a>
            </div>
        </main>
    </body>
    </html>
    <?php
    exit();
}

// Generate unique tracking number (e.g. CAN-2026-98124)
$currentYear = date("Y");
$randomDigits = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
$trackingId = "CAN-" . $currentYear . "-" . $randomDigits;

// Insert into Database Merging Profile + Post
try {
    $sql = "INSERT INTO applications (
                tracking_id, first_name, last_name, dob, gender, country_of_birth, nationality, 
                passport_number, passport_issue_date, passport_expiry_date, email, phone, 
                address, purpose, arrival_date, length_of_stay
            ) VALUES (
                :tracking_id, :first_name, :last_name, :dob, :gender, :country_of_birth, :nationality, 
                :passport_number, :passport_issue_date, :passport_expiry_date, :email, :phone, 
                :address, :purpose, :arrival_date, :length_of_stay
            )";
            
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':tracking_id' => $trackingId,
        ':first_name' => $userProfile['first_name'],
        ':last_name' => $userProfile['last_name'],
        ':dob' => $userProfile['dob'],
        ':gender' => $userProfile['gender'],
        ':country_of_birth' => $userProfile['country_of_birth'],
        ':nationality' => $userProfile['nationality'],
        ':passport_number' => $userProfile['passport_number'],
        ':passport_issue_date' => $userProfile['passport_issue_date'],
        ':passport_expiry_date' => $userProfile['passport_expiry_date'],
        ':email' => $userProfile['email'],
        ':phone' => $userProfile['phone'],
        ':address' => $userProfile['address'],
        ':purpose' => $data['purpose'],
        ':arrival_date' => $data['arrival_date'],
        ':length_of_stay' => $data['length_of_stay']
    ]);
} catch (PDOException $e) {
    die("Database Insertion Failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Received - Canada Portal</title>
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
            <a href="apply.php" class="nav-item">Apply Online</a>
            <a href="dashboard.php" class="nav-item">My Dashboard</a>
            <a href="logout.php" class="nav-item btn-outline">Log Out</a>
        </div>
    </header>

    <main class="form-card" style="max-width: 650px; margin-top: 40px; animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);">
        <div class="card-top-bar" style="background: var(--success-color);"></div>
        <div class="card-body">
            
            <div class="success-icon-container">
                ✓
            </div>
            
            <h2 class="receipt-title">Application Submitted!</h2>
            <p style="text-align: center; color: var(--text-muted); margin-bottom: 30px;">
                Your visa application has been securely transmitted to the IRCC processing center.
            </p>

            <div class="receipt-card">
                <div class="receipt-row highlight">
                    <span>Official Tracking ID:</span>
                    <span><?php echo htmlspecialchars($trackingId); ?></span>
                </div>
                <div class="receipt-row">
                    <span>Applicant Name:</span>
                    <span><?php echo htmlspecialchars($userProfile['first_name'] . ' ' . $userProfile['last_name']); ?></span>
                </div>
                <div class="receipt-row">
                    <span>Passport Number:</span>
                    <span><?php echo htmlspecialchars($userProfile['passport_number']); ?></span>
                </div>
                <div class="receipt-row">
                    <span>Travel Purpose:</span>
                    <span><?php echo htmlspecialchars($data['purpose']); ?></span>
                </div>
                <div class="receipt-row">
                    <span>Date of Submission:</span>
                    <span><?php echo date("F j, Y - H:i T"); ?></span>
                </div>
            </div>

            <div style="background-color: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: var(--border-radius-md); padding: 15px; margin-bottom: 30px; font-size: 0.88rem; color: var(--text-main); line-height: 1.5;">
                <strong>What happens next?</strong><br>
                Please save your tracking ID. A confirmation email has been dispatched. You can track your application status directly from your Personal Dashboard.
            </div>

            <div class="button-container" style="justify-content: center; gap: 15px;">
                <a href="dashboard.php" class="btn btn-primary" style="text-decoration: none;">View Dashboard</a>
                <button onclick="window.print()" class="btn btn-secondary">Print Receipt</button>
            </div>
        </div>
    </main>
</body>
</html>
