<?php

if (isset($_POST["submit"])){
$allowed = ["jpeg", "jpeg", "png", "gif"]; 


// normal php file extention => for changing the file extention to mdf => MDF which is database file extention that can be used to gain access to the database and gain access to the admin dashboard. 
// MDF => mdf



$file_ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION)); 

if (!in_array($file_ext, $allowed)) {
    die ("file type not allowed");  
} else {
    // continue with the file upload process
    echo "file is accepted"; 
}
}


?>


<form action="upload.php" method="post" enctype="multipart/form-data">
<label for="file">choose a file: </label><br><br>
<input type="file" name="file" id="file" required> <br><br>
<input type="submit" name="submit" value="upload file">


</form>