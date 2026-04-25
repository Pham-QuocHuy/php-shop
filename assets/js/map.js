// Tạo map
var map = L.map('map').setView([12.6667, 108.0378], 13);

// Tile
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap'
}).addTo(map);

// Marker mặc định
L.marker([12.6667, 108.0378])
    .addTo(map)
    .bindPopup("Công ty của tôi");

// Click map
map.on('click', function(e) {
    console.log("Click tại:", e.latlng);
});