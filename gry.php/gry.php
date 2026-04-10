<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Gry komputerowe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Ranking gier komputerowych</h1>
</header>

<?php
$conn = mysqli_connect("localhost", "root", "", "gry");
?>

<main>

<!-- LEWA -->
<section class="lewa">
    <h3>Top 5 gier w tym miesiącu</h3>
    <ul>
        <?php
        $zap3 = "SELECT nazwa, punkty FROM gry ORDER BY punkty DESC LIMIT 5";
        $wynik = mysqli_query($conn, $zap3);

        while($row = mysqli_fetch_array($wynik)){
            echo "<li>".$row['nazwa']." 
            <span class='punkty'>".$row['punkty']."</span></li>";
        }
        ?>
    </ul>

    <h3>Nasz sklep</h3>
    <a href="http://sklep.gry.pl">Tu kupisz gry</a>

    <h3>Stronę wykonał</h3>
    <p>knteex</p>
</section>

<!-- ŚRODEK -->
<section class="srodek">
    <?php
    $zap1 = "SELECT id, nazwa, zdjecie FROM gry";
    $wynik = mysqli_query($conn, $zap1);

    while($row = mysqli_fetch_array($wynik)){
        echo "<div class='gra'>
            <img src='".$row['zdjecie']."' alt='".$row['nazwa']."' title='ID: ".$row['id']."'>
            <p>".$row['nazwa']."</p>
        </div>";
    }
    ?>
</section>

<!-- PRAWA -->
<section class="prawa">
    <h3>Dodaj nową grę</h3>
    <form method="POST">
        nazwa: <input type="text" name="nazwa"><br>
        opis: <input type="text" name="opis"><br>
        cena: <input type="text" name="cena"><br>
        zdjęcie: <input type="text" name="zdjecie"><br>
        <input type="submit" value="DODAJ">
    </form>

    <?php
        if(isset($_POST['nazwa'])){
        $n = $_POST['nazwa'];
        $o = $_POST['opis'];
        $c = $_POST['cena'];
        $z = $_POST['zdjecie'];

        $sql = "INSERT INTO gry (nazwa, opis, punkty, cena, zdjecie)
                VALUES ('$n','$o',0,'$c','$z')";
        mysqli_query($conn, $sql);
    }
    ?>
</section>

</main>

<!-- STOPKA -->
<footer>
    <form method="POST">
        <input type="number" name="id">
        <input type="submit" value="Pokaż opis">
    </form>

    <?php
    if(isset($_POST['id'])){
        $id = $_POST['id'];

        $zap2 = "SELECT nazwa, LEFT(opis,100) as opis, punkty, cena 
                 FROM gry WHERE id=$id";

        $wynik = mysqli_query($conn, $zap2);
        $row = mysqli_fetch_array($wynik);

        if($row){
            echo "<h2>".$row['nazwa'].", ".$row['punkty']." punktów, ".$row['cena']." zł</h2>";
            echo "<p>".$row['opis']."</p>";
        }
    }

    mysqli_close($conn);
    ?>
</footer>

</body>
</html>