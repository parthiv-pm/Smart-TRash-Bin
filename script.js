/*function updateDashboard() {
    map.eachLayer(layer => {
        if (layer instanceof L.Marker) map.removeLayer(layer);
    });

    trashbins.forEach(bin => {
        L.marker([bin.lat, bin.lon], { icon: trashbinIcon }).addTo(map)
            .bindPopup(`Bin ${bin.id}<br>Wet: ${bin.wet}%<br>Dry: ${bin.dry}%`);
    });

    trucks.forEach(truck => {
        L.marker([truck.lat, truck.lon], { icon: truckIcon }).addTo(map)
            .bindPopup(`Truck ${truck.id}`);
    });

    let binList = document.getElementById('bin-data');
    let filter = document.getElementById('filter')?.value || 'all';
    if (binList) {
        binList.innerHTML = '';
        trashbins.forEach(bin => {
            let statusClass = 'bin-normal';
            if (bin.wet > 80 || bin.dry > 80) statusClass = 'bin-full';
            else if (bin.wet > 50 || bin.dry > 50) statusClass = 'bin-warning';

            // Filter logic
            if (filter !== 'all' && filter !== statusClass.replace('bin-', '')) return;

            let li = document.createElement('li');
            li.className = statusClass;

            li.innerHTML = `
                <strong>Bin ${bin.id}</strong> - Lat: ${bin.lat}, Lon: ${bin.lon}
                <div>Wet: ${bin.wet}%</div>
                <div class="progress-bar"><div class="progress-bar-inner progress-wet" style="width:${bin.wet}%;"></div></div>
                <div>Dry: ${bin.dry}%</div>
                <div class="progress-bar"><div class="progress-bar-inner progress-dry" style="width:${bin.dry}%;"></div></div>
            `;

            binList.appendChild(li);
        });
    }
}

// Re-run update on filter change
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('filter')?.addEventListener('change', updateDashboard);
});
/*