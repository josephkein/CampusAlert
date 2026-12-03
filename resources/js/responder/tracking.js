// Tracking Page

if (document.querySelector('#tracking-page')){
    var map1 = L.map('map').setView([10.3920483, 124.9799425], 17);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map1);

    let marker1 = null;

    const latitude = document.querySelector('#tracking-latitude').value;
    const longitude = document.querySelector('#tracking-longitude').value;

    if (latitude && longitude) {
        marker1 = L.marker([latitude, longitude]).addTo(map1);
        map1.setView([latitude, longitude], 17);
    }

    const viewMapButton = document.querySelector('#view-map');
    const trackingMapModal = document.querySelector('#incident-map');
    const trackingMapBackButton = document.querySelector('#tracking-map-back');

    viewMapButton?.addEventListener('click', () => {
        trackingMapModal.classList.remove('hidden');
        trackingMapBackButton.focus();

        requestAnimationFrame(() => {
            map1.invalidateSize();

            if (latitude && longitude) {
                map1.setView([latitude, longitude], 17);
            }
        });
    });

    function closeTrackingMap() {
        trackingMapModal.classList.add('hidden');
        viewMapButton?.focus();
    }

    trackingMapBackButton.addEventListener('click', closeTrackingMap);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !trackingMapModal.classList.contains('hidden')) {
            closeTrackingMap();
        }
    });

}
