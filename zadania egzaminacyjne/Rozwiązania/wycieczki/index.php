<?php $link=mysqli_connect("localhost", "root", "", "wyprawy"); ?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biuro turystyczne</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <nav>
        <Ul>
            <LI><a href="wczasy.html">Wczasy</a></LI>
            <LI><a href="wycieczki.html">Wycieczki</a></LI>
            <LI><a href="allinclusive.html">All inclussive</a></LI>
        </Ul>
    </nav>
    <main>
        <aside>
            <h3>Twoj cel wyprawy</h3><br>
            <form action="" method="POST">
                <label for="">Miejsce wycieczki</label><br>
                <select name="m" id="">
                    <?php
                        // skrypt 1
                        $sql ="SELECT nazwa FROM miejsca ORDER BY nazwa";
                        $wynik = mysqli_query($link, $sql);
                        while($wiersz = mysqli_fetch_row($wynik)){
                            echo "<option value='$wiersz[0]'>$wiersz[0]</option>";
                        }
                    ?>
                </select><br>
            <label for="">Ile doroslych</label><br>
            <input type="number" name="ad" min="0" required><br>
            <label for="">Ile dzieci</label><br>
            <input type="number" name="ch" min="0" required><br>
            <label for="">Termin</label><br>
            <input type="date" name="t" required><br>
            <input type="submit" name="w" value="Symulacja ceny"><br>
            </form>
            <h4>Koszt wycieczki</h4>
            <?php
                //skrypt 2
                if(isset($_POST["w"])) {
                    $m = $_POST["m"];
                    $sql12="SELECT cena FROM miejsca WHERE nazwa='$m'";
                    $wynik2 = mysqli_query($link, $sql12);
                    $wiersz = mysqli_fetch_row($wynik2);
                    $cena=$wiersz[0];
                    $wartosc=$_POST["ad"]*$cena+0.5*$_POST["ch"]*$cena;
                    echo "<p>W dniu: ".$_POST["t"]."</p>";
                    echo $wartosc." zlotych";
                }
            ?>
        </aside>
        <section>
            <h3>Wycieczki</h3>
            <?php
                // skrypt 3
                $sql3= "SELECT nazwa, cena, link_obraz FROM miejsca WHERE link_obraz LIKE '0%'";
                $wynik3=mysqli_query($link, $sql3);
                while($wiersz = mysqli_fetch_row($wynik3)){
                    echo "<div class='wycieczka'>";
                    echo "<img src='wiersz[2]' alt='zdjecie z wycieczki'>";
                    echo "<h2>$wiersz[0]</h2>";
                    echo "<p>$wiersz[1]</p>";
                    echo "</div>";
                }
            ?>
        </section>
    </main>
    <footer>
        <p>Autor: 43981298312</p>
    </footer>
</body>
</html>
<?php
    mysqli_close($link);
?>