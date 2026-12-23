







<?php

$finfo = finfo_open(FILEINFO_MIME_TYPE); 
$mime = finfo_file($finfo, $_FILES["file"]["tmp_name"]); 
finfo_close($finfo);

$allowed_mime = ["image/jpeg", "image/png", "image/gif"];

if (!in_array($mime, $allowed_mime)) {
   die ("file type not allowed"); 
} else {
    echo "file is accepted"; 
}


?>



<form action="upload2.php" method="post" enctype="multipart/form-data">
<label for="file">choose a file: </label><br><br>
<input type="file" name="file" id="file" required> <br><br>
<input type="submit" name="submit" value="upload file">


</form>