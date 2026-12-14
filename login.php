<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login.html</title>
</head>

<!-- We have to change the .html extension to .php -->

<body>
    <?php include 'header.inc'; ?>
    <form action="process.php" method="post">
        <div>
            <label for="username">Username:</label>
            <input type="text" name="username" required>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" name="password" required>
        </div>
        <div>
            <input type="hidden" name="token" value="P106394084">
            <input type="submit" value="Login">
        </div>
    </form>
    <?php include 'footer.inc'; ?>
</body>

</html>

