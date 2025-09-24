<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Punjab Districts Colored with Hover Card and Population</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <style>
    /* Card style */
    #hover-card {
      position: absolute;
      top: 10px;
      right: 10px;
      background: white;
      padding: 10px 15px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.3);
      font-weight: bold;
      z-index: 1000;
      pointer-events: none;
    }
    /* Legend style */
    .legend {
      position: absolute;
      bottom: 10px;
      right: 10px;
      background: white;
      padding: 10px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.3);
      line-height: 1.6;
      font-size: 14px;
      z-index: 1000;
    }
    .legend-box {
      display: inline-block;
      width: 16px;
      height: 16px;
      margin-right: 6px;
      vertical-align: middle;
    }
  </style>
</head>
<body>

<div id="map" style="height: 100vh;"></div>
<div id="hover-card">Punjab, Pakistan<br>Hover over a district</div>

<script>
var map = L.map('map').setView([31.5497, 74.3436], 7);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

var hoverCard = document.getElementById('hover-card');

// Your specific colors: light → dark
var districtColors = ['#FBE099', '#FAAB70', '#F87E62', '#E85A5A', '#A24760'];

// Population ranges and corresponding colors (light → dark)
var populationRanges = [
  {range: '100-200', color: '#FBE099'},
  {range: '200-300', color: '#FAAB70'},
  {range: '300-400', color: '#F87E62'},
  {range: '400-500', color: '#E85A5A'},
  {range: '500-600', color: '#A24760'}
];

// Add legend to map
var legend = L.control({position: 'bottomright'});
legend.onAdd = function(map) {
  var div = L.DomUtil.create('div', 'legend');
  div.innerHTML = '<b>Population Ranges</b><br>';
  populationRanges.forEach(function(r) {
    div.innerHTML += '<div><span class="legend-box" style="background:' + r.color + '"></span>' + r.range + '</div>';
  });
  return div;
};
legend.addTo(map);

fetch('/PAK_adm3.json')
  .then(res => res.json())
  .then(fullGeoJSON => {
    var punjabGeoJSON = {
      type: "FeatureCollection",
      features: fullGeoJSON.features.filter(f => f.properties.NAME_1 === "Punjab")
    };

    L.geoJSON(punjabGeoJSON, {
      style: function(feature) {
        var index = punjabGeoJSON.features.indexOf(feature) % districtColors.length;
        return {
          color: "#333",
          weight: 1,
          fillColor: districtColors[index],
          fillOpacity: 0.6
        };
      },
      onEachFeature: function(feature, layer) {
        layer.on('mouseover', function(e) {
          var name = feature.properties.NAME_2 || "Unknown District";
          var population = feature.properties.POPULATION || "N/A";
          if(typeof population === "number") population = population.toLocaleString();
          hoverCard.textContent = name + " - Population: " + population;
          layer.setStyle({weight: 3});
        });
        layer.on('mouseout', function(e) {
          hoverCard.textContent = "Punjab, Pakistan\nHover over a district";
          layer.setStyle({weight: 1});
        });
      }
    }).addTo(map);
  });
</script>
</body>
</html>
