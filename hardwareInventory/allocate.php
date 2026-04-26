<?php
require_once("qrylogic.php");

$components = $merwin->selectall('components');
$projects = $merwin->selectall('projects');

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $cid = $_POST['comp_id'];
    $pid = $_POST['project_id'];
    $qty = $_POST['quantity'];
    
    if($qty > 0){
        $result = $merwin->allocate_part($cid, $pid, $qty);

        if($result){
            header("location: index.php");
            exit();
        } else {
            $error = "Insufficient stock or invalid selection.";
        }
    } else {
        $error = "Quantity must be greater than 0.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Allocate Parts</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>.wrapper{ width: 500px; margin: 0 auto; }</style>
</head>
<body>
    <div class="wrapper">
        <h2 class="mt-5">Allocate Components</h2>
        <p>Assign parts to a project. This will reduce available stock.</p>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="allocate.php" method="post">
            <div class="form-group">
                <label>Select Component</label>
                <select name="comp_id" class="form-control">
                    <?php foreach($components as $c): ?>
                        <option value="<?php echo $c['comp_id']; ?>"><?php echo htmlspecialchars($c['part_name']); ?> (Stock: <?php echo $c['total_stock']; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Select Project</label>
                <select name="project_id" class="form-control">
                    <?php foreach($projects as $p): ?>
                        <option value="<?php echo $p['project_id']; ?>"><?php echo htmlspecialchars($p['project_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Quantity to Allocate</label>
                <input type="number" name="quantity" class="form-control" value="1" min="1">
            </div>
            <input type="submit" class="btn btn-primary" value="Allocate Parts">
            <a href="index.php" class="btn btn-secondary ml-2">Cancel</a>
        </form>
    </div>
</body>
</html>
