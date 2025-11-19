<?php
// process_contact.php
require_once 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Menggunakan Prepared Statement untuk mencegah SQL Injection
    $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        // Redirect ke halaman kontak dengan pesan sukses
        header("Location: contact.php?status=success");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
 $conn->close();
?>