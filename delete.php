<?php
require_once("qrylogic.php");

$id = "";

// Check if we have an ID from POST (form submission) or GET (initial confirmation)
if(isset($_POST["id"]) && !empty($_POST["id"])){
    $id = $_POST["id"];
} elseif(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
    $id = trim($_GET["id"]);
}

// Handle the actual deletion
if($_SERVER["REQUEST_METHOD"] == "POST" && !empty($id)){
    $deleted = $merwin->delete('employees', array('id', '=', $id));

    if($deleted){
        // Redirect back to dashboard on success
        header("location: index.php?status=deleted");
        exit();
    } else {
        $error = "Oops! Something went wrong. Please try again later.";
    }
}

// If no ID is provided at all, it's an invalid request
if(empty($id)){
    header("location: error.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Record</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>.wrapper{ width: 600px; margin: 0 auto; }</style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="mt-5 mb-3">Delete Record</h2>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <div class="alert alert-danger">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>"/>
                            <p>Are you sure you want to delete this employee record (ID: <?php echo htmlspecialchars($id); ?>)?</p>
                            <p>
                                <input type="submit" value="Yes, Delete it" class="btn btn-danger">
                                <a href="index.php" class="btn btn-secondary">No, Go Back</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>        
        </div>
    </div>
</body>
</html>