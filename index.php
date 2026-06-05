<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>งานที่ 1 อภิภู ฤทธิปวรชัย BIT.2/5 เลขที่ 2</h1>

    <form>
        <label for="">เลขแม่สูตรคูณ</label> <br>
        <input type="number" name="mom" id="">

        <input type="submit" value="คำนวณ">
    </form>

    <?php
        if(isset($_GET["mom"])){
            $mom = $_GET["mom"];

            echo "สูตรคูณแม่ " . $mom;
        }
    ?>

</body>
</html>