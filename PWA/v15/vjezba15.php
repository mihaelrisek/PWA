<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vjezba";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Greška kod spajanja: " . $conn->connect_error);
}

$rezultati = "";
$trazi = "";

if (isset($_POST["submit"])) {
    $trazi = $_POST["trazi"];

    $sql = "SELECT * FROM users 
            WHERE ime LIKE '%$trazi%' 
            OR prezime LIKE '%$trazi%'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $rezultati .= "<table>";
        $rezultati .= "<tr>
                        <th>ID</th>
                        <th>Ime</th>
                        <th>Prezime</th>
                        <th>Email</th>
                        <th>Phone</th>
                       </tr>";

        while ($row = $result->fetch_assoc()) {
            $rezultati .= "<tr>";
            $rezultati .= "<td>" . $row["id"] . "</td>";
            $rezultati .= "<td>" . $row["ime"] . "</td>";
            $rezultati .= "<td>" . $row["prezime"] . "</td>";
            $rezultati .= "<td>" . $row["email"] . "</td>";
            $rezultati .= "<td>" . $row["phone"] . "</td>";
            $rezultati .= "</tr>";
        }

        $rezultati .= "</table>";
    } else {
        $rezultati = "<p class='greska'>Nema pronađenih korisnika.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Tražilica korisnika</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 40px;
        }

        .box {
            max-width: 800px;
            background-color: white;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-top: 0;
        }

        input {
            padding: 10px;
            width: 300px;
            margin-right: 10px;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #2563eb;
            color: white;
        }

        .greska {
            margin-top: 20px;
            padding: 12px;
            background-color: #fee2e2;
            border-left: 5px solid #dc2626;
        }
    </style>
</head>
<body>

    <div class="box">
        <h1>Tražilica korisnika</h1>

        <form method="post" action="">
            <input 
                type="text" 
                name="trazi" 
                placeholder="Upiši ime ili prezime"
                value="<?php echo $trazi; ?>"
                required
            >

            <button type="submit" name="submit">Pretraži</button>
        </form>

        <?php
        echo $rezultati;
        ?>
    </div>

</body>
</html>