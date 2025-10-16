// site-server.js
const express = require('express');
const path = require('path');
const app = express();

// Serveer alle statische bestanden (HTML, CSS, JS, afbeeldingen)
app.use(express.static(path.join(__dirname)));

// Start de server
app.listen(5500, () => {
    console.log('🌐 Frontend server draait op: http://localhost:5500');
});
