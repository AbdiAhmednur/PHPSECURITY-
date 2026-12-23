<?php

$comment = $_GET['comment'] ?? '';
echo htmlspecialchars($_GET['comment'], ENT_QUOTES, 'UFT-8'); 

// people use two two types of functions, to tackel hacking and cyber attacks 

//filter_var
//htmlentites 

// check out owasp xss


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php sec</title>
</head>
<body>

<form method="GET" action="search.php">
<input type="text" name="comment">
<button type="submit"> submit </button>

</form>

<?php if (is_string($comment) && $comment !== ''): ?>
    <p><?= htmlspecialchars($comment, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
<?php endif; ?>

</body>
</html>
