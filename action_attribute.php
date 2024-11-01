<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Action attribute in action</title>
    </head>
    <body>
        <form method="get" action="./greet_user.php">
            First Name:
            <input type="text" name="first">
            <br>
            Last Name:
            <input type="text" name="last">
            <br>
            <input type="submit" value="Submit">
        </form>

        <a href="./action_attribute.php">Reset</a>
    </body>
</html>