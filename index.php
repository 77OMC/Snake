<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Pogoda</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <div id="baner1">
        <img src="slonce.png" alt="Słonecznie">
    </div>
    <div id="baner2">
        <h1>Pogoda w Europie</h1>
    </div>
    <div id="lewy">
        <h2>Temperatury w lipcu</h2>
        <table>
            <tr>
                <th>Miasto</th>
                <th>Kraj</th>
                <th>Temperatura</th>
                <th>Pogoda</th>
            </tr>
            <?php
            $conn = mysqli_connect('localhost', 'root', '', 'pogoda');

            $q1 = "SELECT miejscowosc.nazwa, miejscowosc.kraj, pomiary.temperatura FROM miejscowosc JOIN pomiary ON miejscowosc.id = pomiary.id_miejscowosc WHERE pomiary.id_miesiac = 7;";
            $res1 = mysqli_query($conn, $q1);
            while($row = mysqli_fetch_array($res1)) {
                echo "<tr>";
                echo "<td>" . $row['nazwa'] . "</td>";
                echo "<td>" . $row['kraj'] . "</td>";
                echo "<td>" . $row['temperatura'] . "</td>";
                $temp = $row['temperatura'];
                $img = "chmury.png";
                if ($temp > 30) {
                    $img = "slonce.png";
                } elseif ($temp < 26) {
                    $img = "deszcz.png";
                }
                echo "<td><img src='$img' alt='pogoda'></td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
    <div id="prawy">
        <h2>Średnie temperatury w roku</h2>
        <a href="index.php?id=1">Styczeń</a>
        <a href="index.php?id=2">Luty</a>
        <a href="index.php?id=3">Marzec</a>
        <a href="index.php?id=4">Kwiecień</a>
        <a href="index.php?id=5">Maj</a>
        <a href="index.php?id=6">Czerwiec</a>
        <a href="index.php?id=7">Lipiec</a>
        <a href="index.php?id=8">Sierpień</a>
        <a href="index.php?id=9">Wrzesień</a>
        <a href="index.php?id=10">Październik</a>
        <a href="index.php?id=11">Listopad</a>
        <a href="index.php?id=12">Grudzień</a>
        <p>Średnia temperatura dla wybranego miesiąca wynosi</p>
        <?php
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $q2 = "SELECT ROUND(AVG(temperatura), 2) FROM pomiary WHERE id_miesiac = $id;";
            $res2 = mysqli_query($conn, $q2);
            $row2 = mysqli_fetch_array($res2);
            echo "<h3>" . $row2[0] . " stopni</h3>";
        }
        ?>
    </div>
    <div id="stopka">
        <p>Numer zdającego: 77889900</p>
    </div>
    <?php
    mysqli_close($conn);
    ?>
</body>
</html>
