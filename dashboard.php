<?php
include('../includes/auth.php');
include('../includes/db_connect.php');

$doctorsCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM doctors"))['count'];
$patientsCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM patientss"))['count'];
$appointmentsCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM appointments"))['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #121212;
            color: #fff;
        }

        .container {
            display: flex;
        }

        .main-content {
            flex: 1;
            padding: 30px;
            margin-right: 260px;
            overflow-y: auto;
        }

        .sidebar {
            width: 260px;
            background-color: #1f1f1f;
            position: fixed;
            right: 0;
            top: 0;
            height: 100vh;
            padding: 20px;
            box-shadow: -2px 0 5px rgba(0, 0, 0, 0.5);
            z-index: 10;
        }

        .profile {
            text-align: center;
            margin-bottom: 10px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .profile img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 2px solid #00ffcc;
            transition: transform 0.3s ease;
        }

        .profile:hover img {
            transform: scale(1.1);
        }

        .profile h3 {
            margin-top: 10px;
            color: #00ffcc;
        }

        .profile-details {
            display: none;
            text-align: center;
            color: #00ffcc;
            margin-bottom: 20px;
        }

        .profile-details.show {
            display: block;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin: 20px 0;
        }

        .sidebar ul li a {
            color: #ccc;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }

        .sidebar ul li a:hover {
            color: #00ffcc;
            padding-left: 10px;
        }

        h1 {
            font-size: 28px;
            color: #00ffcc;
        }

        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .card {
            background-color: #1e1e1e;
            padding: 20px;
            border-radius: 12px;
            flex: 1;
            min-width: 250px;
            box-shadow: 0 4px 12px rgba(0, 255, 255, 0.1);
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card h2 {
            margin: 0 0 10px;
            color: #00f7ff;
        }

        .services {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .service-box {
            background-color: #1e1e1e;
            border: 1px solid #00f7ff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0, 247, 255, 0.3);
        }

        .service-box i {
            color: #00f7ff;
            margin-bottom: 10px;
            display: block;
        }

        .service-box h3 {
            color: #00f7ff;
        }

        .service-box p {
            font-size: 14px;
            color: #ccc;
        }

        .service-box a {
            display: inline-block;
            margin-top: 10px;
            background-color: #00c2cc;
            padding: 8px 16px;
            color: #000;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .service-box a:hover {
            background-color: #00a3aa;
        }

        .about-us {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #1e1e1e;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 247, 255, 0.2);
        }

        .about-text {
            flex: 1;
            padding-right: 20px;
        }

        .about-text h2 {
            color: #00f7ff;
            margin-bottom: 10px;
        }

        .about-text p {
            color: #ccc;
            font-size: 16px;
        }

        .about-image {
            flex-shrink: 0;
        }

        .about-image img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #00ffcc;
        }

        .contact-info {
            background-color: #1e1e1e;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 247, 255, 0.3);
        }

        .contact-info h2 {
            color: #00f7ff;
            margin-bottom: 15px;
        }

        .contact-info ul {
            list-style: none;
            padding: 0;
        }

        .contact-info ul li {
            padding: 8px 0;
            font-size: 15px;
            color: #ccc;
        }

        .contact-info ul li span {
            font-weight: bold;
            color: #00c2cc;
        }

        @media (max-width: 768px) {
            .services {
                grid-template-columns: repeat(2, 1fr);
            }

            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-right: 0;
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            .services {
                grid-template-columns: repeat(1, 1fr);
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="main-content">
        
        <h1>Welcome to Admin Rohini</h1>

        <div class="cards">
            <div class="card" onclick="alert('Total Doctors: <?= $doctorsCount ?>')">
                <h2>Total Doctors</h2>
                <p><?= $doctorsCount ?></p>
            </div>
            <div class="card" onclick="alert('Total Patients: <?= $patientsCount ?>')">
                <h2>Total Patients</h2>
                <p><?= $patientsCount ?></p>
            </div>
            <div class="card" onclick="alert('Total Appointments: <?= $appointmentsCount ?>')">
                <h2>Total Appointments</h2>
                <p><?= $appointmentsCount ?></p>
            </div>
        </div>

        <div class="about-us">
            <div class="about-text">
                <h2>About Us</h2>
                <p>"Empowering Lives Through Quality Healthcare."</p>
                <p>"Your Health, Our Commitment."</p>
            </div>
            <div class="about-image">
                <img src="https://tse4.mm.bing.net/th/id/OIP.sqWc5OgexKHOX7H0Px-CeAHaHk?pid=Api&P=0&h=180" alt="About Us Image">
            </div>
        </div>

       <h2 style="color:#00f7ff;">Our Services</h2>
<div class="services">
    <div class="service-box" data-message="We provide free regular health checkups to ensure early detection and wellness.">
        <i class="fas fa-stethoscope fa-2x"></i>
        <h3>Free Checkup</h3>
        <p>Regular health checkups at no cost for all registered patients.</p>
        <a href="#">Learn More</a>
    </div>
    <div class="service-box" data-message="Ambulances available 24/7 with trained medical staff for emergencies.">
        <i class="fas fa-ambulance fa-2x"></i>
        <h3>24/7 Ambulance</h3>
        <p>Emergency ambulance services available at all times.</p>
        <a href="#">Learn More</a>
    </div>
    <div class="service-box" data-message="Access expert consultation with our highly trained specialists.">
        <i class="fas fa-user-md fa-2x"></i>
        <h3>Experts Consultancy</h3>
        <p>Consultation with experienced medical professionals.</p>
        <a href="#">Learn More</a>
    </div>
    <div class="service-box" data-message="Our pharmacy delivers all prescribed medicines quickly and reliably.">
        <i class="fas fa-pills fa-2x"></i>
        <h3>Medicines</h3>
        <p>On-site pharmacy providing prescribed medications promptly.</p>
        <a href="#">Learn More</a>
    </div>
    <div class="service-box" data-message="We offer clean, comfortable beds for admitted patients.">
        <i class="fas fa-procedures fa-2x"></i>
        <h3>Bed Facility</h3>
        <p>Spacious and hygienic beds for patient admission and care.</p>
        <a href="#">Learn More</a>
    </div>
    <div class="service-box" data-message="Our staff is committed to providing total care and support.">
        <i class="fas fa-hands-helping fa-2x"></i>
        <h3>Total Care</h3>
        <p>Comprehensive patient care with round-the-clock assistance.</p>
        <a href="#">Learn More</a>
    </div>
</div>


        <div class="contact-info">
            <h2>Contact Information</h2>
            <ul>
                <li><span>Email:</span> rohini@example.com</li>
                <li><span>Phone:</span> +91 98765 43210</li>
                <li><span>Address:</span> 123 Hospital Road, Delhi</li>
                <li><span>Pin:</span> 110001</li>
                <li><span>Facebook:</span> <a href="#" style="color:#00f7ff;">facebook.com/rohinihealth</a></li>
                <li><span>Instagram:</span> <a href="#" style="color:#00f7ff;">@rohinihealthcare</a></li>
            </ul>
        </div>
    </div>

    <div class="sidebar">
        <div class="profile" onclick="toggleProfileDetails()">
            <img src="data:image/png;base64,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" alt="Admin">
            <h3>Admin</h3>
            <p>Administrator</p>
        </div>
        <div class="profile-details" id="profileDetails">
            <p>Name: Rohini</p>
            <p>Email: rohini@example.com</p>
        </div>
        <ul>
            <li><a href="add_doctor.php">Add Doctor</a></li>
            <li><a href="view_doctors.php">View Doctors</a></li>
            <li><a href="add_patient.php">Add Patient</a></li>
            <li><a href="view_patients.php">View Patients</a></li>
            <li><a href="appointments.php">Appointments</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</div>

<script>
function toggleProfileDetails() {
    const profile = document.getElementById('profileDetails');
    profile.classList.toggle('show');
}
</script>

<!-- Custom Black Alert Box -->
<div id="customAlert" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%,-50%);
background:#000; color:#00f7ff; padding:30px; border-radius:10px; z-index:9999; box-shadow:0 0 15px #00f7ff; max-width:400px; text-align:center;">
    <p id="alertMessage"></p>
    <button onclick="closeAlert()" style="margin-top:15px; padding:8px 16px; background:#00f7ff; color:#000; border:none; border-radius:5px; cursor:pointer;">OK</button>
</div>

<script>
function closeAlert() {
    document.getElementById('customAlert').style.display = 'none';
}

document.querySelectorAll('.service-box').forEach(box => {
    box.addEventListener('click', function() {
        const message = this.getAttribute('data-message');
        const alertBox = document.getElementById('customAlert');
        document.getElementById('alertMessage').textContent = message;
        alertBox.style.display = 'block';
    });
});
</script>


</body>
</html>
