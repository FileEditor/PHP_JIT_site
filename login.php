<?php
?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
</head>
<link rel="stylesheet" type="text/css" href="style.css">
<body>
<h1>Log in page</h1>
<form action="includes/login.inc.php" method="post">
    <input type="text" name="lname" placeholder="Username">
    <input type="text" name="lmail" placeholder="Mail">
    <input type="password" name="lpass" placeholder="Pass">


    <button type="submit" name="submit">Log in</button>
</form>

</body>
</html>