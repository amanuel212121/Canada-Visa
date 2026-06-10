<?php
// Database Configuration
$host = "localhost";
$username = "root";
$password = "";
$dbname = "visa_canada";

try {
    // 1. Initial connection to MySQL server (without selecting database)
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // 2. Create database if it doesn't exist
    $sql_db = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    $pdo->exec($sql_db);

    // 3. Connect specifically to the created database
    $pdoQuery = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $conn = new PDO($pdoQuery, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 4. Create table if it doesn't exist
    $sql_table = "CREATE TABLE IF NOT EXISTS `applications` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `tracking_id` VARCHAR(50) UNIQUE NOT NULL,
        `first_name` VARCHAR(100) NOT NULL,
        `last_name` VARCHAR(100) NOT NULL,
        `dob` DATE NOT NULL,
        `gender` VARCHAR(20) NOT NULL,
        `country_of_birth` VARCHAR(100) NOT NULL,
        `nationality` VARCHAR(100) NOT NULL,
        `passport_number` VARCHAR(50) NOT NULL,
        `passport_issue_date` DATE NOT NULL,
        `passport_expiry_date` DATE NOT NULL,
        `email` VARCHAR(150) NOT NULL,
        `phone` VARCHAR(50) NOT NULL,
        `address` TEXT NOT NULL,
        `purpose` VARCHAR(100) NOT NULL,
        `arrival_date` DATE NOT NULL,
        `length_of_stay` VARCHAR(50) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    
    $conn->exec($sql_table);

    // 5. Auto-migrate schema (Adds new columns if they do not exist)
    try {
        $conn->exec("ALTER TABLE `users` CHANGE COLUMN `full_name` `first_name` VARCHAR(100) NOT NULL");
        $conn->exec("ALTER TABLE `users` ADD COLUMN `last_name` VARCHAR(100) DEFAULT '' AFTER `first_name`");
        $conn->exec("ALTER TABLE `users` ADD COLUMN `dob` DATE AFTER `last_name`");
        $conn->exec("ALTER TABLE `users` ADD COLUMN `gender` VARCHAR(20) AFTER `dob`");
        $conn->exec("ALTER TABLE `users` ADD COLUMN `country_of_birth` VARCHAR(100) AFTER `gender`");
        $conn->exec("ALTER TABLE `users` ADD COLUMN `nationality` VARCHAR(100) AFTER `country_of_birth`");
        $conn->exec("ALTER TABLE `users` ADD COLUMN `passport_number` VARCHAR(50) AFTER `nationality`");
        $conn->exec("ALTER TABLE `users` ADD COLUMN `passport_issue_date` DATE AFTER `passport_number`");
        $conn->exec("ALTER TABLE `users` ADD COLUMN `passport_expiry_date` DATE AFTER `passport_issue_date`");
        $conn->exec("ALTER TABLE `users` ADD COLUMN `phone` VARCHAR(50) AFTER `passport_expiry_date`");
        $conn->exec("ALTER TABLE `users` ADD COLUMN `address` TEXT AFTER `phone`");
        $conn->exec("ALTER TABLE `users` ADD COLUMN `reset_token` VARCHAR(64) DEFAULT NULL AFTER `address`");
        $conn->exec("ALTER TABLE `users` ADD COLUMN `reset_expires` DATETIME DEFAULT NULL AFTER `reset_token`");
    } catch (PDOException $e) {
        // Migration might fail if columns already exist, which is expected.
    }

    // 5b. Create users table (For completely fresh installations)
    $sql_users = "CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) UNIQUE NOT NULL,
        `password` VARCHAR(255) NOT NULL,
        `email` VARCHAR(150) UNIQUE NOT NULL,
        `first_name` VARCHAR(100) NOT NULL,
        `last_name` VARCHAR(100) DEFAULT '',
        `dob` DATE,
        `gender` VARCHAR(20),
        `country_of_birth` VARCHAR(100),
        `nationality` VARCHAR(100),
        `passport_number` VARCHAR(50),
        `passport_issue_date` DATE,
        `passport_expiry_date` DATE,
        `phone` VARCHAR(50),
        `address` TEXT,
        `reset_token` VARCHAR(64) DEFAULT NULL,
        `reset_expires` DATETIME DEFAULT NULL,
        `role` VARCHAR(20) DEFAULT 'user',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $conn->exec($sql_users);

    // 6. Create messages table
    $sql_messages = "CREATE TABLE IF NOT EXISTS `messages` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT DEFAULT NULL,
        `sender_id` INT NOT NULL,
        `message_text` TEXT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $conn->exec($sql_messages);

    // 7. Seed Demo users (if they don't exist)
    $checkAdmin = $conn->query("SELECT id FROM users WHERE username = 'admin'")->fetch();
    if (!$checkAdmin) {
        $adminPass = password_hash('admin', PASSWORD_DEFAULT);
        $conn->exec("INSERT INTO users (username, password, email, first_name, last_name, role) VALUES ('admin', '$adminPass', 'admin@visa.gov.ca', 'System', 'Administrator', 'admin')");
    }

    $checkUser = $conn->query("SELECT id FROM users WHERE username = 'user'")->fetch();
    if (!$checkUser) {
        $userPass = password_hash('user', PASSWORD_DEFAULT);
        $conn->exec("INSERT INTO users (username, password, email, first_name, last_name, role) VALUES ('user', '$userPass', 'john.doe@email.com', 'John', 'Doe', 'user')");
    }

    // 8. Seed Demo Messages (if table is empty)
    $msgCount = $conn->query("SELECT COUNT(*) FROM messages")->fetchColumn();
    if ($msgCount == 0) {
        $adminId = $conn->query("SELECT id FROM users WHERE username = 'admin'")->fetchColumn();
        $userId = $conn->query("SELECT id FROM users WHERE username = 'user'")->fetchColumn();

        if ($adminId && $userId) {
            // Seeding broadcast message (for everyone)
            $stmt = $conn->prepare("INSERT INTO messages (user_id, sender_id, message_text) VALUES (NULL, :sender, :text)");
            $stmt->execute([
                ':sender' => $adminId,
                ':text' => "Welcome to the official Electronic Travel Authorization portal. All applications submitted today will be processed within the standard 24-hour cycle. Please ensure your passport scans are clear before submission."
            ]);

            // Seeding private message to john doe
            $stmt = $conn->prepare("INSERT INTO messages (user_id, sender_id, message_text) VALUES (:user, :sender, :text)");
            $stmt->execute([
                ':user' => $userId,
                ':sender' => $adminId,
                ':text' => "Dear John, we noticed you started drafting a student visa application. Please remember to upload your DLI acceptance letter once requested."
            ]);
        }
    }

} catch (PDOException $e) {
    die("Database Connection / Setup Failed: " . $e->getMessage());
}
?>
