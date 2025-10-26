<?php
include('db_connection.php');
session_start();

if ($_SESSION['role'] != 'admin') {
    header('Location: index.php');
    exit;
}

$forms = $conn->query("SELECT * FROM marriage_forms WHERE status = 'pending'")->fetchAll();
$forms_rejected = $conn->query("SELECT * FROM marriage_forms WHERE status = 'rejected'")->fetchAll();
$forms_accepted = $conn->query("SELECT * FROM marriage_forms WHERE status = 'accepted'")->fetchAll();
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
                padding: 5px;
                text-align: center;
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
                text-align: left;
            }
            a {
                position: absolute;
                top: 30px;
                right: 40px;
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
        <h2>Pending Forms</h2>
        <?php if (!empty($forms)): ?>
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
                <th>Option</th>
            </tr>
            <?php foreach ($forms as $form): ?>
            <tr>
                <td><?= htmlspecialchars($form['husband_name']) ?></td>
                <td><img src="<?= htmlspecialchars($form['husband_photo']) ?>" alt="Husband Photo" width="50"></td>
                <td><?= htmlspecialchars($form['husband_date_of_birth']) ?></td>
                <td><?= htmlspecialchars($form['husband_address']) ?></td>
                <td><?= htmlspecialchars($form['husband_CN']) ?></td>
                <td><?= htmlspecialchars($form['wife_name']) ?></td>
                <td><img src="<?= htmlspecialchars($form['wife_photo']) ?>" alt="Wife Photo" width="50"></td>
                <td><?= htmlspecialchars($form['wife_date_of_birth']) ?></td>
                <td><?= htmlspecialchars($form['wife_address']) ?></td>
                <td><?= htmlspecialchars($form['wife_CN']) ?></td>
                <td><?= htmlspecialchars($form['witness_name']) ?></td>
                <td><?= htmlspecialchars($form['witness_address']) ?></td>
                <td><img src="<?= htmlspecialchars($form['wedding_photo']) ?>" alt="Wedding Photo" width="50"></td>
                <td><?= htmlspecialchars($form['status']) ?></td>
                <td><?php foreach ($forms as $form): ?>
                        <form method="POST" action="approve_form.php">
                            <input type="hidden" name="form_id" value="<?= $form['id'] ?>">
                            <button type="submit" name="action" value="accept">Accept</button>
                            <button type="submit" name="action" value="reject">Reject</button>
                        </form>
                    <?php endforeach; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php else: ?>
        <p>No forms available.</p>
        <?php endif; ?>


        <h2>Accepted Marriage Registration Applications</h2>
        <?php if (!empty($forms_accepted)): ?>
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
            <?php foreach ($forms_accepted as $form): ?>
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
        <?php else: ?>
        <p>No forms available.</p>
        <?php endif; ?>
        <h2>Rejected Marriage Registration Applications</h2>
        <?php if (!empty($forms_rejected)): ?>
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
            <?php foreach ($forms_rejected as $form): ?>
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
        <?php else: ?>
        <p>No forms available.</p>
        <?php endif; ?>
        <a href="logout.php">Logout</a>
    </body>
</html>
