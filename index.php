<?php include 'db.php' ?>

<table border="1" cellpadding="10">
    <tr>
        <th>Id</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Event_Name</th>
        <th>Registration_Fee</th>
        <th>Registered_at</th>

    </tr>
    <?php 
    $stmt = $conn->query("SELECT * FROM registrations ORDER BY registered_at DESC LIMIT 10");
    while($row = $stmt->fetch()) {
        echo "  <tr>
        <td>{$row['id']}</td>
        <td>{$row['full_name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['phone']}</td>
        <td>{$row['event_name']}</td>
        <td>{$row['registration_fee']}</td>
        <td>" . date("d-m-Y", strtotime($row['registered_at'])) . "</td>
        <td>
            <a href='edit.php?id={$row['id']}'>Edit</a>
            <a href='delete.php?id={$row['id']}'>Delete</a>
        </td>
    </tr>";
    }
    ?>
</table>
