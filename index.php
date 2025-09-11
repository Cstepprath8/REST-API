<!DOCTYPE html>
<!-- Colin Stepprath -->
<html>
<head>
  <title>Kaart</title>
  <!-- Verbinding van de CSS van de kaart -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <!-- Script van de kaart. laat de kaart zien op je website. -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <!-- Hoogte van de kaart word hiermee bepaald, dus 500px hoog is de kaart. -->
  <style>#map { height: 500px; }</style>
</head>
<body>
<!-- div met het id map zorgt voor een werkende verbinding. zonder ID werkt de map niet -->
<div id="map"></div>

<script>
  // consts zorgen voor de markers op de kaart met de Lat / Lon Coördinaat.
  const lat = 51.2086698; 
  const lon = 6.0175026;  
  const lat2 = 51.1933903; 
  const lon2 = 5.9882649;  
  // Referreerd naar ID map
  const map = L.map('map').setView([lat, lon], 13);
  //Dit laat de map zien als map dus met straten en namen en zet een begin positie neer.
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);
  //Dit voegt een marker toe met de Lat en Lon genaamd Auto Heurkens.
  L.marker([lat, lon])
    .addTo(map)
    .bindPopup('Auto Heurkens')
    .openPopup();
  //Dit voegt een marker toe met de Lat2 en Lon2 genaamd Kiosk.
  L.marker([lat2, lon2])
    .addTo(map)
    .bindPopup('Kiosk')
    .openPopup();


</script>
</body>
</html>







