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
        // Skrypt1
        $zapytanie1=mysqli_query($db, "SELECT szczyty.Id, szczyty.nazwa FROM szczyty ORDER BY szczyty.wysokosc DESC;");
        
        while($row=mysqli_fetch_row($zapytanie1)){
            echo "<span><a href='szczty.php?id=$row[0]'>$row[1]</a></span>";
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