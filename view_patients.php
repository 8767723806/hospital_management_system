<?php
include('../includes/db_connect.php');

$query = "SELECT * FROM patientss"; // double 's' in table name
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Patients</title>
    <style>
        body {
            background-color: #111;
            color: #fff;
            font-family: Arial, sans-serif;
            padding: 40px;
        }

        h2 {
            text-align: center;
            color: #00f7ff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #333;
            text-align: center;
        }

        th {
            background-color: #00c2cc;
            color: #000;
        }

        tr:nth-child(even) {
            background-color: #222;
        }

        .footer-btn {
            margin-top: 30px;
            text-align: center;
        }

        .footer-btn .btn {
            background-color: #00c2cc;
            color: #000;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: bold;
            box-shadow: 0 0 15px #00f7ff;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .footer-btn .btn:hover {
            background-color: #00a3aa;
            box-shadow: 0 0 20px #00f7ff;
        }
    </style>
</head>
<body>

<h2>All Patients</h2>

<?php if (mysqli_num_rows($result) > 0): ?>
    <table>
        <tr>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Address</th>
            <th>Phone</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['age']) ?></td>
            <td><?= htmlspecialchars($row['gender']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
        </tr>
        <?php } ?>
    </table>
<?php else: ?>
    <p style="text-align:center;">No patients found.</p>
<?php endif; ?>

<div class="footer-btn">
    <a href="dashboard.php" class="btn">🏠 Go to Dashboard</a>
</div>

</body>
</html>
