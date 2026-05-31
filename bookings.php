<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Use null coalescing operator to avoid undefined index notices
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $salon = $_POST['salon'] ?? '';
    $service = $_POST['service'] ?? '';
    
    $gender = $_POST['gender'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';

    // Connect to the database
    $conn = new mysqli("localhost", "root", "", "test");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Optional: Validate required fields
    if (empty($name) || empty($phone) || empty($salon) || empty($service) || empty($gender) || empty($date) || empty($time)) {
        echo "Please fill in all required fields.";
        exit();
    }

    // Prepare and bind the statement
    $stmt = $conn->prepare("INSERT INTO appointments (name, phone, salon, service, gender, date, time) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $phone, $salon, $service, $gender, $date, $time);

    if ($stmt->execute()) {
        // Redirect to thank you page on success
        header("Location: thankyou.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>
