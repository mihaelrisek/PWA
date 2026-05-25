<?php
$rezultat = "";

if (isset($_POST["operacija"])) {
    $prviBroj = $_POST["prvi_broj"];
    $drugiBroj = $_POST["drugi_broj"];
    $operacija = $_POST["operacija"];

    switch ($operacija) {
        case "+":
            $rezultat = $prviBroj + $drugiBroj;
            break;

        case "-":
            $rezultat = $prviBroj - $drugiBroj;
            break;

        case "*":
            $rezultat = $prviBroj * $drugiBroj;
            break;

        case "/":
            if ($drugiBroj == 0) {
                $rezultat = "Nije moguće dijeliti s nulom.";
            } else {
                $rezultat = $prviBroj / $drugiBroj;
            }
            break;

        default:
            $rezultat = "Nepoznata operacija.";
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Vježba 3-2</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        input {
            padding: 6px;
            width: 220px;
            margin-bottom: 15px;
        }

        button {
            padding: 12px 18px;
            margin-right: 6px;
            border: none;
            background-color: #eeeeee;
            cursor: pointer;
            font-size: 18px;
        }

        button:hover {
            background-color: #dddddd;
        }

        .rezultat {
            margin-top: 20px;
            font-size: 20px;
        }
    </style>
</head>
<body>

    <h3>Kalkulator - Switch naredba</h3>

    <form method="post" action="">
        <label for="prvi_broj">
            <strong>Upiši prvi broj *</strong>
        </label>
        <br>
        <input 
            type="number" 
            name="prvi_broj" 
            id="prvi_broj" 
            step="any" 
            required
        >

        <br>

        <label for="drugi_broj">
            <strong>Upiši drugi broj *</strong>
        </label>
        <br>
        <input 
            type="number" 
            name="drugi_broj" 
            id="drugi_broj" 
            step="any" 
            required
        >

        <p>Rezultat:</p>

        <button type="submit" name="operacija" value="+">+</button>
        <button type="submit" name="operacija" value="-">-</button>
        <button type="submit" name="operacija" value="*">*</button>
        <button type="submit" name="operacija" value="/">/</button>
    </form>

    <?php
    if ($rezultat !== "") {
        echo "<p class='rezultat'>Rezultat je: <strong>$rezultat</strong></p>";
    }
    ?>

</body>
</html>