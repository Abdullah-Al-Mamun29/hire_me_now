<?php include 'authorizeSeeker.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="img/jobsConnect.svg" type="image/x-icon">
    <title>Jobs Applied | Job Seeker</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css">
    <link href="css/Animate.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Sora', sans-serif;
            background: linear-gradient(135deg, #18303b 0%, #257059 100%);
            min-height: 100vh;
            color: #333;
        }

        .main-wrapper {
            margin-top: 100px;
            margin-bottom: 50px;
            padding: 20px;
        }

        .stats-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
        }

        .stats-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 3px solid #e9c46a;
            margin-right: 25px;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .table thead th {
            background-color: #18303B;
            color: #e9c46a;
            border: none;
            padding: 15px !important;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: #ffe8cc;
            color: #d9480f;
        }

        .status-accepted {
            background: #d3f9d8;
            color: #2b8a3e;
        }

        .status-rejected {
            background: #fff5f5;
            color: #c92a2a;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 20px;
            padding: 8px 15px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>
    <?php
    include 'navBar.php';
    include 'connect.php';
    $sid = $_SESSION["sid"];

    $sql = "select * from seeker where id = '$sid';";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $name = $row["name"];
    $email = $row["email"];
    ?>

    <div class="container-fluid main-wrapper">
        <div class="row">
            <div class="col-md-10 col-md-offset-1">

                <div class="stats-card animated fadeInDown">
                    <img src="img/1.jpg" class="stats-img">
                    <div>
                        <h2 style="margin: 0; color: #18303B; font-weight: 600;"><?php echo $name; ?></h2>
                        <p style="margin: 5px 0 0; color: #666;"><?php echo $email; ?> | <strong>Applied Jobs Dashboard</strong></p>
                    </div>
                </div>

                <div class="table-container animated fadeInUp">
                    <h3 style="margin-top: 0; margin-bottom: 25px; font-weight: 600; color: #18303B;">Application History</h3>

                    <table class="table table-hover" id='jobappliedTable'>
                        <thead>
                            <tr>
                                <th>Post Id</th>
                                <th>Company</th>
                                <th>Job Title</th>
                                <th>Date Applied</th>
                                <th>Exp. Required</th>
                                <th>Salary</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "select id, (select name from employer where id=post.eid) as ename, name, minexp, salary, `desc`, (select date from jobsapplied where pid=post.id and sid=$sid) as date, (select status from jobsapplied where pid=post.id and sid=$sid) as appstatus from post where id in (select pid from jobsapplied where sid=$sid);";
                            $appresult = $conn->query($sql);
                            if ($appresult && $appresult->num_rows > 0) {
                                while ($row = $appresult->fetch_assoc()) {
                                    $statusClass = 'status-pending';
                                    if (strtolower($row['appstatus']) == 'accepted') $statusClass = 'status-accepted';
                                    if (strtolower($row['appstatus']) == 'rejected') $statusClass = 'status-rejected';
                            ?>
                                    <tr>
                                        <td style="font-weight: 600;">#<?php echo $row['id']; ?></td>
                                        <td><strong><?php echo $row['ename']; ?></strong></td>
                                        <td><?php echo $row['name']; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                                        <td><?php echo $row['minexp']; ?> Yrs</td>
                                        <td><?php echo $row['salary']; ?></td>
                                        <td>
                                            <span class="status-badge <?php echo $statusClass; ?>">
                                                <?php echo $row['appstatus'] ? $row['appstatus'] : 'Pending'; ?>
                                            </span>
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

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#jobappliedTable').DataTable({
                "pageLength": 10,
                "ordering": true,
                "info": true
            });
        });
    </script>
</body>

</html>