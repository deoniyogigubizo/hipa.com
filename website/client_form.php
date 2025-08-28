<?php
$conn = new mysqli("localhost", "root", "", "buyit");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
else {
    echo "connection successfully";
};
//retrieve
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['client_name'];
    $district = $_POST['client_district'];
    $sector = $_POST['client_sector'];
    $tel = $_POST['client_tel'];
    $email = $_POST['client_email'];
    $password = $_POST['client_password'];
    $username = $_POST['client_username'];
    $password = password_hash($password, PASSWORD_DEFAULT); // Hash the password for security
} else {
    echo "No data received.";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $check_sql = "SELECT * FROM client WHERE client_email = '$email' OR client_username = '$username'";
    $result = mysqli_query($conn, $check_sql);
    if (mysqli_num_rows($result) > 0) {
        echo "User with this email or username already exists.";
    } else {
        $sql = "INSERT INTO client (client_name, client_district, client_sector, client_tel, client_email, client_username, client_password) VALUES ('$name', '$district', '$sector', '$tel', '$email', '$username', '$password')";
        if (mysqli_query($conn, $sql)) {
            echo "Registration successful.";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

?>