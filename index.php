<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Latihan7 - Peta Indonesia</title>
    <link rel="stylesheet" href="https://openlayers.org/en/v3.20.1/css/ol.css" type="text/css">
    <script src="https://cdn.polyfill.io/v2/polyfill.min.js?features=requestAnimationFrame,Element.prototype.classList,URL"></script>
    <script src="https://openlayers.org/en/v3.20.1/build/ol.js"></script>
    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            height: 100%;
            width: 100%;
        }

        #map {
            width: 100%;
            height: 100vh;
        }

        #zoom-out,
        #zoom-in {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: white;
            border: 1px solid #999;
            padding: 5px 10px;
            margin: 2px;
            cursor: pointer;
            border-radius: 4px;
        }

        #zoom-in {
            top: 45px;
        }
    </style>
</head>

<body>
    <div id="map" class="map" tabindex="0"></div>
    <button id="zoom-out">Zoom Out</button>
    <button id="zoom-in">Zoom In</button>

    <script>
        // Membuat peta dengan OpenLayers
        var map = new ol.Map({
            target: 'map',
            layers: [
                new ol.layer.Tile({
                    source: new ol.source.OSM()
                })
            ],
            view: new ol.View({
                // Koordinat tengah Indonesia dalam proyeksi EPSG:4326 diubah ke EPSG:3857
                center: ol.proj.fromLonLat([118, -2]), // titik tengah Indonesia
                zoom: 5 // zoom menampilkan seluruh wilayah Indonesia
            })
        });

        // Tombol Zoom
        document.getElementById('zoom-out').onclick = function () {
            var view = map.getView();
            view.setZoom(view.getZoom() - 1);
        };

        document.getElementById('zoom-in').onclick = function () {
            var view = map.getView();
            view.setZoom(view.getZoom() + 1);
        };
    </script>
</body>

</html>
