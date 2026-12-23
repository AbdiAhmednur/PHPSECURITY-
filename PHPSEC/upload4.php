<?php

// $fileSize = $_FILES['file']['size']; 

// if ( $fileSize > 2 * 1024 * 1024) {
   // die ("file size is too large"); 

// } else {

   // echo "please continue";
// }

// ---------------------------------------------------------------------------------------------------------------------------------

$uploadDir = __DIR__ . "/files/"; 
$tmpName = $_FILES['file']['tmp_name']; 
$originalName = $_FILES['file']['name']; 

// extract the file extension 
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION)); 

// Generate a unique name, some files may have the same name so we have to create a new one for them 
$newName = uniqid("file_", true) . "." . $extension;


// full path to save file 
$destination = $uploadDir . $newName;

// move file from temp to uploads directory
if (move_uploaded_file($tmpName, $destination)) {
    echo "file uploaded successfully"; 
} else {
 echo "file upload failed"; 
}









?>

<form action="upload4.php" method="post" enctype="multipart/form-data">
<label for="file">choose a file: </label><br><br>
<input type="file" name="file" id="file" required> <br><br>
<input type="submit" name="submit" value="upload file">


</form>