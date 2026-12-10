
<?php

/*FirstName: Oussama abderraouf Ahmed
LastName : Saib 
L3 ISIL Group:5 */


$conn = new PDO(
    "mysql:host=localhost;dbname=attendance;charset=utf8mb4",
    "root",
    ""
);






$username = $_POST['username'];
$password = $_POST['password'];






$sql = "SELECT * FROM user_account WHERE username = :username";

$stmt = $conn->prepare($sql);

$stmt->execute(['username' => $username]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);






if ($user && password_verify($password, $user['password'])) {

    


    session_start();

    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];


    


    if ($user['role'] == 'student') {

        header("Location: student.php");

    }
    elseif ($user['role'] == 'professor') {

        header("Location: professor.php");

    }
    elseif ($user['role'] == 'admin') {

        header("Location: admin.php");

    }

    exit();

}
else {

    echo "Invalid username or password";

}

?>
