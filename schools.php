<?php
session_start();
require_once __DIR__ . '/configs/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

$pdo = getConnection();
$error = '';
$success = '';
$mode = $_GET['mode'] ?? 'list'; // list, create, edit
$edit_id = $_GET['id'] ?? null;
$edit_data = null;
$validation_errors = [];

// Handle Create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $coll_id = trim($_POST['collid'] ?? '');
    $coll_fullname = trim($_POST['collfullname'] ?? '');
    $coll_shortname = trim($_POST['collshortname'] ?? '');

    // Validation
    if ($coll_id === '') {
        $validation_errors['collid'] = 'School ID is required';
    }
    if ($coll_fullname === '') {
        $validation_errors['collfullname'] = 'School Full Name is required';
    }
    if ($coll_shortname === '') {
        $validation_errors['collshortname'] = 'School Short Name is required';
    }

    if (empty($validation_errors)) {
        try {
            $stmt = $pdo->prepare('INSERT INTO colleges (collid, collfullname, collshortname) VALUES (:id, :fullname, :shortname)');
            $stmt->execute([
                ':id' => $coll_id,
                ':fullname' => $coll_fullname,
                ':shortname' => $coll_shortname
            ]);
            $success = 'School entry created successfully!';
            $mode = 'list';
        } catch (PDOException $e) {
            $error = 'Error creating school: ' . $e->getMessage();
        }
    }
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $coll_id = trim($_POST['collid'] ?? '');
    $coll_fullname = trim($_POST['collfullname'] ?? '');
    $coll_shortname = trim($_POST['collshortname'] ?? '');

    // Validation
    if ($coll_id === '') {
        $validation_errors['collid'] = 'School ID is required';
    }
    if ($coll_fullname === '') {
        $validation_errors['collfullname'] = 'School Full Name is required';
    }
    if ($coll_shortname === '') {
        $validation_errors['collshortname'] = 'School Short Name entry cannot be empty';
    }

    if (empty($validation_errors)) {
        try {
            $stmt = $pdo->prepare('UPDATE colleges SET collfullname = :fullname, collshortname = :shortname WHERE collid = :id');
            $stmt->execute([
                ':id' => $coll_id,
                ':fullname' => $coll_fullname,
                ':shortname' => $coll_shortname
            ]);
            $success = 'School entry updated successfully!';
            $mode = 'list';
        } catch (PDOException $e) {
            $error = 'Error updating school: ' . $e->getMessage();
        }
    } else {
        $mode = 'edit';
        $edit_data = [
            'collid' => $coll_id,
            'collfullname' => $coll_fullname,
            'collshortname' => $coll_shortname
        ];
    }
}

// Handle Delete
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    try {
        $stmt = $pdo->prepare('DELETE FROM colleges WHERE collid = :id');
        $stmt->execute([':id' => $delete_id]);
        $success = 'School entry deleted successfully!';
    } catch (PDOException $e) {
        $error = 'Error deleting school: ' . $e->getMessage();
    }
}

// Get all schools for display
$schools = [];
if ($mode === 'list') {
    $stmt = $pdo->query('SELECT collid, collfullname, collshortname FROM colleges ORDER BY collid');
    $schools = $stmt->fetchAll();
}

// Get specific school for edit
if ($mode === 'edit' && $edit_id && !$edit_data) {
    $stmt = $pdo->prepare('SELECT collid, collfullname, collshortname FROM colleges WHERE collid = :id');
    $stmt->execute([':id' => $edit_id]);
    $edit_data = $stmt->fetch();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schools - USJ-R School Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .main-content {
            display: flex;
            flex: 1;
        }
        
        .sidebar {
            width: 200px;
            background: #f5f7fa;
            border-right: 1px solid #d9e1ea;
            padding: 20px 0;
            position: fixed;
            height: calc(100vh - 80px);
            overflow-y: auto;
        }
        
        .sidebar ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .sidebar li {
            margin: 0;
        }
        
        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #1f2a3a;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: all 0.2s;
        }
        
        .sidebar a:hover {
            background: #eef3fd;
            border-left-color: #3f52a7;
        }
        
        .sidebar a.active {
            background: #eef3fd;
            border-left-color: #3f52a7;
            color: #3f52a7;
            font-weight: 600;
        }
        
        .content {
            margin-left: 200px;
            flex: 1;
            padding: 28px 40px;
        }
        
        .page-header {
            margin-bottom: 28px;
        }
        
        .page-header h2 {
            margin: 0 0 8px;
            font-size: 1.8rem;
            color: #1f2a3a;
        }
        
        .page-header p {
            margin: 0;
            color: #6c7a8a;
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #070101;
            border: 1px solid #fecaca;
        }
        
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        
        table {
            background: #fff;
        }
        
        table th {
            background: #47b158 !important;
            color: #fff;
            font-weight: 600;
            text-align: left;
        }
        
        table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <header class="top-header">
        <div class="container header-row">
            <div class="brand">
                <img src="css/Usjr_Logo2.png" alt="USJ-R Logo" class="brand-logo">
                <div>
                    <h1>USJ-R School Management System</h1>
                </div>
            </div>
            <div style="color: #fff; font-size: 0.9rem;">
                <span>You are logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                <a href="?action=logout" style="margin-left: 12px; background: #c00; color: #fff; padding: 6px 12px; border-radius: 4px; text-decoration: none;">Logout</a>
            </div>
        </div>
    </header>

    <div class="main-content">
        <aside class="sidebar">
            <ul>
                <li><a href="dashboard.php">Home</a></li>
                <li><a href="schools.php" class="active">Schools</a></li>
                <li><a href="departments.php">Departments</a></li>
                <li><a href="programs.php">Programs</a></li>
                <li><a href="students.php">Students</a></li>
                <li><a href="users.php">Users</a></li>
            </ul>
        </aside>

        <div class="content">
            <div class="page-header">
                <h2>Schools</h2>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <!-- Content area for CRUD operations -->
            <?php if ($mode === 'list'): ?>
                <div style="background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #d9e1ea;">
                    <h3 style="margin-top: 0;">School List</h3>
                    <button onclick="location.href='?mode=create'" style="background: #47b158; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; margin-bottom: 16px; font-weight: 600;">✓ Create School Entry</button>
                    
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                        <thead>
                            <tr style="background: #47b158; color: #fff;">
                                <th style="padding: 12px; text-align: left;">School ID</th>
                                <th style="padding: 12px; text-align: left;">School Full Name</th>
                                <th style="padding: 12px; text-align: left;">School Short Name</th>
                                <th style="padding: 12px; text-align: left;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($schools as $index => $school): ?>
                                <tr style="background: <?php echo $index % 2 === 0 ? '#f5f5f5' : '#fff'; ?>; border-bottom: 1px solid #e0e0e0;">
                                    <td style="padding: 12px;"><?php echo htmlspecialchars($school['collid']); ?></td>
                                    <td style="padding: 12px;"><?php echo htmlspecialchars($school['collfullname']); ?></td>
                                    <td style="padding: 12px;"><?php echo htmlspecialchars($school['collshortname']); ?></td>
                                    <td style="padding: 12px;">
                                        <a href="?mode=edit&id=<?php echo $school['collid']; ?>" style="background: #47b158; color: #fff; padding: 6px 12px; border-radius: 4px; text-decoration: none; margin-right: 8px; display: inline-block;">Update</a>
                                        <a href="?delete_id=<?php echo $school['collid']; ?>" onclick="return confirm('Are you sure?');" style="background: #dc3545; color: #fff; padding: 6px 12px; border-radius: 4px; text-decoration: none; display: inline-block;">✕ Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p style="color: #6c7a8a; font-size: 0.9rem;">Total of: <?php echo count($schools); ?> schools in the database</p>
                </div>

            <?php elseif ($mode === 'create'): ?>
                <div style="background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #d9e1ea; max-width: 500px;">
                    <h3 style="margin-top: 0;">School Create</h3>
                    <form method="post">
                        <input type="hidden" name="action" value="create">
                        
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 600;">School ID:</label>
                            <input type="text" name="collid" style="width: 100%; padding: 8px; border: 1px solid #d9e1ea; border-radius: 4px; box-sizing: border-box;">
                            <?php if (isset($validation_errors['collid'])): ?>
                                <span style="color: #dc3545; font-size: 0.85rem;"><?php echo $validation_errors['collid']; ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 600;">School Full Name:</label>
                            <input type="text" name="collfullname" style="width: 100%; padding: 8px; border: 1px solid #d9e1ea; border-radius: 4px; box-sizing: border-box;">
                            <?php if (isset($validation_errors['collfullname'])): ?>
                                <span style="color: #dc3545; font-size: 0.85rem;"><?php echo $validation_errors['collfullname']; ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 600;">School Short Name:</label>
                            <input type="text" name="collshortname" style="width: 100%; padding: 8px; border: 1px solid #d9e1ea; border-radius: 4px; box-sizing: border-box;">
                            <?php if (isset($validation_errors['collshortname'])): ?>
                                <span style="color: #dc3545; font-size: 0.85rem;"><?php echo $validation_errors['collshortname']; ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div style="display: flex; gap: 8px;">
                            <button type="submit" style="background: #6c757d; color: #fff; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">Save New School Entry</button>
                            <button type="reset" style="background: #6c757d; color: #fff; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">Reset Form</button>
                            <a href="?mode=list" style="background: #dc3545; color: #fff; padding: 8px 16px; border-radius: 4px; text-decoration: none; display: inline-flex; align-items: center;">Exit</a>
                        </div>
                    </form>
                </div>

            <?php elseif ($mode === 'edit' && $edit_data): ?>
                <div style="background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #d9e1ea; max-width: 500px;">
                    <h3 style="margin-top: 0;">School Update</h3>
                    <?php if (!empty($validation_errors)): ?>
                        <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 4px; margin-bottom: 16px;">Please fix the errors indicated below.</div>
                    <?php else: ?>
                        <p style="color: #6c7a8a; font-size: 0.9rem; margin-bottom: 16px;">Nothing to update. Original entry matches current entry.</p>
                    <?php endif; ?>
                    
                    <form method="post">
                        <input type="hidden" name="action" value="update">
                        
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 600;">School ID:</label>
                            <input type="text" name="collid" value="<?php echo htmlspecialchars($edit_data['collid']); ?>" readonly style="width: 100%; padding: 8px; border: 1px solid #d9e1ea; border-radius: 4px; box-sizing: border-box; background: #f5f5f5;">
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 600;">School Full Name:</label>
                            <input type="text" name="collfullname" value="<?php echo htmlspecialchars($edit_data['collfullname']); ?>" style="width: 100%; padding: 8px; border: 1px solid #d9e1ea; border-radius: 4px; box-sizing: border-box;">
                            <?php if (isset($validation_errors['collfullname'])): ?>
                                <span style="color: #dc3545; font-size: 0.85rem;"><?php echo $validation_errors['collfullname']; ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; margin-bottom: 6px; font-weight: 600;">School Short Name:</label>
                            <input type="text" name="collshortname" value="<?php echo htmlspecialchars($edit_data['collshortname']); ?>" style="width: 100%; padding: 8px; border: 1px solid #d9e1ea; border-radius: 4px; box-sizing: border-box;">
                            <?php if (isset($validation_errors['collshortname'])): ?>
                                <span style="color: #dc3545; font-size: 0.85rem;"><?php echo $validation_errors['collshortname']; ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div style="display: flex; gap: 8px;">
                            <button type="submit" style="background: #6c757d; color: #fff; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">Update School Entry</button>
                            <button type="reset" style="background: #6c757d; color: #fff; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">Reset Form</button>
                            <a href="?mode=list" style="background: #dc3545; color: #fff; padding: 8px 16px; border-radius: 4px; text-decoration: none; display: inline-flex; align-items: center;">Exit</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
