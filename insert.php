<?php
include('database.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["add"])) {

        $name = $_POST["Name"];
        $email = $_POST["Email"];
        $phone = $_POST["Phone"];
        $address = $_POST["Address"];

        if (!empty($name) && !empty($email) && !empty($phone)) {

            
            $checkStmt = mysqli_prepare($conn, "SELECT id FROM Clients WHERE Email = ?");
            mysqli_stmt_bind_param($checkStmt, "s", $email);
            mysqli_stmt_execute($checkStmt);
            mysqli_stmt_store_result($checkStmt);

            if (mysqli_stmt_num_rows($checkStmt) > 0) {
                $_SESSION['error'] = "Email is already registered!";
                mysqli_stmt_close($checkStmt);
                header("Location: index.php");
                exit;
            }

            mysqli_stmt_close($checkStmt);
            
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO Clients (Name, Email, Phone, Address) VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $address);

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['success'] = "Client Added Successfully!";
            } else {
                $_SESSION['error'] = "Error: " . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['error'] = "Please fill all required fields!";
            header("Location: index.php");
            exit();
        }
    }
}
?>