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
    <main>
        <?php
            $conn = mysqli_connect('localhost', 'root', '', 'korona');
            $q1 = "SELECT id, nazwa FROM szczyty ORDER BY wysokosc DESC";
            $res1 = mysqli_query($conn, $q1);
            while($row = mysqli_fetch_array($res1)) {
                echo '<span><a href="szczyty.php?id='.$row['id'].'">'.$row['nazwa'].'</a></span>';
            }
        ?>
    </main>
    <section>
        <?php
            $q2 = "SELECT plik, nazwa FROM szczyty LIMIT 10";
            $res2 = mysqli_query($conn, $q2);
            while($row = mysqli_fetch_array($res2)) {
                echo '<img src="'.$row['plik'].'" alt="'.$row['nazwa'].'" class="miniatury">';
            }
            mysqli_close($conn);
        ?>
    </section>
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
