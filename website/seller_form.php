<?php
$conn = new mysqli("localhost", "root", "", "buyit");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// adding check for robot
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $secretKey = "6LceG4srAAAAAAMvmTQUebD4BaP4ABkH_58QtwFp";
    $responseKey = isset($_POST['g-recaptcha-response']) ? $_POST['g-recaptcha-response'] : '';
    $userIP = $_SERVER['REMOTE_ADDR'];

    $url = "https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$responseKey&remoteip=$userIP";
    $response = file_get_contents($url);
    $response = json_decode($response);

    if (!(isset($response->success) && $response->success)) {
        echo "Please verify that you are not a robot.";
        exit;
    }
} else {
    echo "Invalid request method.";
    exit;
}

//retrieve
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['seller_name'];
    $district = $_POST['seller_district'];
    $tel = $_POST['seller_tel'];
    $email = $_POST['seller_email'];
    $password = $_POST['seller_password'];
    $username = $_POST['seller_username'];
    $password = password_hash($password, PASSWORD_DEFAULT); // Hash the password for security
} else {
    echo "No data received.";
    exit;
}

//insert
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $check_sql = "SELECT * FROM seller WHERE seller_email = '$email' OR seller_username = '$username'";
    $result = mysqli_query($conn, $check_sql);
    if (mysqli_num_rows($result) > 0) {
        $message = "<p style='color:red;'>User with this email or username already exists.</p>";
    }
}
if (!empty($message)) {
    echo $message;
} else {
    $stmt = $conn->prepare("INSERT INTO seller (seller_name, seller_district, seller_tel, seller_email, seller_username, seller_password) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ssssss", $name, $district, $tel, $email, $username, $password);
    if ($stmt->execute()) {
        echo "Registration successful.";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();

if (!empty($message)) {
    echo "<script>alert('User with this email or username already exists.'); window.location.href='seller_signup.php';</script>";
    exit;
} else {
    echo "<script>alert('Registration successful. now login'); window.location.href='login.php';</script>";
    exit;
}
?>
