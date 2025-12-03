<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "hospital-management";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM doctors";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Doctors</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: #000;
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .container {
            background: #1a1a1a;
            padding: 30px;
            width: 100%;
            max-width: 1000px;
            border-radius: 16px;
            box-shadow: 0 0 20px rgba(0, 247, 255, 0.1);
        }

        h2 {
            text-align: center;
            color: #00f7ff;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        table th, table td {
            padding: 14px 12px;
            border-bottom: 1px solid #444;
            text-align: left;
        }

        table th {
            background-color: #00c2cc;
            color: #000;
        }

        table tr:hover {
            background-color: #2e2e2e;
            transition: 0.3s ease;
        }

        .btn {
            background-color: #00c2cc;
            color: #000;
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s ease;
            text-decoration: none;
            box-shadow: 0 0 18px #00f7ff;
            font-weight: bold;
        }

        .btn:hover {
            background-color: #00aeb8;
            box-shadow: 0 0 24px #00f7ff;
        }

        .footer-btn {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }

            table thead {
                display: none;
            }

            table tr {
                margin-bottom: 15px;
                border: 1px solid #333;
                border-radius: 8px;
                padding: 10px;
                background-color: #2c2c2c;
            }

            table td {
                position: relative;
                padding-left: 50%;
                text-align: left;
            }

            table td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                font-weight: bold;
                color: #aaa;
            }

            .dashboard-btn {
                display: inline-block;
                background-color: #00c2cc;
                color: #000;
                padding: 12px 24px;
                font-size: 16px;
                font-weight: bold;
                border-radius: 10px;
                text-decoration: none;
                box-shadow: 0 4px 15px rgba(0, 242, 255, 0.3);
                transition: all 0.3s ease;
                border: none;
                cursor: pointer;
            }

            .dashboard-btn:hover {
                background-color: #00a3aa;
                color: #fff;
                box-shadow: 0 6px 20px rgba(0, 242, 255, 0.5);
                transform: translateY(-2px);
            }

            .footer-btn {
                    text-align: center;
                    margin-top: 40px;
                    padding-bottom: 30px;
                }

                .dashboard-btn {
                    display: inline-block;
                    background-color: #00c2cc;
                    color: #000;
                    padding: 12px 28px;
                    font-size: 16px;
                    font-weight: bold;
                    border-radius: 12px;
                    text-decoration: none;
                    box-shadow: 0 4px 15px rgba(0, 242, 255, 0.3);
                    transition: all 0.3s ease;
                    border: none;
                    cursor: pointer;
                }

                .dashboard-btn:hover {
                    background-color: #009fa5;
                    color: #fff;
                    box-shadow: 0 6px 20px rgba(0, 242, 255, 0.5);
                    transform: scale(1.05);
                }


        }
    </style>
</head>
<body>

<div class="container">
    <h2>🩺 Doctor List</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Specialization</th>
                <th>Phone</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td data-label="Name"><?= htmlspecialchars($row['name']) ?></td>
                <td data-label="Specialization"><?= htmlspecialchars($row['specialization']) ?></td>
                <td data-label="Phone"><?= htmlspecialchars($row['phone']) ?></td>
                <td data-label="Email"><?= htmlspecialchars($row['email']) ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <div class="footer-btn">
    <a href="dashboard.php" class="dashboard-btn">🏠 Go to Dashboard</a>
</div>

</div>

</body>
</html>
