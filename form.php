<?php

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Form</title>
</head>
<body>
    <!-- using post here for hidding user input form for get more secure-->
    <form action="process.php" method="POST">
    <h1>Enter your information</h1>
    <label for="name">Name:</label>
    <input type="text" name="name" required>
    <label for="color">Fvorite Color</label>
    <input type="text" name="color" required>
    <button type="submit">submit</button>
    </form>
</body>
</html>
