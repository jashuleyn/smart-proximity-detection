@extends('layouts.app')
@section('title','Proximity Check History')

@section('content')
<section class="pt-20 pb-24">
    <div class="max-w-7xl mx-auto px-6">
        <!-- Enhanced Hero Section -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-gradient-to-r from-purple-500/20 to-pink-400/20 px-4 py-2 rounded-full mb-6 border border-purple-500/30">
                <div class="w-2 h-2 bg-purple-400 rounded-full pulse-dot"></div>
                <span class="text-sm font-medium" style="color: var(--text-secondary);">Historical Analytics</span>
            </div>
            
            <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6 leading-none">
                <span style="color: var(--text-primary);">Delivery</span> 
                <span class="hero-gradient">History</span>
            </h1>
            <p class="text-xl max-w-4xl mx-auto leading-relaxed mb-8" style="color: var(--text-secondary);">
                Complete tracking and analysis of all proximity checks and delivery validations
            </p>
        </div>

        @php
            $withinRange = $items->where('status', 'Within Range')->count();
            $outOfRange = $items->where('status', 'Out of Range')->count();
            $total = $items->total();
            $successRate = $total > 0 ? round(($withinRange / $total) * 100, 1) : 0;
            $avgDistance = $total > 0 ? round($items->avg('distance'), 1) : 0;
        @endphp
        
        <!-- Enhanced Stats Dashboard -->
        <div class="grid md:grid-cols-4 gap-8 mb-12">
            <div class="stat-card group">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                    </svg>
                </div>
                <h4 class="font-bold text-3xl mb-2 text-gradient">{{ number_format($total) }}</h4>
                <p style="color: var(--text-secondary);">Total Checks</p>
                <div class="mt-2 text-xs px-3 py-1 bg-blue-500/20 text-blue-400 rounded-full inline-block">All Time</div>
            </div>
            
            <div class="stat-card group">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-400 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <h4 class="font-bold text-3xl mb-2 text-green-400">{{ $withinRange }}</h4>
                <p style="color: var(--text-secondary);">Successful Deliveries</p>
                <div class="mt-2 text-xs px-3 py-1 bg-green-500/20 text-green-400 rounded-full inline-block">Within Range</div>
            </div>
            
            <div class="stat-card group">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-orange-500 to-red-400 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.75 0a9 9 0 0 1 18 0 9 9 0 0 1-18 0Zm9 3.75h.008v.008H12V12.75Z" />
                    </svg>
                </div>
                <h4 class="font-bold text-3xl mb-2 text-red-400">{{ $outOfRange }}</h4>
                <p style="color: var(--text-secondary);">Extended Service</p>
                <div class="mt-2 text-xs px-3 py-1 bg-red-500/20 text-red-400 rounded-full inline-block">Out of Range</div>
            </div>
            
            <div class="stat-card group">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-400 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M15.75 4.5c0-.621.504-1.125 1.125-1.125m0 0c.621 0 1.125.504 1.125 1.125m-1.125-1.125H8.25m7.5 0v1.5c0 .621-.504 1.125-1.125 1.125M15 5.625H9m6 0c.621 0 1.125.504 1.125 1.125v1.875c0 .621-.504 1.125-1.125 1.125m0 0H9m6 0c.621 0 1.125.504 1.125 1.125v1.875c0 .621-.504 1.125-1.125 1.125" />
                    </svg>
                </div>
                <h4 class="font-bold text-3xl mb-2 text-gradient">{{ $successRate }}%</h4>
                <p style="color: var(--text-secondary);">Success Rate</p>
                <div class="mt-2 text-xs px-3 py-1 bg-purple-500/20 text-purple-400 rounded-full inline-block">Performance</div>
            </div>
        </div>

        <!-- Enhanced History Table -->
        <div class="glass-strong rounded-3xl overflow-hidden mb-12">
            <div class="flex items-center justify-between p-8 border-b border-white/10">
                <div>
                    <h2 class="text-2xl font-bold mb-2" style="color: var(--text-primary);">Proximity Check Records</h2>
                    <p style="color: var(--text-secondary);">Detailed history of all delivery location validations</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-green-400 rounded-full pulse-dot"></div>
                        <span class="text-sm font-medium" style="color: var(--text-muted);">Live Data</span>
                    </div>
                    <button id="exportHistory" class="btn bg-gradient-to-r from-slate-600 to-slate-700 text-white text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        Export Data
                    </button>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-white/5">
                        <tr class="text-left text-sm" style="color: var(--text-secondary);">
                            <th class="px-6 py-5 font-semibold">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    Location Coordinates
                                </div>
                            </th>
                            <th class="px-6 py-5 font-semibold">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5" />
                                    </svg>
                                    Service Radius
                                </div>
                            </th>
                            <th class="px-6 py-5 font-semibold">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25" />
                                    </svg>
                                    Distance
                                </div>
                            </th>
                            <th class="px-6 py-5 font-semibold">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    Status
                                </div>
                            </th>
                            <th class="px-6 py-5 font-semibold">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    Check Time
                                </div>
                            </th>
                            <th class="px-6 py-5 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $row)
                        <tr class="table-row group">
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center text-white text-sm shadow-lg">
                                        📍
                                    </div>
                                    <div>
                                        <div class="font-mono text-sm font-medium" style="color: var(--text-primary);">
                                            {{ number_format($row->lat, 6) }}
                                        </div>
                                        <div class="font-mono text-sm" style="color: var(--text-secondary);">
                                            {{ number_format($row->lng, 6) }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="inline-flex items-center gap-2 bg-white/5 px-3 py-2 rounded-xl">
                                    <div class="w-2 h-2 bg-orange-400 rounded-full"></div>
                                    <span class="font-semibold" style="color: var(--text-primary);">{{ $row->radius }}m</span>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="text-lg font-bold" style="color: var(--text-primary);">
                                    {{ number_format($row->distance, 1) }}m
                                </div>
                                <div class="text-xs" style="color: var(--text-muted);">
                                    From hub center
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                @if($row->status === 'Within Range')
                                <div class="inline-flex items-center gap-2 bg-green-500/20 text-green-400 px-4 py-2 rounded-full border border-green-500/30">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75" />
                                    </svg>
                                    <span class="font-semibold text-sm">Approved</span>
                                </div>
                                @else
                                <div class="inline-flex items-center gap-2 bg-red-500/20 text-red-400 px-4 py-2 rounded-full border border-red-500/30">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.75 0a9 9 0 0 1 18 0 9 9 0 0 1-18 0Z" />
                                    </svg>
                                    <span class="font-semibold text-sm">Extended</span>
                                </div>
                                @endif
                            </td>
                            <td class="px-6 py-5">
                                <div class="font-medium" style="color: var(--text-primary);">
                                    {{ $row->created_at->format('M d, Y') }}
                                </div>
                                <div class="text-sm" style="color: var(--text-secondary);">
                                    {{ $row->created_at->format('H:i:s') }}
                                </div>
                                <div class="text-xs" style="color: var(--text-muted);">
                                    {{ $row->created_at->diffForHumans() }}
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-2">
                                    <button class="p-2 bg-white/5 hover:bg-white/10 rounded-lg transition-colors viewLocation" 
                                            data-lat="{{ $row->lat }}" 
                                            data-lng="{{ $row->lng }}" 
                                            data-status="{{ $row->status }}"
                                            data-distance="{{ $row->distance }}"
                                            title="View on Map">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4" style="color: var(--text-secondary);">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </button>
                                    <button class="p-2 bg-white/5 hover:bg-white/10 rounded-lg transition-colors shareRecord" 
                                            data-lat="{{ $row->lat }}" 
                                            data-lng="{{ $row->lng }}" 
                                            data-status="{{ $row->status }}"
                                            title="Share Record">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4" style="color: var(--text-secondary);">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 100 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186l9.566-5.314m-9.566 7.5l9.566 5.314m0 0a2.25 2.25 0 103.935 2.186 2.25 2.25 0 00-3.935-2.186zm0-11.814a2.25 2.25 0 103.935-2.186 2.25 2.25 0 00-3.935 2.186z" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="inline-flex flex-col items-center">
                                    <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-slate-600 to-slate-700 flex items-center justify-center text-4xl mb-6 shadow-xl">
                                        📋
                                    </div>
                                    <div class="text-xl font-bold mb-2" style="color: var(--text-primary);">No Records Yet</div>
                                    <p class="text-sm mb-6 max-w-sm" style="color: var(--text-secondary);">
                                        Start by checking your first delivery location to build your proximity history
                                    </p>
                                    <a href="{{ route('home') }}" class="btn btn-brand">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        Check First Location
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($items->hasPages())
            <div class="px-6 py-6 border-t border-white/10 bg-white/2">
                <div class="flex items-center justify-between">
                    <div class="text-sm" style="color: var(--text-secondary);">
                        Showing {{ $items->firstItem() ?? 0 }} to {{ $items->lastItem() ?? 0 }} of {{ $items->total() }} results
                    </div>
                    <div class="pagination-wrapper">
                        {{ $items->links() }}
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Quick Insights Card -->
        @if($total > 0)
        <div class="glass-strong rounded-3xl p-8 mb-12 floating-element">
            <h3 class="text-2xl font-bold mb-6 text-gradient">Performance Insights</h3>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-green-500 to-emerald-400 flex items-center justify-center text-white shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                        </svg>
                    </div>
                    <h4 class="text-3xl font-bold text-green-400 mb-2">{{ $successRate }}%</h4>
                    <p class="font-semibold mb-2" style="color: var(--text-primary);">Service Coverage</p>
                    <p class="text-sm" style="color: var(--text-secondary);">
                        {{ $successRate >= 80 ? 'Excellent coverage rate' : ($successRate >= 60 ? 'Good coverage rate' : 'Room for improvement') }}
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-400 flex items-center justify-center text-white shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                        </svg>
                    </div>
                    <h4 class="text-3xl font-bold text-blue-400 mb-2">{{ $avgDistance }}m</h4>
                    <p class="font-semibold mb-2" style="color: var(--text-primary);">Average Distance</p>
                    <p class="text-sm" style="color: var(--text-secondary);">
                        Mean distance from distribution hub
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-purple-500 to-pink-400 flex items-center justify-center text-white shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                    </div>
                    <h4 class="text-3xl font-bold text-purple-400 mb-2">
                        {{ $items->where('created_at', '>=', now()->subDay())->count() }}
                    </h4>
                    <p class="font-semibold mb-2" style="color: var(--text-primary);">Recent Activity</p>
                    <p class="text-sm" style="color: var(--text-secondary);">
                        Checks in last 24 hours
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="text-center">
            <div class="inline-flex gap-4 flex-wrap">
                <a href="{{ route('home') }}" class="btn btn-brand text-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Check New Location
                </a>
                <button id="refreshData" class="btn btn-secondary text-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    Refresh Data
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Enhanced Location Preview Modal -->
<div id="locationModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="glass-strong rounded-3xl p-8 m-6 max-w-2xl w-full">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold" style="color: var(--text-primary);">Location Preview</h3>
            <button id="closeModal" class="p-2 bg-white/10 hover:bg-white/20 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6" style="color: var(--text-secondary);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <div id="modalContent" class="space-y-6">
            <!-- Content will be populated by JavaScript -->
        </div>
        
        <div class="flex gap-4 mt-8">
            <button id="recheckLocation" class="btn btn-brand flex-1">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
                Recheck Location
            </button>
            <button id="closeModal2" class="btn bg-slate-600 hover:bg-slate-700 text-white flex-1">
                Close
            </button>
        </div>
    </div>
</div>

<!-- Success Toast -->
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
    // Utility functions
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

    function showLocationModal(lat, lng, status, distance) {
        const modal = document.getElementById('locationModal');
        const content = document.getElementById('modalContent');
        const isWithinRange = status === 'Within Range';
        
        content.innerHTML = `
            <div class="grid md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div class="p-4 bg-white/5 rounded-xl">
                        <h4 class="font-semibold text-white mb-2">Coordinates</h4>
                        <div class="font-mono text-sm text-slate-300">
                            <div>Lat: ${parseFloat(lat).toFixed(6)}</div>
                            <div>Lng: ${parseFloat(lng).toFixed(6)}</div>
                        </div>
                    </div>
                    <div class="p-4 bg-white/5 rounded-xl">
                        <h4 class="font-semibold text-white mb-2">Distance</h4>
                        <div class="text-2xl font-bold text-blue-400">${parseFloat(distance).toFixed(1)}m</div>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="p-4 bg-white/5 rounded-xl">
                        <h4 class="font-semibold text-white mb-2">Status</h4>
                        <div class="inline-flex items-center gap-2 ${isWithinRange ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400'} px-3 py-2 rounded-full">
                            <div class="w-2 h-2 ${isWithinRange ? 'bg-green-400' : 'bg-red-400'} rounded-full"></div>
                            ${status}
                        </div>
                    </div>
                    <div class="p-4 bg-white/5 rounded-xl">
                        <h4 class="font-semibold text-white mb-2">Service Type</h4>
                        <div class="text-slate-300">${isWithinRange ? 'Standard Delivery' : 'Extended Service'}</div>
                    </div>
                </div>
            </div>
        `;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        // Store current location for recheck
        modal.dataset.lat = lat;
        modal.dataset.lng = lng;
    }

    // Event listeners
    document.addEventListener('DOMContentLoaded', function() {
        // View location buttons
        document.querySelectorAll('.viewLocation').forEach(button => {
            button.addEventListener('click', function() {
                const lat = this.dataset.lat;
                const lng = this.dataset.lng;
                const status = this.dataset.status;
                const distance = this.dataset.distance;
                showLocationModal(lat, lng, status, distance);
            });
        });

        // Share record buttons
        document.querySelectorAll('.shareRecord').forEach(button => {
            button.addEventListener('click', function() {
                const lat = this.dataset.lat;
                const lng = this.dataset.lng;
                const status = this.dataset.status;
                const shareText = `Proximity Check: ${status} - Location: ${parseFloat(lat).toFixed(6)}, ${parseFloat(lng).toFixed(6)}`;
                
                if (navigator.share) {
                    navigator.share({
                        title: 'Proximity Check Record',
                        text: shareText
                    }).catch(console.error);
                } else {
                    navigator.clipboard.writeText(shareText)
                        .then(() => showToast('Record Copied', 'Location data copied to clipboard'))
                        .catch(() => showToast('Copy Failed', 'Unable to copy to clipboard', false));
                }
            });
        });

        // Modal controls
        document.getElementById('closeModal')?.addEventListener('click', function() {
            document.getElementById('locationModal').classList.add('hidden');
        });
        
        document.getElementById('closeModal2')?.addEventListener('click', function() {
            document.getElementById('locationModal').classList.add('hidden');
        });

        // Recheck location
        document.getElementById('recheckLocation')?.addEventListener('click', function() {
            const modal = document.getElementById('locationModal');
            const lat = modal.dataset.lat;
            const lng = modal.dataset.lng;
            
            // Create form and submit to check route
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("check") }}';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const latInput = document.createElement('input');
            latInput.type = 'hidden';
            latInput.name = 'lat';
            latInput.value = lat;
            
            const lngInput = document.createElement('input');
            lngInput.type = 'hidden';
            lngInput.name = 'lng';
            lngInput.value = lng;
            
            const radiusInput = document.createElement('input');
            radiusInput.type = 'hidden';
            radiusInput.name = 'radius';
            radiusInput.value = '250'; // Default radius
            
            form.appendChild(csrfToken);
            form.appendChild(latInput);
            form.appendChild(lngInput);
            form.appendChild(radiusInput);
            
            document.body.appendChild(form);
            form.submit();
        });

        // Export functionality
        document.getElementById('exportHistory')?.addEventListener('click', function() {
            // Simple CSV export
            const csvContent = "data:text/csv;charset=utf-8," 
                + "Latitude,Longitude,Radius,Distance,Status,Date\n"
                + Array.from(document.querySelectorAll('tbody tr:not(:last-child)')).map(row => {
                    const cells = row.querySelectorAll('td');
                    if (cells.length < 5) return '';
                    
                    const coords = cells[0].textContent.trim().split('\n').map(s => s.trim()).filter(s => s);
                    const lat = coords[0] || '';
                    const lng = coords[1] || '';
                    const radius = cells[1].textContent.trim().replace('m', '');
                    const distance = cells[2].textContent.trim().replace('m', '');
                    const status = cells[3].textContent.trim().includes('Approved') ? 'Within Range' : 'Out of Range';
                    const date = cells[4].textContent.trim().split('\n')[0] || '';
                    
                    return `"${lat}","${lng}","${radius}","${distance}","${status}","${date}"`;
                }).filter(row => row).join('\n');

            const encodedUri = encodeURI(csvContent);
            const link = document.createElement('a');
            link.setAttribute('href', encodedUri);
            link.setAttribute('download', `proximity-history-${new Date().toISOString().split('T')[0]}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            showToast('Export Complete', 'History data downloaded as CSV file');
        });

        // Refresh data
        document.getElementById('refreshData')?.addEventListener('click', function() {
            location.reload();
        });

        // Close toast
        document.getElementById('closeToast')?.addEventListener('click', function() {
            document.getElementById('toast').classList.add('translate-x-full');
        });
    });
</script>

<style>
    /* Enhanced pagination styles */
    .pagination-wrapper .pagination {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        align-items: center;
    }
    
    .pagination-wrapper .pagination a, 
    .pagination-wrapper .pagination span {
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.3s ease;
        font-weight: 500;
    }
    
    .pagination-wrapper .pagination a:hover {
        background: rgba(59, 130, 246, 0.2);
        border-color: #3B82F6;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }
    
    .pagination-wrapper .pagination .active span {
        background: linear-gradient(135deg, #3B82F6, #06B6D4);
        border-color: #3B82F6;
        color: white;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }
    
    .pagination-wrapper .pagination .disabled span {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Modal animation */
    #locationModal {
        animation: modalFadeIn 0.3s ease-out;
    }
    
    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
</style>
@endsection