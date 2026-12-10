<?php
/*First Name : mohamed adem
Last Name  :lellouchi 
L3 ISIL Group: 5*/


session_start();
if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['as'])) {
    session_regenerate_id(true);
    if ($_POST['as'] === 'professor') {
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = 'prof_test';
        $_SESSION['role'] = 'prof';
        header("Location: professor_session.php");
    } else {
        $_SESSION['user_id'] = 2;
        $_SESSION['username'] = 'student_test';
        $_SESSION['role'] = 'student';
        header("Location: professor_session.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login (test)</title>
</head>
<body>
    <h1>Login (test page)</h1>
    <form method="post">
        <button type="submit" name="as" value="student">Log in as student</button>
        <button type="submit" name="as" value="professor">Log in as professor</button>
    </form>
</body>
</html>