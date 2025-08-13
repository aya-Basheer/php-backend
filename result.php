<?php
declare(strict_types=1);
session_start();
$name = $_SESSION['name']?? 'Guest';

$color = $_SESSION['color']?? 'Black';

//clear session so data doesnot persist accidentally
session_unset();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result</title>
</head>
<body>
 <h1>Hello ,<?php htmlspecialchars($name)?></h1>
 <p style ="color:<? htmlspecialchars($color)?>;"> Your Favorite color is <?php htmlspecialchars($color)?>.</p>
 <a href="form.php">Go Back</a>   
</body>
</html>