<?php
function jeProst($broj) {
    if ($broj <= 1) {
        return false;
    }

    for ($i = 2; $i < $broj; $i++) {
        if ($broj % $i == 0) {
            return false;
        }
    }

    return true;
}

$uneseniBroj = "";
$poruka = "";

if (isset($_POST["provjeri"])) {
    $uneseniBroj = $_POST["broj"];

    if (jeProst($uneseniBroj)) {
        $poruka = "Broj $uneseniBroj je prost broj.";
    } else {
        $poruka = "Broj $uneseniBroj nije prost broj.";
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Vježba 4-4</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 40px;
        }

        .box {
            max-width: 700px;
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
            font-weight: bold;
        }

        input {
            padding: 10px;
            width: 200px;
            margin-top: 8px;
        }

        button {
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

        .brojevi {
            margin-top: 20px;
            padding: 15px;
            background-color: #e0f2fe;
            border-left: 5px solid #2563eb;
            line-height: 1.8;
        }

        .broj {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            padding: 6px 10px;
            margin: 4px;
            border-radius: 6px;
        }

        .rezultat {
            margin-top: 20px;
            padding: 15px;
            background-color: #dcfce7;
            border-left: 5px solid #16a34a;
        }
    </style>
</head>
<body>

    <div class="box">
        <h1>Prosti brojevi</h1>

        <p>
            Prosti brojevi su prirodni brojevi veći od 1 koji su djeljivi samo s 1 i sami sa sobom.
        </p>

        <form method="post" action="">
            <label for="broj">Upiši broj:</label>
            <br>

            <input 
                type="number" 
                name="broj" 
                id="broj" 
                value="<?php echo htmlspecialchars($uneseniBroj); ?>" 
                required
            >

            <button type="submit" name="provjeri">Provjeri</button>
        </form>

        <?php
        if ($poruka != "") {
            echo "<div class='rezultat'>";
            echo "<strong>$poruka</strong>";
            echo "</div>";
        }
        ?>

        <h2>Prosti brojevi manji od 100</h2>

        <div class="brojevi">
            <?php
            for ($i = 2; $i < 100; $i++) {
                if (jeProst($i)) {
                    echo "<span class='broj'>$i</span>";
                }
            }
            ?>
        </div>
    </div>

</body>
</html>