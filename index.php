<?php
session_start();
require_once __DIR__ . '/configs/database.php';

$error = '';

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

// Handle login POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please provide both username and password.';
    } else {
        try {
            $pdo = getConnection();
            $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = :username LIMIT 1');
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                // Authenticated
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (Exception $e) {
            $error = 'Authentication error: ' . $e->getMessage();
        }
    }
}

$loggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>USJ-R School Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .login-error {
            margin-right: 12px;
            padding: 8px 12px;
            color: #fff;
            background: rgba(192, 18, 18, 0.85);
            border-radius: 10px;
            font-size: 0.9rem;
        }
        .login-success {
            color: #fff;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logout-button {
            background: #fff;
            color: #1a2746;
            padding: 8px 14px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
        }
        .login-form {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .login-form label {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.82);
            margin: 0;
        }
        .login-form input {
            width: 120px;
        }
        .login-form button {
            align-self: flex-end;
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

            <section class="login-panel">
                <?php if ($loggedIn): ?>
                    <span class="login-success">Hello, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a class="logout-button" href="?action=logout">Logout</a>
                <?php else: ?>
                    <?php if ($error): ?>
                        <div class="login-error"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form method="post" class="login-form">
                        <label for="username">Username</label>
                        <input id="username" name="username" type="text" placeholder="Username" required>
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" placeholder="Password" required>
                        <button type="submit" name="login">Login</button>
                    </form>
                <?php endif; ?>
            </section>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div>
                    <h2>Welcome to USJ-R School Management System</h2>
                    <p>Manage your school's operations efficiently with a clean dashboard for schools, departments, programs, and students.</p>
                </div>
            </div>
        </section>

        <section class="quick-access">
            <div class="container">
                <div class="section-title">Quick Access</div>
                <div class="card-grid">
                    <article class="card">
                        <div class="icon">🏫</div>
                        <h3>Schools</h3>
                        <p>Manage school information and details in one place.</p>
                    </article>
                    <article class="card">
                        <div class="icon">📚</div>
                        <h3>Departments</h3>
                        <p>Organize departments and assign resources efficiently.</p>
                    </article>
                    <article class="card">
                        <div class="icon">🎓</div>
                        <h3>Programs</h3>
                        <p>Manage academic programs, courses, and curriculum details.</p>
                    </article>
                    <article class="card">
                        <div class="icon">👥</div>
                        <h3>Students</h3>
                        <p>Track student records, enrollment, and academic progress.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="getting-started">
            <div class="container">
                <div class="section-title">Getting Started</div>
                <ol>
                    <li>Log in with your credentials.</li>
                    <li>Navigate to any section using the quick access cards.</li>
                    <li>View, create, update, or delete records as needed.</li>
                    <li>Contact the administrator for access requests.</li>
                </ol>
            </div>
        </section>
    </main>
</body>
</html>
