<?php
$naslov = "Moj prvi PHP dokument";
$autor = "Mihael Risek";
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $naslov; ?></title>
</head>
<body>

<?php
echo "<h1>$naslov</h1>";
echo "<p>Ovu stranicu izradio/la je <strong>$autor</strong>.</p>";
echo '<a href="https://www.index.hr" target="_blank">Posjeti INDEX.HR</a>';
?>

</body>
</html>

