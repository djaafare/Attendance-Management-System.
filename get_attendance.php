


<?php

 /* FirstName: Djaafar
 LastName : souyeb
 L3 ISIL Group: 5 */



include "db.php";

// Get session ID
$session_id = $_POST['session_id'] ?? '';

// Search attendance records
$sql = "SELECT student_name, status
        FROM attendance
        WHERE session_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $session_id);

mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result($stmt, $student_name, $status);


// Display results

while (mysqli_stmt_fetch($stmt)) {

    echo "<tr>";

    echo "<td>" . htmlspecialchars($student_name) . "</td>";

    echo "<td>" . htmlspecialchars($status) . "</td>";

    echo "</tr>";

}

mysqli_stmt_close($stmt);

mysqli_close($conn);

?>
