<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<link rel="stylesheet" type="text/css" href="dashboard_styless.css">
<a class="app" href="view_applications.php">View Applications</a>
<a class="log" href="logout.php">Logout</a>
<h2>Submit Marriage Form</h2>
<form method="POST" action="submit_form.php" enctype="multipart/form-data">
    <h2>Husband Details</h2>
    <label for="husband_name">Husband Name:</label>
    <input type="text" name="husband_name" id="husband_name" required><br>
    <label for="husband_photo">Husband Photo:</label>
    <input type="file" name="husband_photo" id="husband_photo" accept="image/*" required><br>
    <label for="husband_religion">Religion:</label>
    <input type="text" name="husband_religion" id="husband_religion" required><br>
    <label for="husband_dob">Date of Birth:</label>
    <input type="date" name="husband_dob" id="husband_dob" required><br>
    <label for="husband_marital_status">Marital Status Before Marriage:</label>
    <select name="husband_marital_status" id="husband_marital_status" required>
        <option value="Single">Single</option>
        <option value="Divorced">Divorced</option>
        <option value="Widowed">Widowed</option>
    </select><br>
    <label for="husband_address">Address:</label>
    <textarea name="husband_address" id="husband_address" required></textarea><br>
    <label for="husband_citizenship_number">Citizenship Number:</label>
    <input type="text" name="husband_citizenship_number" id="husband_citizenship_number" required><br>

    <h2>Wife Details</h2>
    <label for="wife_name">Wife Name:</label>
    <input type="text" name="wife_name" id="wife_name" required><br>
    <label for="wife_photo">Wife Photo:</label>
    <input type="file" name="wife_photo" id="wife_photo" accept="image/*" required><br>
    <label for="wife_religion">Religion:</label>
    <input type="text" name="wife_religion" id="wife_religion" required><br>
    <label for="wife_dob">Date of Birth:</label>
    <input type="date" name="wife_dob" id="wife_dob" required><br>
    <label for="wife_marital_status">Marital Status Before Marriage:</label>
    <select name="wife_marital_status" id="wife_marital_status" required>
        <option value="Single">Single</option>
        <option value="Divorced">Divorced</option>
        <option value="Widowed">Widowed</option>
    </select><br>
    <label for="wife_address">Address:</label>
    <textarea name="wife_address" id="wife_address" required></textarea><br>
    <label for="wife_citizenship_number">Citizenship Number:</label>
    <input type="text" name="wife_citizenship_number" id="wife_citizenship_number" required><br>

    <h2>Witness Details</h2>
    <label for="witness_name">Witness Name:</label>
    <input type="text" name="witness_name" id="witness_name" required><br>
    <label for="witness_address">Witness Address:</label>
    <textarea name="witness_address" id="witness_address" required></textarea><br>
    <label for="wedding_photo">Wedding Photo:</label>
    <input type="file" name="wedding_photo" id="wedding_photo" accept="image/*" required><br>

    <input type="submit" value="Submit">
</form>


