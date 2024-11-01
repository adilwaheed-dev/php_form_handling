<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Superglobals Learning</title>
    </head>
    <body>
        <!-- NOw fetching data on page -->
         $_REQUEST:
         <?php print_r($_REQUEST);?>
        <br><br>
        $_GET: 
        <?php print_r($_GET);?>
        <br><br>
        $_POST:
        <?php print_r($_POST);?>
        <br><br>
        <form action="" method="get">
            GET Form: <input type="text" name="get_name">
            <input type="submit" value="Submit GET">
        </form>
        <br>
        <form action="" method="post">
            POST Form: <input type="text" name="post_name">
            <input type="submit" value="Submit POST">
        </form>
        <br>
        <a href="php_superglobals.php">Reset</a>
    </body>
</html>