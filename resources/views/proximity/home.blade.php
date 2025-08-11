@extends('layouts.app')
@section('title','Smart Proximity Detection System')

@section('content')
<section class="pt-20 pb-24">
    <div class="max-w-7xl mx-auto px-6">
        <!-- Hero Section -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-500/20 to-cyan-400/20 px-4 py-2 rounded-full mb-6 border border-blue-500/30">
                <div class="w-2 h-2 bg-green-400 rounded-full pulse-dot"></div>
                <span class="text-sm font-medium" style="color: var(--text-secondary);">Live Tracking System</span>
            </div>
            
            <h1 class="text-5xl sm:text-7xl font-black tracking-tight mb-6 leading-none">
                <span style="color: var(--text-primary);">Smart</span> 
                <span class="hero-gradient block sm:inline">Proximity Detection</span>
            </h1>
            <p class="text-xl max-w-4xl mx-auto leading-relaxed mb-8" style="color: var(--text-secondary);">
                Revolutionize your logistics operations with our intelligent proximity detection system. 
                Ensure accurate deliveries with advanced geospatial calculations and real-time tracking.
            </p>
            
            <!-- Key Features Pills -->
            <div class="flex flex-wrap justify-center gap-3 mb-8">
                <div class="badge badge-info">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3 mr-1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                    </svg>
                    Real-time Detection
                </div>
                <div class="badge badge-success">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3 mr-1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    99.9% Accuracy
                </div>
                <div class="badge badge-warning">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3 mr-1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" />
                    </svg>
                    Advanced Analytics
                </div>
            </div>
        </div>

        <div id="checker" class="grid lg:grid-cols-2 gap-12 items-start">
            <!-- Enhanced Form Card -->
            <div class="glass-strong rounded-3xl p-8 floating-element">
                <!-- Header -->
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center text-white text-2xl shadow-lg glow">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8">
                            <path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold mb-2" style="color: var(--text-primary);">Proximity Detection</h2>
                        <p style="color: var(--text-secondary);">Enter coordinates or use our interactive map</p>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('check') }}" class="space-y-6" id="proxForm">
                    @csrf
                    
                    <!-- Coordinates Input -->
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold" style="color: var(--text-secondary);">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 inline mr-2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    Latitude
                                </label>
                                <input 
                                    id="lat" 
                                    name="lat" 
                                    required 
                                    step="any" 
                                    class="w-full input-field" 
                                    placeholder="e.g., 14.599512" 
                                />
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold" style="color: var(--text-secondary);">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 inline mr-2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    Longitude
                                </label>
                                <input 
                                    id="lng" 
                                    name="lng" 
                                    required 
                                    step="any" 
                                    class="w-full input-field" 
                                    placeholder="e.g., 120.984219" 
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Alert Radius -->
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold" style="color: var(--text-secondary);">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 inline mr-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m-4.5 0c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0" />
                            </svg>
                            Detection Radius
                        </label>
                        <select name="radius" id="radius" class="w-full select-field">
                            @foreach($presets as $r)
                            <option value="{{ $r }}" {{ $r == 250 ? 'selected' : '' }}>{{ $r }} meters</option>
                            @endforeach
                        </select>
                        <p class="text-xs" style="color: var(--text-muted);">Choose the proximity alert radius for delivery validation</p>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-brand w-full text-lg py-4 relative overflow-hidden group">
                        <div class="flex items-center justify-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 group-hover:scale-110 transition-transform">
                                <path d="M10.5 3.75a6.75 6.75 0 1 1-4.894 11.374l-3.076 3.077a1.125 1.125 0 0 1-1.59-1.59l3.076-3.077A6.75 6.75 0 0 1 10.5 3.75Z"/>
                            </svg>
                            <span>Analyze Proximity</span>
                            <div class="loading hidden" id="loadingSpinner"></div>
                        </div>
                    </button>
                </form>

                <!-- Quick Stats -->
                <div class="grid grid-cols-3 gap-4 mt-8 pt-6 border-t border-white/10">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-cyan-400">99.9%</div>
                        <div class="text-xs" style="color: var(--text-muted);">Accuracy</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-400">&lt;50ms</div>
                        <div class="text-xs" style="color: var(--text-muted);">Response</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-orange-400">24/7</div>
                        <div class="text-xs" style="color: var(--text-muted);">Available</div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Map Card -->
            <div class="glass-strong rounded-3xl p-6 floating-element" style="animation-delay: 0.2s;">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-bold mb-1" style="color: var(--text-primary);">Interactive Map</h3>
                        <p class="text-sm" style="color: var(--text-secondary);">Click anywhere to set delivery coordinates</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-green-400 rounded-full pulse-dot"></div>
                        <span class="text-xs font-medium" style="color: var(--text-muted);">Live</span>
                    </div>
                </div>
                
                <!-- Map Controls -->
                <div class="flex flex-wrap gap-2 mb-4">
                    <button id="centerMap" class="px-3 py-1 bg-white/10 hover:bg-white/20 text-xs rounded-lg transition-colors" style="color: var(--text-secondary);">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3 inline mr-1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        Center View
                    </button>
                    <button id="toggleSatellite" class="px-3 py-1 bg-white/10 hover:bg-white/20 text-xs rounded-lg transition-colors" style="color: var(--text-secondary);">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3 inline mr-1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.115 5.19l.319 1.913A6 6 0 008.11 10.36L9.75 12l-.387.775c-.217.433-.132.956.21 1.298l1.348 1.348c.21.21.329.497.329.795v1.089c0 .426.24.815.622 1.006l.153.076c.433.217.956.132 1.298-.21l.723-.723a8.7 8.7 0 002.288-4.042 1.087 1.087 0 00-.358-1.099l-1.33-.665a1.086 1.086 0 00-1.298.21l-.723.723a8.7 8.7 0 01-2.288 4.042 1.087 1.087 0 01-1.099-.358l-.665-1.33a1.086 1.086 0 01.21-1.298l.723-.723A8.7 8.7 0 0012 5.052c.46-.168.804-.612.804-1.148V2.859A1.143 1.143 0 0011.657 1.716H10.5A8.5 8.5 0 002 10.196v1.157A1.143 1.143 0 003.143 12.5h1.045c.536 0 .98-.344 1.148-.804A8.7 8.7 0 017.38 9.408l.723-.723a1.087 1.087 0 01.21-1.298L9.643 6.06c.342-.171.497-.601.318-1.048l-.319-1.913z" />
                        </svg>
                        Satellite
                    </button>
                </div>
                
                <div id="map" class="h-[480px] w-full rounded-xl"></div>
                
                <!-- Map Legend -->
                <div class="flex items-center justify-between mt-4 text-xs" style="color: var(--text-muted);">
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-1">
                            <div class="w-3 h-3 bg-blue-500 rounded"></div>
                            <span>Warehouse</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <div class="w-3 h-3 bg-orange-500 rounded"></div>
                            <span>Service Area</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <div class="w-3 h-3 bg-green-500 rounded"></div>
                            <span>Delivery Point</span>
                        </div>
                    </div>
                    <span>Click to place delivery marker</span>
                </div>
            </div>
        </div>

        <!-- Enhanced How it Works Section -->
        <div class="mt-20 glass-strong rounded-3xl p-12">
            <div class="text-center mb-12">
                <h3 class="text-3xl font-bold mb-4 text-gradient">How Our System Works</h3>
                <p class="text-lg max-w-2xl mx-auto" style="color: var(--text-secondary);">
                    Our advanced proximity detection system uses cutting-edge geospatial algorithms to ensure precise delivery validation
                </p>
            </div>
            
            <div class="grid md:grid-cols-4 gap-8">
                <div class="text-center group">
                    <div class="relative mb-6">
                        <div class="w-20 h-20 mx-auto rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center text-white text-2xl font-black shadow-xl group-hover:scale-110 transition-all duration-300 glow">
                            1
                        </div>
                        <div class="absolute -top-2 -right-2 w-6 h-6 bg-orange-500 rounded-full flex items-center justify-center text-white text-xs font-bold animate-bounce">
                            📍
                        </div>
                    </div>
                    <h4 class="font-bold text-lg mb-3" style="color: var(--text-primary);">Input Coordinates</h4>
                    <p style="color: var(--text-secondary);">Enter delivery coordinates manually or simply click on our interactive map interface</p>
                </div>
                
                <div class="text-center group">
                    <div class="relative mb-6">
                        <div class="w-20 h-20 mx-auto rounded-2xl bg-gradient-to-br from-purple-500 to-pink-400 flex items-center justify-center text-white text-2xl font-black shadow-xl group-hover:scale-110 transition-all duration-300 glow">
                            2
                        </div>
                        <div class="absolute -top-2 -right-2 w-6 h-6 bg-orange-500 rounded-full flex items-center justify-center text-white text-xs font-bold animate-bounce">
                            🎯
                        </div>
                    </div>
                    <h4 class="font-bold text-lg mb-3" style="color: var(--text-primary);">Configure Radius</h4>
                    <p style="color: var(--text-secondary);">Select optimal detection radius from our preset options (100m to 1km)</p>
                </div>
                
                <div class="text-center group">
                    <div class="relative mb-6">
                        <div class="w-20 h-20 mx-auto rounded-2xl bg-gradient-to-br from-green-500 to-teal-400 flex items-center justify-center text-white text-2xl font-black shadow-xl group-hover:scale-110 transition-all duration-300 glow">
                            3
                        </div>
                        <div class="absolute -top-2 -right-2 w-6 h-6 bg-orange-500 rounded-full flex items-center justify-center text-white text-xs font-bold animate-bounce">
                            ⚡
                        </div>
                    </div>
                    <h4 class="font-bold text-lg mb-3" style="color: var(--text-primary);">Smart Processing</h4>
                    <p style="color: var(--text-secondary);">Advanced geospatial algorithms calculate precise distance and proximity status</p>
                </div>
                
                <div class="text-center group">
                    <div class="relative mb-6">
                        <div class="w-20 h-20 mx-auto rounded-2xl bg-gradient-to-br from-orange-500 to-red-400 flex items-center justify-center text-white text-2xl font-black shadow-xl group-hover:scale-110 transition-all duration-300 glow">
                            4
                        </div>
                        <div class="absolute -top-2 -right-2 w-6 h-6 bg-orange-500 rounded-full flex items-center justify-center text-white text-xs font-bold animate-bounce">
                            ✅
                        </div>
                    </div>
                    <h4 class="font-bold text-lg mb-3" style="color: var(--text-primary);">Instant Results</h4>
                    <p style="color: var(--text-secondary);">Receive clear validation status with precise distance measurements and analytics</p>
                </div>
            </div>

            <!-- Process Flow Arrows -->
            <div class="hidden md:block absolute inset-0 pointer-events-none">
                <svg class="w-full h-full" viewBox="0 0 800 200">
                    <defs>
                        <marker id="arrowhead" markerWidth="10" markerHeight="7" refX="9" refY="3.5" orient="auto">
                            <polygon points="0 0, 10 3.5, 0 7" fill="rgba(59, 130, 246, 0.3)" />
                        </marker>
                    </defs>
                    <path d="M200 100 L280 100" stroke="rgba(59, 130, 246, 0.3)" stroke-width="2" marker-end="url(#arrowhead)" />
                    <path d="M400 100 L480 100" stroke="rgba(59, 130, 246, 0.3)" stroke-width="2" marker-end="url(#arrowhead)" />
                    <path d="M600 100 L680 100" stroke="rgba(59, 130, 246, 0.3)" stroke-width="2" marker-end="url(#arrowhead)" />
                </svg>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="mt-20 grid md:grid-cols-3 gap-8">
            <div class="stat-card group">
                <div class="w-12 h-12 mx-auto mb-4 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                    </svg>
                </div>
                <h4 class="font-bold text-lg mb-2" style="color: var(--text-primary);">Lightning Fast</h4>
                <p class="text-sm" style="color: var(--text-secondary);">Sub-50ms response times with optimized geospatial calculations</p>
            </div>
            
            <div class="stat-card group">
                <div class="w-12 h-12 mx-auto mb-4 rounded-xl bg-gradient-to-br from-green-500 to-teal-400 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3.75-6.75h6a2.25 2.25 0 0 1 2.25 2.25v6a2.25 2.25 0 0 1-2.25 2.25h-6a2.25 2.25 0 0 1-2.25-2.25v-6A2.25 2.25 0 0 1 9 3h6Z" />
                    </svg>
                </div>
                <h4 class="font-bold text-lg mb-2" style="color: var(--text-primary);">Precision Accuracy</h4>
                <p class="text-sm" style="color: var(--text-secondary);">Industry-leading 99.9% accuracy in proximity detection</p>
            </div>
            
            <div class="stat-card group">
                <div class="w-12 h-12 mx-auto mb-4 rounded-xl bg-gradient-to-br from-purple-500 to-pink-400 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" />
                    </svg>
                </div>
                <h4 class="font-bold text-lg mb-2" style="color: var(--text-primary);">Smart Analytics</h4>
                <p class="text-sm" style="color: var(--text-secondary);">Comprehensive tracking and detailed delivery analytics</p>
            </div>
        </div>
    </div>
</section>

<script>
    const wh = {!! json_encode($warehouse) !!};
    let map, radiusCircle, clickMarker;
    let isSatelliteView = false;
    
    // Initialize map
    function initMap() {
        map = L.map('map').setView([wh.lat, wh.lng], 16);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19, 
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Custom warehouse icon
        const whIcon = L.divIcon({
            className: '', 
            html: `<div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg, #2563eb, #06b6d4);display:grid;place-content:center;border:3px solid #fff;box-shadow:0 8px 25px rgba(37,99,235,0.4);position:relative;">
                     <span style="font-size:20px">🏭</span>
                     <div style="position:absolute;top:-8px;right:-8px;width:20px;height:20px;background:#10b981;border-radius:50%;border:2px solid #fff;display:grid;place-content:center;">
                       <div style="width:8px;height:8px;background:#fff;border-radius:50%;"></div>
                     </div>
                   </div>`
        });

        const whMarker = L.marker([wh.lat, wh.lng], {icon: whIcon})
            .addTo(map)
            .bindPopup(`
                <div style="text-align:center;padding:8px;">
                    <div style="font-weight:bold;color:#1e40af;margin-bottom:4px;">🏭 Distribution Center</div>
                    <div style="font-size:12px;color:#64748b;">Primary Warehouse Location</div>
                    <div style="font-size:11px;color:#94a3b8;margin-top:4px;">Click map to set delivery point</div>
                </div>
            `);

        // Initialize radius circle
        updateCircle();
        
        // Event listeners
        document.getElementById('radius').addEventListener('change', updateCircle);
        
        // Map click handler
        map.on('click', handleMapClick);
        
        // Map controls
        document.getElementById('centerMap')?.addEventListener('click', () => {
            map.setView([wh.lat, wh.lng], 16);
        });
        
        document.getElementById('toggleSatellite')?.addEventListener('click', toggleMapView);
    }

    function updateCircle() {
        const radius = parseInt(document.getElementById('radius').value || 250);
        
        if (radiusCircle) radiusCircle.remove();
        
        radiusCircle = L.circle([wh.lat, wh.lng], {
            radius: radius, 
            color: '#f97316', 
            fillColor: '#f97316', 
            fillOpacity: 0.1,
            weight: 2,
            dashArray: '10, 5'
        }).addTo(map);
    }

    function handleMapClick(e) {
        const {lat, lng} = e.latlng;
        
        // Update form inputs
        document.getElementById('lat').value = lat.toFixed(6);
        document.getElementById('lng').value = lng.toFixed(6);
        
        // Remove existing marker
        if (clickMarker) clickMarker.remove();
        
        // Add new delivery marker
        const deliveryIcon = L.divIcon({
            className: '', 
            html: `<div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg, #10b981, #06b6d4);display:grid;place-content:center;border:2px solid #fff;box-shadow:0 6px 20px rgba(16,185,129,0.4);animation: bounce 0.6s ease-out;">
                     <span style="font-size:18px">📦</span>
                   </div>
                   <style>
                     @keyframes bounce {
                       0% { transform: scale(0); }
                       50% { transform: scale(1.2); }
                       100% { transform: scale(1); }
                     }
                   </style>`
        });
        
        clickMarker = L.marker([lat, lng], {icon: deliveryIcon})
            .addTo(map)
            .bindPopup(`
                <div style="text-align:center;padding:8px;">
                    <div style="font-weight:bold;color:#10b981;margin-bottom:4px;">📦 Delivery Location</div>
                    <div style="font-size:11px;color:#64748b;font-family:monospace;">${lat.toFixed(6)}, ${lng.toFixed(6)}</div>
                    <div style="font-size:11px;color:#94a3b8;margin-top:4px;">Ready for proximity check</div>
                </div>
            `)
            .openPopup();
    }

    function toggleMapView() {
        const button = document.getElementById('toggleSatellite');
        
        if (!isSatelliteView) {
            // Switch to satellite
            map.eachLayer(layer => {
                if (layer instanceof L.TileLayer) {
                    map.removeLayer(layer);
                }
            });
            
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: '© Esri'
            }).addTo(map);
            
            button.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3 inline mr-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                </svg>
                Street View
            `;
            isSatelliteView = true;
        } else {
            // Switch back to street
            map.eachLayer(layer => {
                if (layer instanceof L.TileLayer) {
                    map.removeLayer(layer);
                }
            });
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19, 
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);
            
            button.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3 inline mr-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.115 5.19l.319 1.913A6 6 0 008.11 10.36L9.75 12l-.387.775c-.217.433-.132.956.21 1.298l1.348 1.348c.21.21.329.497.329.795v1.089c0 .426.24.815.622 1.006l.153.076c.433.217.956.132 1.298-.21l.723-.723a8.7 8.7 0 002.288-4.042 1.087 1.087 0 00-.358-1.099l-1.33-.665a1.086 1.086 0 00-1.298.21l-.723.723a8.7 8.7 0 01-2.288 4.042 1.087 1.087 0 01-1.099-.358l-.665-1.33a1.086 1.086 0 01.21-1.298l.723-.723A8.7 8.7 0 0012 5.052c.46-.168.804-.612.804-1.148V2.859A1.143 1.143 0 0011.657 1.716H10.5A8.5 8.5 0 002 10.196v1.157A1.143 1.143 0 003.143 12.5h1.045c.536 0 .98-.344 1.148-.804A8.7 8.7 0 017.38 9.408l.723-.723a1.087 1.087 0 01.21-1.298L9.643 6.06c.342-.171.497-.601.318-1.048l-.319-1.913z" />
                </svg>
                Satellite
            `;
            isSatelliteView = false;
        }
    }

    // Form submission handler
    document.getElementById('proxForm').addEventListener('submit', function(e) {
        const spinner = document.getElementById('loadingSpinner');
        const buttonText = this.querySelector('span');
        
        spinner.classList.remove('hidden');
        buttonText.textContent = 'Processing...';
    });

    // Initialize when DOM loads
    document.addEventListener('DOMContentLoaded', initMap);
</script>
@endsection