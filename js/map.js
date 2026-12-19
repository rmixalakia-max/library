
var map = L.map('map').setView([36.4349, 28.2176], 15);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);
L.marker([36.4349, 28.2176])
    .addTo(map)
    .bindPopup('Δημοτική Βιβλιοθήκη Ρόδου')
    .openPopup();