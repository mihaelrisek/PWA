<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vjezba";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Greška kod spajanja na bazu: " . $conn->connect_error);
}
$poruka = "";

if (isset($_POST["submit"])) {
    $first_name = $_POST["first_name"];
    $last_name  = $_POST["last_name"];
    $email      = $_POST["email"];
    $username   = $_POST["username"];
    $password   = $_POST["password"];
    $country    = $_POST["country"];

    if (strlen($username) < 5 || strlen($username) > 10) {
        $poruka = "Username mora imati najmanje 5 i najviše 10 znakova.";
    } elseif (strlen($password) < 4) {
        $poruka = "Password mora imati najmanje 4 znaka.";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users 
                (ime, prezime, email, username, lozinka, drzava)
                VALUES 
                ('$first_name', '$last_name', '$email', '$username', '$password_hash', '$country')";

        if ($conn->query($sql) === TRUE) {
            $poruka = "Korisnik je uspješno registriran.";
        } else {
            $poruka = "Greška: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Vježba 16 - Registracija</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 40px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background-color: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1 {
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        .hint {
            color: red;
            font-size: 13px;
            font-weight: normal;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background-color: #4caf50;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #43a047;
        }

        .poruka {
            margin-top: 20px;
            padding: 12px;
            background-color: #e0f2fe;
            border-left: 5px solid #2563eb;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Registration Form</h1>

        <form method="post" action="">
            <label for="first_name">First Name *</label>
            <input 
                type="text" 
                name="first_name" 
                id="first_name" 
                placeholder="Your name..." 
                required
            >

            <label for="last_name">Last Name *</label>
            <input 
                type="text" 
                name="last_name" 
                id="last_name" 
                placeholder="Your last name..." 
                required
            >

            <label for="email">Your E-mail *</label>
            <input 
                type="email" 
                name="email" 
                id="email" 
                placeholder="Your e-mail..." 
                required
            >

            <label for="username">
                Username *
                <span class="hint">(Username must have min 5 and max 10 char)</span>
            </label>
            <input 
                type="text" 
                name="username" 
                id="username" 
                placeholder="Username..." 
                minlength="5" 
                maxlength="10" 
                required
            >

            <label for="password">
                Password *
                <span class="hint">(Password must have min 4 char)</span>
            </label>
            <input 
                type="password" 
                name="password" 
                id="password" 
                placeholder="Password..." 
                minlength="4" 
                required
            >

            <label for="country">Country:</label>
            <select name="country" id="country" required>
                <option value="">molimo odaberite</option>
                <option value="Hrvatska">Hrvatska</option>
                <option value="Njemačka">Njemačka</option>
                <option value="Austrija">Austrija</option>
                <option value="Slovenija">Slovenija</option>
                <option value="Italija">Italija</option>
            </select>

            <button type="submit" name="submit">Submit</button>
        </form>

        <?php
        if ($poruka != "") {
            echo "<div class='poruka'>$poruka</div>";
        }
        ?>
    </div>

</body>
</html>