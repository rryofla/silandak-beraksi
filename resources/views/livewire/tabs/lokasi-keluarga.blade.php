<div>
    <div wire:ignore>
        <div id="map" class="w-full h-[500px] rounded-lg shadow-md"></div>
    </div>

    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        let map = null;
        let marker = null;

        function initMap() {
            try {
                if (map) {
                    map.remove();
                }

                map = L.map('map').setView([-3.4514, 115.6666], 10);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                @if($latitude && $longitude)
                    marker = L.marker([{{ $latitude }}, {{ $longitude }}]).addTo(map);
                    map.setView([{{ $latitude }}, {{ $longitude }}], 15);
                @endif

                // Add error handler for map load
                map.on('error', function(e) {
                    console.error('Map error:', e.error);
                });

            } catch (error) {
                console.error('Map initialization error:', error);
            }
        }

        // Wait for DOM and Livewire to be ready
        document.addEventListener('livewire:initialized', function() {
            initMap();
        });

        // Reinitialize map when Livewire updates
        Livewire.on('reinitializeMap', function() {
            initMap();
        });

        // Clean up
        window.addEventListener('beforeunload', function() {
            if (map) {
                map.remove();
            }
        });
    </script>
    @endpush
</div>