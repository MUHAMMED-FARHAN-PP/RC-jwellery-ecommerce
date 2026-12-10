@extends('layouts.jewellery')

@section('title', 'Nearest Kerala Collaborator Jewellers - RC Jewellery')

@section('content')
<div class="py-10 sm:py-14 bg-[#FAF7F2] min-h-screen text-[#003829]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <!-- Header -->
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-[11px] font-bold text-[#A68246] tracking-[0.22em] uppercase">
                Radius-Based Store Locator
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#003829] mt-1">
                Find Nearest Partner Jeweller
            </h1>
            <p class="text-[#4a5f54] text-xs sm:text-sm mt-2">
                Use your GPS location or select any of the 87 Kerala municipal areas across 14 districts to find the nearest collaborator jeweller within service radius.
            </p>
        </div>

        <!-- Location & Area Selector -->
        <div class="bg-white rounded-2xl p-6 border border-[#EBE4D8] shadow-sm">
            <form method="GET" action="{{ route('jewellery.nearest_shops.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end text-xs">
                <div class="md:col-span-5">
                    <label class="block font-bold text-[#003829] mb-1.5">Select Your Kerala Area (87 Municipalities)</label>
                    <select name="area_id" class="w-full px-3.5 py-2.5 rounded-xl border border-[#EBE4D8] bg-[#FAF7F2] text-[#003829] font-semibold">
                        <option value="">-- Choose Your Town / Municipality --</option>
                        @foreach($districts as $distName => $distAreas)
                            <optgroup label="{{ $distName }}">
                                @foreach($distAreas as $area)
                                    <option value="{{ $area->id }}" {{ $selectedArea?->id === $area->id ? 'selected' : '' }}>
                                        {{ $area->name }} ({{ $distName }})
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold uppercase tracking-wider transition">
                        Find Nearest by Area
                    </button>
                </div>

                <div class="md:col-span-4">
                    <button type="button" onclick="findByGps()" class="w-full py-2.5 px-4 rounded-xl bg-[#F7F1E8] hover:bg-[#EFE5D5] text-[#003829] border border-[#DFD2BC] font-bold uppercase tracking-wider transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-location-crosshairs text-[#A68246]"></i>
                        <span>Use My Current GPS Location</span>
                    </button>
                </div>
            </form>

            @if($lat !== null && $lng !== null)
                <div class="mt-4 pt-3 border-t border-[#EBE4D8] flex flex-wrap items-center justify-between gap-2 text-xs text-[#4a5f54]">
                    <span>
                        <i class="fa-solid fa-circle-check text-emerald-600 mr-1"></i>
                        Showing nearest jewellers to
                        @if($selectedArea)
                            <strong class="text-[#003829]">{{ $selectedArea->name }}, {{ $selectedArea->district }}</strong>
                        @else
                            <strong class="text-[#003829]">GPS ({{ number_format($lat, 4) }}, {{ number_format($lng, 4) }})</strong>
                        @endif
                    </span>
                    <span class="font-semibold text-[#A68246]">{{ $withinRadiusCount }} within service radius</span>
                </div>
            @endif
        </div>

        <!-- Collaborator Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($nearestCollaborators as $collab)
                <div class="bg-white rounded-2xl p-6 border {{ $activeCollaboratorId == $collab->id ? 'border-[#00563f] ring-2 ring-[#00563f]/20' : 'border-[#EBE4D8]' }} shadow-sm flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $collab->within_radius ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-100 text-stone-600' }}">
                                {{ $collab->within_radius ? 'Within ' . number_format($collab->service_radius_km, 0) . ' km Radius' : 'Outside Radius' }}
                            </span>
                            @if($collab->distance_km !== null)
                                <span class="font-mono font-bold text-xs text-[#A68246]">
                                    {{ number_format($collab->distance_km, 1) }} km away
                                </span>
                            @endif
                        </div>

                        <h3 class="font-serif font-bold text-xl text-[#003829]">{{ $collab->shop_name }}</h3>
                        <div class="text-xs font-semibold text-[#A68246]">
                            <i class="fa-solid fa-location-dot mr-1"></i> {{ $collab->area?->name }}, {{ $collab->area?->district }}
                        </div>
                        <p class="text-xs text-[#4a5f54]">{{ $collab->address }}</p>
                        <div class="text-xs text-[#003829] font-medium">
                            <i class="fa-solid fa-phone mr-1 text-[#A68246]"></i> {{ $collab->phone }}
                        </div>
                    </div>

                    <div class="pt-4 border-t border-[#EBE4D8] flex flex-wrap gap-2">
                        <form action="{{ route('jewellery.nearest_shops.select') }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="collaborator_id" value="{{ $collab->id }}">
                            <button type="submit" class="w-full py-2.5 px-3 rounded-xl {{ $activeCollaboratorId == $collab->id ? 'bg-[#00563f] text-white' : 'bg-[#003829] hover:bg-[#00563f] text-white' }} font-bold text-xs transition">
                                {{ $activeCollaboratorId == $collab->id ? 'Selected Partner ✓' : 'Select This Partner' }}
                            </button>
                        </form>
                        <a href="{{ route('jewellery.old_gold.index') }}" class="py-2.5 px-3 rounded-xl bg-[#FAF7F2] hover:bg-[#F3ECE2] text-[#003829] border border-[#EBE4D8] font-semibold text-xs">
                            Old Gold
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl p-12 text-center border border-[#EBE4D8]">
                    <i class="fa-solid fa-store text-3xl text-[#C8A464] mb-3"></i>
                    <h3 class="font-serif font-bold text-xl text-[#003829]">No Collaborator Shops Assigned Yet</h3>
                    <p class="text-xs text-[#4a5f54] mt-1">Super Admin can assign area collaborators across all 87 Kerala municipalities from the Admin Panel.</p>
                </div>
            @endforelse
        </div>

    </div>
</div>

<script>
function findByGps() {
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser. Please select your Kerala area from the dropdown.');
        return;
    }
    navigator.geolocation.getCurrentPosition(function (pos) {
        const url = new URL('{{ route('jewellery.nearest_shops.index') }}', window.location.origin);
        url.searchParams.set('lat', pos.coords.latitude.toFixed(6));
        url.searchParams.set('lng', pos.coords.longitude.toFixed(6));
        window.location.href = url.toString();
    }, function () {
        alert('Unable to retrieve your GPS location. Please choose your Kerala area from the dropdown.');
    });
}
</script>
@endsection
