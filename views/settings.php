<?php
$database = new Database();
$db = $database->getConnection();
$userId = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT name, display_name, email, role, created_at, profile_picture FROM users WHERE id = :id");
$stmt->bindParam(':id', $userId);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$display_name = $user['display_name'] ?: $user['name'];
$base_url = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$avatar_url = $user['profile_picture']
    ? $base_url . '/' . $user['profile_picture']
    : 'https://i.pravatar.cc/150?u=' . $userId;
?>

<div class="settings-container">

    <!-- PROFILE SECTION -->
    <div class="card glass reveal profile-card" style="margin-bottom: 1.5rem;">
        <div class="card-header">
            <i class="fas fa-id-card"></i>
            <h3>Profile</h3>
        </div>
        <form id="update-profile-form" enctype="multipart/form-data">
            <input type="hidden" name="_csrf" value="<?php echo $_SESSION['csrf_token']; ?>">
            <div class="profile-edit-layout">
                <!-- Avatar -->
                <div class="avatar-section">
                    <div class="avatar-wrapper" id="avatar-wrapper">
                        <img src="<?php echo htmlspecialchars($avatar_url); ?>" alt="Profile Picture" id="avatar-preview">
                        <div class="avatar-overlay" onclick="document.getElementById('avatar-input').click()">
                            <i class="fas fa-camera"></i>
                            <span>Change</span>
                        </div>
                    </div>
                    <input type="file" id="avatar-input" name="profile_picture" accept="image/*" style="display:none">
                    <small class="avatar-hint">JPG, PNG or WebP · Max 2MB</small>
                </div>
                <!-- Fields -->
                <div class="profile-fields">
                    <div class="form-group">
                        <label>Display Name</label>
                        <input type="text" name="display_name" id="display-name-input"
                               value="<?php echo htmlspecialchars($display_name); ?>"
                               placeholder="Enter your display name" maxlength="50">
                        <small>This is the name shown in the sidebar and dashboard</small>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="text" value="<?php echo htmlspecialchars($user['email']); ?>" disabled class="input-disabled">
                        <small>Email cannot be changed</small>
                    </div>
                    <button type="submit" class="btn-primary" id="save-profile-btn">
                        <i class="fas fa-save"></i> Save Profile
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="settings-grid">
        <!-- Left Column -->
        <div class="settings-column">
            <div class="card glass reveal">
                <div class="card-header">
                    <i class="fas fa-user-circle"></i>
                    <h3>Account Information</h3>
                </div>
                <div class="account-info">
                    <div class="info-row">
                        <span class="label">Full Name</span>
                        <span class="value"><?php echo htmlspecialchars($user['name']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Email Address</span>
                        <span class="value"><?php echo htmlspecialchars($user['email']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Account Role</span>
                        <span class="value"><span class="badge-type"><?php echo strtoupper($user['role']); ?></span></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Member Since</span>
                        <span class="value"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></span>
                    </div>
                </div>
            </div>

            <div class="card glass reveal" style="--delay: 0.1s">
                <div class="card-header">
                    <i class="fas fa-lock"></i>
                    <h3>Change Password</h3>
                </div>
                <form id="change-password-form" class="settings-form">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" required placeholder="••••••••">
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="new_password" id="new_password" required placeholder="At least 8 characters">
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password" id="confirm_password" required placeholder="Confirm new password">
                        <small id="password-match-hint" class="hidden">Passwords do not match</small>
                    </div>
                    <button type="submit" class="btn-primary">Update Password</button>
                </form>
            </div>
        </div>

        <!-- Right Column -->
        <div class="settings-column">
            <div class="card glass reveal" style="--delay: 0.2s">
                <div class="card-header">
                    <i class="fas fa-palette"></i>
                    <h3>Appearance</h3>
                </div>
                <div class="setting-item">
                    <div class="setting-text">
                        <h4>Theme Preference</h4>
                        <p>Switch between dark and light mode</p>
                    </div>
                    <div class="toggle-switch">
                        <input type="checkbox" id="dark-mode-switch">
                        <label for="dark-mode-switch"></label>
                    </div>
                </div>
            </div>

            <div class="card glass reveal danger-card" style="--delay: 0.3s">
                <div class="card-header">
                    <i class="fas fa-exclamation-circle"></i>
                    <h3>Danger Zone</h3>
                </div>
                <div class="danger-box">
                    <p>Once you delete your account, there is no going back. Please be certain.</p>
                    <button id="delete-account-btn" class="btn-danger">Delete Account</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="delete-modal" class="modal hidden">
    <div class="modal-content glass">
        <div class="modal-header">
            <h3>Delete Account?</h3>
            <button class="close-modal" id="cancel-delete">&times;</button>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to delete your PhishGuard account? This will permanently remove all your scan history and quiz results.</p>
        </div>
        <div class="modal-footer">
            <button class="btn-secondary" id="cancel-delete-btn">Cancel</button>
            <form action="api/delete_account.php" method="POST">
                <input type="hidden" name="_csrf" value="<?php echo $_SESSION['csrf_token']; ?>">
                <button type="submit" class="btn-danger">Yes, Delete Everything</button>
            </form>
        </div>
    </div>
</div>
