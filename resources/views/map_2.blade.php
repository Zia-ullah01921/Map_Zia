<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Punjab Districts</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>
<body>
<div id="map" style="height: 100vh;"></div>

<script>
var map = L.map('map').setView([31.5497, 74.3436], 7);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

fetch('/PAK_adm3.json')
  .then(res => res.json())
  .then(fullGeoJSON => {
    // Filter Punjab districts
    var punjabGeoJSON = {
      type: "FeatureCollection",
      features: fullGeoJSON.features.filter(f => f.properties.NAME_1 === "Punjab")
    };

    punjabGeoJSON.features.forEach(f => {
      var center = L.geoJSON(f).getBounds().getCenter();
      var districtName = f.properties.NAME_2;

      // 🔹 4 stacked concentric circles
      var circleConfigs = [
        { radius: 10000, color: '#e6194b', fillOpacity: 0.5 }, // Red
        { radius: 7000,  color: '#f58231', fillOpacity: 0.6 }, // Orange
        { radius: 4000,  color: '#ffe119', fillOpacity: 0.7 }, // Yellow
        { radius: 1500,  color: '#3cb44b', fillOpacity: 0.9 }  // Green
      ];

      circleConfigs.forEach(cfg => {
        L.circle(center, {
          radius: cfg.radius,
          color: cfg.color,
          fillColor: cfg.color,
          fillOpacity: cfg.fillOpacity
        }).addTo(map).on('click', function() {
          window.location.href = "/tehsils_2/" + encodeURIComponent(districtName);
        });
      });
    });
  });
</script>
</body>
</html>
