
<?php

session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$error = "";

// Get matric from URL
if (isset($_GET['matric'])) {

    $matric = $_GET['matric'];

    $sql = "SELECT matric, name, role FROM users WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if (!$user) {
        die("User not found.");
    }

} else {
    die("Matric not provided.");
}

// Update user when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $role = $_POST['role'];

    if ($name == "" || !in_array($role, ['student', 'lecturer'])) {
        $error = "Please enter valid information.";
    } else {

        $sql = "UPDATE users SET name = ?, role = ? WHERE matric = ?";
        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "sss", $name, $role, $matric);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: users.php");
            exit();
        } else {
            $error = "Update failed: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }

    // Update displayed values if validation fails
    $user['name'] = $name;
    $user['role'] = $role;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f0ff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #292442;
        }

        .card {
            background: white;
            width: 100%;
            max-width: 520px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(80, 60, 130, 0.08);
        }

        h1 {
            color: #6247aa;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #77718d;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: 600;
            color: #403957;
        }

        input, select {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd7ed;
            border-radius: 9px;
            font-size: 15px;
            outline: none;
            background: white;
        }

        input:focus, select:focus {
            border-color: #7656c9;
            box-shadow: 0 0 0 3px rgba(118, 86, 201, 0.12);
        }

        input:disabled {
            background: #f3f0ff;
            color: #77718d;
        }

        .error {
            background: #ffe8e8;
            color: #c03939;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        button {
            background: #6850c5;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #523ba8;
        }

        .cancel {
            text-decoration: none;
            background: #eee9ff;
            color: #6247aa;
            padding: 14px 25px;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
        }

        .cancel:hover {
            background: #ded5fa;
        }
    </style>
</head>

<body>

<div class="card">

    <h1>Update User</h1>

    <p class="subtitle">
        Edit the user's information below.
    </p>

    <?php if ($error != "") { ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="form-group">
            <label>Matric Number</label>
            <input
                type="text"
                value="<?php echo htmlspecialchars($user['matric']); ?>"
                disabled
            >
        </div>

        <div class="form-group">
            <label>Name</label>
            <input
                type="text"
                name="name"
                value="<?php echo htmlspecialchars($user['name']); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Access Level</label>

            <select name="role" required>
                <option value="student"
                    <?php if ($user['role'] == 'student') echo 'selected'; ?>>
                    Student
                </option>

                <option value="lecturer"
                    <?php if ($user['role'] == 'lecturer') echo 'selected'; ?>>
                    Lecturer
                </option>
            </select>
        </div>

        <div class="buttons">
            <button type="submit">Save Changes</button>
            <a href="users.php" class="cancel">Cancel</a>
        </div>

    </form>

</div>

</body>
</html>
