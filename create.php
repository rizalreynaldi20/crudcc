<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Tambah User</title></head>
<body>
    <h2>Tambah User</h2>
    <form method="POST">
        Nama: <input type="text" name="name"><br>
        Email: <input type="email" name="email"><br>
        <button type="submit" name="submit">Simpan</button>
    </form>

    <?php
    if(isset($_POST['submit'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $conn->query("INSERT INTO users (name,email) VALUES ('$name','$email')");
        header("Location: index.php");
    }
    ?>
</body>
</html>
