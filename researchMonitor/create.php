<?php
require_once("qrylogic.php");

$journals = $merwin->selectall('journals');

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $title = trim($_POST['title']);
    $abstract = trim($_POST['abstract']);
    $journal_id = $_POST['journal_id'];
    
    if(!empty($title)){
        $result = $merwin->insert('manuscripts', array(
            'title' => $title,
            'abstract' => $abstract,
            'journal_id' => $journal_id,
            'status' => 'Drafting'
        ));

        if($result){
            header("location: index.php");
            exit();
        } else {
            $error = "Something went wrong. Please try again.";
        }
    } else {
        $error = "Please enter a title.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Manuscript</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>.wrapper{ width: 600px; margin: 0 auto; }</style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <h2 class="mt-5">Register New Manuscript</h2>
            <p>Fill this form to track a new research project.</p>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="create.php" method="post">
                <div class="form-group">
                    <label>Paper Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Abstract</label>
                    <textarea name="abstract" class="form-control" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label>Target Journal</label>
                    <select name="journal_id" class="form-control">
                        <option value="">-- Select Journal --</option>
                        <?php foreach($journals as $journal): ?>
                            <option value="<?php echo $journal['journal_id']; ?>"><?php echo htmlspecialchars($journal['journal_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Initial Status</label>
                    <input type="text" class="form-control" value="Drafting" disabled>
                    <small class="form-text text-muted">New manuscripts always start in the Drafting phase.</small>
                </div>
                <input type="submit" class="btn btn-primary" value="Register Manuscript">
                <a href="index.php" class="btn btn-secondary ml-2">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>
