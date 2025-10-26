<?php
include('db_connection.php');
session_start();

// if ($_SESSION['role'] != 'admin') {
//     header('Location: index.php');
//     exit;
// }
$id = $_SESSION['user_id'];

$forms = $conn->query("SELECT * FROM marriage_forms WHERE submitted_by = $id")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Marriage Registration Applications</title>
    <link href="https://fonts.googleapis.com/css2?family=Titillium+Web:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Titillium Web', sans-serif;
            margin: 20px;
            padding: 0;
            background-color: #f9f9f9;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        h2 {
            text-align: center;
        }
        a {
            text-align: center;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            padding: 5px 8px;
            background: #007bff;
        }

        a:hover {
            background: #0056b3;
        }

    </style>
</head>
<body>
<a href="dashboard.php">Go Back</a>

<h2>Your Marriage Registration Applications</h2>
<table>
    <tr>
        <th>Husband Name</th>
        <th>Husband Photo</th>
        <th>Husband Date Of Birth</th>
        <th>Husband Address</th>
        <th>Husband Citizenship Number</th>
        <th>Wife Name</th>
        <th>Wife Photo</th>
        <th>Wife Date Of Birth</th>
        <th>Wife Address</th>
        <th>Wife Citizenship Number</th>
        <th>Witness Name</th>
        <th>Witness Address</th>
        <th>Wedding Photo</th>
        <th>Status</th>
        

    </tr>
    <?php foreach ($forms as $form): ?>
    <tr>
        <td><?= htmlspecialchars($form['husband_name']) ?></td>
        <td><img src="<?=($form['husband_photo']) ?>" alt="Husband Photo" width="50"></td>
        <td><?= htmlspecialchars($form['husband_date_of_birth']) ?></td>
        <td><?= htmlspecialchars($form['husband_address']) ?></td>
        <td><?= htmlspecialchars($form['husband_CN']) ?></td>
        <td><?= htmlspecialchars($form['wife_name']) ?></td>
        <td><img src="<?= ($form['wife_photo']) ?>" alt="Wife Photo" width="50"></td>
        <td><?= htmlspecialchars($form['wife_date_of_birth']) ?></td>
        <td><?= htmlspecialchars($form['wife_address']) ?></td>
        <td><?= htmlspecialchars($form['wife_CN']) ?></td>
        <td><?= htmlspecialchars($form['witness_name']) ?></td>
        <td><?= htmlspecialchars($form['witness_address']) ?></td>
        <td><img src="<?= ($form['wedding_photo']) ?>" alt="Wedding Photo" width="50"></td>
        
        <td><?= htmlspecialchars($form['status']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
