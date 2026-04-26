<?php
require_once("qrylogic.php");

$error = "";

if(isset($_POST['btnsubmit'])){
    $newname = trim($_POST['name']);
    $newaddress = trim($_POST['address']);
    $newsalary = trim($_POST['salary']);

    if(!empty($newname) && !empty($newaddress) && !empty($newsalary)){
        $newrecord = $merwin->insert('employees', array(
            'name' => $newname,
            'address' => $newaddress,
            'salary' => $newsalary
        ));

        if($newrecord){
            echo "<script>
                alert('New Record Added Successfully');
                window.location.href = 'index.php';
            </script>";
            exit();
        } else {
            $error = "Something went wrong. Please try again.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Record</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .wrapper{
            width: 600px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="mt-5">Create Record</h2>
                    <p>Please fill this form and submit to add employee record to the database.</p>
                    
                    <?php if(!empty($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form action="" method="post">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="address" class="form-control" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Salary</label>
                            <input type="number" name="salary" class="form-control" required>
                        </div>
                        <input type="submit" class="btn btn-primary" name="btnsubmit" value="Submit">
                        <a href="index.php" class="btn btn-secondary ml-2">Cancel</a>
                    </form>
                </div>
            </div>        
        </div>
    </div>
</body>
</html>