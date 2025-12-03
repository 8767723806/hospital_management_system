<?php
include('../includes/auth.php');
include('../includes/db_connect.php');

// Fetch patients and doctors
$patients = mysqli_query($conn, "SELECT * FROM patientss"); // Changed from 'patients'
$doctors = mysqli_query($conn, "SELECT * FROM doctors");

// Handle appointment form submission
if (isset($_POST['submit'])) {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['appointment_date'];

    $query = "INSERT INTO appointments (patient_id, doctor_id, appointment_date)
              VALUES ('$patient_id', '$doctor_id', '$date')";

    if (mysqli_query($conn, $query)) {
        $msg = "<div class='success-msg'>Appointment booked successfully ✅</div>";
    } else {
        $msg = "<div class='error-msg'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// Fetch all appointments with doctor and patient names
$appointments_query = "
    SELECT a.id, p.name AS patient, d.name AS doctor, a.appointment_date
    FROM appointments a
    JOIN patientss p ON a.patient_id = p.id
    JOIN doctors d ON a.doctor_id = d.id
";

$appointments = mysqli_query($conn, $appointments_query);
if (!$appointments) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background-color: #000;
            font-family: 'Segoe UI', sans-serif;
            color: #fff;
            margin: 0;
            padding: 40px 10px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: #1a1a1a;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.1);
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            color: #00f7ff;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            color: #ddd;
        }

        select, input[type="date"] {
            width: 100%;
            padding: 12px;
            background: #2c2c2c;
            color: #fff;
            border: 1px solid #444;
            border-radius: 8px;
            margin-top: 8px;
        }

        button {
            margin-top: 25px;
            width: 100%;
            padding: 14px;
            background-color: #00c2cc;
            color: #000;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s ease;
            box-shadow: 0 0 20px #00f7ff;
        }

        button:hover {
            background-color: #00aeb6;
        }

        .success-msg {
            background: #0f5132;
            color: #00ff99;
            padding: 10px;
            margin-bottom: 20px;
            text-align: center;
            border-radius: 8px;
        }

        .error-msg {
            background: #5c1f1f;
            color: #ff6666;
            padding: 10px;
            margin-bottom: 20px;
            text-align: center;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 35px;
            background: #2a2a2a;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #444;
        }

        th {
            background-color: #00c2cc;
            color: #000;
        }

        td {
            color: #eee;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }

            table, th, td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🗓️ Book Appointment</h2>
        
        <?php if (isset($msg)) echo $msg; ?>

        <form method="POST">
            <label>Patient:</label>
            <select name="patient_id" required>
                <option value="">Select Patient</option>
                <?php while ($p = mysqli_fetch_assoc($patients)) {
                    echo "<option value='{$p['id']}'>{$p['name']}</option>";
                } ?>
            </select>

            <label>Doctor:</label>
            <select name="doctor_id" required>
                <option value="">Select Doctor</option>
                <?php while ($d = mysqli_fetch_assoc($doctors)) {
                    echo "<option value='{$d['id']}'>{$d['name']}</option>";
                } ?>
            </select>

            <label>Date:</label>
            <input type="date" name="appointment_date" required>

            <button type="submit" name="submit">➕ Book Appointment</button>
        </form>

        <h2>📋 All Appointments</h2>
        <table>
            <tr>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Date</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($appointments)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['patient']) ?></td>
                    <td><?= htmlspecialchars($row['doctor']) ?></td>
                    <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                </tr>
            <?php } ?>
        </table>
        <div class="footer-btn">
        <a href="dashboard.php" class="btn">🏠 Go to Dashboard</a>
    </div>
</div>
    </div>
    
</body>
</html>
