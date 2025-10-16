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
include('db.php'); // Zorg ervoor dat db.php wordt ingesloten

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $gebruikersnaam = $_POST['gebruikersnaam'];
    $wachtwoord = $_POST['wachtwoord'];

    // Hash het wachtwoord
    $wachtwoord_hash = hash('sha256', $wachtwoord);

    $conn = getDbConnection(); // Gebruik de functie om verbinding te maken
    $stmt = $conn->prepare("SELECT id, wachtwoord FROM gebruikers WHERE naam = ?");
    $stmt->bind_param("s", $gebruikersnaam);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['wachtwoord'] === $wachtwoord_hash) {
            $_SESSION['gebruiker_id'] = $row['id'];
            header('Location: tussenstap.php');
            exit;
        } else {
            $error = "Onjuiste gebruikersnaam of wachtwoord.";
        }
    } else {
        $error = "Gebruikersnaam bestaat niet.";
    }
    
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Inloggen</title>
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
                <li><a href="film.html">Films</a></li>
                <li><a href="quiz.html">Quiz</a></li>
                <li><a href="over_ons.html">About us</a></li>
                    <a href="login.php" class="sign-in">Sign In</a>
                    <div class="profile-icon">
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
    <main>
        <div class="login-container">
                <h2 class="login-title">Inloggen</h2>
                <?php if (isset($error)) { echo "<p>$error</p>"; } ?>
                <form action="login.php" method="post" class="login-form">
                    <label for="gebruikersnaam" class="login-label">Gebruikersnaam</label>
                    <input type="text" id="gebruikersnaam" name="gebruikersnaam" class="login-input" required>
                    
                    <label for="wachtwoord" class="login-label">Wachtwoord</label>
                    <input type="password" id="wachtwoord" name="wachtwoord" class="login-input" required>
                    
                    <button type="submit" class="login-button">Log in</button>
                </form>
                <p>Heb je nog geen account? <a href="register.php">Registreer hier</a></p>
        </div>
    </main>
    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <p>&copy; 2025 Actie Movie | Alle rechten voorbehouden</p>
            <p>Contact: <a href="mailto:info@actiemovie.com">info@actiemovie.com</a></p>
            <p><a href="#">Privacybeleid</a> | <a href="#">Voorwaarden</a></p>
            <a href="over_ons.html">About us</a>
        </div>
    </footer>
</body>
</html>