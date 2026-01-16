<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="test.php" method="get">
        <input type="text" name="silka" id="">
        <button type="submit">Perexodi</button>
    </form>
</body>
</html>

<?php
    if (isset($_GET['silka'])){
        $m = explode(' ', $_GET['silka']);
        upFunc($m);
        echo implode(' ', $m);  
    }
        function upFunc(&$m){
        for ($i = 0; $i < count($m); $i ++){
            if($i % 2 > 0){
               $m[$i] = strtoupper ($m[$i]);
            }    
        }
       return $m; 
    }
    
?>
