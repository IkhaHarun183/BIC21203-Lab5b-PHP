
<?php
session_start();
require_once 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = trim($_POST['matric']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $matric);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {

        if (password_verify($password, $row['password'])) {

            $_SESSION['matric'] = $row['matric'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];

            header("Location: users.php");
            exit();

        } else {
            $error = "Invalid username or password, try ";
        }

    } else {
        $error = "Invalid username or password, try ";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">

    <h2>Welcome Back!</h2>
    <p>Please login to your account.</p>

    <br>

    <form method="POST" action="">
    Matric:
    <input type="text" name="matric" required>
    <br>

    Password:
    <input type="password" name="password" required>
    <br>

    <button type="submit">Login</button>

    <br><br><br>

    <a href="register.php">Register</a> here if you have not.

</form>
</div>

<?php if ($error != "") { ?>

    <p>
        <?php echo htmlspecialchars($error); ?>
        <a href="login.php">login</a> again.
    </p>

<?php } ?>

</body>
</html>
