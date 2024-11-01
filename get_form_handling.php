<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title></title>
    </head>
    <body>
        <form method="get">
            Country:
            <input type="text" name="country">
            <br><br>
            Language:
            <input type="text" name="language">
            <br><br>
            <input type="submit" value="Submit">
        </form>
        <br>
        
        <p>Your language is: <?= $_GET["language"]; ?></p>
        
        <p>Your country is: <?= $_GET["country"]; ?></p>
        
        <a href="./get_form_handling.php">Reset</a>
    
    </body>
</html>