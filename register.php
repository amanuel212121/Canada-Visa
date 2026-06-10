<?php
require_once "db_connect.php";
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize all incoming fields
    $data = [
        'username' => trim($_POST["username"] ?? ''),
        'email' => trim($_POST["email"] ?? ''),
        'password' => $_POST["password"] ?? '',
        'first_name' => trim($_POST["first_name"] ?? ''),
        'last_name' => trim($_POST["last_name"] ?? ''),
        'dob' => trim($_POST["dob"] ?? ''),
        'gender' => trim($_POST["gender"] ?? ''),
        'country_of_birth' => trim($_POST["country_of_birth"] ?? ''),
        'nationality' => trim($_POST["nationality"] ?? ''),
        'passport_number' => trim($_POST["passport_number"] ?? ''),
        'passport_issue_date' => trim($_POST["passport_issue_date"] ?? ''),
        'passport_expiry_date' => trim($_POST["passport_expiry_date"] ?? ''),
        'phone' => trim($_POST["phone"] ?? ''),
        'address' => trim($_POST["address"] ?? '')
    ];

    // Basic validation
    if (in_array('', $data, true)) {
        $error = "All fields are required to complete your profile.";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($data['password']) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        try {
            // Check username & email uniqueness
            $checkUser = $conn->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
            $checkUser->execute([':username' => $data['username'], ':email' => $data['email']]);
            if ($checkUser->fetch()) {
                $error = "Username or Email is already registered.";
            } else {
                // Insert full profile
                $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (
                            username, password, email, first_name, last_name, dob, gender, 
                            country_of_birth, nationality, passport_number, passport_issue_date, 
                            passport_expiry_date, phone, address, role
                        ) VALUES (
                            :username, :password, :email, :first_name, :last_name, :dob, :gender, 
                            :country_of_birth, :nationality, :passport_number, :passport_issue_date, 
                            :passport_expiry_date, :phone, :address, 'user'
                        )";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':username' => $data['username'],
                    ':password' => $hashedPassword,
                    ':email' => $data['email'],
                    ':first_name' => $data['first_name'],
                    ':last_name' => $data['last_name'],
                    ':dob' => $data['dob'],
                    ':gender' => $data['gender'],
                    ':country_of_birth' => $data['country_of_birth'],
                    ':nationality' => $data['nationality'],
                    ':passport_number' => $data['passport_number'],
                    ':passport_issue_date' => $data['passport_issue_date'],
                    ':passport_expiry_date' => $data['passport_expiry_date'],
                    ':phone' => $data['phone'],
                    ':address' => $data['address']
                ]);
                
                $success = "Profile registration successful! Redirecting to login...";
                header("Refresh: 2; URL=login.php?registered=1");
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
    <title>Applicant Registration - Online Portal</title>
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
            <a href="login.php" class="nav-item">Log In</a>
            <a href="register.php" class="nav-item btn-outline active">Register Profile</a>
        </div>
    </header>

    <main class="form-card" style="margin-top: 20px;">
        <div class="card-top-bar"></div>
        
        <div class="card-body">
            <div class="auth-header" style="margin-bottom: 40px;">
                <h2>Applicant Profile Setup</h2>
                <p>Register your full passport and contact details once to enable lightning-fast visa applications.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div style="background-color: #fef2f2; border: 1px solid #fee2e2; border-radius: var(--border-radius-md); padding: 16px; margin-bottom: 25px; color: var(--error-color); font-size: 0.9rem; text-align: center;">
                    ✕ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div style="background-color: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: var(--border-radius-md); padding: 16px; margin-bottom: 25px; color: var(--success-color); font-size: 0.9rem; text-align: center;">
                    ✓ <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <!-- Progress Stepper -->
            <div class="stepper">
                <div class="step-progress-bar" id="progressBar"></div>
                
                <div class="step-item active" id="stepIndicator1">
                    <div class="step-circle">1</div>
                    <div class="step-label">Account Setup</div>
                </div>
                
                <div class="step-item" id="stepIndicator2">
                    <div class="step-circle">2</div>
                    <div class="step-label">Personal Profile</div>
                </div>
                
                <div class="step-item" id="stepIndicator3">
                    <div class="step-circle">3</div>
                    <div class="step-label">Passport & Contact</div>
                </div>
            </div>

            <form action="register.php" method="POST" id="registerForm" novalidate>
                
                <!-- STEP 1: Account Setup -->
                <div class="form-step active" id="step1">
                    <h2 class="step-title">Account Credentials</h2>
                    
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="username">Portal Username <span class="required">*</span></label>
                            <input type="text" id="username" name="username" placeholder="Choose a unique username" required>
                            <span class="error-message">Username is required.</span>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="email">Primary Email Address <span class="required">*</span></label>
                            <input type="email" id="email" name="email" placeholder="example@email.com" required>
                            <span class="error-message">Valid email address is required.</span>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="password">Account Password <span class="required">*</span></label>
                            <input type="password" id="password" name="password" placeholder="Min. 6 characters" required>
                            <span class="error-message">Password (at least 6 characters) is required.</span>
                        </div>
                    </div>

                    <div class="button-container single-btn">
                        <button type="button" class="btn btn-primary" onclick="nextStep(1)">
                            Next Step
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor">
                                <path d="M4,11V13H16L10.5,18.5L11.92,19.92L19.84,12L11.92,4.08L10.5,5.5L16,11H4Z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- STEP 2: Personal Profile Details -->
                <div class="form-step" id="step2">
                    <h2 class="step-title">Personal Profile Details</h2>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="first_name">Given Name(s) / First Name <span class="required">*</span></label>
                            <input type="text" id="first_name" name="first_name" placeholder="As shown in passport" required>
                            <span class="error-message">First name is required.</span>
                        </div>
                        
                        <div class="form-group">
                            <label for="last_name">Surname / Family Name <span class="required">*</span></label>
                            <input type="text" id="last_name" name="last_name" placeholder="As shown in passport" required>
                            <span class="error-message">Last name is required.</span>
                        </div>
                        
                        <div class="form-group">
                            <label for="dob">Date of Birth <span class="required">*</span></label>
                            <input type="date" id="dob" name="dob" required>
                            <span class="error-message">Please provide a valid past date of birth.</span>
                        </div>
                        
                        <div class="form-group">
                            <label for="gender">Gender <span class="required">*</span></label>
                            <select id="gender" name="gender" required>
                                <option value="" disabled selected>Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other / X</option>
                            </select>
                            <span class="error-message">Please select your gender.</span>
                        </div>
                        
                        <div class="form-group">
                            <label for="country_of_birth">Country of Birth <span class="required">*</span></label>
                            <input type="text" id="country_of_birth" name="country_of_birth" placeholder="e.g. Ethiopia" required>
                            <span class="error-message">Country of birth is required.</span>
                        </div>
                        
                        <div class="form-group">
                            <label for="nationality">Current Nationality <span class="required">*</span></label>
                            <input type="text" id="nationality" name="nationality" placeholder="e.g. Ethiopian" required>
                            <span class="error-message">Current nationality is required.</span>
                        </div>
                    </div>

                    <div class="button-container">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(2)">
                            Back
                        </button>
                        <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                            Next Step
                        </button>
                    </div>
                </div>

                <!-- STEP 3: Passport & Contact -->
                <div class="form-step" id="step3">
                    <h2 class="step-title">Travel Document & Contacts</h2>
                    
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="passport_number">Passport Number <span class="required">*</span></label>
                            <input type="text" id="passport_number" name="passport_number" placeholder="Enter passport number" required>
                            <span class="error-message">Enter a valid passport number.</span>
                        </div>
                        
                        <div class="form-group">
                            <label for="passport_issue_date">Passport Issue Date <span class="required">*</span></label>
                            <input type="date" id="passport_issue_date" name="passport_issue_date" required>
                            <span class="error-message">Please provide a valid past issue date.</span>
                        </div>
                        
                        <div class="form-group">
                            <label for="passport_expiry_date">Passport Expiry Date <span class="required">*</span></label>
                            <input type="date" id="passport_expiry_date" name="passport_expiry_date" required>
                            <span class="error-message">Passport must be valid and not expired.</span>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="phone">Primary Phone Number <span class="required">*</span></label>
                            <input type="tel" id="phone" name="phone" placeholder="e.g. +251..." required>
                            <span class="error-message">Enter a valid phone number.</span>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="address">Permanent Residential Address <span class="required">*</span></label>
                            <textarea id="address" name="address" placeholder="Street Address, City, Country" required></textarea>
                            <span class="error-message">Residential address is required.</span>
                        </div>
                    </div>

                    <div class="button-container">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(3)">
                            Back
                        </button>
                        <button type="submit" class="btn btn-submit">
                            Register Profile
                        </button>
                    </div>
                </div>

            </form>
            
            <div class="auth-footer" style="margin-top: 35px; border-top: 1px solid var(--border-color); padding-top: 20px;">
                Already have an applicant profile? <a href="login.php">Log In here</a>
            </div>
        </div>
    </main>

    <script>
        // Setup Progress Stepper Bar Width
        function updateProgress(step) {
            const progressBar = document.getElementById('progressBar');
            const percent = ((step - 1) / 2) * 100;
            progressBar.style.width = percent + '%';
        }

        function validateStep(step) {
            let isValid = true;
            const stepContainer = document.getElementById('step' + step);
            const requiredFields = stepContainer.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                const formGroup = field.closest('.form-group');
                
                if (!field.value || field.value.trim() === '') {
                    isValid = false;
                    formGroup.classList.add('has-error');
                } else {
                    formGroup.classList.remove('has-error');
                    
                    if (field.type === 'email') {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(field.value)) {
                            isValid = false;
                            formGroup.classList.add('has-error');
                        }
                    }
                    if (field.id === 'password' && field.value.length < 6) {
                        isValid = false;
                        formGroup.classList.add('has-error');
                    }
                    if (field.id === 'dob' || field.id === 'passport_issue_date') {
                        if (new Date(field.value) >= new Date()) {
                            isValid = false;
                            formGroup.classList.add('has-error');
                        }
                    }
                    if (field.id === 'passport_expiry_date') {
                        if (new Date(field.value) <= new Date()) {
                            isValid = false;
                            formGroup.classList.add('has-error');
                        }
                    }
                }
            });

            return isValid;
        }

        // Live validation clearing
        document.querySelectorAll('input, select, textarea').forEach(field => {
            field.addEventListener('input', function() {
                const formGroup = this.closest('.form-group');
                if (formGroup && formGroup.classList.contains('has-error')) {
                    formGroup.classList.remove('has-error');
                }
            });
        });

        // Navigation Controllers
        function nextStep(currentStep) {
            if (validateStep(currentStep)) {
                document.getElementById('step' + currentStep).classList.remove('active');
                document.getElementById('stepIndicator' + currentStep).classList.add('completed');
                document.getElementById('stepIndicator' + currentStep).classList.remove('active');
                
                const nextStepIndex = currentStep + 1;
                document.getElementById('step' + nextStepIndex).classList.add('active');
                document.getElementById('stepIndicator' + nextStepIndex).classList.add('active');
                
                updateProgress(nextStepIndex);
                window.scrollTo(0, 0);
            }
        }

        function prevStep(currentStep) {
            document.getElementById('step' + currentStep).classList.remove('active');
            document.getElementById('stepIndicator' + currentStep).classList.remove('active');
            
            const prevStepIndex = currentStep - 1;
            document.getElementById('step' + prevStepIndex).classList.add('active');
            document.getElementById('stepIndicator' + prevStepIndex).classList.remove('completed');
            document.getElementById('stepIndicator' + prevStepIndex).classList.add('active');
            
            updateProgress(prevStepIndex);
            window.scrollTo(0, 0);
        }

        document.getElementById('registerForm').addEventListener('submit', function(e) {
            if (!validateStep(3)) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
