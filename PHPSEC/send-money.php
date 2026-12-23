<?php

session_start();


if($_POST) {


if(!isset($_SESSION['csrf_token']) OR $_SESSION['csrf_token']!= $_POST['csrf_token']) {

    die("something is wrong with this request");
} else {


    $email = $_POST['email']; 
    $amount = $_POST['amount']; 

    echo "you transfered " . $amount . " to " . "£"; 

}


}

$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

//<?= $_SESSION['csrf_token']; this is a csrf token that is generated for each session and it is stored in the session variable. This token is used to prevent csrf attacks

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>send money</title>
</head>
<body>
    <form method="POST" action="send-money.php">

    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token']; ?>"> 

         <input type="text" name="email">
         <input type="text" name="amount">
         <button type="submit">send money </button>
    </form>

</body>
</html>