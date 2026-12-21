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
<form action="includes/2fa.inc.php" method="post">
    <input type="text" name="fac" placeholder="Auth code">
    <button type="submit" name="submit">Confirm</button>
</form>

</body>
</html>