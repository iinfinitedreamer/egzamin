<!DOCTYPE html>

<html lang="pl">

<head>
    <meta charset="UTF-8">
    <title>Wodospady</title>
    <link rel="stylesheet" href="styl.css">
</head>

<body>

<header>
    <h2>Łowcy wodospadów</h2>
</header>

<main>
    <div id="boczny">
        <?php
            $connection = mysqli_connect("localhost", "root", "", "wodospady");
            $query = "SELECT idKontynent, nazwa FROM kontynenty;";
            $result = mysqli_query($connection, $query);
            while ($continentRow = mysqli_fetch_assoc($result)) {
                echo "<a href=\"index.php?id=" . $continentRow["idKontynent"] . "\">" . htmlspecialchars($continentRow["nazwa"]) . "</a>";
            }
        ?>
    </div>

    <div id="sekcji">
        <table>
            <tr>
                <th>Identyfikator</th>
                <th>Państwo</th>
                <th>Nazwa wodospadu</th>
                <th>Wysokość</th>
            </tr>
            <?php
                $continent = (int) ($_GET["id"] ?? 6);
                $query = "SELECT idObiekt, panstwo, nazwa, wartoscCechy, nazwaCechy FROM obiekty WHERE idRodzaj = 10 AND idKontynent = $continent;";
                $result = mysqli_query($connection, $query);
                while ($waterfallRow = mysqli_fetch_assoc($result)) {
                    $value = $waterfallRow["wartoscCechy"];
                    if ($waterfallRow["nazwaCechy"] != "wysokość") {
                        $value .= " (" . $waterfallRow["nazwaCechy"] . ")";
                    }
                    echo "<tr>";
                    echo "<td>" . $waterfallRow["idObiekt"] . "</td>";
                    echo "<td>" . htmlspecialchars($waterfallRow["panstwo"]) . "</td>";
                    echo "<td>" . htmlspecialchars($waterfallRow["nazwa"]) . "</td>";
                    echo "<td>" . htmlspecialchars($value) . "</td>";
                    echo "</tr>";
                }
            ?>
        </table>

        <h4>Wpisz osiągnięcie do bazy</h4>

        <form method="post">
            <label for="wodospad">identyfikator wodospadu</label>
            <input type="number" id="wodospad" name="wodospad">
            <label for="turysta">turysta</label>
            <select id="turysta" name="turysta">
                <?php
                    $query = "SELECT idTurysta, nick FROM turysci;";
                    $result = mysqli_query($connection, $query);
                    while ($touristRow = mysqli_fetch_assoc($result)) {
                        echo "<option value=\"" . $touristRow["idTurysta"] . "\">" . htmlspecialchars($touristRow["nick"]) . "</option>";
                    }
                ?>
            </select>
            <button type="submit">Wpisz</button>
        </form>

            <?php
            if (isset($_POST["wodospad"])) {
                $wodospad = $_POST["wodospad"];
                $turysta = $_POST["turysta"];
                $query = "INSERT INTO osiagniecia (idObiekt, idTurysta) VALUES ($wodospad, $turysta);";
                mysqli_query($connection, $query);
            }
            mysqli_close($connection);
            ?>
        </div>

    </main>

    <article>
        <h3>Wodospady w Polsce</h3>
        <img src="kamienczyk.jpg" alt="wodospad">
        <img src="siklawica.jpg" alt="wodospad">
        <img src="siklawa.jpg" alt="wodospad">
        <img src="wilczki.jpg" alt="wodospad" height="200px">
    </article>

    <footer>
        <p>Autor: 2</p>
    </footer>

</body>

</html>