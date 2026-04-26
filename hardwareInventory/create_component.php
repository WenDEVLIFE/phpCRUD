<?php
require_once("qrylogic.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = trim($_POST['part_name']);
    $cat = $_POST['category'];
    $stock = $_POST['total_stock'];
    
    if(!empty($name)){
        $result = $merwin->insert('components', array(
            'part_name' => $name,
            'category' => $cat,
            'total_stock' => $stock
        ));

        if($result){
            header("location: index.php");
            exit();
        } else {
            $error = "Something went wrong.";
        }
    } else {
        $error = "Please enter part name.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Component</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>.wrapper{ width: 500px; margin: 0 auto; }</style>
</head>
<body>
    <div class="wrapper">
        <h2 class="mt-5">Register New Hardware</h2>
        <form action="create_component.php" method="post">
            <div class="form-group">
                <label>Part Name</label>
                <input type="text" name="part_name" class="form-control" required placeholder="e.g. ESP32">
            </div>
            <div class="form-group">
                <label>Category</label>
                <select name="category" class="form-control">
                    <option value="Microcontroller">Microcontroller</option>
                    <option value="Sensor">Sensor</option>
                    <option value="Actuator">Actuator</option>
                    <option value="Power Supply">Power Supply</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label>Initial Stock Count</label>
                <input type="number" name="total_stock" class="form-control" value="0">
            </div>
            <input type="submit" class="btn btn-success" value="Register Part">
            <a href="index.php" class="btn btn-secondary ml-2">Cancel</a>
        </form>
    </div>
</body>
</html>
