<?php
$poruka = "";
$prosjek = "";
$konacnaOcjena = "";

if (isset($_POST["posalji"])) {
    $ocjene = array();

    $ocjene[] = $_POST["kolokvij1"];
    $ocjene[] = $_POST["kolokvij2"];

    if ($ocjene[0] < 1 || $ocjene[0] > 5 || $ocjene[1] < 1 || $ocjene[1] > 5) {
        $poruka = "Ocjena ne smije biti manja od 1 niti veća od 5.";
    } else {
        $prosjek = ($ocjene[0] + $ocjene[1]) / 2;

        if ($ocjene[0] == 1 || $ocjene[1] == 1) {
            $konacnaOcjena = 1;
            $poruka = "Jedan od kolokvija je negativan. Konačna ocjena je negativna.";
        } else {
            $konacnaOcjena = round($prosjek);
            $poruka = "Uspješno izračunato.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Vježba 3-3</title>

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

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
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

        .greska {
            margin-top: 20px;
            padding: 15px;
            background-color: #fee2e2;
            border-left: 5px solid #dc2626;
        }
    </style>
</head>
<body>

    <div class="box">
        <h1>Izračun konačne ocjene</h1>

        <form method="post" action="">
            <label for="kolokvij1">Ocjena iz I. kolokvija:</label>
            <input 
                type="number" 
                name="kolokvij1" 
                id="kolokvij1" 
                min="1" 
                max="5" 
                required
            >

            <label for="kolokvij2">Ocjena iz II. kolokvija:</label>
            <input 
                type="number" 
                name="kolokvij2" 
                id="kolokvij2" 
                min="1" 
                max="5" 
                required
            >

            <button type="submit" name="posalji">Izračunaj</button>
        </form>

        <?php
        if ($poruka != "") {
            if ($prosjek == "") {
                echo "<div class='greska'>";
                echo "<p>$poruka</p>";
                echo "</div>";
            } else {
                echo "<div class='rezultat'>";
                echo "<p>$poruka</p>";
                echo "<p>Prosjek: <strong>$prosjek</strong></p>";
                echo "<p>Konačna ocjena: <strong>$konacnaOcjena</strong></p>";
                echo "</div>";
            }
        }
        ?>
    </div>

</body>
</html>