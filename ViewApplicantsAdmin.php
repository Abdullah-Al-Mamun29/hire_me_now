<?php include 'authorizeAdmin.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="img/jobsConnect.svg" type="image/x-icon">
    <title>View Applicants | Employer</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Sora', sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
        }

        .admin-header-dark {
            background-color: #0f172a;
            background-image: radial-gradient(at 0% 0%, rgba(30, 58, 138, 0.5) 0, transparent 50%),
                radial-gradient(at 50% 0%, rgba(15, 23, 42, 1) 0, transparent 50%);
            padding: 60px 0;
            color: #f8fafc;
            margin-bottom: 40px;
        }

        .profile-flex {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .img-profile {
            border: 4px solid #334155;
            width: 120px;
            height: 120px;
            object-fit: cover;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        }

        .profile-details h3 {
            font-weight: 600;
            margin: 5px 0;
            font-size: 24px;
            color: #ffffff;
        }

        .profile-details p {
            color: #94a3b8;
            font-size: 14px;
        }

        .card-table {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            padding: 30px;
            border: 1px solid #e2e8f0;
            margin-bottom: 50px;
        }

        .table thead {
            background-color: #f8fafc;
        }

        .table thead th {
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.05em;
            border-bottom: 2px solid #f1f5f9 !important;
            padding: 15px !important;
        }

        .table tbody td {
            padding: 15px !important;
            vertical-align: middle !important;
        }

        .status-badge {
            background-color: #f1f5f9;
            color: #475569;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-ok {
            color: #10b981;
            font-size: 18px;
        }

        .btn-ban {
            color: #ef4444;
            font-size: 18px;
        }

        .pc-anim {
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }
    </style>
</head>

<body>

    <?php
    include 'navBar.php';
    include 'connect.php';

    $sql = "SELECT * FROM admin WHERE id = '$aid'";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        $name = $row["name"];
        $email = $row["email"];
    }
    ?>

    <div class="admin-header-dark">
        <div class="container">
            <div class="profile-flex">
                <img src="img/3.png" class="img-circle img-profile pc-anim" alt="Admin">
                <div class="profile-details">
                    <span style="color: #38bdf8; font-weight: 600; text-transform: uppercase; font-size: 12px;">Employer Portal</span>
                    <h3><?php echo $name; ?></h3>
                    <p><i class="glyphicon glyphicon-envelope"></i> <?php echo $email; ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card-table">
                    <h4 style="font-weight: 600; color: #0f172a; margin-bottom: 25px;">Applications Received</h4>
                    <div class="table-responsive">
                        <table class="table table-hover" id="jobappliedTable">
                            <thead>
                                <tr>
                                    <th>Post ID</th>
                                    <th>Applicant Name</th>
                                    <th>Date Applied</th>
                                    <th>Job Title</th>
                                    <th>Skills</th>
                                    <th>Status</th>
                                    <th>Accept</th>
                                    <th>Reject</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT id, sid, pid, (SELECT name FROM seeker WHERE id=j.sid) as sname, date,
                                        (SELECT name FROM post WHERE id=j.pid) as title,
                                        (SELECT skills FROM seeker WHERE id=j.sid) as skills,
                                        status FROM jobsapplied j";
                                $appresult = $conn->query($sql);
                                if ($appresult->num_rows > 0) {
                                    while ($row = $appresult->fetch_assoc()) {
                                        $id = $row['id'];
                                ?>
                                        <tr>
                                            <td style="color: #94a3b8;">#<?php echo $row['pid']; ?></td>
                                            <td><strong><?php echo $row['sname']; ?></strong></td>
                                            <td><?php echo $row['date']; ?></td>
                                            <td><?php echo $row['title']; ?></td>
                                            <td><small><?php echo $row['skills']; ?></small></td>
                                            <td><span class="status-badge"><?php echo $row['status']; ?></span></td>
                                            <td>
                                                <a href="acceptApplication.php?id=<?php echo $id; ?>" class="btn-ok" title="Accept">
                                                    <span class="glyphicon glyphicon-ok"></span>
                                                </a>
                                            </td>
                                            <td>
                                                <a href="rejectApplication.php?id=<?php echo $id; ?>" class="btn-ban" title="Reject">
                                                    <span class="glyphicon glyphicon-ban-circle"></span>
                                                </a>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#jobappliedTable').DataTable({
                "pageLength": 10,
                "ordering": true,
                "language": {
                    "search": "",
                    "searchPlaceholder": "Filter applicants..."
                }
            });
        });
    </script>
</body>

</html>