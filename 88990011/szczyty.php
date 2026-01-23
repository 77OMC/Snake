<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Korona gór polskich</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <img src="logo.png" alt="Logo">
    </header>
    <header>
        <h1>Korona Gór Polskich</h1>
    </header>
    <section>
        <?php
            $conn = mysqli_connect('localhost', 'root', '', 'korona');
            $q2 = "SELECT plik, nazwa FROM szczyty LIMIT 10";
            $res2 = mysqli_query($conn, $q2);
            while($row = mysqli_fetch_array($res2)) {
                echo '<img src="'.$row['plik'].'" alt="'.$row['nazwa'].'" class="miniatury">';
            }
        ?>
    </section>
    <main>
        <?php
            if(isset($_GET['id'])) {
                $id = intval($_GET['id']);
                $q3 = "SELECT szczyty.plik, szczyty.nazwa, szczyty.wysokosc, szczyty.pasmo, opis.opis FROM szczyty JOIN opis ON szczyty.id = opis.szczyty_id WHERE szczyty.id = $id";
                $res3 = mysqli_query($conn, $q3);
                if($row = mysqli_fetch_array($res3)) {
                    echo '<img src="'.$row['plik'].'" alt="szczyt">';
                    echo '<h2>'.$row['nazwa'].'</h2>';
                    echo '<h3>wysokość: '.$row['wysokosc'].' metrów n.p.m.</h3>';
                    echo '<h3>pasmo górskie: '.$row['pasmo'].'</h3>';
                    echo '<p>'.$row['opis'].'</p>';
                }
            }
            mysqli_close($conn);
        ?>
    </main>
    <footer>
        <h3>Kontakt</h3>
        <ul>
            <li>Zadzwoń do nas: 111 222 333</li>
            <li><a href="mailto:korona@gory.pl">Napisz do nas</a></li>
        </ul>
    </footer>
    <footer>
        <h3>&copy; Wykonane przez: 88990011</h3>
    </footer>
</body>
</html>
