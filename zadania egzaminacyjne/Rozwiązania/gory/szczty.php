<?php $db=mysqli_connect("localhost", "root", "", "korona") ?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    
    <header>
        <img src="logo.png" alt="Logo">
    </header>
    <header>
        <a class="bez" href="index.php"><h1 class="bez">Korona gór polskich</h1></a>
    </header>
    <main>
    <?php
    // Skrypt3
    if(isset($_GET["id"])){
        $id=$_GET["id"];
        $zap3="SELECT szczyty.plik , szczyty.nazwa, szczyty.wysokosc,szczyty.pasmo, opis.opis FROM szczyty JOIN opis ON szczyty.id=opis.szczyty_id WHERE szczyty.id=$id;";
        $wynik3=mysqli_query($db,$zap3);
        while($row=mysqli_fetch_row($wynik3)){
            echo "<img src='$row[0]' alt='szczy'>";
            echo "<h2>$row[1]</h2>";
            echo "<h3>wysokość: $row[2] metrów n.p.m.</h3>";
            echo "<h3>pasmo górskie: $row[3]</h3>";
            echo "<p>$row[4]</p>";
        }
    }
    ?>
    </main>
    <section>
        <?php
        // Skrypt2
        $zap2 = mysqli_query($db, "SELECT szczyty.plik , szczyty.nazwa FROM szczyty LIMIT 10;");
        while($row=mysqli_fetch_row($zap2)){
            echo "<img class='miniatury' src='$row[0]' alt='$row[1]'>";
        }
        ?>
    </section>
    <footer>
        <h3>Kontakt</h3>
        <ul>
            <li>Zadzwoń do nas: 111 222 333</li>
            <li><a href="Napisz do nas">korona@gory.pl</a></li>
        </ul>
    </footer>
    <footer>
        <h3>&copy Wykonane przez: 06121809322</h3>
    </footer>
</body>
</html>
<?php mysqli_close($db) ?>