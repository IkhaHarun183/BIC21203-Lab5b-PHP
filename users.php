
<?php

session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$sql = "SELECT matric, name, role FROM users";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f0ff;
            padding: 40px;
            color: #292442;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #6247aa;
            font-size: 30px;
        }

        .welcome {
            color: #77718d;
            margin-top: 8px;
        }
        .logout {
    background: #ffe8e8;
    color: #d64545;
    padding: 11px 20px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: bold;
    font-size: 14px;
}

.logout:hover {
    background: #d64545;
    color: white;
}

        .card {
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(80, 60, 130, 0.08);
        }

        .card h2 {
            color: #6247aa;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #888;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #eee9ff;
            color: #6247aa;
            padding: 16px;
            text-align: left;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #eeeaf5;
        }

        tr:hover {
            background: #faf9ff;
        }

        .role {
            background: #eee9ff;
            color: #6247aa;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        .action a {
            text-decoration: none;
            padding: 8px 13px;
            border-radius: 7px;
            font-size: 13px;
            margin-right: 5px;
        }

        .update {
            background: #eee9ff;
            color: #6247aa;
        }

        .delete {
            background: #ffe8e8;
            color: #d64545;
        }

        .update:hover {
            background: #6247aa;
            color: white;
        }

        .delete:hover {
            background: #d64545;
            color: white;
        }

        .footer {
            text-align: center;
            color: #999;
            margin-top: 25px;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            body {
                padding: 20px;
            }

            .card {
                padding: 15px;
                overflow-x: auto;
            }

            .header h1 {
                font-size: 24px;
            }

            table {
                min-width: 550px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
    <div>
        <h1>Users Dashboard</h1>
        <p class="welcome">
            Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!
        </p>
    </div>

    <a href="logout.php" class="logout">Logout</a>
</div>

    <div class="card">

        <h2>Users List</h2>
        <p class="subtitle">Manage registered users in the system.</p>

        <table>

            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th>Action</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>
                <td><?php echo htmlspecialchars($row['matric']); ?></td>

                <td><?php echo htmlspecialchars($row['name']); ?></td>

                <td>
                    <span class="role">
                        <?php echo htmlspecialchars($row['role']); ?>
                    </span>
                </td>

                <td class="action">

                    <a class="update"
                       href="update.php?matric=<?php echo urlencode($row['matric']); ?>">
                        Update
                    </a>

                    <a class="delete"
                       href="delete.php?matric=<?php echo urlencode($row['matric']); ?>"
                       onclick="return confirm('Are you sure you want to delete this user?');">
                        Delete
                    </a>

                </td>
            </tr>

            <?php } ?>

        </table>

    </div>

    <p class="footer">User Management System © 2026</p>

</div>

</body>
</html>
