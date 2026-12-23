<?php

//if (isset($_POST["submit"])){

   // $age = $_POST["age"];  // this validation may cause issues and problems and it does not have validation 
// echo "you are $age years old";
// }

 // this validation may cause issues and problems and it does not have validation 

// a good example is 

if (isset($_POST["submit"])) {

    $age = $_POST["age"]; 
    if (empty($age)) {
        die ("field is empty please enter your age");
    }

    $age = filter_var($_POST["age"] ?? '', FILTER_VALIDATE_INT);

    if ($age === false || $age < 0) {
        echo '<p>enter age provided.</p>';
    } else {
        echo "<p>You are {$age} years old.</p>";
    }
}
// <label for="file">choose a file: </label><br><br>
//<input type="file" name="file" id="file" required> <br><br>


?>

<form action="validate.php" method="post" >
<input type="text" name="age">
<input type="submit" name="submit" value="submit">


</form>
