<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["username"], ENT_QUOTES, 'UTF-8'); ?> 🎉</h2>

    <?php
    if (isset($_COOKIE["username"])) {
        echo '<p class="notice">Welcome back, ' . htmlspecialchars($_COOKIE["username"], ENT_QUOTES, 'UTF-8') . ' (from cookie)</p>';
    }
    ?>

    <p class="desc">This is your private dashboard. Only logged-in users can see this.</p>
    <a href="logout.php"><button>Logout</button></a>
  </div>
</body>
</html>