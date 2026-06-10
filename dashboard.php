<?php
session_start();
require_once "db_connect.php";

// Redirect if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION["user_id"];
$username = $_SESSION["username"];
$fullName = $_SESSION["full_name"];
$userRole = $_SESSION["role"];

$error = "";
$success = "";

// Handle message sending (Admin only)
if ($_SERVER["REQUEST_METHOD"] === "POST" && $userRole === 'admin' && isset($_POST["action"])) {

    // SEND new message
    if ($_POST["action"] === "send_message") {
        $recipient = trim($_POST["recipient"]);
        $messageText = trim($_POST["message_text"]);
        if (empty($messageText)) {
            $error = "Message content cannot be empty.";
        } else {
            try {
                $targetUserId = ($recipient === 'global') ? null : (int)$recipient;
                $stmt = $conn->prepare("INSERT INTO messages (user_id, sender_id, message_text) VALUES (:user_id, :sender_id, :message_text)");
                $stmt->execute([':user_id' => $targetUserId, ':sender_id' => $userId, ':message_text' => $messageText]);
                $success = "✓ Message sent successfully!";
            } catch (PDOException $e) {
                $error = "Failed to send message: " . $e->getMessage();
            }
        }
    }

    // DELETE a message
    if ($_POST["action"] === "delete_message" && !empty($_POST["msg_id"])) {
        $msgId = (int)$_POST["msg_id"];
        try {
            // Only delete messages sent by this admin
            $stmt = $conn->prepare("DELETE FROM messages WHERE id = :id AND sender_id = :sender_id");
            $stmt->execute([':id' => $msgId, ':sender_id' => $userId]);
            $success = "✓ Message deleted successfully!";
        } catch (PDOException $e) {
            $error = "Failed to delete: " . $e->getMessage();
        }
    }

    // EDIT a message
    if ($_POST["action"] === "edit_message" && !empty($_POST["msg_id"]) && !empty($_POST["new_text"])) {
        $msgId  = (int)$_POST["msg_id"];
        $newText = trim($_POST["new_text"]);
        try {
            // Only edit messages sent by this admin
            $stmt = $conn->prepare("UPDATE messages SET message_text = :text WHERE id = :id AND sender_id = :sender_id");
            $stmt->execute([':text' => $newText, ':id' => $msgId, ':sender_id' => $userId]);
            $success = "✓ Message updated successfully!";
        } catch (PDOException $e) {
            $error = "Failed to update: " . $e->getMessage();
        }
    }

    // DELETE a user account (Admin only — cannot delete self)
    if ($_POST["action"] === "delete_user" && !empty($_POST["target_user_id"])) {
        $targetId = (int)$_POST["target_user_id"];
        if ($targetId === $userId) {
            $error = "You cannot delete your own account.";
        } else {
            try {
                // Delete their messages first (FK safety)
                $conn->prepare("DELETE FROM messages WHERE user_id = :id OR sender_id = :id2")->execute([':id' => $targetId, ':id2' => $targetId]);
                // Delete the user
                $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
                $stmt->execute([':id' => $targetId]);
                $success = "✓ User account deleted successfully.";
            } catch (PDOException $e) {
                $error = "Failed to delete user: " . $e->getMessage();
            }
        }
    }
}

// Fetch data based on roles
$broadcasts = [];
$inbox = [];
$myApplications = [];
$usersList = [];
$sentMessages = [];

try {
    if ($userRole === 'admin') {
        // Fetch users to populate recipient dropdown and directory list (excluding the admin themselves)
        $usersList = $conn->query("SELECT id, username, email, CONCAT(first_name, ' ', last_name) AS full_name, role, created_at FROM users WHERE id != $userId ORDER BY id DESC")->fetchAll();

        // Fetch sent messages log
        $stmt = $conn->prepare("
            SELECT m.*, CONCAT(u.first_name, ' ', u.last_name) AS recipient_name 
            FROM messages m 
            LEFT JOIN users u ON m.user_id = u.id 
            WHERE m.sender_id = :admin_id 
            ORDER BY m.created_at DESC 
            LIMIT 10
        ");
        $stmt->execute([':admin_id' => $userId]);
        $sentMessages = $stmt->fetchAll();
    } else {
        // Fetch broadcast messages (global announcements)
        $broadcasts = $conn->query("SELECT * FROM messages WHERE user_id IS NULL ORDER BY created_at DESC")->fetchAll();

        // Fetch private messages sent to this user
        $stmt = $conn->prepare("SELECT * FROM messages WHERE user_id = :user_id ORDER BY created_at DESC");
        $stmt->execute([':user_id' => $userId]);
        $inbox = $stmt->fetchAll();

        // Fetch applicant details to lookup applications (using email matching)
        $userEmail = $conn->query("SELECT email FROM users WHERE id = $userId")->fetchColumn();
        if ($userEmail) {
            $stmt = $conn->prepare("SELECT id, tracking_id, purpose, arrival_date, length_of_stay, created_at AS submission_date FROM applications WHERE email = :email ORDER BY id DESC");
            $stmt->execute([':email' => $userEmail]);
            $myApplications = $stmt->fetchAll();
        }
    }
} catch (PDOException $e) {
    $error = "Error loading database dashboard contents: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Canada Visa Portal</title>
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
            <a href="apply.php" class="nav-item">Apply online</a>
            <a href="dashboard.php" class="nav-item active">My Dashboard</a>
            <a href="logout.php" class="nav-item btn-outline">Log Out</a>
        </div>
    </header>

    <main class="dashboard-container" style="animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);">
        
        <!-- Welcome User Bar -->
        <section class="dashboard-user-bar">
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($fullName, 0, 1)); ?>
                </div>
                <div class="user-text">
                    <h3>Welcome back, <?php echo htmlspecialchars($fullName); ?>!</h3>
                    <p>Logged in as: <strong><?php echo htmlspecialchars($username); ?></strong>
                        <span class="badge-role <?php echo $userRole; ?>">
                            <?php echo $userRole; ?>
                        </span>
                    </p>
                </div>
            </div>
            <div>
                <a href="logout.php" class="btn btn-secondary" style="padding: 8px 16px; font-size: 0.85rem;">
                    Sign Out
                </a>
            </div>
        </section>

        <?php if (!empty($error)): ?>
            <div style="background-color: #fef2f2; border: 1px solid #fee2e2; border-radius: var(--border-radius-md); padding: 12px; margin-bottom: 20px; color: var(--error-color); font-size: 0.88rem; text-align: center;">
                ✕ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div style="background-color: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: var(--border-radius-md); padding: 12px; margin-bottom: 20px; color: var(--success-color); font-size: 0.88rem; text-align: center;">
                ✓ <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <!-- Two Column Layout -->
        <div class="dashboard-layout">
            
            <!-- LEFT COLUMN: Messaging / Inbox boards -->
            <div style="display: flex; flex-direction: column; gap: 30px;">
                
                <?php if ($userRole === 'user'): ?>
                    <!-- Private messages board -->
                    <div class="portal-card">
                        <div class="card-top-bar" style="background: var(--primary-red);"></div>
                        <div class="card-body">
                            <h3 class="section-title">My Inbox (Direct Messages)</h3>
                            
                            <div class="message-board">
                                <?php if (empty($inbox)): ?>
                                    <div class="no-messages">
                                        No private correspondence from your visa officer.
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($inbox as $msg): ?>
                                        <div class="message-card private">
                                            <div class="msg-header">
                                                <span class="msg-tag">Direct Notice</span>
                                                <span class="msg-date"><?php echo date("M d, Y - H:i", strtotime($msg['created_at'])); ?></span>
                                            </div>
                                            <div class="msg-body">
                                                <?php echo nl2br(htmlspecialchars($msg['message_text'])); ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Broadcast announcements board -->
                    <div class="portal-card">
                        <div class="card-top-bar" style="background: var(--accent-gold);"></div>
                        <div class="card-body">
                            <h3 class="section-title">Global Board announcements</h3>
                            
                            <div class="message-board">
                                <?php if (empty($broadcasts)): ?>
                                    <div class="no-messages">
                                        No announcements published.
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($broadcasts as $msg): ?>
                                        <div class="message-card broadcast">
                                            <div class="msg-header">
                                                <span class="msg-tag">Announcement</span>
                                                <span class="msg-date"><?php echo date("M d, Y - H:i", strtotime($msg['created_at'])); ?></span>
                                            </div>
                                            <div class="msg-body">
                                                <?php echo nl2br(htmlspecialchars($msg['message_text'])); ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                
                <?php else: ?>
                    <!-- Admin view: Recent Outbound Messages -->
                    <div class="portal-card">
                        <div class="card-top-bar" style="background: var(--primary-red);"></div>
                        <div class="card-body">
                            <h3 class="section-title">Recent Sent Messages Log</h3>
                            
                            <div class="message-board">
                                <?php if (empty($sentMessages)): ?>
                                    <div class="no-messages">
                                        No messages sent yet. Use the dispatch form on the right.
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($sentMessages as $msg): ?>
                                        <div class="message-card <?php echo is_null($msg['user_id']) ? 'broadcast' : 'private'; ?>" id="msgCard<?php echo $msg['id']; ?>">
                                            <div class="msg-header">
                                                <span class="msg-tag">
                                                    <?php echo is_null($msg['user_id']) ? '📢 Global Broadcast' : '👤 To: ' . htmlspecialchars($msg['recipient_name']); ?>
                                                </span>
                                                <span class="msg-date"><?php echo date("M d, Y - H:i", strtotime($msg['created_at'])); ?></span>
                                            </div>
                                            <div class="msg-body" id="msgBody<?php echo $msg['id']; ?>">
                                                <?php echo nl2br(htmlspecialchars($msg['message_text'])); ?>
                                            </div>
                                            <!-- Admin Action Buttons -->
                                            <div class="msg-actions">
                                                <button class="msg-btn edit-btn" onclick="openEditModal(<?php echo $msg['id']; ?>, <?php echo json_encode($msg['message_text']); ?>)">
                                                    ✏️ Edit
                                                </button>
                                                <form method="POST" action="dashboard.php" style="display:inline;" onsubmit="return confirm('Delete this message?');">
                                                    <input type="hidden" name="action" value="delete_message">
                                                    <input type="hidden" name="msg_id" value="<?php echo $msg['id']; ?>">
                                                    <button type="submit" class="msg-btn delete-btn">🗑️ Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Admin view: Registered Users Directory -->
                    <div class="portal-card">
                        <div class="card-top-bar" style="background: var(--text-main);"></div>
                        <div class="card-body">
                            <h3 class="section-title">Registered Portal Users</h3>
                            
                            <div class="admin-table-container">
                                <table class="user-table">
                                    <thead>
                                        <tr>
                                            <th>Full Name</th>
                                            <th>Username</th>
                                            <th>Email Address</th>
                                            <th>Role</th>
                                            <th>Join Date</th>
                                            <th style="text-align:center;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($usersList)): ?>
                                            <tr>
                                                <td colspan="6" style="text-align: center;">No registered users found.</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($usersList as $usr): ?>
                                                <tr>
                                                    <td><strong><?php echo htmlspecialchars($usr['full_name']); ?></strong></td>
                                                    <td><?php echo htmlspecialchars($usr['username']); ?></td>
                                                    <td><?php echo htmlspecialchars($usr['email']); ?></td>
                                                    <td>
                                                        <span class="badge-role <?php echo $usr['role']; ?>" style="font-size:0.7rem;"><?php echo $usr['role']; ?></span>
                                                    </td>
                                                    <td><?php echo date("Y-m-d", strtotime($usr['created_at'])); ?></td>
                                                    <td style="text-align:center;">
                                                        <form method="POST" action="dashboard.php" onsubmit="return confirm('Delete <?php echo htmlspecialchars($usr['username']); ?>? This action cannot be undone.');">
                                                            <input type="hidden" name="action" value="delete_user">
                                                            <input type="hidden" name="target_user_id" value="<?php echo $usr['id']; ?>">
                                                            <button type="submit" class="msg-btn delete-btn" style="white-space:nowrap;">🗑️ Delete</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- RIGHT COLUMN: Actions, applications, or Admin composer -->
            <div style="display: flex; flex-direction: column; gap: 30px;">
                
                <?php if ($userRole === 'user'): ?>
                    <!-- Quick action Card -->
                    <div class="portal-card">
                        <div class="card-top-bar" style="background: linear-gradient(90deg, var(--primary-red), var(--accent-gold));"></div>
                        <div class="card-body" style="text-align: center; padding: 30px 20px;">
                            <h4 style="font-family: 'Outfit', sans-serif; font-size: 1.15rem; margin-bottom: 12px; color: var(--text-main);">Need a travel visa?</h4>
                            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 20px;">Fill out the Electronic Travel Authorization (eTA) questionnaire online.</p>
                            <a href="apply.php" class="btn btn-primary" style="width: 100%;">
                                Start Visa Application
                            </a>
                        </div>
                    </div>

                    <!-- Past Application tracking list -->
                    <div class="portal-card">
                        <div class="card-top-bar" style="background: var(--text-main);"></div>
                        <div class="card-body">
                            <h4 class="section-title" style="font-size: 1.1rem; margin-bottom: 20px;">My Applications</h4>
                            
                            <?php if (empty($myApplications)): ?>
                                <p style="font-size: 0.85rem; color: var(--text-muted); text-align: center; padding: 20px 0;">
                                    No visa applications found registered under your account email.
                                </p>
                            <?php else: ?>
                                <div style="display: flex; flex-direction: column; gap: 15px;">
                                    <?php foreach ($myApplications as $app): ?>
                                        <div style="border: 1px solid var(--border-color); border-radius: var(--border-radius-sm); padding: 12px; background-color: #fafbfc;">
                                            <div style="display: flex; justify-content: space-between; font-size: 0.75rem; margin-bottom: 5px;">
                                                <span style="font-weight: 700; color: var(--primary-dark-red);"><?php echo htmlspecialchars($app['tracking_id']); ?></span>
                                                <span style="color: var(--text-muted);"><?php echo date("Y-m-d", strtotime($app['submission_date'])); ?></span>
                                            </div>
                                            <div style="font-size: 0.85rem; font-weight: 600; color: var(--text-main); margin-bottom: 8px;">
                                                <?php echo htmlspecialchars($app['purpose']); ?>
                                            </div>
                                            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.75rem; color: var(--text-muted);">
                                                <span>Stay: <?php echo htmlspecialchars($app['length_of_stay']); ?></span>
                                                <span style="background-color: rgba(16, 185, 129, 0.1); color: var(--success-color); padding: 2px 6px; border-radius: 4px; font-weight: 700;">Received</span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- Admin view: Message Dispatch Composer -->
                    <div class="portal-card">
                        <div class="card-top-bar" style="background: var(--accent-gold);"></div>
                        <div class="card-body">
                            <h4 class="section-title" style="font-size: 1.1rem; margin-bottom: 20px;">Compose Message</h4>
                            
                            <form action="dashboard.php" method="POST">
                                <input type="hidden" name="action" value="send_message">
                                
                                <div class="form-group" style="margin-bottom: 15px;">
                                    <label for="recipient">Recipient Target</label>
                                    <select id="recipient" name="recipient" required>
                                        <option value="global">Everyone (Global Announcement)</option>
                                        <optgroup label="Direct Message Recipient">
                                            <?php foreach ($usersList as $usr): ?>
                                                <option value="<?php echo $usr['id']; ?>">
                                                    <?php echo htmlspecialchars($usr['full_name'] . ' (' . $usr['username'] . ')'); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </optgroup>
                                    </select>
                                </div>

                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label for="message_text">Message Content</label>
                                    <textarea id="message_text" name="message_text" placeholder="Write announcement bulletin or private instructions here..." style="min-height: 120px;" required></textarea>
                                </div>

                                <button type="submit" class="btn btn-submit" style="width: 100%;">
                                    Send Notification
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <!-- Footer -->
        <footer style="text-align: center; color: var(--text-muted); font-size: 0.82rem; line-height: 1.6; padding: 40px 0 20px;">
            <p>© 2026 Government of Canada - Immigration Portal Simulator.</p>
            <p style="margin-top: 5px;">Created for educational demo demonstration. All rights reserved.</p>
        </footer>

    </main>

    <!-- ===== EDIT MESSAGE MODAL ===== -->
    <div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.55); z-index:9999; align-items:center; justify-content:center;">
        <div style="background:#fff; border-radius: var(--border-radius-lg); box-shadow: 0 25px 60px rgba(0,0,0,0.2); width: 90%; max-width: 520px; overflow: hidden; animation: fadeInUp 0.3s cubic-bezier(0.16,1,0.3,1);">
            
            <!-- Modal Header -->
            <div style="background: linear-gradient(135deg, var(--primary-red), var(--primary-dark-red)); padding: 22px 28px; color: white; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin:0; font-family:'Outfit',sans-serif; font-size:1.1rem;">✏️ Edit Message</h3>
                <button onclick="closeEditModal()" style="background:none; border:none; color:rgba(255,255,255,0.8); font-size:1.4rem; cursor:pointer; line-height:1;">&times;</button>
            </div>

            <!-- Modal Body -->
            <form method="POST" action="dashboard.php" id="editForm">
                <input type="hidden" name="action" value="edit_message">
                <input type="hidden" name="msg_id" id="editMsgId">
                <div style="padding: 28px;">
                    <label style="font-size:0.85rem; font-weight:600; color:var(--text-main); display:block; margin-bottom:8px;">Message Content</label>
                    <textarea id="editMsgText" name="new_text" style="width:100%; min-height:140px; border:2px solid var(--border-color); border-radius:var(--border-radius-md); padding:14px; font-family:'Inter',sans-serif; font-size:0.9rem; color:var(--text-main); resize:vertical; transition:var(--transition);" required></textarea>
                </div>
                <div style="padding: 0 28px 24px; display:flex; gap:12px; justify-content:flex-end;">
                    <button type="button" onclick="closeEditModal()" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-submit">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
    <!-- ===== END MODAL ===== -->

    <style>
        /* Admin message action buttons */
        .msg-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px solid rgba(0,0,0,0.06);
        }
        .msg-btn {
            font-size: 0.78rem;
            font-weight: 600;
            padding: 5px 14px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: 'Inter', sans-serif;
        }
        .edit-btn {
            background: rgba(197,160,89,0.12);
            color: #8a6800;
            border: 1px solid rgba(197,160,89,0.3);
        }
        .edit-btn:hover {
            background: rgba(197,160,89,0.25);
            transform: translateY(-1px);
        }
        .delete-btn {
            background: rgba(239,68,68,0.08);
            color: var(--error-color);
            border: 1px solid rgba(239,68,68,0.2);
        }
        .delete-btn:hover {
            background: rgba(239,68,68,0.18);
            transform: translateY(-1px);
        }
        #editMsgText:focus {
            outline: none;
            border-color: var(--primary-red);
            box-shadow: 0 0 0 4px rgba(197,26,37,0.08);
        }
    </style>

    <script>
        function openEditModal(msgId, msgText) {
            document.getElementById('editMsgId').value = msgId;
            document.getElementById('editMsgText').value = msgText;
            const modal = document.getElementById('editModal');
            modal.style.display = 'flex';
            setTimeout(() => document.getElementById('editMsgText').focus(), 100);
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Close modal when clicking the dark overlay
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) closeEditModal();
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeEditModal();
        });
    </script>

</body>
</html>
