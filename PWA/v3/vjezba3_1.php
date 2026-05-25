<?php
$poruka = "";
$zamisljeniBroj = null;
$uneseniBroj = "";

if (isset($_POST["posalji"])) {
    $uneseniBroj = $_POST["broj"];
    $zamisljeniBroj = rand(1, 9);

    if ($uneseniBroj == $zamisljeniBroj) {
        $poruka = "Pogodak, probaj ponovo!";
        $klasa = "tocno";
    } else {
        $poruka = "Krivo, probaj ponovo!";
        $klasa = "krivo";
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Vježba 3-1</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        input {
            padding: 6px;
            width: 200px;
        }

        button {
            margin-top: 15px;
            padding: 10px 18px;
            border: none;
            color: white;
            cursor: pointer;
        }

        .tocno {
            background-color: #4caf50;
        }

        .krivo {
            background-color: #e53935;
        }

        .rezultat {
            margin-top: 15px;
        }
    </style>
</head>
<body>

    <h3>Igra - pogodi broj</h3>

    <form method="post" action="">
        <label for="broj">
            <strong>Upiši jedan broj od 1 do 9:</strong>
        </label>

        <input 
            type="number" 
            name="broj" 
            id="broj" 
            min="1" 
            max="9" 
            value="<?php echo htmlspecialchars($uneseniBroj); ?>" 
            required
        >

        <br>

        <button 
            type="submit" 
            name="posalji"
            class="<?php echo isset($klasa) ? $klasa : 'tocno'; ?>">
            <?php echo $poruka != "" ? $poruka : "Pošalji"; ?>
        </button>
    </form>

    <?php
    if ($zamisljeniBroj !== null) {
        echo "<p class='rezultat'>Zamišljeni broj je $zamisljeniBroj</p>";
    }
    ?>

</body>
</html>