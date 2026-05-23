// Map functionality for Samparan Village Digital Map
// This file handles all map-related functions using Leaflet.js

let map;
let layerGroups = {};
let markers = {};
let rtLayers = {}; // For RT boundary layers

// Initialize the main map
function initMap() {
    // Create map centered on Samparan village
    map = L.map('mapContainer').setView(villageInfo.coordinates, 17);

    // Add OpenStreetMap tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    // Initialize layer groups
    initLayerGroups();

    // Add village boundary
    addVillageBoundary();

    // Initialize RT boundaries
    initRTBoundaries();

    // Add points of interest
    addPointsOfInterest();

    // Add map controls
    addMapControls();

    // Set initial view to show all markers (comment out to keep fixed view)
    // fitMapToMarkers();
}

// Initialize layer groups for different categories
function initLayerGroups() {
    Object.keys(mapLayers).forEach(layerKey => {
        // Only add POI layers to map initially, not RT layers
        if (!layerKey.startsWith('rt')) {
            layerGroups[layerKey] = L.layerGroup().addTo(map);
        } else {
            layerGroups[layerKey] = L.layerGroup(); // Create but don't add to map
        }
    });
}

// Add village boundary polygon
function addVillageBoundary() {
    const boundary = L.polygon(villageBoundary, {
        color: '#2c5f41',
        weight: 3,
        opacity: 0.8,
        fillColor: '#2c5f41',
        fillOpacity: 0.1
    }).addTo(map);

    boundary.bindPopup(`
        <div class="custom-popup">
            <h5>${villageInfo.name}</h5>
            <p><strong>Alamat:</strong> ${villageInfo.fullAddress}</p>
            <p><strong>Luas:</strong> ${villageInfo.area}</p>
            <p><strong>Jumlah Penduduk:</strong> ${villageInfo.population}</p>
        </div>
    `);
}

// Initialize RT boundaries
function initRTBoundaries() {
    Object.keys(rtBoundaries).forEach(rtKey => {
        const rtData = rtBoundaries[rtKey];
        const layerConfig = mapLayers[rtKey];
        
        // Create RT boundary polygon
        const rtBoundary = L.polygon(rtData.coordinates, {
            color: layerConfig.color,
            weight: 2,
            opacity: 0.8,
            fillColor: layerConfig.color,
            fillOpacity: 0.2
        });

        // Create popup content for RT
        rtBoundary.bindPopup(`
            <div class="custom-popup">
                <h5>${rtData.name}</h5>
                <p><strong>Ketua RT:</strong> ${rtData.head}</p>
                <p><strong>Jumlah Penduduk:</strong> ${rtData.population}</p>
                <p><strong>Jumlah KK:</strong> ${rtData.households}</p>
                <p><strong>Deskripsi:</strong> ${rtData.description}</p>
            </div>
        `);

        // Store RT layer (not added to map by default)
        rtLayers[rtKey] = rtBoundary;
    });
}

// Add all points of interest to the map
function addPointsOfInterest() {
    pointsOfInterest.forEach(poi => {
        addMarker(poi);
    });
}

// Add individual marker to map
function addMarker(poi) {
    const layer = mapLayers[poi.type];
    
    // Create custom icon with dynamic color
    const customIcon = L.divIcon({
        className: 'custom-marker-base',
        html: `<div class="custom-marker" style="background-color: ${layer.color}">
                <i class="fas fa-${layer.icon}"></i>
               </div>`,
        iconSize: [30, 30],
        iconAnchor: [15, 15],
        popupAnchor: [0, -15]
    });

    // Create marker
    const marker = L.marker(poi.coordinates, { icon: customIcon });

    // Create popup content
    const popupContent = createPopupContent(poi);
    marker.bindPopup(popupContent, {
        maxWidth: 300,
        className: 'custom-popup-wrapper'
    });

    // Add to appropriate layer group
    marker.addTo(layerGroups[poi.type]);
    
    // Store marker reference
    if (!markers[poi.type]) {
        markers[poi.type] = [];
    }
    markers[poi.type].push(marker);
}

// Create popup content for markers
function createPopupContent(poi) {
    const facilitiesList = poi.facilities ? 
        `<ul class="list-unstyled mb-2">
            ${poi.facilities.map(facility => `<li><i class="fas fa-check text-success me-1"></i>${facility}</li>`).join('')}
        </ul>` : '';

    return `
        <div class="custom-popup">
            <h5 class="mb-2">${poi.name}</h5>
            <p class="text-muted mb-2">${poi.description}</p>
            <p class="mb-2">${poi.details}</p>
            ${facilitiesList}
            <div class="d-flex gap-2 mt-2">
                <button class="btn btn-primary btn-sm" onclick="showDirections(${poi.coordinates[0]}, ${poi.coordinates[1]})">
                    <i class="fas fa-directions"></i> Rute
                </button>
                <button class="btn btn-info btn-sm" onclick="showDetails(${poi.id})">
                    <i class="fas fa-info-circle"></i> Detail
                </button>
            </div>
        </div>
    `;
}

// Toggle layer visibility
function toggleLayer(layerType) {
    const layerGroup = layerGroups[layerType];
    const button = event.target.closest('button');
    
    if (mapLayers[layerType].active) {
        map.removeLayer(layerGroup);
        mapLayers[layerType].active = false;
        button.classList.remove('btn-outline-' + getButtonColor(layerType));
        button.classList.add('btn-secondary');
    } else {
        map.addLayer(layerGroup);
        mapLayers[layerType].active = true;
        button.classList.remove('btn-secondary');
        button.classList.add('btn-outline-' + getButtonColor(layerType));
    }
}

// Get button color based on layer type
function getButtonColor(layerType) {
    const colorMap = {
        residential: 'primary',
        facilities: 'success',
        agriculture: 'info',
        tourism: 'warning'
    };
    return colorMap[layerType] || 'primary';
}

// Toggle RT layer visibility
function toggleRTLayer(rtType) {
    const rtLayer = rtLayers[rtType];
    const button = event.target.closest('button');
    
    if (mapLayers[rtType].active) {
        map.removeLayer(rtLayer);
        mapLayers[rtType].active = false;
        button.classList.remove('btn-outline-' + getRTButtonColor(rtType));
        button.classList.add('btn-secondary');
    } else {
        map.addLayer(rtLayer);
        mapLayers[rtType].active = true;
        button.classList.remove('btn-secondary');
        button.classList.add('btn-outline-' + getRTButtonColor(rtType));
    }
}

// Get button color for RT layers
function getRTButtonColor(rtType) {
    // Return the RT type directly to use custom CSS classes
    return rtType;
}

// Add map controls
function addMapControls() {
    // Add scale control
    L.control.scale().addTo(map);

    // Add fullscreen control
    const fullscreenControl = L.control({position: 'topright'});
    fullscreenControl.onAdd = function(map) {
        const div = L.DomUtil.create('div', 'leaflet-control-fullscreen');
        div.innerHTML = '<button class="btn btn-light btn-sm" onclick="toggleFullscreen()"><i class="fas fa-expand"></i></button>';
        return div;
    };
    fullscreenControl.addTo(map);

    // Add legend control
    const legend = L.control({position: 'bottomright'});
    legend.onAdd = function(map) {
        const div = L.DomUtil.create('div', 'map-legend');
        div.innerHTML = createLegendContent();
        return div;
    };
    legend.addTo(map);
}

// Create legend content
function createLegendContent() {
    let legendHTML = '<div class="bg-white p-3 rounded shadow"><h6 class="mb-2">Legenda</h6>';
    
    // POI Layers
    legendHTML += '<div class="mb-2"><strong class="small">Lokasi Penting:</strong></div>';
    Object.entries(mapLayers).forEach(([key, layer]) => {
        if (!key.startsWith('rt')) {
            legendHTML += `
                <div class="d-flex align-items-center mb-1">
                    <i class="fas fa-${layer.icon} me-2" style="color: ${layer.color}"></i>
                    <small>${layer.name}</small>
                </div>
            `;
        }
    });
    
    // RT Layers
    legendHTML += '<div class="mb-2 mt-3"><strong class="small">Wilayah RT:</strong></div>';
    Object.entries(mapLayers).forEach(([key, layer]) => {
        if (key.startsWith('rt')) {
            legendHTML += `
                <div class="d-flex align-items-center mb-1">
                    <div class="me-2" style="width: 16px; height: 12px; background-color: ${layer.color}; border: 1px solid #ccc; border-radius: 2px;"></div>
                    <small>${layer.name}</small>
                </div>
            `;
        }
    });
    
    legendHTML += '</div>';
    return legendHTML;
}

// Fit map to show all markers
function fitMapToMarkers() {
    const group = new L.featureGroup();
    
    Object.values(markers).forEach(markerArray => {
        markerArray.forEach(marker => {
            group.addLayer(marker);
        });
    });
    
    if (group.getLayers().length > 0) {
        map.fitBounds(group.getBounds().pad(0.1));
    }
}

// Show directions to a location
function showDirections(lat, lng) {
    const url = `https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}`;
    window.open(url, '_blank');
}

// Show detailed information about a POI
function showDetails(poiId) {
    const poi = pointsOfInterest.find(p => p.id === poiId);
    if (poi) {
        // Create modal or detailed view
        showDetailModal(poi);
    }
}

// Show detail modal
function showDetailModal(poi) {
    const modalHTML = `
        <div class="modal fade" id="detailModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${poi.name}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <img src="${poi.image}" class="img-fluid rounded mb-3" alt="${poi.name}" 
                                     onerror="this.src='https://via.placeholder.com/400x300?text=Foto+Tidak+Tersedia'">
                            </div>
                            <div class="col-md-6">
                                <h6>Deskripsi</h6>
                                <p>${poi.details}</p>
                                <h6>Fasilitas</h6>
                                <ul>
                                    ${poi.facilities ? poi.facilities.map(f => `<li>${f}</li>`).join('') : '<li>Informasi tidak tersedia</li>'}
                                </ul>
                                <h6>Koordinat</h6>
                                <p>${poi.coordinates[0]}, ${poi.coordinates[1]}</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" onclick="showDirections(${poi.coordinates[0]}, ${poi.coordinates[1]})">
                            <i class="fas fa-directions"></i> Lihat Rute
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing modal if any
    const existingModal = document.getElementById('detailModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Add modal to body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    modal.show();
}

// Toggle fullscreen mode
function toggleFullscreen() {
    const mapContainer = document.getElementById('mapContainer');
    
    if (!document.fullscreenElement) {
        mapContainer.requestFullscreen().then(() => {
            mapContainer.style.height = '100vh';
            map.invalidateSize();
        });
    } else {
        document.exitFullscreen().then(() => {
            mapContainer.style.height = '600px';
            map.invalidateSize();
        });
    }
}

// Initialize mini map for contact section
function initMiniMap() {
    const miniMap = L.map('miniMap').setView(villageInfo.coordinates, 14);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(miniMap);
    
    L.marker(villageInfo.coordinates).addTo(miniMap)
        .bindPopup(`<strong>${villageInfo.name}</strong><br>${villageInfo.fullAddress}`)
        .openPopup();
}

// Search functionality
function searchLocation(query) {
    const results = pointsOfInterest.filter(poi => 
        poi.name.toLowerCase().includes(query.toLowerCase()) ||
        poi.description.toLowerCase().includes(query.toLowerCase())
    );
    
    // Clear existing search markers
    clearSearchResults();
    
    // Add search result markers
    results.forEach(poi => {
        const marker = markers[poi.type].find(m => 
            m.getLatLng().lat === poi.coordinates[0] && 
            m.getLatLng().lng === poi.coordinates[1]
        );
        
        if (marker) {
            marker.openPopup();
            map.setView(poi.coordinates, 18);
        }
    });
    
    return results;
}

// Clear search results
function clearSearchResults() {
    map.closePopup();
}

// Export functions for global use
window.initMap = initMap;
window.initMiniMap = initMiniMap;
window.toggleLayer = toggleLayer;
window.toggleRTLayer = toggleRTLayer;
window.showDirections = showDirections;
window.showDetails = showDetails;
window.toggleFullscreen = toggleFullscreen;
window.searchLocation = searchLocation;
