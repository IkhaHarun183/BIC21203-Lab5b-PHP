
<?php
require_once 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = trim($_POST['matric']);
    $name = trim($_POST['name']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($matric == "" || $name == "" || $password == "" || $role == "") {
        $message = "Please fill in all fields.";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (matric, name, password, role)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $matric,
            $name,
            $hashedPassword,
            $role
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Registration successful!";
        } else {
            $message = "Registration failed: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Registration Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">

    <h2>Create Account</h2>
    <p>Register your account to get started.</p>

    <br>

<form method="POST" action="">

    Matric:
    <input type="text" name="matric" maxlength="10" required>
    <br><br>

    Name:
    <input type="text" name="name" maxlength="100" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    Role:
    <select name="role" required>
        <option value="">Please select</option>
        <option value="lecturer">Lecturer</option>
        <option value="student">Student</option>
    </select>
    <br><br>

    <button type="submit">Submit</button>

</form>

<p><?php echo htmlspecialchars($message); ?></p>

<p>Already have an account? <a href="login.php">Login here</a></p>

</div>

</body>
</html>
