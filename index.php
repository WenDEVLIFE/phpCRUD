<?php
    require_once("qrylogic.php");

    $allrecords = $merwin->selectall('employees');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <style>
        .wrapper{
            width: 800px;
            margin: 0 auto;
        }
        table tr td:last-child{
            width: 120px;
        }
    </style>
    <script>
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();   
        });
    </script>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="mt-5 mb-3 clearfix">
                        <h2 class="float-left">Employees Details</h2>
                        <a href="create.php" class="btn btn-success float-right"><i class="fa fa-plus"></i> Add New Employee</a>
                    </div>
                    <?php
                    if(isset($_GET['status']) && $_GET['status'] == 'deleted'){
                        echo '<div class="alert alert-success">Record Deleted Successfully.</div>';
                    }
                    ?>
                    <?php if(count($allrecords) > 0): ?>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Address</th>
                                <th>Salary</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for($x=0; $x<count($allrecords); $x++): ?>
                            <tr>
                                <td><?php echo $x + 1; ?></td>
                                <td><?php echo htmlspecialchars($allrecords[$x]['name']); ?></td>
                                <td><?php echo htmlspecialchars($allrecords[$x]['address']); ?></td>
                                <td><?php echo htmlspecialchars($allrecords[$x]['salary']); ?></td>   
                                <td>
                                    <a href="read.php?id=<?php echo $allrecords[$x]['id']; ?>" class="mr-3" title="View Record" data-toggle="tooltip"><span class="fa fa-eye"></span></a>
                                    <a href="update.php?id=<?php echo $allrecords[$x]['id']; ?>" class="mr-3" title="Update Record" data-toggle="tooltip"><span class="fa fa-pencil"></span></a>
                                    <a href="delete.php?id=<?php echo $allrecords[$x]['id']; ?>" title="Delete Record" data-toggle="tooltip"><span class="fa fa-trash"></span></a>
                                </td>
                            </tr> 
                            <?php endfor; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                        <div class="alert alert-info">No records found.</div>
                    <?php endif; ?>
                </div>
            </div>        
        </div>
    </div>
</body>
</html>