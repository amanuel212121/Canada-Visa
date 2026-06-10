<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "db_connect.php";

// Force login to apply
if (!isset($_SESSION["user_id"])) {
    header("Location: register.php?reason=apply");
    exit();
}

// Fetch user profile
$userId = $_SESSION["user_id"];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $userId]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Canada Visa - Online Portal</title>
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
        <p style="margin-bottom: 15px;">Official Online Application Portal - Electronic Travel Authorization (eTA) & Visa Services</p>
        <div class="nav-bar">
            <a href="index.php" class="nav-item">Portal Home</a>
            <a href="apply.php" class="nav-item active">Apply Online</a>
            <a href="dashboard.php" class="nav-item">My Dashboard</a>
            <a href="logout.php" class="nav-item btn-outline">Log Out</a>
        </div>
    </header>

    <main class="form-card" style="max-width: 650px; margin-top: 40px; animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);">
        <div class="card-top-bar" style="background: var(--primary-red);"></div>
        
        <div class="card-body">
            <div class="auth-header" style="margin-bottom: 30px;">
                <h2>Finalize Visa Application</h2>
                <p>Your applicant profile is securely linked. Please provide your travel itinerary to complete the application.</p>
            </div>
            
            <!-- Verified Profile Read-Only Card -->
            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: var(--border-radius-md); padding: 20px; margin-bottom: 30px; box-shadow: var(--shadow-sm);">
                <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.1rem; color: var(--text-main); margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                    <span style="color: var(--success-color); background-color: rgba(16,185,129,0.2); border-radius: 50%; padding: 2px 6px; font-size: 0.8rem;">✓</span> Verified Applicant Profile
                </h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 0.85rem; color: var(--text-muted);">
                    <div><strong>Name:</strong> <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></div>
                    <div><strong>Passport:</strong> <?php echo htmlspecialchars($user['passport_number']); ?></div>
                    <div><strong>Nationality:</strong> <?php echo htmlspecialchars($user['nationality']); ?></div>
                    <div><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></div>
                </div>
                <div style="margin-top: 15px; font-size: 0.8rem;">
                    <a href="dashboard.php" style="color: var(--primary-red); text-decoration: none;">(Not you? Return to dashboard)</a>
                </div>
            </div>

            <!-- Form Start -->
            <form action="process.php" method="POST" id="visaForm" novalidate>
                
                <h2 class="step-title" style="margin-bottom: 20px;">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                        <path d="M12.07,17.43L15.34,14.16L16.76,15.58L12.07,20.27L9.24,17.44L10.65,16.03L12.07,17.43M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A2,2 0 0,1 14,6A2,2 0 0,1 12,8A2,2 0 0,1 10,6A2,2 0 0,1 12,4M12,18C8.69,18 6,15.31 6,12C6,8.69 8.69,6 12,6C15.31,6 18,8.69 18,12C18,15.31 15.31,18 12,18Z" />
                    </svg>
                    Travel Itinerary & Declaration
                </h2>
                
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="purpose">Purpose of Travel <span class="required">*</span></label>
                        <select id="purpose" name="purpose" required>
                            <option value="" disabled selected>Select Purpose</option>
                            <option value="Tourism / Leisure">Tourism / Leisure</option>
                            <option value="Study in Canada">Study (Student Visa)</option>
                            <option value="Work in Canada">Work (Employment/Business)</option>
                            <option value="Family Reunification">Family Reunification</option>
                            <option value="Transit">Transit Through Canada</option>
                        </select>
                        <span class="error-message">Select a valid travel purpose.</span>
                    </div>
                    
                    <div class="form-group">
                        <label for="arrival_date">Intended Arrival Date <span class="required">*</span></label>
                        <input type="date" id="arrival_date" name="arrival_date" required>
                        <span class="error-message">Please select a valid future arrival date.</span>
                    </div>
                    
                    <div class="form-group">
                        <label for="length_of_stay">Intended Length of Stay <span class="required">*</span></label>
                        <select id="length_of_stay" name="length_of_stay" required>
                            <option value="" disabled selected>Select Duration</option>
                            <option value="Less than 1 month">Less than 1 month</option>
                            <option value="1 to 3 months">1 to 3 months</option>
                            <option value="3 to 6 months">3 to 6 months</option>
                            <option value="More than 6 months">More than 6 months</option>
                        </select>
                        <span class="error-message">Select intended duration of stay.</span>
                    </div>
                    
                    <div class="form-group full-width checkbox-group" style="margin-top: 15px;">
                        <input type="checkbox" id="declaration" name="declaration" required>
                        <label for="declaration">
                            I hereby declare that all information provided in my applicant profile and this application is true, complete, and accurate. I authorize the merging of my registered profile data with this submission. <span class="required">*</span>
                        </label>
                    </div>
                    <div class="form-group full-width has-error" id="declarationErrorContainer" style="display:none;">
                        <span class="error-message" style="display:block;">You must agree to the declaration before submitting.</span>
                    </div>
                </div>

                <div class="button-container" style="margin-top: 25px;">
                    <button type="submit" class="btn btn-submit" style="width: 100%;">
                        Submit Official Application
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        document.getElementById('visaForm').addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = this.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                const formGroup = field.closest('.form-group');
                
                if (field.type === 'checkbox') {
                    if (!field.checked) {
                        isValid = false;
                        document.getElementById('declarationErrorContainer').style.display = 'block';
                    } else {
                        document.getElementById('declarationErrorContainer').style.display = 'none';
                    }
                } else if (!field.value || field.value.trim() === '') {
                    isValid = false;
                    formGroup.classList.add('has-error');
                } else {
                    formGroup.classList.remove('has-error');
                    
                    if (field.id === 'arrival_date') {
                        const arrivalDate = new Date(field.value);
                        const today = new Date();
                        today.setHours(0,0,0,0);
                        if (arrivalDate < today) {
                            isValid = false;
                            formGroup.classList.add('has-error');
                        }
                    }
                }
            });

            if (!isValid) {
                e.preventDefault();
            }
        });

        document.querySelectorAll('input, select').forEach(field => {
            field.addEventListener('input', function() {
                const formGroup = this.closest('.form-group');
                if (formGroup && formGroup.classList.contains('has-error')) {
                    formGroup.classList.remove('has-error');
                }
            });
            field.addEventListener('change', function() {
                const formGroup = this.closest('.form-group');
                if (formGroup && formGroup.classList.contains('has-error')) {
                    formGroup.classList.remove('has-error');
                }
            });
        });
    </script>
</body>
</html>
