<?php
require_once("qrylogic.php");

$name = $address = $salary = "";
$name_err = $address_err = $salary_err = "";

// Process form submission
if(isset($_POST["id"]) && !empty($_POST["id"])){
    $id = $_POST["id"];
    
    $name = trim($_POST["name"]);
    $address = trim($_POST["address"]);
    $salary = trim($_POST["salary"]);

    // Validation
    if(empty($name)) { $name_err = "Please enter a name."; }
    if(empty($address)) { $address_err = "Please enter an address."; }
    if(empty($salary)) { $salary_err = "Please enter salary."; }
    
    if(empty($name_err) && empty($address_err) && empty($salary_err)){
        $updated = $merwin->update('employees', 
            array('name' => $name, 'address' => $address, 'salary' => $salary),
            array('id', '=', $id)
        );

        if($updated){
            echo "<script>
                alert('Record Updated Successfully!');
                window.location.href = 'index.php';
            </script>";
            exit();
        } else {
            echo "Oops! Something went wrong. Please try again later.";
        }
    }
} else {
    // GET request: fetch existing data
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        $id = trim($_GET["id"]);
        $res = $merwin->select_one('employees', array('id', '=', $id));
        
        if(count($res) == 1){
            $name = $res[0]["name"];
            $address = $res[0]["address"];
            $salary = $res[0]["salary"];
        } else {
            header("location: error.php");
            exit();
        }
    } else {
        header("location: error.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Record</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>.wrapper{ width: 600px; margin: 0 auto; }</style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <h2 class="mt-5">Update Record</h2>
            <p>Please edit the input values and submit to update the employee record.</p>
            <form action="<?php echo htmlspecialchars(basename($_SERVER['REQUEST_URI'])); ?>" method="post">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($name); ?>">
                    <span class="invalid-feedback"><?php echo $name_err;?></span>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" class="form-control <?php echo (!empty($address_err)) ? 'is-invalid' : ''; ?>"><?php echo htmlspecialchars($address); ?></textarea>
                    <span class="invalid-feedback"><?php echo $address_err;?></span>
                </div>
                <div class="form-group">
                    <label>Salary</label>
                    <input type="number" name="salary" class="form-control <?php echo (!empty($salary_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($salary); ?>">
                    <span class="invalid-feedback"><?php echo $salary_err;?></span>
                </div>
                <input type="hidden" name="id" value="<?php echo $id; ?>"/>
                <input type="submit" class="btn btn-primary" value="Submit">
                <a href="index.php" class="btn btn-secondary ml-2">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>