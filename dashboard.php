<?php
declare(strict_types=1);

require_once __DIR__ . "/auth.php";
require_login();

$userName = (string)($_SESSION["user_name"] ?? "User");
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Dashboard</title>
  </head>
  <body>
    <h1>Welcome, <?php echo htmlspecialchars($userName, ENT_QUOTES, "UTF-8"); ?></h1>
    <p>You are logged in.</p>
    <p><a href="logout.php">Logout</a></p>
  </body>
</html>
