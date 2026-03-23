<?php include 'authorizeAdmin.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="img/jobsConnect.svg" type="image/x-icon">
    <title>Account | Admin Dashboard</title>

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
            padding: 80px 0 120px 0;
            color: #f8fafc;
        }

        .profile-flex {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .img-profile {
            border: 4px solid #334155;
            width: 130px;
            height: 130px;
            object-fit: cover;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        }

        .profile-details h3 {
            font-weight: 600;
            margin: 5px 0;
            font-size: 28px;
            color: #ffffff;
        }

        .profile-details p {
            color: #94a3b8;
            font-size: 15px;
        }

        .stats-row {
            margin-top: -60px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        .stat-card h2 {
            margin: 0;
            font-weight: 600;
            color: #0f172a;
        }

        .stat-card p {
            margin: 5px 0 0 0;
            color: #64748b;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .card-table {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            padding: 30px;
            border: 1px solid #e2e8f0;
            margin-bottom: 50px;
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
            background-color: #eff6ff;
            color: #1e40af;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-action-delete {
            color: #cbd5e1;
            font-size: 18px;
            transition: all 0.2s;
        }

        .btn-action-delete:hover {
            color: #ef4444;
            transform: scale(1.1);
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
                transform: translateY(-15px);
            }
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 6px 12px;
        }
    </style>
</head>

<body>

    <?php
    include 'navBar.php';
    include 'connect.php';

    $sqlA = "SELECT * FROM admin WHERE id = '$aid'";
    $resultA = $conn->query($sqlA);
    if ($resultA && $rowA = $resultA->fetch_assoc()) {
        $name = $rowA["name"];
        $email = $rowA["email"];
    }

    $postCount = $conn->query("SELECT COUNT(*) as total FROM post")->fetch_assoc()['total'];
    $appCount = $conn->query("SELECT COUNT(*) as total FROM jobsapplied")->fetch_assoc()['total'];
    ?>

    <div class="admin-header-dark">
        <div class="container">
            <div class="profile-flex">
                <img src="img/3.png" class="img-circle img-profile pc-anim" alt="Admin">
                <div class="profile-details">
                    <span style="color: #38bdf8; font-weight: 600; text-transform: uppercase; font-size: 12px; letter-spacing: 1px;">Admin Portal</span>
                    <h3><?php echo $name; ?></h3>
                    <p><i class="glyphicon glyphicon-envelope" style="margin-right: 8px;"></i> <?php echo $email; ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row stats-row">
            <div class="col-md-4">
                <div class="stat-card">
                    <h2><?php echo $postCount; ?></h2>
                    <p>Total Jobs Posted</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h2><?php echo $appCount; ?></h2>
                    <p>Total Applications</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h2 style="color: #38bdf8;">Active</h2>
                    <p>System Status</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card-table">
                    <h4 style="font-weight: 600; color: #0f172a; margin-bottom: 25px;">Recent Job Postings</h4>
                    <div class="table-responsive">
                        <table class="table table-hover" id="postTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Position</th>
                                    <th>Experience</th>
                                    <th>Salary</th>
                                    <th>Status</th>
                                    <th style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM post";
                                $result = $conn->query($sql);
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                        <tr>
                                            <td style="color: #94a3b8;">#<?php echo $row['id']; ?></td>
                                            <td><span style="font-weight: 600; color: #334155;"><?php echo $row['name']; ?></span></td>
                                            <td><?php echo $row['minexp']; ?> Years</td>
                                            <td><span style="color: #059669; font-weight: 600;"><?php echo $row['salary']; ?></span></td>
                                            <td><span class="status-badge"><?php echo $row['status']; ?></span></td>
                                            <td style="text-align: center;">
                                                <a href="deletePost.php?id=<?php echo $row['id']; ?>" class="btn-action-delete" title="Delete" onclick="return confirm('Delete this job?')">
                                                    <i class="glyphicon glyphicon-trash"></i>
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
            $('#postTable').DataTable({
                "pageLength": 10,
                "language": {
                    "search": "",
                    "searchPlaceholder": "Search jobs..."
                }
            });
        });
    </script>
</body>

</html>