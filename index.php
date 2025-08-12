<?php
declare(strict_types=1);
$currntServerTime = date('Y-m-d H:i:s');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Time</title>
</head>
<body>
    <h1>Current Server Time </h1>
    <p>
<?php

htmlspecialchars($currntServerTime)
?>
    </p>

    <p>
        <a href="form.php">Go to form</a>
    </p>
    <p>
<a href="hello.php? name=Aya"> Test Get Greeting</a>

    </p>
</body>
</html>