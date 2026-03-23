<?php include 'authorizeSeeker.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="img/jobsConnect.svg" type="image/x-icon">
    <title>Account | Job Seeker</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="css/Animate.css" rel="stylesheet" type="text/css">
    <link href="css/animate.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Sora', sans-serif;
            background-color: #f4f7f6;
        }

        .profile-container {
            margin-top: 100px;
            margin-bottom: 50px;
        }

        .profile-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
            min-height: 450px;
        }

        .profile-sidebar {
            background: #18303B;
            color: white;
            padding: 40px;
            text-align: center;
            flex: 1;
            min-width: 300px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .profile-img {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            border: 5px solid rgba(255, 255, 255, 0.2);
            object-fit: cover;
            margin-bottom: 20px;
            transition: 0.4s;
        }

        .profile-img:hover {
            transform: scale(1.05);
            border-color: #e9c46a;
        }

        .profile-main {
            flex: 2;
            padding: 50px;
            min-width: 350px;
            background: #fff;
        }

        .info-label {
            color: #888;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .info-value {
            color: #333;
            font-size: 18px;
            margin-bottom: 25px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .skill-badge {
            display: inline-block;
            background: #257059;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            margin-right: 5px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .btn-edit {
            background-color: #e9c46a;
            color: #000;
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: bold;
            border: none;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-edit:hover {
            background-color: #d4ae56;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

    <?php
    include 'navBar.php';
    include 'signinEmployerModals.php';
    include 'connect.php';

    $sid = $_SESSION["sid"];
    $sqlE = "select * from seeker where id = '$sid' ;";
    $resultE = $conn->query($sqlE);

    $name = $email = $qlf = $skills = "";
    if ($resultE && $resultE->num_rows > 0) {
        if ($rowE = $resultE->fetch_assoc()) {
            $name = $rowE["name"];
            $email = $rowE["email"];
            $qlf = $rowE["qualification"];
            $skills = $rowE["skills"];
        }
    }
    ?>

    <div class="container profile-container">
        <div class="row">
            <div class="col-md-10 col-md-offset-1">
                <div class="profile-card animated fadeInUp">
                    <div class="profile-sidebar">
                        <img src="img/1.jpg" class="profile-img shadow" alt="Profile">
                        <h3 style="color: #e9c46a; margin-top: 10px;"><?php echo $name; ?></h3>
                        <p style="opacity: 0.8;">Job Seeker</p>
                        <button class="btn btn-edit">Edit Profile</button>
                    </div>

                    <div class="profile-main">
                        <h2 style="margin-bottom: 40px; color: #18303B; font-weight: 600;">Account Settings</h2>

                        <div class="row">
                            <div class="col-sm-6">
                                <p class="info-label">Full Name</p>
                                <p class="info-value"><?php echo $name; ?></p>
                            </div>
                            <div class="col-sm-6">
                                <p class="info-label">Email Address</p>
                                <p class="info-value"><?php echo $email; ?></p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12">
                                <p class="info-label">Highest Qualification</p>
                                <p class="info-value"><?php echo $qlf; ?></p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12">
                                <p class="info-label">Key Skills</p>
                                <div style="margin-top: 10px;">
                                    <?php
                                    $skillArray = explode(',', $skills);
                                    foreach ($skillArray as $skill) {
                                        if (!empty(trim($skill))) {
                                            echo '<span class="skill-badge">' . trim($skill) . '</span>';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="js/signinModal.js"></script>
</body>

</html>