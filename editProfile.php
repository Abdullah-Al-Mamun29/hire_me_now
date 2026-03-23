<?php include 'authorizeSeeker.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Edit Profile | HireMeNow</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sora', sans-serif;
            background: #18303b;
            color: white;
        }

        .edit-box {
            background: white;
            color: #333;
            padding: 40px;
            border-radius: 15px;
            margin-top: 100px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        }

        .form-control {
            border-radius: 0;
            border: 1px solid #ddd;
            height: 45px;
        }

        .btn-update {
            background: #257059;
            color: white;
            font-weight: bold;
            border-radius: 5px;
            width: 100%;
            height: 45px;
            transition: 0.3s;
        }

        .btn-update:hover {
            background: #1a4d3d;
        }
    </style>
</head>

<body>
    <?php
    include 'navBar.php';
    include 'connect.php';
    $sid = $_SESSION["sid"];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $newName = $_POST['name'];
        $newQual = $_POST['qual'];
        $newSkills = $_POST['skills'];

        $updateSql = "UPDATE seeker SET name='$newName', qualification='$newQual', skills='$newSkills' WHERE id='$sid'";
        if ($conn->query($updateSql)) {
            header("Location: seekerAccount.php?msg=updated");
        }
    }

    $sql = "SELECT * FROM seeker WHERE id = '$sid'";
    $res = $conn->query($sql);
    $user = $res->fetch_assoc();
    ?>

    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="edit-box">
                    <h2 class="text-center" style="color: #18303B;">Edit Profile</h2><br>
                    <form method="POST" action="editProfile.php">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Qualification</label>
                            <input type="text" name="qual" class="form-control" value="<?php echo $user['qualification']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Skills (Comma Separated)</label>
                            <input type="text" name="skills" class="form-control" value="<?php echo $user['skills']; ?>" placeholder="e.g. php, java, css">
                        </div>
                        <br>
                        <button type="submit" class="btn btn-update">Save Changes</button>
                        <a href="seekerAccount.php" class="btn btn-block" style="margin-top:10px;">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>