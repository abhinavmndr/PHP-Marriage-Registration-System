<link rel="stylesheet" href="submit_form_styles.css">
<?php
include('db_connection.php');
session_start();

// Retrieve form data
$husband_name = $_POST['husband_name'];
$husband_religion = $_POST['husband_religion'];
$husband_dob = $_POST['husband_dob'];
$husband_marital_status = $_POST['husband_marital_status'];
$husband_address = $_POST['husband_address'];
$husband_citizenship_number = $_POST['husband_citizenship_number'];

$wife_name = $_POST['wife_name'];
$wife_religion = $_POST['wife_religion'];
$wife_dob = $_POST['wife_dob'];
$wife_marital_status = $_POST['wife_marital_status'];
$wife_address = $_POST['wife_address'];
$wife_citizenship_number = $_POST['wife_citizenship_number'];

$witness_name = $_POST['witness_name'];
$witness_address = $_POST['witness_address'];
$submitted_by = $_SESSION['user_id'];

// Handle file uploads
$target_dir = "uploads/";
$husband_photo_path = $target_dir . basename($_FILES["husband_photo"]["name"]);
$wife_photo_path = $target_dir . basename($_FILES["wife_photo"]["name"]);
$wedding_photo_path = $target_dir . basename($_FILES["wedding_photo"]["name"]);

move_uploaded_file($_FILES["husband_photo"]["tmp_name"], $husband_photo_path);
move_uploaded_file($_FILES["wife_photo"]["tmp_name"], $wife_photo_path);
move_uploaded_file($_FILES["wedding_photo"]["tmp_name"], $wedding_photo_path);
try {
    // Prepare SQL statement with all fields
    $stmt = $conn->prepare("INSERT INTO marriage_forms 
        (husband_name, husband_photo, husband_religion, husband_date_of_birth, husbandSBM, husband_address, husband_CN, wife_name, wife_photo, wife_religion, wife_date_of_birth, wifeSBM, wife_address, wife_CN, witness_name, witness_address, wedding_photo, status, submitted_by) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)");

    $stmt->execute([
        $husband_name, $husband_photo_path, $husband_religion, $husband_dob, $husband_marital_status, $husband_address, $husband_citizenship_number, $wife_name, $wife_photo_path,  $wife_religion, $wife_dob, $wife_marital_status, $wife_address, $wife_citizenship_number, $witness_name, $witness_address, $wedding_photo_path,  $submitted_by
    ]);

    echo "Form submitted successfully!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$conn = null;
?>

<a href="dashboard.php">Go Back</a>
