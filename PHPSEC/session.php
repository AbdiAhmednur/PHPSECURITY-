<?php

session_start(); 

//if($logged) {

    session_regenerate_id(); // this regenrates the session id to prevent session fixation attacks 
 // }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php echo session_id(); ?>

</body>
</html>