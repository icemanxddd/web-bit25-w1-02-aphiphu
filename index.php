<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="sigma">
    <div class="card">
        <div class="card-header">
            <h1>งานที่ 1 อภิภู ฤทธิปวรชัย BIT.2/5 เลขที่ 2</h1>
        </div>
    <div class="center">
    <a href="while.php">While Loop</a>
    </div>
    <div class="inside">
    <form>
        <label for="">เลขแม่สูตรคูณ</label> <br>
        <input type="number" name="mom" id="">

        <input type="submit" value="คำนวณ">
    </form>
    
    </div>


    
    <?php
        if(isset($_GET["mom"])){
            $num = $_GET["mom"];

            echo "สูตรคูณแม่ " . $num . "<br>";

            for($i = 1; $i <= 12; $i++){
                echo $num . " x " . $i . " = " . $num * $i . "<br>";
            }
        }
    ?>
</div>
</body>
</html>