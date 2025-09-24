<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tehsils of {{ $district }}</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>
<body>
<div>
    <h3 style="text-align:center">Tehsils of {{ $district }}</h3>
    <a href="/" class="btn btn-success">Back To District</a>
</div>

<div id="map" style="height: 90vh;"></div>

<script>
var map = L.map('map').setView([31.5497, 74.3436], 8);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

var selectedDistrict = "{{ $district }}";

fetch('/PAK_adm3.json')
  .then(res => res.json())
  .then(fullGeoJSON => {
    var tehsils = fullGeoJSON.features.filter(f =>
      f.properties.NAME_1 === "Punjab" &&
      f.properties.NAME_2 &&
      f.properties.NAME_2.trim().toLowerCase() === selectedDistrict.trim().toLowerCase()
    );

    var tehsilLayer = L.geoJSON(tehsils, {
      style: {
        color: "#333",
        weight: 1,
        fillColor: "red",
        fillOpacity: 0.4
      }
    }).addTo(map);

    map.fitBounds(tehsilLayer.getBounds());

    // 🔹 Add bigger stacked concentric circles for each tehsil
    // tehsils.forEach(f => {
    //   var center = L.geoJSON(f).getBounds().getCenter();
    //   var tehsilName = f.properties.NAME_3;

    //   var circleConfigs = [
    //     { radius: 3000,  color: '#e6194b', fillOpacity: 0.5 }, // Red
    //     { radius: 2200,  color: '#f58231', fillOpacity: 0.6 }, // Orange
    //     { radius: 1400,  color: '#ffe119', fillOpacity: 0.7 }, // Yellow
    //     { radius: 700,   color: '#3cb44b', fillOpacity: 0.9 }  // Green
    //   ];

    //   circleConfigs.forEach(cfg => {
    //     L.circle(center, {
    //       radius: cfg.radius,
    //       color: cfg.color,
    //       fillColor: cfg.color,
    //       fillOpacity: cfg.fillOpacity
    //     }).addTo(map).bindPopup("<b>Tehsil:</b> " + tehsilName + "<br><b>District:</b> " + selectedDistrict);
    //   });
    // });
  });
</script>
</body>
</html>
