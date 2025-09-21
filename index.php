<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Sederhana</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Daftar User</h2>
    <a href="create.php" class="btn btn-primary mb-3">Tambah User</a>
    <table class="table table-bordered">
        <tr>
            <th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM users");
        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['name']."</td>
                    <td>".$row['email']."</td>
                    <td>
                        <a href='update.php?id=".$row['id']."' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='delete.php?id=".$row['id']."' class='btn btn-danger btn-sm'>Hapus</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>
