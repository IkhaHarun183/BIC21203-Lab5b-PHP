
<?php

session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

if (isset($_GET['matric'])) {

    $matric = $_GET['matric'];

    $sql = "DELETE FROM users WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $matric);

    if (mysqli_stmt_execute($stmt)) {

        header("Location: users.php");
        exit();

    } else {

        echo "Delete failed: " . mysqli_error($conn);

    }

    mysqli_stmt_close($stmt);

} else {

    echo "Matric not provided.";

}

?>
