
<?php


/*FirstName: Oussama abderraouf Ahmed
LastName : Saib 
L3 ISIL Group:5 */


session_start();

if (!isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'professor') {
    header("Location: login.php");
    exit();
}
?>

<h1>Welcome Professor</h1>
<p>Hello <?php echo htmlspecialchars($_SESSION['username']); ?></p>
