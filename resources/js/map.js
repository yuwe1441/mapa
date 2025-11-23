import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

document.addEventListener('DOMContentLoaded', function () {
    const mapContainer = document.getElementById('mapContainer');
    if (mapContainer) {
        try {
            const map = L.map(mapContainer).setView([14.1833, 121.0167], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19,
            }).addTo(map);

            const locations = {
                hospital: [
                    { name: 'Silang Rural Health Unit', coords: [14.1850, 121.0150], address: 'Silang, Cavite', phone: '(046) 414-0202' },
                    { name: 'Silang Municipal Health Office', coords: [14.1820, 121.0200], address: 'Brgy. Nulong, Silang, Cavite', phone: '(046) 414-0203' },
                    { name: 'Silang District Hospital', coords: [14.1900, 121.0100], address: 'Silang, Cavite', phone: '(046) 414-0204' },
                    { name: 'Velazco Hospital', coords: [14.23449, 120.9767], address: 'J.P. Rizal St, Silang, Cavite', phone: 'N/A' },
                    { name: 'Estrella Hospital', coords: [14.2247, 120.96867], address: 'Aguinaldo Highway, Silang, Cavite', phone: 'N/A' }
                ],
                police: [
                    { name: 'Silang Municipal Police Station', coords: [14.22343, 120.97436], address: 'Silang, 4118 Silang, Philippines', phone: '+639982961668' }
                ],
                barangay: [
                    { name: 'Barangay Acacia', coords: [14.2776, 120.9918], address: 'Acacia, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Adlas', coords: [14.2568, 120.9655], address: 'Adlas, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Anahaw I', coords: [14.2721, 120.9942], address: 'Anahaw I, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Balite I', coords: [14.1995, 120.9815], address: 'Balite I, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Balite II', coords: [14.1829, 120.9742], address: 'Balite II, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Balubad', coords: [14.1925, 120.9486], address: 'Balubad, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Banaba', coords: [14.2831, 120.9942], address: 'Banaba, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Batas', coords: [14.2347, 120.9429], address: 'Batas, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Biga I', coords: [14.2487, 120.9757], address: 'Biga I, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Biga II', coords: [14.2593, 120.9708], address: 'Biga II, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Biluso', coords: [14.2414, 120.9569], address: 'Biluso, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Bucal', coords: [14.1429, 120.9725], address: 'Bucal, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Buho', coords: [14.1404, 120.9556], address: 'Buho, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Bulihan', coords: [14.2800, 120.9969], address: 'Bulihan, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Cabangaan', coords: [14.1608, 121.0072], address: 'Cabangaan, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Carmen', coords: [14.2266, 121.0357], address: 'Carmen, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Hoyo', coords: [14.1959, 121.0078], address: 'Hoyo, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Hukay', coords: [14.2169, 121.0152], address: 'Hukay, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Iba', coords: [14.2179, 120.9770], address: 'Iba, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Inchican', coords: [14.2518, 121.0529], address: 'Inchican, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Ipil I', coords: [14.2743, 120.9951], address: 'Ipil I, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Ipil II', coords: [14.2722, 120.9993], address: 'Ipil II, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Kalubkob', coords: [14.2086, 120.9525], address: 'Kalubkob, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Kaong', coords: [14.2446, 120.9973], address: 'Kaong, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Lalaan I', coords: [14.1875, 120.9618], address: 'Lalaan I, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Lalaan II', coords: [14.1578, 120.9579], address: 'Lalaan II, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Litlit', coords: [14.2051, 120.9432], address: 'Litlit, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Lucsuhin', coords: [14.2112, 120.9607], address: 'Lucsuhin, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Lumil', coords: [14.1806, 121.0090], address: 'Lumil, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Maguyam', coords: [14.2638, 121.0064], address: 'Maguyam, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Malabag', coords: [14.1416, 120.9649], address: 'Malabag, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Malaking Tatyao', coords: [14.2247, 120.9873], address: 'Malaking Tatyao, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Mataas na Burol', coords: [14.1662, 120.9714], address: 'Mataas na Burol, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Munting Ilog', coords: [14.2190, 120.9956], address: 'Munting Ilog, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Narra I', coords: [14.2788, 120.9946], address: 'Narra I, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Narra II', coords: [14.2757, 120.9933], address: 'Narra II, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Narra III', coords: [14.2780, 120.9929], address: 'Narra III, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Paligawan', coords: [14.1771, 120.9799], address: 'Paligawan, Silang, Cavite', phone: 'NA' },
                    { name: 'Barangay Pasong Langka', coords: [14.1589, 120.9961], address: 'Pasong Langka, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Pooc I', coords: [14.1848, 120.9954], address: 'Pooc I, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Pooc II', coords: [14.2012, 120.9909], address: 'Pooc II, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Poblacion I', coords: [14.2253, 120.9768], address: 'Poblacion I, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Poblacion II', coords: [14.2235, 120.9753], address: 'Poblacion II, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Poblacion III', coords: [14.2219, 120.9768], address: 'Poblacion III, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Poblacion IV', coords: [14.2239, 120.9725], address: 'Poblacion IV, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Poblacion V', coords: [14.2224, 120.9735], address: 'Poblacion V, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Pulong Bunga', coords: [14.1733, 120.9846], address: 'Pulong Bunga, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Pulong Saging', coords: [14.1898, 120.9821], address: 'Pulong Saging, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Puting Kahoy', coords: [14.2143, 121.0310], address: 'Puting Kahoy, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Sabutan', coords: [14.2299, 120.9747], address: 'Sabutan, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay San Miguel I', coords: [14.2241, 120.9719], address: 'San Miguel I, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay San Vicente I', coords: [14.2266, 120.9743], address: 'San Vicente I, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay San Vicente II', coords: [14.2281, 120.9701], address: 'San Vicente II, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Santol', coords: [14.1693, 120.9528], address: 'Santol, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Tartaria', coords: [14.2034, 121.0232], address: 'Tartaria, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Tibig', coords: [14.2271, 121.0009], address: 'Tibig, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Ulat', coords: [14.1506, 120.9886], address: 'Ulat, Silang, Cavite', phone: 'N/A' },
                    { name: 'Barangay Yakal', coords: [14.2617, 120.9952], address: 'Yakal, Silang, Cavite', phone: 'N/A' }
                ],
                orphanage: [
                    { name: 'LifeChild Asia Foundation', coords: [14.2169, 121.0152], address: 'Hukay Road, Silang, Cavite', phone: 'N/A' },
                    { name: 'Casa dei Bambini Home for Children', coords: [14.1875, 120.9618], address: '181 Aguinaldo Highway, Lalaan 1, Silang', phone: 'N/A' },
                    { name: 'Chosen Children Village Foundation, Inc.', coords: [14.1578, 120.9579], address: 'KM. 49 Emilio Aguinaldo Highway, Lalaan 2nd, Silang', phone: 'N/A' }
                ],
                municipal: [
                    { name: 'Silang Municipal Hall', coords: [14.23888, 120.978], address: 'J.P. Rizal St., Biga I, Silang, Cavite', phone: 'N/A' }
                ]
            };

            const markers = {};
            for (const category in locations) {
                markers[category] = locations[category].map(loc => {
                    const marker = L.marker(loc.coords).addTo(map);
                    marker.bindPopup(`<strong>${loc.name}</strong><br>📍 ${loc.address}<br>📞 ${loc.phone}`);
                    return marker;
                });
            }

            const serviceSelect = document.getElementById('serviceSelect');

            const toggleMarkers = (category, show) => {
                if (markers[category]) {
                    markers[category].forEach(m => m.setOpacity(show ? 1 : 0));
                }
            };

            // Initially hide all markers
            for (const category in markers) {
                toggleMarkers(category, false);
            }

            serviceSelect.addEventListener('change', function() {
                const selectedCategory = this.value;

                // Hide all categories first
                for (const category in markers) {
                    toggleMarkers(category, false);
                }

                if (selectedCategory !== 'none') {
                    toggleMarkers(selectedCategory, true);
                    const group = new L.featureGroup(markers[selectedCategory]);
                    map.fitBounds(group.getBounds().pad(0.1));
                }
            });

            console.log('Map fully initialized via map.js!');
        } catch (error) {
            console.error('Map initialization error:', error);
            mapContainer.innerHTML = '<div style="padding: 20px; text-align: center; color: red;">Error initializing map: ' + error.message + '</div>';
        }
    }
});
