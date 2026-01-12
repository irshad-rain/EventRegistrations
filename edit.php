<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>
<body>
    <header>
        <h1>Event Registration Form<h1>
    </header>
    <main>
        <div>
           <form method="POST">
    Full Name: <input type="text" name="full_name" value="<?php echo $reg['full_name']; ?>" required maxlength="60"><br><br>
    Email: <input type="email" name="email" value="<?php echo $reg['email']; ?>" required><br><br>
    Phone: <input type="text" name="phone" value="<?php echo $reg['phone']; ?>" required><br><br>
    Event Name: <input type="text" name="event_name" value="<?php echo $reg['event_name']; ?>" required><br><br>
    Registration Fee: <input type="number" name="registration_fee" value="<?php echo $reg['registration_fee']; ?>" required step="0.01"><br><br>
    <button type="submit">Update</button>
</form>
        </div>
    <footer>
        
    </footer>

</body>
</html>

<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("ID missing");
}   

$_id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$student = $stmt->fetch();
?>


<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST"); {
$stmt = $conn->prepare("UPDATE students SET name=?, emai=?, course=? WHERE id=?");
$stmt->execute([
       $_POST['Full_Name'],         
        $_POST['email'],
        $_POST['phone'],
        $_POST['event_name'],
        $_POST['registration_fee'],
    $id
]);
}
header("Location: index.php")
?>