<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>
<link rel="stylesheet" href="style.css">
<body>
    <header>
        <h1>Event Registration Form<h1>
    </header>
    <main>
        <div>
            <form method="POST">
    Full_Name: <input type="text" name="Full_Name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Phone: <input type="text" name="phone" required><br><br>
    Event_Name: <input type="text" name="event_name"  required><br><br>
    Registration_Fee: <input type="text" name="registration_fee" required><br><br>
    <button type="submit">Register</button>
    </form>
    </div>        
    </main>
    <footer>
         <p>&copy; <?php echo date("Y"); ?> Event Registration System</p>        
    </footer>

</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("INSERT INTO registrations (full_name, email, phone, event_name, registration_fee) VALUES (?,?,?,?,?)");
    $stmt->execute([
        $_POST['Full_Name'],         
        $_POST['email'],
        $_POST['phone'],
        $_POST['event_name'],
        $_POST['registration_fee']
    ]);

    echo "Event Registered Successfully";
}
?>