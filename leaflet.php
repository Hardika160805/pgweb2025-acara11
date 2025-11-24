<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- LEAFLET CSS -->
  <link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"
  />

  <title>Leaflet + GeoServer WMS</title>

  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }
    #map {
      width: 100%;
      height: 100%;
    }
  </style>
</head>

<body>

<div id="map"></div>

<!-- LEAFLET JS -->
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

<script>
  // ===============================
  // MAP UTAMA
  // ===============================
  var map = L.map("map").setView([-7.732521, 110.402376], 11);

  var osm = L.tileLayer(
    "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
    {
      maxZoom: 19,
      attribution: "© OpenStreetMap"
    }
  ).addTo(map);


  // ===============================
  // URL WMS GEO_SERVER
  // ===============================
  var urlWMS = "http://localhost:8080/geoserver/wms";


  // ===============================
  // WMS LAYER 1 – Administrasi Desa
  // ===============================
  var wmsAdminDesa = L.tileLayer.wms(urlWMS, {
    layers: "pgweb:Admin_Gunungkidul_Kec",
    format: "image/png",
    transparent: true
  }).addTo(map);


  // ===============================
  // WMS LAYER 2 – Jalan
  // ===============================
  var wmsJalan = L.tileLayer.wms(urlWMS, {
    layers: "pgweb:Jalan_Gunungkidul",
    format: "image/png",
    transparent: true
  }).addTo(map);


  // ===============================
  // WMS LAYER 3 – Penduduk Sleman (VIEW)
  // ===============================
  var wmsPenduduk = L.tileLayer.wms(urlWMS, {
    layers: "pgweb:latihan8",
    format: "image/png",
    transparent: true
  }).addTo(map);


  // ===============================
  // LAYER CONTROL
  // ===============================
  var overlayLayers = {
    "Administrasi Gunkid": wmsAdminDesa,
    "Jalan Gunkid": wmsJalan,
    "Data Penduduk Gunkid": wmsPenduduk
  };

  L.control.layers(
    { "OpenStreetMap": osm },
    overlayLayers
  ).addTo(map);



  // ==========================================================
  //  📌 CUSTOM LEGEND KECAMATAN GUNUNGKIDUL (berdasarkan SLD)
  // ==========================================================
  var legend = L.control({ position: "bottomleft" });

  legend.onAdd = function () {
      var div = L.DomUtil.create("div", "legend");
      div.style.background = "white";
      div.style.padding = "10px";
      div.style.lineHeight = "18px";
      div.style.borderRadius = "6px";
      div.style.boxShadow = "0 0 5px #999";

      var kecamatan = [
          {name:"Gedang Sari", color:"#000004"},
          {name:"Girisubo", color:"#08071e"},
          {name:"Karangmojo", color:"#180f3e"},
          {name:"Ngawen", color:"#2d115f"},
          {name:"Nglipar", color:"#450f76"},
          {name:"Paliyan", color:"#5b167e"},
          {name:"Panggang", color:"#721f81"},
          {name:"Patuk", color:"#882781"},
          {name:"Playen", color:"#9e2f7f"},
          {name:"Ponjong", color:"#b6377a"},
          {name:"Purwosari", color:"#cd3f71"},
          {name:"Rongkop", color:"#e14d66"},
          {name:"Sapto Sari", color:"#f1605d"},
          {name:"Semanu", color:"#f97a5d"},
          {name:"Semin", color:"#fd9567"},
          {name:"Tanjungsari", color:"#feaf78"},
          {name:"Tepus", color:"#fec98d"},
          {name:"Wonosari", color:"#fde4a5"}
      ];

      div.innerHTML = "<b>Legenda Kecamatan</b><br>";

      kecamatan.forEach(function(kec){
          div.innerHTML +=
              '<i style="background:'+kec.color+
              '; width:14px; height:14px; float:left; margin-right:6px; opacity:0.9"></i>' +
              kec.name + "<br>";
      });

      return div;
  };

  legend.addTo(map);

</script>

</body>
</html>
