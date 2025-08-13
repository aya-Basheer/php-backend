<?php
declare(strict_types=1);
session_start();

$name = $_GET['name'] ?? 'Guest';


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greeting</title>
</head>
<body>
  <h1>Hello, <?php echo htmlspecialchars($name); ?></h1>  
</body>
</html>
