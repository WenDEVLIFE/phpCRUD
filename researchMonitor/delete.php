<?php
require_once("qrylogic.php");

if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
    $id = trim($_GET["id"]);
    $result = $merwin->delete('manuscripts', array('paper_id', '=', $id));

    if($result){
        header("location: index.php");
        exit();
    } else {
        echo "Oops! Something went wrong.";
    }
} else {
    header("location: index.php");
    exit();
}
?>
