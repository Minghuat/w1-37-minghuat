
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สูตรคูณ</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            text-align: center;
            margin-top: 40px;
        }

        .container{
            width: 400px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        h1{
            color: royalblue;
        }

        a{
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }

        input[type="number"]{
            width: 80%;
            padding: 8px;
            margin: 10px 0;
        }

        input[type="submit"]{
            padding: 8px 15px;
            background-color: royalblue;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover{
            background-color: #2456c7;
        }

        .result{
            margin-top: 15px;
            text-align: left;
            line-height: 1.8;
        }
    </style>
</head>

<body>

<div class="container">

    <?php
        echo "<h1>W1 - MingHuat Kon BIT.2/3 No.37</h1>";
    ?>

    <a href="while.php">While Loop</a>

    <hr>

    <form action="">
        <label>เลขแม่สูตรคูณ</label><br>
        <input type="number" name="num" required><br>
        <input type="submit" value="คำนวณ">
    </form>

    <?php
        if(isset($_GET["num"])){

            $num = $_GET["num"];

            echo "<div class='result'>";
            echo "<h2>สูตรคูณแม่ ".$num."</h2>";

            for($i = 1; $i <= 12; $i++){

                echo $num." × ".$i." = ".($num * $i)."<br>";

            }

            echo "</div>";
        }
    ?>

</div>

</body>
</html>

