<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../style/style.css">
</head>

<body>
    
	<?php 
        //========== Loop through indexed array with foreach
        
        $kleuren = ["blue", "red", "yellow", "green"];

     
        foreach ($kleuren as $key => $value) {
            
            echo "$value <br>";
            echo "<p style= 'color: $colour'>$colour</p>"
        }


        //========== Loop through keyed array with foreach
        


	?>

    <a href="10-while-loops.php" class='previousTopic' disabled>Ga naar vorig topic</a>
    <a href="11TASK-loop-o-loop.php" class='nextTopic'>Ga naar volgend topic</a>
    <script src="../app.js"></script>
</body>

</html>