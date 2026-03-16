<?php
declare(strict_types=1);

$defaultDb = "app_db";
$defaultAppUser = "app_user";
$defaultAppPass = "app_password";

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $rootUser = trim((string)($_POST["root_user"] ?? "root"));
    $rootPass = (string)($_POST["root_pass"] ?? "");
    $dbName = trim((string)($_POST["db_name"] ?? $defaultDb));
    $appUser = trim((string)($_POST["app_user"] ?? $defaultAppUser));
    $appPass = (string)($_POST["app_pass"] ?? $defaultAppPass);

    if ($dbName === "" || $appUser === "") {
        $errors[] = "Database name and app user are required.";
    }

    if (!$errors) {
        try {
            $pdo = new PDO(
                "mysql:host=localhost;charset=utf8mb4",
                $rootUser,
                $rootPass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );

            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("CREATE USER IF NOT EXISTS '{$appUser}'@'localhost' IDENTIFIED BY '{$appPass}'");
            $pdo->exec("GRANT ALL PRIVILEGES ON `{$dbName}`.* TO '{$appUser}'@'localhost'");
            $pdo->exec("FLUSH PRIVILEGES");

            $schemaPath = __DIR__ . "/schema.sql";
            $schemaSql = file_get_contents($schemaPath);
            if ($schemaSql === false) {
                throw new RuntimeException("Could not read schema.sql");
            }

            $pdoDb = new PDO(
                "mysql:host=localhost;dbname={$dbName};charset=utf8mb4",
                $rootUser,
                $rootPass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                ]
            );

            $statements = preg_split('/;\\s*\\R|;\\s*$/m', $schemaSql);
            foreach ($statements as $stmt) {
                $stmt = trim($stmt);
                if ($stmt !== "") {
                    $pdoDb->exec($stmt);
                }
            }

            $success = true;
        } catch (Throwable $e) {
            $errors[] = $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Setup Database</title>
  </head>
  <body>
    <h1>Setup Database</h1>

    <?php if ($success): ?>
      <p>Setup complete. You can delete setup.php now and use the app.</p>
    <?php endif; ?>

    <?php if ($errors): ?>
      <ul>
        <?php foreach ($errors as $error): ?>
          <li><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" action="setup.php">
      <label>
        Root user
        <input type="text" name="root_user" value="root" required>
      </label>
      <br>
      <label>
        Root password
        <input type="password" name="root_pass" value="">
      </label>
      <br>
      <label>
        Database name
        <input type="text" name="db_name" value="<?php echo htmlspecialchars($defaultDb, ENT_QUOTES, "UTF-8"); ?>" required>
      </label>
      <br>
      <label>
        App DB user
        <input type="text" name="app_user" value="<?php echo htmlspecialchars($defaultAppUser, ENT_QUOTES, "UTF-8"); ?>" required>
      </label>
      <br>
      <label>
        App DB password
        <input type="text" name="app_pass" value="<?php echo htmlspecialchars($defaultAppPass, ENT_QUOTES, "UTF-8"); ?>" required>
      </label>
      <br>
      <button type="submit">Run Setup</button>
    </form>
  </body>
</html>
