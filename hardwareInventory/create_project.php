<?php
require_once("qrylogic.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = trim($_POST['project_name']);
    $lead = trim($_POST['lead_researcher']);
    
    if(!empty($name) && !empty($lead)){
        $result = $merwin->insert('projects', array(
            'project_name' => $name,
            'lead_researcher' => $lead
        ));

        if($result){
            header("location: index.php");
            exit();
        } else {
            $error = "Something went wrong.";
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
    <title>New Project</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>.wrapper{ width: 500px; margin: 0 auto; }</style>
</head>
<body>
    <div class="wrapper">
        <h2 class="mt-5">Start New Project</h2>
        <form action="create_project.php" method="post">
            <div class="form-group">
                <label>Project Name</label>
                <input type="text" name="project_name" class="form-control" required placeholder="e.g. Smart Lock v1">
            </div>
            <div class="form-group">
                <label>Lead Researcher</label>
                <input type="text" name="lead_researcher" class="form-control" required placeholder="e.g. Dr. Merwin">
            </div>
            <input type="submit" class="btn btn-info" value="Start Project">
            <a href="index.php" class="btn btn-secondary ml-2">Cancel</a>
        </form>
    </div>
</body>
</html>
