<?php

/*First Name : meriem
 Last Name  :safti 
 L3 ISIL Group: 5  */



session_start();


if (!isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role'])) {
    header("Location: login.php");
    exit();
}
if ($_SESSION['role'] !== 'prof') {
    header("Location: unauthorized.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Session Management</title>
</head>
<body>
    <h1>Session Management</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?> (professor)</p>
    <p><a href="login.php?logout=1">Log out</a></p>
</body>
</html>