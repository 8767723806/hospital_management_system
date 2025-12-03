<?php
include('../includes/auth.php');
include('../includes/db_connect.php');

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $query = "INSERT INTO doctors (name, specialization, phone, email) 
              VALUES ('$name', '$specialization', '$phone', '$email')";
    mysqli_query($conn, $query);
    $message = "🎉 Doctor added successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Doctor - Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #000000;
            font-family: 'Segoe UI', sans-serif;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card {
            background: #1a1a1a;
            padding: 40px;
            width: 100%;
            max-width: 520px;
            border-radius: 18px;
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.2);
            animation: popUp 0.7s ease;
        }

        @keyframes popUp {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #00f7ff;
            letter-spacing: 1px;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 14px 16px;
            margin: 10px 0 20px;
            border: none;
            border-radius: 10px;
            background-color: #2c2c2c;
            color: #fff;
            font-size: 15px;
            transition: 0.3s;
        }

        input:focus {
            outline: none;
            background-color: #3d3d3d;
            box-shadow: 0 0 8px #00c6ff;
        }

        button {
            background-color: #00f7ff;
            color: #000;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
            transition: 0.3s;
            font-weight: bold;
            box-shadow: 0 0 12px #00f7ff;
        }

        button:hover {
            background-color: #00c2cc;
            box-shadow: 0 0 18px #00f7ff;
        }

        .success-msg {
            background-color: #27ae60;
            color: #fff;
            text-align: center;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 10px;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .back-button {
            background-color: #555;
            color: #fff;
            margin-top: 15px;
            text-align: center;
            display: block;
            padding: 12px;
            text-decoration: none;
            border-radius: 10px;
            transition: 0.3s;
            font-weight: bold;
        }

        .back-button:hover {
            background-color: #888;
            box-shadow: 0 0 10px #888;
        }

        @media (max-width: 500px) {
            .card {
                margin: 20px;
                padding: 30px;
            }
        }
    </style>
</head>
<body>

<div class="card">
    <h2>🩺 Add New Doctor</h2>

    <?php if (isset($message)) echo "<div class='success-msg'>$message</div>"; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Doctor Name" required>
        <input type="text" name="specialization" placeholder="Specialization" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <button type="submit" name="submit">✅ Add Doctor</button>
    </form>
  <div class="footer-btn">
   
        <a href="dashboard.php" class=" btn">🏠  Go to Dashboard</a>
    </div>
  


</div>

</body>
</html>
