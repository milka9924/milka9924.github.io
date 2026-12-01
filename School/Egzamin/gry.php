<?php
$conn = mysqli_connect("localhost", "root", "", "gry");
if (isset($_POST["add"]) && !empty($_POST["name"])) {
    $name = $_POST["name"];
    $desc = $_POST["desc"];
    $price = $_POST["price"];
    $pic = $_POST["pic"];
    $sql4 = "INSERT INTO gry(nazwa, opis, punkty, cena, zdjecie) VALUES ('$name', '$desc', 0, $price, '$pic');";
    mysqli_query($conn, $sql4);
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gry komputerowe</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header><h1>Ranking gier komputerowych</h1></header>
    <main>
        <section id="left">
            <h3>Top 5 gier w tym miesiącu</h3>
            <ul>
                <?php
                $sql3 = "SELECT nazwa, punkty FROM gry ORDER BY punkty DESC LIMIT 5;";
                $res3 = mysqli_query($conn, $sql3);
                while ($row = mysqli_fetch_array($res3)) {
                    echo "<li>".$row["nazwa"]." "."<span class='points'>".$row["punkty"]."</span>"."</li>";
                }
                ?>
            </ul>
            <h3>Nasz sklep</h3>
            <a href="http://sklep.gry.pl">Tu kupisz gry</a>
            <h3>Stronę wykonał</h3>
            <p>021</p>
        </section>
        <section id="center">
            <?php
            $sql1 = "SELECT id, nazwa, zdjecie FROM gry;";
            $res1 = mysqli_query($conn, $sql1);
            while ($row = mysqli_fetch_array($res1)) {
                echo "<div class='games'><img src='".$row["zdjecie"]."' alt='".$row["nazwa"]."' title='".$row["id"]."'><p>".$row["nazwa"]."</p></div>";
            }
            ?>
        </section>
        <section id="right">
            <h3>Dodaj nową grę</h3>
            <form action="gry.php" method="post"><br>
                <label for="name">nazwa</label><br>
                <input type="text" name="name"><br>
                <label for="desc">opis</label><br>
                <input type="text" name="desc"><br>
                <label for="price">cena</label><br>
                <input type="text" name="price"><br>
                <label for="pic">zdjęcie</label><br>
                <input type="text" name="pic"><br>
                <button type="submit" name="add">DODAJ</button>
            </form>
        </section>
    </main>

    <footer>
        <form action="gry.php" method="post">
            <input type="text" name="id">
            <button type="submit" name="desc_show">Pokaż opis</button>

        </form>
        <?php
        if (isset($_POST["desc_show"]) && !empty($_POST["id"])) {
            $id = $_POST["id"];
            $sql2 = "SELECT nazwa, LEFT(opis, 100) as `100 zn opisu`, punkty, cena FROM gry WHERE id = $id;";
            $res2 = mysqli_query($conn, $sql2);
            while ($row = mysqli_fetch_array($res2)) {
                echo "<h2>".$row["nazwa"].", ".$row["punkty"]." punktów, ".$row["cena"]." zł</h2><p>".$row["100 zn opisu"]."</p>";
            }

        }
        ?>
    </footer>
    
</body>
</html>
<?php
mysqli_close($conn);
?>