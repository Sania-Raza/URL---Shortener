<?php
include 'db.php';
if(isset($_POST['long_url'])){
    $long_url = $_POST['long_url'];
    $short_code = substr(md5(uniqid()), 0, 6);

    $sql = "Insert INTO urls(long_url, short_code) VALUES('$long_url', '$short_code')";
    if($con->query($sql)===TRUE){
        echo "http://localhost/url_shortner/redirect.php?code=$short_code";
    } else {
        echo "Error: ". $con->error;}
    }else {
        echo "No URL received!";
    }

?>