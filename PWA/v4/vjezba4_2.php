<?php
date_default_timezone_set("Europe/Zagreb");

$trenutniSat = date("G"); 
$danUTjednu = date("N"); 
$danas = date("d.m.");


$praznici = array(
    "01.01.", // Nova godina
    "06.01.", // Sveta tri kralja
    "01.05.", // Praznik rada
    "30.05.", // Dan državnosti
    "05.08.", // Dan pobjede
    "15.08.", // Velika Gospa
    "01.11.", // Svi sveti
    "18.11.", // Dan sjećanja
    "25.12.", // Božić
    "26.12."  // Sveti Stjepan
);

function provjeriRadnoVrijeme($sat, $dan, $danas, $praznici) {
    if (in_array($danas, $praznici)) {
        return "Dućan je zatvoren jer je danas praznik ili blagdan.";
    }

    if ($dan == 7) {
        return "Danas je nedjelja. Dućan je zatvoren.";
    }

    if ($dan == 6) {
        if ($sat >= 9 && $sat < 14) {
            return "Danas je subota. Dućan je otvoren od 9 do 14.";
        } else {
            return "Danas je subota. Dućan je zatvoren.";
        }
    }

    if ($sat >= 8 && $sat < 20) {
        return "Dućan je trenutno otvoren.";
    } else {
        return "Dućan je trenutno zatvoren.";
    }
}

$poruka = provjeriRadnoVrijeme($trenutniSat, $danUTjednu, $danas, $praznici);
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Vježba 4-2</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 40px;
        }

        .box {
            max-width: 550px;
            background-color: white;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-top: 0;
        }

        .info {
            margin-top: 15px;
            padding: 15px;
            background-color: #e0f2fe;
            border-left: 5px solid #2563eb;
        }

        .vrijeme {
            color: #555;
        }
    </style>
</head>
<body>

    <div class="box">
        <h1>Radno vrijeme dućana</h1>

        <p>Dućan radi:</p>

        <ul>
            <li>Ponedjeljak - petak: 8:00 - 20:00</li>
            <li>Subota: 9:00 - 14:00</li>
            <li>Nedjelja: zatvoreno</li>
            <li>Praznici i blagdani: zatvoreno</li>
        </ul>

        <p class="vrijeme">
            Trenutno vrijeme: 
            <strong><?php echo date("H:i"); ?></strong>
            <br>
            Današnji datum:
            <strong><?php echo date("d.m.Y."); ?></strong>
        </p>

        <div class="info">
            <strong><?php echo $poruka; ?></strong>
        </div>
    </div>

</body>
</html>