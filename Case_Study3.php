<?php 
    if(isset($_POST['submit'])){
        $rows = $_POST['rows'];
        $columns = $_POST['columns'];
        $table = "";

        if($rows > 0 && $columns > 0){
            $table .= "<table>";
                $table .= "<tr><th>X</th>";
                    for($i = 1; $i <= $columns; $i++){
                        $table .= "<th>$i</th>";
                    }
                $table .= "</tr>";
                
                for($i = 1; $i <= $rows; $i++){
                    $table .= "<tr>";
                    $table .= "<th>$i</th>";
                        for($j = 1; $j <= $columns; $j++){
                            $val = $i * $j;
                            if($val % 2 == 1){
                                $table .= "<td class='odd'>$val</td>";
                            }else{
                                $table .= "<td>$val</td>";
                            }                 
                        }
                    $table .= "</tr>";
                }
            $table .= "</table>";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">

    <title>Table</title>
</head>
<body>
    <h1>Create Table</h1>
    <form action="" method="post">
        <input name="rows" type="text" placeholder="rows">
        <span></span>
        <input name="columns" type="text" placeholder="columns">
        <button name="submit">Submit</button>
    </form>

    <?php
        if(empty($table)){
            echo "<h3 class='input'>No input</h3>";
        }else{
            echo $table;
        }
    ?>
</body>
</html>




