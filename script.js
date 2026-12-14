const map = L.map('map').setView([50.0755, 14.4378], 13);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; přispěvatelé <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

let polohaVrstva = null;

function najdiMe() {
    if (!('geolocation' in navigator)) {
    alert('Tvůj prohlížeč nepodporuje geolokaci.');
    return;
    }
    navigator.geolocation.getCurrentPosition(
    pos => {
        const { latitude, longitude, accuracy } = pos.coords;
        const bod = L.latLng(latitude, longitude);

        if (polohaVrstva) map.removeLayer(polohaVrstva);
        polohaVrstva = L.layerGroup([
        L.circle(bod, { radius: accuracy, weight: 1, fillOpacity: 0.1 }),
        L.circleMarker(bod, { radius: 8, color: '#fff', weight: 2,
                                fillColor: '#1a73e8', fillOpacity: 1 })
        ]).addTo(map);

        map.setView(bod, 16);
    },
    err => alert('Polohu se nepodařilo zjistit: ' + err.message),
    { enableHighAccuracy: true, timeout: 10000 }
    );
}

document.getElementById('btnPoloha').addEventListener('click', najdiMe);
