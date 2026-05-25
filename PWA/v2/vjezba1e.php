<?php
$c = null;

if (isset($_POST["posalji"])) {
    $a = $_POST["a"];
    $b = $_POST["b"];

    $c = (3 * $a - $b) / 2;
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Vježba 2</title>
</head>
<body>

    <h1>Izračun varijable c</h1>

    <p>Formula: <strong>c = (3a - b) / 2</strong></p>

    <form method="post" action="">
        <label for="a">Vrijednost a:</label>
        <input type="number" name="a" id="a" step="any" required>
        <br><br>

        <label for="b">Vrijednost b:</label>
        <input type="number" name="b" id="b" step="any" required>
        <br><br>

        <button type="submit" name="posalji">Pošalji</button>
    </form>

    <?php
    if ($c !== null) {
        echo "<p>Vrijednost varijable c je: <strong>$c</strong></p>";
    }
    ?>

</body>
</html>