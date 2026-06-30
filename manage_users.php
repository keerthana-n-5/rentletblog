<?php
require 'auth.php';

if (!isAdmin()) {
    die("Access Denied! Only Admin can view this page.");
}

$result = $conn->query("SELECT id, name, username, mobile, role FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Manage Users</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <h2 class="mb-4">Manage Users</h2>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">

            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Username</th>
                <th>Mobile</th>
                <th>Role</th>
            </tr>

        </thead>

        <tbody>

        <?php while($row = $result->fetch_assoc()) { ?>

            <tr>

                <td><?php echo $row['id']; ?></td>

                <td><?php echo htmlspecialchars($row['name']); ?></td>

                <td><?php echo htmlspecialchars($row['username']); ?></td>

                <td><?php echo htmlspecialchars($row['mobile']); ?></td>

                <td>

                    <?php
                    if($row['role']=="admin"){
                        echo "<span class='badge bg-danger'>Admin</span>";
                    }
                    elseif($row['role']=="editor"){
                        echo "<span class='badge bg-warning text-dark'>Editor</span>";
                    }
                    else{
                        echo "<span class='badge bg-primary'>User</span>";
                    }
                    ?>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>

</html>