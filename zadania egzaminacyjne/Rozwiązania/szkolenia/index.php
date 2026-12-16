<?php $link = mysqli_connect("localhost", "root", "", "szkolenia")?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Szkolenia i kursy</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>SZKOLENIA</h1>
    </header>
    <main>
    <!-- Zawartość sekcji lewej:
− Tabela o trzech kolumnach. Pierwszy wiersz zawiera komórki nagłówkowe: Kurs, Nazwa, Cena.
Tabela wypełniona jest przez skrypt 1     -->
        <section class="lewa">
            <table>
                <tr>
                    <th>Kurs</th>
                    <th>Nazwa</th>
                    <th>Cena</th>
                </tr>
                <?php
                    // skrypt1
                    $zap= "SELECT kod, nazwa, cena FROM kursy ORDER BY cena;";
                    $wynik = mysqli_query($link, $zap);
                    while ($wiersz = mysqli_fetch_row($wynik)) {
                        echo "<tr>";
                        echo "<td>";
                        echo "<img src='$wiersz[0].jpg' alt='kurs'>";
                        echo "</td>";
                        echo "<td>";
                        echo "$wiersz[1]";
                        echo "</td>";
                        echo "<td>";
                        echo "$wiersz[2]zl";
                        echo "</td>";
                        echo "</tr>";
                    }
                ?>
            </table>
        </section>
        <section class="prawa">
            <h2>Zapisy na kursy</h2>
            <form action="" method="POST">
                <label for="imie">Imię</label><br>
                <input type="text" name="imie" class="kontrolki" required><br>
                <label for="nazwisko">Nazwisko</label><br>
                <input type="text" name="nazwisko" class="kontrolki" required><br>
                <label for="wiek">Wiek</label><br>
                <input type="number" name="wiek" class="kontrolki" required><br>
                <label for="rodzkrusu">Rodzaj kursu</label><br>
                <select name="rodzaj" id="Wybierz rodzaj" class="kontrolki"><br>
                    <?php
                        // skrypt2
                        $zap2 = "SELECT nazwa FROM kursy;";
                        $wynik2 = mysqli_query($link, $zap2);
                        while ($wiersz2 = mysqli_fetch_row($wynik2)) {
                            echo "<option value='wiersz2[0]'>$wiersz2[0]</option>";
                        }
                    ?>
                </select><br>
                <input type="submit" value="Dodaj dane">
            </form>
                <?php
                // skrypt3
                ?>
        </section>
        <!-- − Zawartość sekcji prawej:
− Nagłówek drugiego stopnia o treści: „Zapisy na kursy”
− Formularz zgodny z ilustracją 2, wysyłający dane do tego samego pliku metodą bezpieczną
z polami:
− Etykieta dla pierwszego pola edycyjnego: „Imię”
− Pole edycyjne
− Etykieta dla drugiego pola edycyjnego: „Nazwisko”
− Pole edycyjne -->
    </main>
    <footer>
        <p>Strone wykonal: 81479823790</p>
    </footer>
</body>
</html>
<?php mysqli_close($link)?>