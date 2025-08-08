<?php
include 'db.php';

if (isset($_GET['code'])) {
    $code = $_GET['code'];
    $sql = "SELECT long_url FROM urls WHERE short_code = '$code'";
    $result = $con->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        header("Location: " . $row['long_url']);
        exit();
    } else {
        echo "URL not found!";
    }
}
?>
