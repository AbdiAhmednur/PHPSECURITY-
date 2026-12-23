
<?php

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["file"])) {

    if ($_FILES["file"]["error"] !== UPLOAD_ERR_OK) {
        die("File upload failed");
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES["file"]["tmp_name"]);
    finfo_close($finfo);

    $allowed_mime = ["image/jpeg", "image/png", "image/gif"];

    if (!in_array($mime, $allowed_mime, true)) {
        die("File type not allowed");
    } else {
        echo "File is accepted";
    }
}

?>

<form action="upload2.php" method="post" enctype="multipart/form-data">
    <label for="file">Choose a file:</label><br><br>
    <input type="file" name="file" id="file" required><br><br>
    <input type="submit" name="submit" value="Upload file">
</form>