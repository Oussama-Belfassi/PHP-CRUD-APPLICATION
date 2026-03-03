<?php
include('database.php');
session_start();
if (isset($_GET['id'])) {
    $id = $_GET["id"];
    $sql = "SELECT * FROM clients WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST['save'])) {

    $newname = $_POST["Name"];
    $newEmail = $_POST["Email"];
    $newphone = $_POST["Phone"];
    $newaddress = $_POST["Address"];

    $query = "UPDATE clients
SET Name = '$newname',
    Email = '$newEmail',
    Phone = '$newphone',
    Address = '$newaddress'
WHERE id = $id";

    $result = mysqli_query($conn, $query);
    $_SESSION['success'] = "Record updated successfully!";

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Document</title>
</head>

<body>
</body>
<form action="" method="post" class="form">
    <div class="modal-body">
        <div>
            <div>
                <label for="name">Name</label>
                <input type="text" name="Name" id="name" required placeholder="Your Name" value="<?php echo $row['Name']; ?>">
            </div>
            <div>
                <label for="email">Email</label>
                <input type="email" name="Email" id="email" required placeholder="Your Email" value="<?php echo $row['Email']; ?>">
            </div>
            <div>
                <label for="phone">Phone</label>
                <input type="text" name="Phone" id="phone" required placeholder="Your Phone" value="<?php echo $row['Phone']; ?>">
            </div>
            <div>
                <label for="address">Address</label>
                <input type="text" name="Address" id="address" required placeholder="Your Address" value="<?php echo $row['Address']; ?>">
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-primary" name="save">Save</button>
    </div>
</form>

</html>