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

// Haal alle films op voor de dropdown
$films = [];
$result = $conn->query("SELECT id, titel FROM films");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $films[] = $row;
    }
}

// Verwerk de rating als het formulier is verzonden
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $film_id = $_POST['film_id'];
    $rating = $_POST['rating'];
    $gebruiker_id = $_SESSION['gebruiker_id'] ?? null;

    if ($gebruiker_id) {
        $stmt = $conn->prepare("INSERT INTO ratings (film_id, gebruiker_id, rating) VALUES (?, ?, ?)");
        $stmt->bind_param("iid", $film_id, $gebruiker_id, $rating);
        $stmt->execute();
        echo "<p>Bedankt voor je beoordeling!</p>";
    } else {
        echo "<p>Je moet ingelogd zijn om een rating toe te voegen.</p>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Voeg Rating Toe</title>
</head>
<body>
    <h1>Geef een rating</h1>
    <form method="POST">
        <label for="film_id">Kies een film:</label>
        <select name="film_id" id="film_id" required>
            <?php foreach ($films as $film): ?>
                <option value="<?= $film['id'] ?>"><?= htmlspecialchars($film['titel']) ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="rating">Rating (1-10):</label>
        <input type="number" name="rating" id="rating" min="1" max="10" required><br><br>

        <button type="submit">Bevestig Rating</button>
    </form>
</body>
</html>
