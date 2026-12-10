<?php
// login.php - shows the login form and checks credentials against MySQL.
session_start();

// Already logged in? Go straight to the dashboard.
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";
$username = "";

// Only process the form when it was submitted (POST to this same file).
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get username and password from $_POST
    $username = trim($_POST['username'] ?? "");
    $password = $_POST['password'] ?? "";

    if ($username === "" || $password === "") {
        $error = "Invalid username or password.";
    } else {
        // 2. Connect to the database
        require "db.php";

        // 3. Prepared statement: the username is never pasted into the SQL text,
        //    which protects against SQL injection.
        $stmt = mysqli_prepare($conn, "SELECT username, password_hash FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);

        // 4. Execute and read the result
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $db_username, $db_hash);
        $found = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        // 5-6. If the user exists, compare the typed password with the stored hash
        if ($found && password_verify($password, $db_hash)) {
            // 7. Success: new session id (prevents session fixation), store username, redirect
            session_regenerate_id(true);
            $_SESSION['username'] = $db_username;
            header("Location: dashboard.php");
            exit();
        }

        // 8. Same message whether the username or the password was wrong
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page">
        <section class="card">
            <h1>Login</h1>
            <p class="subtitle">Sign in to continue to your dashboard.</p>

            <?php if (!empty($error)): ?>
                <p class="error" role="alert"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="POST" action="">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" autocomplete="username"
                       value="<?php echo htmlspecialchars($username); ?>" required autofocus>

                <label for="password">Password</label>
                <div class="password-field">
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                    <button type="button" id="togglePassword" aria-label="Show password">Show</button>
                </div>

                <button type="submit" class="primary">Login</button>
            </form>
        </section>
    </main>

    <script>
        // Small front-end touch: show/hide the password field.
        const toggle = document.getElementById('togglePassword');
        const pw = document.getElementById('password');
        toggle.addEventListener('click', () => {
            const hidden = pw.type === 'password';
            pw.type = hidden ? 'text' : 'password';
            toggle.textContent = hidden ? 'Hide' : 'Show';
            toggle.setAttribute('aria-label', hidden ? 'Hide password' : 'Show password');
        });
    </script>
</body>
</html>
