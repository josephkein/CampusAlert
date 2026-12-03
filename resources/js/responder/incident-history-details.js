// Incident History Details Page

if (document.querySelector('#incident_history_map')){

    let latitude = Number(document.querySelector('#history-latitude').value);
    let longitude = Number(document.querySelector('#history-longitude').value);

    if (Number.isFinite(latitude) && Number.isFinite(longitude) && latitude >= -90 && latitude <= 90 && longitude >= -180 && longitude <= 180){
        let historyMap = L.map('incident_history_map').setView([latitude, longitude], 17);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(historyMap);

        L.marker([latitude, longitude]).addTo(historyMap);
    }
}
