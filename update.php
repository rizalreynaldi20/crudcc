<?php include 'db.php'; ?>
<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM users WHERE id=$id");
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Edit User</title></head>
<body>
    <h2>Edit User</h2>
    <form method="POST">
        Nama: <input type="text" name="name" value="<?= $user['name'] ?>"><br>
        Email: <input type="email" name="email" value="<?= $user['email'] ?>"><br>
        <button type="submit" name="update">Update</button>
    </form>

    <?php
    if(isset($_POST['update'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $conn->query("UPDATE users SET name='$name', email='$email' WHERE id=$id");
        header("Location: index.php");
    }
    ?>
</body>
</html>
