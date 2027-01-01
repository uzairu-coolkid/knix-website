<?php
require_once 'db_config.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize data
    $name = isset($_POST['fullname']) ? $_POST['fullname'] : (isset($_POST['name']) ? $_POST['name'] : '');
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    $company = isset($_POST['company']) ? $_POST['company'] : '';
    $position = isset($_POST['service']) ? $_POST['service'] : (isset($_POST['subject']) ? $_POST['subject'] : '');
    $budget = isset($_POST['budget']) ? $_POST['budget'] : '';
    $deadline = isset($_POST['deadline']) && !empty($_POST['deadline']) ? $_POST['deadline'] : null;
    $experience = isset($_POST['message']) ? $_POST['message'] : '';

    if (empty($name) || empty($email) || empty($experience)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO applicants (name, email, phone, company, position, budget, deadline, experience) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $email, $phone, $company, $position, $budget, $deadline, $experience);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Thank you for your request! We will get back to you soon.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'There was an error processing your request. Please try again.']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
