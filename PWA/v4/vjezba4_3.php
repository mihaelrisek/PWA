<?php
$recenica = "";
$brojRijeci = "";

if (isset($_POST["posalji"])) {
    $recenica = $_POST["recenica"];
    $brojRijeci = str_word_count($recenica);
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Vježba 4-3</title>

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
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            box-sizing: border-box;
        }

        button {
            margin-top: 15px;
            padding: 10px 18px;
            cursor: pointer;
        }

        .rezultat {
            margin-top: 20px;
            padding: 15px;
            background-color: #e0f2fe;
            border-left: 5px solid #2563eb;
        }

        .tekst {
            color: #be123c;
            font-family: monospace;
        }
    </style>
</head>
<body>

    <div class="box">
        <h1>Zadatak str_word_count</h1>

        <p>
            U zadatku se traži da se ispiše koliko je riječi u rečenici.
            Koristite naredbu <code>str_word_count</code>.
        </p>

        <form method="post" action="">
            <label for="recenica">Ulazni niz:</label>

            <input 
                type="text" 
                name="recenica" 
                id="recenica" 
                value="<?php echo htmlspecialchars($recenica); ?>" 
                required
            >

            <br>

            <button type="submit" name="posalji">Ispiši broj riječi</button>
        </form>

        <?php
        if ($brojRijeci !== "") {
            echo "<div class='rezultat'>";
            echo "Ulazni niz: <span class='tekst'>" . htmlspecialchars($recenica) . "</span> ";
            echo "sadrži <strong>$brojRijeci</strong> riječi.";
            echo "</div>";
        }
        ?>
    </div>

</body>
</html>