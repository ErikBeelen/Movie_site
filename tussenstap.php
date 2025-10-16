<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actie Movie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navigatiebalk -->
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

    <!-- Hoofdsectie -->
    <main>
        <ul class="keuze-tussenstap">
            <li><a href="rating.php">Rating toevoegen</a></li>
            <li><a href="logout.php">Uitloggen</a></li>
        </ul>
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