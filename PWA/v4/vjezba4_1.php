<?php
$cars = array("Audi", "BMW", "Renault", "Citroen");

$odabranoVozilo = "";

if (isset($_POST["posalji"])) {
    $odabranoVozilo = $_POST["vozilo"];
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Vježba 4-1</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 40px;
        }

        .box {
            max-width: 500px;
            background-color: white;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-top: 0;
        }

        ul {
            padding-left: 25px;
        }

        li {
            margin-bottom: 6px;
        }

        label {
            display: block;
            margin: 8px 0;
        }

        button {
            margin-top: 15px;
            padding: 10px 18px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background-color: #1d4ed8;
        }

        .rezultat {
            margin-top: 20px;
            padding: 15px;
            background-color: #e0f2fe;
            border-left: 5px solid #2563eb;
        }
    </style>
</head>
<body>

    <div class="box">
        <h1>Lista vozila</h1>

        <p>Vozila u polju:</p>

        <ul>
            <?php
            foreach ($cars as $car) {
                echo "<li>$car</li>";
            }
            ?>
        </ul>

        <hr>

        <h3>Označi vozilo:</h3>

        <form method="post" action="">
            <?php
            foreach ($cars as $car) {
                echo "<label>";
                echo "<input type='radio' name='vozilo' value='$car' required> ";
                echo $car;
                echo "</label>";
            }
            ?>

            <button type="submit" name="posalji">Prikaži odabrano vozilo</button>
        </form>

        <?php
        if ($odabranoVozilo != "") {
            echo "<div class='rezultat'>";
            echo "Odabrano vozilo je: <strong>$odabranoVozilo</strong>";
            echo "</div>";
        }
        ?>
    </div>

</body>
</html>