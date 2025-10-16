<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actie Movie</title>
    <link rel="stylesheet" href="style.css">
</head>
</html>
<?php
session_start();
include('db.php');
$conn = getDbConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $gebruikersnaam = $_POST['gebruikers'];
    $wachtwoord = $_POST['wachtwoord'];

    $wachtwoord_hash = hash('sha256', $wachtwoord);

    $stmt = $conn->prepare("INSERT INTO gebruikers (naam, wachtwoord) VALUES (?, ?)");
    $stmt->bind_param("ss", $gebruikersnaam, $wachtwoord_hash);

    if ($stmt->execute()) {
        $_SESSION['gebruiker_id'] = $conn->insert_id;
        header('Location: index.html');
        exit;
    } else {
        $error = "Gebruikersnaam bestaat al.";
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Registreren</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
        <nav>
            <div class="logo">
                <h1>Explosive cinema</h1>
            </div>
            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="#">Films</a></li>
                <li><a href="quiz.html">Quiz</a></li>
                <li><a href="over_ons.html">About us</a></li>
                    <a href="login.php" class="sign-in">Sign In</a>
                        <img src="profile-icon.png" alt="Profiel" class="profile-img">
                    </div>
                </li>
                <li>
                    <form action="#" method="get" class="search-form">
                        <input type="text" placeholder="Zoeken..." name="search" id="search">
                        <button type="submit">🔍</button>
                    </form>
                </li>
            </ul>
        </nav>
    </header>
    <h2>Registreren</h2>
    <?php if (isset($error)) { echo "<p>$error</p>"; } ?>
    <form action="register.php" method="POST">
        <label for="gebruikers">Gebruikersnaam:</label>
        <input type="text" name="gebruikers" required><br><br>
        <label for="wachtwoord">Wachtwoord:</label>
        <input type="password" name="wachtwoord" required><br><br>
        <button type="submit">Registreren</button>
    </form>
    <p>Heb je al een account? <a href="login.php">Inloggen</a></p>
</body>
</html>