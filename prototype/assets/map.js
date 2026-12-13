const mapBounds = L.latLngBounds([37.9904, 23.7144], [37.9977, 23.7285]);
const libraryMap = L.map('map', {
    maxBounds: mapBounds,
    maxBoundsViscosity: 1,
    scrollWheelZoom: false,
    zoomSnap: 0.25,
    zoomDelta: 0.5
});

// Keep the local street map large enough to cover the available space.
const minimumZoom = libraryMap.getBoundsZoom(mapBounds, true);
libraryMap.setMinZoom(minimumZoom);
libraryMap.setMaxZoom(Math.max(18, minimumZoom));
libraryMap.setView([37.99348, 23.72146], Math.max(16.5, minimumZoom));
libraryMap.attributionControl.setPrefix(false);
L.imageOverlay('pictures/location.png', mapBounds, {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> · <a href="https://opendatacommons.org/licenses/odbl/1-0/">ODbL</a>'
}).addTo(libraryMap);

L.circleMarker([37.994014048707, 23.721462886103], {
    radius: 9,
    color: '#ffffff',
    weight: 3,
    fillColor: '#ae5034',
    fillOpacity: 1
}).addTo(libraryMap).bindTooltip('Βιβλιοθήκη', {permanent: true, direction: 'right', offset: [10, 0]});
