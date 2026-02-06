var map;
var marker;

$(document).ready(function () {
    initMap();
    getIp().then(ip => {
        sendIp(ip);
    });
});

function initMap() {
    // Initialize map centered on 0,0
    map = L.map('map').setView([0, 0], 2);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
}

function updateMap(lat, lng, city) {
    if (map) {
        var newLatLng = new L.LatLng(lat, lng);
        map.setView(newLatLng, 13); // Zoom in

        if (marker) {
            marker.setLatLng(newLatLng);
        } else {
            marker = L.marker(newLatLng).addTo(map);
        }

        marker.bindPopup(`<b>${city}</b><br>Ubicación aproximada.`).openPopup();
    }
}

function getIp() {
    return fetch('https://api.ipify.org?format=json')
        .then(response => response.json())
        .then(data => {
            return data.ip;
        });
}

function sendIp(ip) {
    var url = geolocationUrl;
    $.ajax({
        url: url,
        type: 'POST',
        data: { 'infoIp': ip },
        success: function (response) {
            $('#loading-msg').hide();

            if (response.error) {
                console.log(response.error);
                alert("Error: " + response.error);
                return;
            }

            // Update UI
            $('#ip').text(response.ip);
            $('#city').text(response.city);
            $('#region').text(response.region);
            $('#pais').text(response.country);
            $('#latitud').text(response.latitude);
            $('#longitud').text(response.longitude);
            $('#isp').text(response.isp + " / " + response.org);

            $('#resultado-container').fadeIn();

            // Update Map
            updateMap(response.latitude, response.longitude, response.city);
        },
        error: function () {
            $('#loading-msg').text('Error al contactar con el servidor local.');
            console.log('Error al obtener la geolocalización');
        }
    });
}
