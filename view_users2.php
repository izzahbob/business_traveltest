<?php
include("db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login2.php");
    exit();
}

$result = $conn->query("SELECT * FROM users ORDER BY id ASC");

// Handle Update User 
if (isset($_POST['update_user'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
    $stmt->bind_param("sssi", $username, $password, $role, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: view_users2.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f5f7fa;
            color: #2d3748;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: #ffffff;
            min-height: 100vh;
            box-shadow: 0 0 60px rgba(0, 0, 0, 0.05);
        }

        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            color: white;
            padding: 2rem 3rem;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 2rem;
            font-weight: 600;
            margin: 0;
            letter-spacing: -0.025em;
        }

        .header-subtitle {
            font-size: 0.95rem;
            opacity: 0.9;
            margin-top: 0.25rem;
            font-weight: 400;
        }

        .header-info {
            text-align: right;
            font-size: 0.9rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 0.5rem;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .main-content {
            padding: 2rem 3rem;
        }

        .actions-section {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .search-box {
            max-width: 400px;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            flex: 1;
            margin-right: 1rem;
        }

        .search-box:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .users-section {
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .section-header {
            background: #f8fafc;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            font-size: 0.9rem;
        }

        .users-table thead {
            background: #f8fafc;
        }

        .users-table th {
            padding: 1rem 0.75rem;
            text-align: left;
            font-weight: 600;
            color: #374151;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #e2e8f0;
        }

        .users-table td {
            padding: 1rem 0.75rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }

        .users-table tbody tr:hover {
            background: #f8fafc;
        }

        .users-table tbody tr:last-child td {
            border-bottom: none;
        }

        .user-id {
            font-weight: 600;
            color: #6b7280;
            background: #f3f4f6;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.8rem;
            text-align: center;
            min-width: 40px;
            display: inline-block;
        }

        .username {
            font-weight: 600;
            color: #1e293b;
        }

        .password-field {
            font-family: monospace;
            background: #f8fafc;
            padding: 0.5rem;
            border-radius: 4px;
            border: 1px solid #e2e8f0;
            color: #6b7280;
            font-size: 0.8rem;
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .actions-cell {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        /* Drawer styles */
        .drawer {
            position: fixed;
            top: 0;
            right: -400px; /* hidden by default */
            width: 350px;
            height: 100%;
            background: #fff;
            box-shadow: -2px 0 5px rgba(0,0,0,0.2);
            transition: right 0.3s ease;
            padding: 20px;
        }
        .drawer.open {
            right: 0; /* slide in */
        }
        .drawer h2 {
            margin-top: 0;
        }
        .drawer form {
            display: flex;
            flex-direction: column;
        }
        .drawer input, .drawer select {
            margin-bottom: 10px;
            padding: 8px;
        }
        .drawer button {
            padding: 10px;
            margin-top: 10px;
        }
        .drawer .close-btn {
            background: red;
            color: #fff;
            border: none;
            padding: 8px;
            cursor: pointer;
            margin-bottom: 15px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.375rem;
            padding: 0.5rem 0.75rem;
            border: 1px solid transparent;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-warning:hover {
            background: #d97706;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(107, 114, 128, 0.3);
        }

        .no-data {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
            font-style: italic;
        }

        .no-data i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .back-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
        }

        .password-toggle {
            cursor: pointer;
            color: #6b7280;
            margin-left: 0.5rem;
            transition: color 0.2s ease;
        }

        .password-toggle:hover {
            color: #3b82f6;
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            backdrop-filter: blur(4px);
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.7);
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            background: white;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            z-index: 1001;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            opacity: 0;
            overflow: hidden;
        }

        .modal.active {
            transform: translate(-50%, -50%) scale(1);
            opacity: 1;
        }

        .modal-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            color: white;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: between;
            align-items: center;
            position: relative;
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
            flex: 1;
        }

        .modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            font-size: 1.25rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: rotate(90deg);
        }

        .modal-content {
            padding: 2rem;
            max-height: calc(90vh - 120px);
            overflow-y: auto;
        }

        .modal-user-card {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .modal-user-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #10b981, #f59e0b);
        }

        .modal-user-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: white;
            margin: 0 auto 1rem;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .modal-user-id {
            background: #1e40af;
            color: white;
            padding: 0.25rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 0.5rem;
        }

        .modal-user-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .modal-user-role {
            font-size: 0.9rem;
            color: #6b7280;
            text-transform: capitalize;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: #ffffff;
        }

        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            transform: translateY(-1px);
        }

        .password-group {
            position: relative;
        }

        .modal-password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6b7280;
            transition: all 0.2s ease;
            padding: 0.25rem;
            border-radius: 4px;
        }

        .modal-password-toggle:hover {
            color: #3b82f6;
            background: rgba(59, 130, 246, 0.1);
        }

        .role-selector {
            display: flex;
            gap: 0.75rem;
            margin-top: 0.5rem;
        }

        .role-card {
            flex: 1;
            position: relative;
        }

        .role-card input[type="radio"] {
            display: none;
        }

        .role-card label {
            display: block;
            padding: 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .role-card label::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.5s ease;
        }

        .role-card input[type="radio"]:checked + label {
            border-color: #3b82f6;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            color: #1e40af;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
        }

        .role-card input[type="radio"]:checked + label::before {
            left: 100%;
        }

        .role-card label:hover {
            border-color: #94a3b8;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .role-icon {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .role-title {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }

        .role-desc {
            font-size: 0.75rem;
            color: #6b7280;
        }

        .modal-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 2px solid #f1f5f9;
        }

        .modal-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: 2px solid transparent;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            flex: 1;
        }

        .modal-btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .modal-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
        }

        .modal-btn-secondary {
            background: #ffffff;
            color: #6b7280;
            border-color: #e2e8f0;
        }

        .modal-btn-secondary:hover {
            background: #f9fafb;
            border-color: #d1d5db;
            color: #374151;
            transform: translateY(-1px);
        }

        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            border-left: 4px solid;
            font-size: 0.9rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            animation: slideInDown 0.3s ease;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border-color: #10b981;
            color: #065f46;
        }

        .alert-error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border-color: #ef4444;
            color: #991b1b;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-color: #f59e0b;
            color: #92400e;
        }

        .loading {
            opacity: 0.6;
            pointer-events: none;
            position: relative;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            border: 2px solid #e2e8f0;
            border-top: 2px solid #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        @media (max-width: 968px) {
            .header {
                padding: 1.5rem;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .main-content {
                padding: 1.5rem;
            }

            .actions-section {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }

            .search-box {
                margin-right: 0;
                max-width: none;
            }

            .users-table {
                font-size: 0.8rem;
            }

            .users-table th,
            .users-table td {
                padding: 0.75rem 0.5rem;
            }

            .actions-cell {
                flex-direction: column;
                gap: 0.25rem;
            }

            .modal {
                width: 95%;
                margin: 1rem;
            }

            .modal-content {
                padding: 1.5rem;
            }

            .role-selector {
                flex-direction: column;
            }

            .modal-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="header-content">
                <div>
                    <h1><i class="fas fa-users-cog"></i> Manage Users</h1>
                </div>
                <div class="header-info">
                    <div class="user-info">
                        <div class="avatar">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div>
                            <div style="opacity: 0.8; font-size: 0.85rem;"><?php echo $_SESSION["role"]; ?></div>
                            <div style="font-weight: 500;"><?php echo $_SESSION["username"]; ?></div>
                        </div>
                    </div>
                    <div style="opacity: 0.8;">Today: <span id="currentDate"></span></div>
                </div>
            </div>
        </header>
        <div class="main-content">
            <!-- Actions Section -->
            <div class="actions-section">
                <div style="display: flex; align-items: center; gap: 1rem; flex: 1;">
                    <i class="fas fa-search" style="color: #6b7280;"></i>
                    <input type="text" id="searchBox" class="search-box" placeholder="Search users by username or role..." onkeyup="filterUsers()">
                </div>
                <a href="add_user2.php" class="btn btn-success">
                    <i class="fas fa-user-plus"></i>
                    Add New User
                </a>
            </div>

            <!-- Users Table Section -->
            <div class="users-section">
                <div class="section-header">
                    <i class="fas fa-table"></i>
                    <h3 class="section-title">All Users</h3>
                </div>
                
                <?php if ($result && $result->num_rows > 0): ?>
                    <table class="users-table" id="usersTable">
                        <thead>
                            <tr>
                                <th style="width: 80px;">ID</th>
                                <th>Username</th>
                                <th style="width: 200px;">Password</th>
                                <th style="width: 100px;">Role</th>
                                <th style="width: 180px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr data-username="<?= strtolower($row['username']) ?>" data-role="<?= strtolower($row['role']) ?>">
                                    <td>
                                        <span class="user-id">#<?= $row['id']; ?></span>
                                    </td>
                                    <td>
                                        <span class="username"><?= htmlspecialchars($row['username']); ?></span>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center;">
                                            <input type="password" class="password-field" value="<?= htmlspecialchars($row['password']); ?>" readonly style="border: none; background: transparent; width: 120px;">
                                            <i class="fas fa-eye password-toggle" onclick="togglePassword(this)" title="Toggle password visibility"></i>
                                        </div>
                                    </td>
                                    <td>
                                        <span>
                                            <?= htmlspecialchars($row['role']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="actions-cell">
                                            <button onclick="openDrawer(<?= $row['id']; ?>, '<?= $row['username']; ?>', '<?= $row['password']; ?>', '<?= $row['role']; ?>')" class="btn btn-warning" title="Edit User">
                                                <i class="fas fa-edit"></i>
                                                Update
                                            </button>
                                            <?php if ($row['id'] != $_SESSION['user_id']): ?>
                                            <a href="delete_user.php?id=<?= $row['id']; ?>" 
                                               class="btn btn-danger" 
                                               onclick="return confirm('Are you sure you want to delete user: <?= htmlspecialchars($row['username']) ?>?')"
                                               title="Delete User">
                                                <i class="fas fa-trash"></i>
                                                Delete
                                            </a>
                                            <?php else: ?>
                                            <span class="btn" style="background: #f3f4f6; color: #6b7280; cursor: not-allowed;" title="Cannot delete yourself">
                                                <i class="fas fa-lock"></i>
                                                Self
                                            </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-data">
                        <div>
                            <i class="fas fa-users"></i>
                            <h3>No Users Found</h3>
                            <p>No users are currently registered in the system.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="back-link">
                <a href="admin_home2.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Admin Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Drawer -->
    <div id="drawer" class="drawer">
        <button class="close-btn" onclick="closeDrawer()">Close</button>
        <h2>Edit User</h2>
        <form method="POST">
            <input type="hidden" name="id" id="editId">
            <label>Username:</label>
            <input type="text" name="username" id="editUsername" required>
            <label>Password:</label>
            <input type="text" name="password" id="editPassword" required>
            <label>Role:</label>
            <select name="role" id="editRole">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit" name="update_user">Update</button>
        </form>

    <script>
        // Update current date
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toLocaleDateString('en-MY', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            document.getElementById('currentDate').textContent = today;
        });

        // Toggle password visibility in table
        function togglePassword(element) {
            const passwordField = element.previousElementSibling;
            const isPassword = passwordField.type === 'password';
            
            passwordField.type = isPassword ? 'text' : 'password';
            element.className = isPassword ? 'fas fa-eye-slash password-toggle' : 'fas fa-eye password-toggle';
            element.title = isPassword ? 'Hide password' : 'Show password';
        }

        // Filter users function
        function filterUsers() {
            const searchTerm = document.getElementById('searchBox').value.toLowerCase();
            const rows = document.querySelectorAll('#usersTable tbody tr');
            
            rows.forEach(row => {
                const username = row.dataset.username;
                const role = row.dataset.role;
                
                const matches = username.includes(searchTerm) || role.includes(searchTerm);
                row.style.display = matches ? '' : 'none';
            });
        }

        function openDrawer(id, username, password, role) {
            document.getElementById("drawer").classList.add("open");
            document.getElementById("editId").value = id;
            document.getElementById("editUsername").value = username;
            document.getElementById("editPassword").value = password;
            document.getElementById("editRole").value = role;
        }
        function closeDrawer() {
            document.getElementById("drawer").classList.remove("open");
        }

        // Show alert in modal
        function showModalAlert(message, type) {
            const alertDiv = document.getElementById('modalAlert');
            const iconMap = {
                success: 'fas fa-check-circle',
                error: 'fas fa-exclamation-circle',
                warning: 'fas fa-exclamation-triangle',
                info: 'fas fa-info-circle'
            };
            
            alertDiv.innerHTML = `
                <div class="alert alert-${type}">
                    <i class="${iconMap[type] || iconMap.info}"></i>
                    <div>${message}</div>
                </div>
            `;
            
            // Scroll to top of modal content to ensure alert is visible
            document.querySelector('.modal-content').scrollTop = 0;
        }

        // Enhanced delete confirmation
        document.querySelectorAll('.btn-danger').forEach(btn => {
            if (btn.href && btn.href.includes('delete_user.php')) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const username = this.closest('tr').querySelector('.username').textContent;
                    
                    // Custom styled confirmation
                    const confirmDelete = confirm(`🗑️ DELETE USER CONFIRMATION\n\n` +
                        `You are about to permanently delete:\n` +
                        `User: ${username}\n\n` +
                        `This will remove:\n` +
                        `• User account and login access\n` +
                        `• All associated data and records\n` +
                        `• This action CANNOT be undone\n\n` +
                        `Are you absolutely sure you want to continue?`);
                    
                    if (confirmDelete) {
                        // Add loading effect to button
                        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
                        this.style.pointerEvents = 'none';
                        
                        // Navigate after short delay for visual feedback
                        setTimeout(() => {
                            window.location.href = "view_users2.php";
                        }, 500);
                    }
                });
            }
        });

        
        document.head.appendChild(style);
    </script>
</body>
</html>