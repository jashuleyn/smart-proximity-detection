@extends('layouts.app')
@section('title','Proximity Check Result')

@section('content')
<section class="pt-20 pb-24">
    <div class="max-w-7xl mx-auto px-6">
        <!-- Enhanced Result Hero -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-500/20 to-cyan-400/20 px-4 py-2 rounded-full mb-6 border border-blue-500/30">
                <div class="w-2 h-2 bg-green-400 rounded-full pulse-dot"></div>
                <span class="text-sm font-medium" style="color: var(--text-secondary);">Analysis Complete</span>
            </div>
            
            <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6 leading-none">
                <span style="color: var(--text-primary);">Proximity</span> 
                <span class="hero-gradient">Analysis</span>
            </h1>
        </div>

        @php $ok = $data['within_range']; @endphp
        
        <!-- Enhanced Result Card -->
        <div class="glass-strong rounded-3xl p-10 mb-12 text-center floating-element">
            <div class="w-24 h-24 mx-auto rounded-3xl {{ $ok ? 'bg-gradient-to-br from-green-500 to-emerald-400' : 'bg-gradient-to-br from-red-500 to-rose-400' }} flex items-center justify-center mb-6 shadow-2xl glow">
                @if ($ok)
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-12 h-12 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-12 h-12 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                @endif
            </div>
            
            <h2 class="text-4xl font-black {{ $ok ? 'text-green-400' : 'text-red-400' }} mb-4">
                {{ $ok ? '✅ Delivery Approved' : '⚠️ Outside Service Area' }}
            </h2>
            
            <p class="text-xl mb-8" style="color: var(--text-secondary);">
                {{ $ok ? 'Location is within our service radius and ready for delivery' : 'This location requires special handling or extended service fees' }}
            </p>
            
            <!-- Key Metrics Grid -->
            <div class="grid md:grid-cols-3 gap-6">
                <div class="stat-card group">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-2xl mb-2 text-gradient">{{ number_format($data['distance'], 1) }}m</h4>
                    <p style="color: var(--text-secondary);">Distance from Hub</p>
                </div>
                
                <div class="stat-card group">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-orange-500 to-red-400 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m-4.5 0c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-2xl mb-2 text-gradient">{{ $data['radius'] }}m</h4>
                    <p style="color: var(--text-secondary);">Service Radius</p>
                </div>
                
                <div class="stat-card group">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-400 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                    </div>
                    <h4 class="font-bold text-2xl mb-2 {{ $ok ? 'text-green-400' : 'text-red-400' }}">
                        {{ $ok ? 'APPROVED' : 'DENIED' }}
                    </h4>
                    <p style="color: var(--text-secondary);">Delivery Status</p>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-12">
            <!-- Enhanced Map Visualization -->
            <div class="glass-strong rounded-3xl p-6 floating-element" style="animation-delay: 0.1s;">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-2xl font-bold mb-2" style="color: var(--text-primary);">Service Area Map</h3>
                        <p style="color: var(--text-secondary);">Real-time visualization of delivery zone coverage</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-green-400 rounded-full pulse-dot"></div>
                        <span class="text-xs font-medium" style="color: var(--text-muted);">Live</span>
                    </div>
                </div>
                
                <!-- Enhanced Map Controls -->
                <div class="flex flex-wrap gap-3 mb-4">
                    <button id="zoomToFit" class="px-4 py-2 bg-white/10 hover:bg-white/20 text-sm rounded-lg transition-all duration-300 flex items-center gap-2" style="color: var(--text-secondary);">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        Zoom to Fit
                    </button>
                    <button id="toggleSatellite" class="px-4 py-2 bg-white/10 hover:bg-white/20 text-sm rounded-lg transition-all duration-300 flex items-center gap-2" style="color: var(--text-secondary);">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Toggle View
                    </button>
                    <button id="toggleRadius" class="px-4 py-2 bg-white/10 hover:bg-white/20 text-sm rounded-lg transition-all duration-300 flex items-center gap-2" style="color: var(--text-secondary);">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.5 14.5" />
                        </svg>
                        Toggle Radius
                    </button>
                </div>
                
                <div id="map2" class="h-[500px] w-full rounded-2xl"></div>
                
                <!-- Enhanced Map Legend -->
                <div class="flex items-center justify-between mt-6 p-4 bg-white/5 rounded-xl">
                    <div class="flex items-center gap-6">
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 bg-blue-500 rounded-lg shadow-sm"></div>
                            <span class="text-sm" style="color: var(--text-secondary);">Distribution Hub</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 {{ $ok ? 'bg-green-500' : 'bg-red-500' }} rounded-lg shadow-sm"></div>
                            <span class="text-sm" style="color: var(--text-secondary);">Delivery Point</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 border-2 border-orange-400 rounded-lg opacity-60"></div>
                            <span class="text-sm" style="color: var(--text-secondary);">Service Area</span>
                        </div>
                    </div>
                    <span class="text-xs px-3 py-1 bg-white/10 rounded-full" style="color: var(--text-muted);">Live Data</span>
                </div>
            </div>

            <!-- Enhanced Details Panel -->
            <div class="space-y-8">
                <!-- Delivery Status Card -->
                <div class="glass-strong rounded-3xl p-8 floating-element" style="animation-delay: 0.2s;">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 rounded-2xl {{ $ok ? 'bg-gradient-to-br from-green-500 to-emerald-400' : 'bg-gradient-to-br from-red-500 to-rose-400' }} flex items-center justify-center text-white text-2xl shadow-lg glow">
                            {{ $ok ? '✅' : '⚠️' }}
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold mb-1" style="color: var(--text-primary);">Delivery Status</h3>
                            <p class="text-sm {{ $ok ? 'text-green-400' : 'text-red-400' }} font-semibold">
                                {{ $ok ? 'Location Approved for Standard Delivery' : 'Extended Service Area - Special Handling Required' }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-4 bg-white/5 rounded-xl">
                            <span style="color: var(--text-secondary);">Actual Distance</span>
                            <span class="font-bold text-lg" style="color: var(--text-primary);">{{ number_format($data['distance'], 1) }} meters</span>
                        </div>
                        <div class="flex justify-between items-center p-4 bg-white/5 rounded-xl">
                            <span style="color: var(--text-secondary);">Service Radius</span>
                            <span class="font-bold text-lg" style="color: var(--text-primary);">{{ $data['radius'] }} meters</span>
                        </div>
                        <div class="flex justify-between items-center p-4 bg-white/5 rounded-xl">
                            <span style="color: var(--text-secondary);">Coverage Status</span>
                            <span class="badge {{ $ok ? 'badge-success' : 'badge-danger' }}">
                                {{ $ok ? 'Within Range' : 'Out of Range' }}
                            </span>
                        </div>
                    </div>
                </div>

                @if (!$ok)
                <!-- Recommendations Card -->
                <div class="glass-strong rounded-3xl p-8 border border-red-500/30 floating-element" style="animation-delay: 0.3s;">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-500 to-red-400 flex items-center justify-center text-white shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-1 text-red-400">Service Recommendations</h3>
                            <p class="text-sm" style="color: var(--text-secondary);">Alternative delivery options available</p>
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        <div class="p-4 bg-red-500/10 border border-red-500/20 rounded-xl">
                            <h4 class="font-semibold text-red-300 mb-2">Extended Delivery Service</h4>
                            <p class="text-sm text-red-200">Special arrangements available for locations outside our standard service area</p>
                        </div>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3">
                                <div class="w-2 h-2 bg-orange-400 rounded-full mt-2 flex-shrink-0"></div>
                                <span class="text-sm" style="color: var(--text-secondary);">Contact customer service for extended delivery options</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <div class="w-2 h-2 bg-orange-400 rounded-full mt-2 flex-shrink-0"></div>
                                <span class="text-sm" style="color: var(--text-secondary);">Additional service fees may apply for remote locations</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <div class="w-2 h-2 bg-orange-400 rounded-full mt-2 flex-shrink-0"></div>
                                <span class="text-sm" style="color: var(--text-secondary);">Alternative pickup points may be available nearby</span>
                            </li>
                        </ul>
                    </div>
                </div>
                @endif

                <!-- Quick Actions -->
                <div class="glass-strong rounded-3xl p-6 floating-element" style="animation-delay: 0.4s;">
                    <h3 class="text-xl font-bold mb-4" style="color: var(--text-primary);">Quick Actions</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <button id="shareResult" class="btn bg-gradient-to-r from-purple-500 to-pink-400 text-white text-sm py-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935 2.186 2.25 2.25 0 0 0-3.935-2.186Zm0-11.814a2.25 2.25 0 1 0 3.935-2.186 2.25 2.25 0 0 0-3.935 2.186Z" />
                            </svg>
                            Share Result
                        </button>
                        <button id="printResult" class="btn bg-gradient-to-r from-slate-600 to-slate-700 text-white text-sm py-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-14.326 0C3.768 7.441 3 8.375 3 9.456v6.294A2.25 2.25 0 0 0 5.25 18h1.091" />
                            </svg>
                            Print Report
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-12 flex gap-4 justify-center flex-wrap">
            <a href="{{ route('home') }}" class="btn btn-brand text-lg">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
                Check Another Location
            </a>
            <a href="{{ route('history') }}" class="btn btn-secondary text-lg">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                View History
            </a>
        </div>
    </div>
</section>

<!-- Success/Error Toast Notification -->
<div id="toast" class="fixed top-4 right-4 transform translate-x-full transition-transform duration-300 z-50">
    <div class="glass-strong rounded-2xl p-4 min-w-[300px] shadow-2xl">
        <div class="flex items-center">
            <div id="toastIcon" class="w-8 h-8 rounded-full mr-3 grid place-content-center"></div>
            <div>
                <p id="toastMessage" class="text-white font-semibold"></p>
                <p id="toastSubMessage" class="text-slate-300 text-sm"></p>
            </div>
            <button id="closeToast" class="ml-auto text-slate-400 hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
    const d = {!! json_encode($data) !!};
    let map, radiusCircle, connectionLine;
    let isSatelliteView = false;
    
    // Initialize map
    function initMap() {
        map = L.map('map2').setView([d.warehouse.lat, d.warehouse.lng], 16);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19, 
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Enhanced warehouse marker
        const whIcon = L.divIcon({
            className: '', 
            html: `<div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg, #2563eb, #06b6d4);display:grid;place-content:center;border:3px solid #fff;box-shadow:0 8px 25px rgba(37,99,235,0.4);position:relative;">
                     <span style="font-size:20px">🏭</span>
                     <div style="position:absolute;top:-8px;right:-8px;width:20px;height:20px;background:#10b981;border-radius:50%;border:2px solid #fff;display:grid;place-content:center;">
                       <div style="width:8px;height:8px;background:#fff;border-radius:50%;"></div>
                     </div>
                   </div>`
        });
        
        L.marker([d.warehouse.lat, d.warehouse.lng], {icon: whIcon})
            .addTo(map)
            .bindPopup(`
                <div style="text-align:center;padding:8px;">
                    <div style="font-weight:bold;color:#1e40af;margin-bottom:4px;">🏭 Distribution Hub</div>
                    <div style="font-size:12px;color:#64748b;">Primary Logistics Center</div>
                    <div style="font-size:11px;color:#94a3b8;margin-top:4px;">Service Radius: ${d.radius}m</div>
                </div>
            `);

        // Enhanced delivery marker
        const deliveryIcon = L.divIcon({
            className: '', 
            html: `<div style="width:40px;height:40px;border-radius:12px;background:${d.within_range ? 'linear-gradient(135deg, #10b981, #06b6d4)' : 'linear-gradient(135deg, #ef4444, #f97316)'};display:grid;place-content:center;border:3px solid #fff;box-shadow:0 8px 25px rgba(0,0,0,0.3);position:relative;">
                     <span style="font-size:18px">📦</span>
                     <div style="position:absolute;top:-6px;right:-6px;width:16px;height:16px;background:${d.within_range ? '#10b981' : '#ef4444'};border-radius:50%;border:2px solid #fff;display:grid;place-content:center;">
                       <div style="width:6px;height:6px;background:#fff;border-radius:50%;"></div>
                     </div>
                   </div>`
        });
        
        L.marker([d.delivery.lat, d.delivery.lng], {icon: deliveryIcon})
            .addTo(map)
            .bindPopup(`
                <div style="text-align:center;padding:8px;">
                    <div style="font-weight:bold;color:${d.within_range ? '#10b981' : '#ef4444'};margin-bottom:4px;">📦 Delivery Location</div>
                    <div style="font-size:12px;color:#64748b;">Status: ${d.within_range ? 'Within Range' : 'Out of Range'}</div>
                    <div style="font-size:12px;color:#64748b;">Distance: ${Math.round(d.distance)}m</div>
                    <div style="font-size:11px;color:#94a3b8;margin-top:4px;font-family:monospace;">${d.delivery.lat.toFixed(6)}, ${d.delivery.lng.toFixed(6)}</div>
                </div>
            `)
            .openPopup();

        // Enhanced service radius circle
        radiusCircle = L.circle([d.warehouse.lat, d.warehouse.lng], {
            radius: d.radius, 
            color: d.within_range ? '#10b981' : '#ef4444', 
            fillColor: d.within_range ? '#10b981' : '#ef4444', 
            fillOpacity: 0.1,
            weight: 3,
            dashArray: '10, 8'
        }).addTo(map);

        // Enhanced connection line
        connectionLine = L.polyline([[d.warehouse.lat, d.warehouse.lng], [d.delivery.lat, d.delivery.lng]], {
            color: d.within_range ? '#10b981' : '#ef4444',
            weight: 4,
            dashArray: '12, 8',
            opacity: 0.8
        }).addTo(map);

        // Fit map to show all elements
        zoomToFitElements();
    }

    // Utility functions
    function zoomToFitElements() {
        const group = new L.featureGroup([
            L.marker([d.warehouse.lat, d.warehouse.lng]),
            L.marker([d.delivery.lat, d.delivery.lng])
        ]);
        map.fitBounds(group.getBounds().pad(0.1));
    }

    function toggleMapView() {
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
            
            isSatelliteView = false;
        }
    }

    function showToast(message, subMessage = '', isSuccess = true) {
        const toast = document.getElementById('toast');
        const icon = document.getElementById('toastIcon');
        const messageEl = document.getElementById('toastMessage');
        const subMessageEl = document.getElementById('toastSubMessage');

        messageEl.textContent = message;
        subMessageEl.textContent = subMessage;

        if (isSuccess) {
            icon.className = 'w-8 h-8 rounded-full mr-3 grid place-content-center bg-green-500/20 text-green-400';
            icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>';
        } else {
            icon.className = 'w-8 h-8 rounded-full mr-3 grid place-content-center bg-red-500/20 text-red-400';
            icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>';
        }

        toast.classList.remove('translate-x-full');
        
        setTimeout(() => {
            toast.classList.add('translate-x-full');
        }, 4000);
    }

    // Event listeners
    document.addEventListener('DOMContentLoaded', function() {
        initMap();

        // Map controls
        document.getElementById('zoomToFit')?.addEventListener('click', zoomToFitElements);
        
        document.getElementById('toggleSatellite')?.addEventListener('click', toggleMapView);
        
        document.getElementById('toggleRadius')?.addEventListener('click', function() {
            if (map.hasLayer(radiusCircle)) {
                map.removeLayer(radiusCircle);
                this.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.5 14.5" />
                    </svg>
                    Show Radius
                `;
            } else {
                map.addLayer(radiusCircle);
                this.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.5 14.5" />
                    </svg>
                    Hide Radius
                `;
            }
        });

        // Share functionality
        document.getElementById('shareResult')?.addEventListener('click', function() {
            const shareText = `Proximity Check Result: ${d.within_range ? 'Within Range' : 'Out of Range'} - Distance: ${Math.round(d.distance)}m from distribution hub`;
            
            if (navigator.share) {
                navigator.share({
                    title: 'Proximity Check Result',
                    text: shareText,
                    url: window.location.href
                }).catch(console.error);
            } else {
                navigator.clipboard.writeText(`${shareText}\n${window.location.href}`)
                    .then(() => showToast('Link Copied', 'Result link copied to clipboard'))
                    .catch(() => showToast('Copy Failed', 'Unable to copy to clipboard', false));
            }
        });

        // Print functionality
        document.getElementById('printResult')?.addEventListener('click', function() {
            window.print();
        });

        // Close toast
        document.getElementById('closeToast')?.addEventListener('click', function() {
            document.getElementById('toast').classList.add('translate-x-full');
        });
    });
</script>
@endsection