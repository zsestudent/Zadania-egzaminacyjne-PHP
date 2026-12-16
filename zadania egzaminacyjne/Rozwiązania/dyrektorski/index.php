<?php $db=mysqli_connect("localhost", "root", "", "wodospady") ?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="widtd=device-widtd, initial-scale=1.0">
    <title>Wodospady</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h2>Łowcy wodospadów</h2>
    </header>

    <main>
        <aside>
            <?php
            // Skrypt1
            $zapytanie1=mysqli_query($db,"SELECT * FROM `kontynenty` WHERE 1; ");
            while($wiersz = mysqli_fetch_row($zapytanie1)){
                // echo "<div class='wycieczka'>";
                // echo "<img src='wiersz[2]' alt='zdjecie z wycieczki'>";
                // echo "<h2>$wiersz[0]</h2>";
                // echo "<p>$wiersz[1]</p>";
                // echo "</div>";
                echo "<a href='index.php?identyfikator=$wiersz[0]'>$wiersz[1]</a>";
            }
            ?>
        </aside>
        <section>
            <table>
                <tr>
                    <td>Identyfikator</td>
                    <td>Państwo</td>
                    <td>Nazwa wodospadu</td>
                    <td>Wysokość</td>
                </tr>
                <?php
                // Skrypt2 
                $identyfikator=$_GET["identyfikator"];
                if(isset($identyfikator)) {
                    $zapytanie3=mysqli_query($db,"SELECT obiekty.idObiekt, obiekty.panstwo, obiekty.nazwa, obiekty.wartoscCechy FROM `obiekty` WHERE obiekty.idKontynent = $identyfikator; ");
                    while($wiersz = mysqli_fetch_row($zapytanie3)){
                        echo "<tr>";
                        echo "<td>".$wiersz[0]."</td>";
                        echo "<td>".$wiersz[1]."</td>";
                        echo "<td>".$wiersz[2]."</td>";
                        echo "<td>".$wiersz[3]."</td>";   
                        echo "</tr>";         
                    }


                }else{
                    $zapytanie3=mysqli_query($db,"SELECT obiekty.idObiekt, obiekty.panstwo, obiekty.nazwa, obiekty.wartoscCechy FROM `obiekty` WHERE obiekty.idKontynent = 6; ");
                    while($wiersz = mysqli_fetch_row($zapytanie3)){
                        echo "<tr>";
                        echo "<td>".$wiersz[0]."</td>";
                        echo "<td>".$wiersz[1]."</td>";
                        echo "<td>".$wiersz[2]."</td>";
                        echo "<td>".$wiersz[3]."</td>";   
                        echo "</tr>";         
                    }               
                }
                ?>
            </table>
            <h4>Wpisz osiągnięcie do bazy</h4>
            <form action="" method="POST">
                <label for="">identyfikator wodospadu</label>
                <input type="number" name="wodospad">
                <label for="">turysta</label>
                <select name="m" id="" name="osoba">
                    <?php
                        // skrypt 3
                        $zapytanie5=mysqli_query($db,"SELECT turysci.idTurysta, turysci.nick FROM `turysci` WHERE 1");
                        while($wiersz = mysqli_fetch_row($zapytanie5)){
                            echo "<option value='$wiersz[0]'>$wiersz[1]</option>";        
                        }      
                    ?>
                    </select>
                <input type="submit" value="Zapisz"> 
                <!-- wysylajace do skr4 -->
            </form>
            <?php
                $wartosc1=$_POST["wodospad"];
                $wartosc2=$_POST["osoba"];
                $zapytanie2=mysqli_query($db,"SELECT MAX(osiagniecia.idOsiagniecie) FROM osiagniecia;");
                $wartosc3=$zapytanie2[0]+1;
                $zapytanie4=mysqli_query($db,"INSERT INTO osiagniecia(osiagniecia.idObiekt,osiagniecia.idTurysta,osiagniecia.idOsiagniecie) VALUES('$wartosc1', '$wartosc2', '$wartosc3');"); 
            ?>
        </section>
    </main>
    
    <article>
        <h3>Wodospady w Polsce</h3>
        <img src="kamienczyk.jpg" alt="wodospad">
        <img src="siklawica.jpg" alt="wodospad">
        <img src="siklawa.jpg" alt="wodospad">
        <img src="wilczki.jpg" alt="wodospad">
    </article>
    
    <footer>
        <p>„Autor: 05142407924”</p>
    </footer>
</body>
</html>
<?php mysqli_close($db) ?>