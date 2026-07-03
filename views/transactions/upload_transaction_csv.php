<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
    </head>
    <body>

        <form action="/transactions/upload" method="POST" enctype="multipart/form-data" accept=".csv"> 
            <input type="file" id="file" name="file">
            <input type="submit" name="submit" value="Upload">
        </form>
        
    </body>
</html>
