<?php
include('../includes/auth.php');
include('../includes/db_connect.php');

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    $query = "INSERT INTO patientss (name, age, gender, address, phone)
              VALUES ('$name', '$age', '$gender', '$address', '$phone')";
    mysqli_query($conn, $query);
    $message = "Patient added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Patient</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #000;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background: #1e1e1e;
            padding: 35px;
            border-radius: 16px;
            width: 95%;
            max-width: 480px;
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.1);
            animation: fadeIn 0.6s ease-in-out;
            color: #fff;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            color: #00f7ff;
            margin-bottom: 25px;
        }

        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            margin-bottom: 20px;
            background: #2c2c2c;
            color: #fff;
            border: 1px solid #444;
            border-radius: 8px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #00f7ff;
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        button {
            background-color: #00c2cc;
            color: #000;
            border: none;
            padding: 12px;
            width: 100%;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s ease;
            box-shadow: 0 0 18px #00f7ff;
        }

        button:hover {
            background-color: #00a3aa;
        }

        .success-msg {
            color: #00ff99;
            text-align: center;
            margin-bottom: 15px;
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 25px;
                margin: 10px;
            }
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add New Patient</h2>

    <?php if (isset($message)) { echo "<div class='success-msg'>$message</div>"; } ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="number" name="age" placeholder="Age" required>

        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <textarea name="address" placeholder="Address" required></textarea>
        <input type="text" name="phone" placeholder="Phone Number" required>

        <button type="submit" name="submit">➕ Add Patient</button>
    </form>
<div class="footer-btn">
        <a href="dashboard.php" class="btn">🏠 Go to Dashboard</a>
    </div>
</div>


</body>
</html>
