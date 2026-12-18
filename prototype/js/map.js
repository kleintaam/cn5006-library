// Δημιουργία χάρτη με κέντρο τη βιβλιοθήκη (γεωγραφικό πλάτος, μήκος) και μεγέθυνση 15
const map = L.map('map').setView([37.9838, 23.7275], 15);

// Υπόβαθρο του χάρτη από το OpenStreetMap
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© Συνεισφέροντες του OpenStreetMap'
}).addTo(map);

// Marker στη θέση της βιβλιοθήκης, με μήνυμα όταν πατηθεί
L.marker([37.9838, 23.7275]).addTo(map).bindPopup('Δημοτική Βιβλιοθήκη');