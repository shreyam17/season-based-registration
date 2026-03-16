<?php
declare(strict_types=1);

require_once __DIR__ . "/config.php";
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$errors = [];
$email = "";
$registered = isset($_GET["registered"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim((string)($_POST["email"] ?? ""));
    $password = (string)($_POST["password"] ?? "");

    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    if ($password === "") {
        $errors[] = "Password is required.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare("SELECT id, name, password_hash FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user["password_hash"])) {
            $errors[] = "Invalid email or password.";
        } else {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            header("Location: dashboard.php");
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Login</title>
  </head>
  <body>
    <h1>Login</h1>

    <?php if ($registered): ?>
      <p>Registration successful. Please login.</p>
    <?php endif; ?>

    <?php if ($errors): ?>
      <ul>
        <?php foreach ($errors as $error): ?>
          <li><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" action="login.php" autocomplete="off">
      <label>
        Email
        <input type="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, "UTF-8"); ?>" required>
      </label>
      <br>
      <label>
        Password
        <input type="password" name="password" required>
      </label>
      <br>
      <button type="submit">Login</button>
    </form>

    <p>No account yet? <a href="register.php">Register</a></p>
  </body>
</html>
