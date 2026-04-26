<?php
require_once("qrylogic.php");

if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
    $id = trim($_GET["id"]);
    $res = $merwin->select_one('manuscripts', array('paper_id', '=', $id));
    
    if(count($res) == 1){
        $paper = $res[0];
    } else {
        header("location: index.php");
        exit();
    }
} elseif($_SERVER["REQUEST_METHOD"] == "POST"){
    $id = $_POST["id"];
    $status = $_POST["status"];
    $sub_date = $_POST["submission_date"];

    $result = $merwin->update('manuscripts', 
        array('status' => $status, 'submission_date' => $sub_date),
        array('paper_id', '=', $id)
    );

    if($result){
        header("location: index.php");
        exit();
    } else {
        $error = "Something went wrong. Please try again.";
    }
} else {
    header("location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Manuscript</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>.wrapper{ width: 600px; margin: 0 auto; }</style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <h2 class="mt-5">Manage Research Status</h2>
            <p>Update the current phase and submission date for "<?php echo htmlspecialchars($paper['title']); ?>".</p>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="update.php" method="post">
                <div class="form-group">
                    <label>Current Status</label>
                    <select name="status" class="form-control">
                        <?php 
                        $statuses = ['Drafting', 'Submitted', 'Under Review', 'Revision', 'Accepted', 'Published'];
                        foreach($statuses as $s): ?>
                            <option value="<?php echo $s; ?>" <?php echo $paper['status'] == $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Submission Date</label>
                    <input type="date" name="submission_date" class="form-control" value="<?php echo $paper['submission_date']; ?>">
                </div>
                
                <input type="hidden" name="id" value="<?php echo $id; ?>"/>
                <input type="submit" class="btn btn-primary" value="Update Manuscript">
                <a href="index.php" class="btn btn-secondary ml-2">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>
