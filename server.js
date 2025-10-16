const express = require('express');
const mysql = require('mysql2');
const cors = require('cors');
const app = express();

app.use(cors());
app.use(express.json());

// Database connectie
const db = mysql.createConnection({
    host: 'localhost',
    user: 'bit_academy',
    password: 'bit_academy',
    database: 'explosive_cinema'
});

// Test connectie
db.connect(err => {
    if (err) throw err;
    console.log("Verbonden met database!");
});

// API route om film op te halen via ID
app.get('/film/:id', (req, res) => {
    const filmId = req.params.id;
    db.query('SELECT * FROM films WHERE id = ?', [filmId], (err, result) => {
        if (err) return res.status(500).send(err);
        if (result.length === 0) return res.status(404).send("Film niet gevonden");
        res.json(result[0]);
    });
});

// Haal alle films op
app.get('/films', (req, res) => {
    db.query('SELECT * FROM films', (err, results) => {
        if (err) {
            console.error('Databasefout:', err);
            res.status(500).json({ error: 'Databasefout' });
        } else {
            res.json(results);
        }
    });
});

// API: Films met rating 8+ gesorteerd op datum (nieuwste eerst)
app.get('/films/top-rated', (req, res) => {
    db.query(
        'SELECT * FROM films WHERE rating >= 8.0 ORDER BY datum_van_uitkomst DESC',
        (err, results) => {
            if (err) {
                console.error('Fout bij ophalen top-rated films:', err);
                res.status(500).json({ error: 'Databasefout' });
            } else {
                res.json(results);
            }
        }
    );
});



// Server starten
app.listen(3000, () => {
    console.log("Server draait op http://localhost:3000");
});
