<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vjezba";

$conn = new mysqli($servername, $username, $password, $dbname);

if (!$con) {
    die("Greška kod spajanja na bazu: " . mysqli_connect_error());
}

$query = "SELECT u.ime, u.prezime, c.naziv AS country_name
          FROM users u
          INNER JOIN countries c ON u.id = c.id
          ORDER BY c.naziv, u.prezime";

$result = mysqli_query($con, $query);

$users = [];

while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

mysqli_close($con);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Popis korisnika</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
            background-color: #f1f5f9;
        }

        .box {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-top: 0;
            color: #111827;
        }

        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        li {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 16px;
        }


        .lastname {
            color: #16a34a;
            font-weight: bold;
        }

        .country {
            color: #555;
        }
    </style>
</head>
<body>

    <div class="box">
        <h2>Popis</h2>

        <ul>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                    <li>
                        <?php echo htmlspecialchars($user["ime"]); ?>
                        <span class="lastname">
                            <?php echo htmlspecialchars($user["prezime"]); ?>
                        </span>
                        <span class="country">
                            (<?php echo htmlspecialchars($user["naziv"]); ?>)
                        </span>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li>Nema korisnika u bazi.</li>
            <?php endif; ?>
        </ul>
    </div>

</body>
</html>