@extends('layouts.admin')

@section('title', 'Area Collaborators (140 Kerala Places)')
@section('page_title', 'Kerala Area Collaborators (1 Partner Per Place)')

@section('content')
<div class="space-y-6">

    <!-- Header Summary -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif font-bold text-xl text-stone-900">Kerala Radius-Based Collaborator Network</h3>
            <p class="text-xs text-stone-500 mt-0.5">
                140 places across 14 Kerala districts. Each place supports strictly <strong>one collaborator admin</strong> with their exact shop location and surrounding service radius.
            </p>
        </div>
        <div class="flex items-center gap-2 text-xs">
            <span class="px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 font-bold">
                Assigned Areas: {{ $collaborators->total() }} / {{ $areas->count() }}
            </span>
            <a href="{{ route('admin.commissions.index') }}" class="px-4 py-2 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold transition shadow-sm">
                <i class="fa-solid fa-hand-holding-dollar mr-1 text-gold-300"></i> View Commissions
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Create New Collaborator Admin Form (5 cols) -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-[#E8DFD1] shadow-sm space-y-4">
            <div class="border-b border-[#E8DFD1] pb-3">
                <span class="text-[10px] font-bold uppercase tracking-widest text-gold-700">New Partner Onboarding</span>
                <h4 class="font-serif font-bold text-lg text-stone-900">Create Area Collaborator Admin</h4>
            </div>

            <form action="{{ route('admin.collaborators.store') }}" method="POST" class="space-y-3.5 text-xs"
                  x-data="{
                      selectedDistrict: '',
                      shopLat: '{{ old('latitude', '') }}',
                      shopLng: '{{ old('longitude', '') }}',
                      areaCoords: @js($areas->mapWithKeys(fn($a) => [$a->id => ['lat' => $a->latitude, 'lng' => $a->longitude]])),
                      onAreaChange(areaId) {
                          if (areaId && this.areaCoords[areaId]) {
                              this.shopLat = this.areaCoords[areaId].lat;
                              this.shopLng = this.areaCoords[areaId].lng;
                          }
                      },
                      detectShopGps() {
                          if (!navigator.geolocation) {
                              alert('Geolocation is not supported by your browser.');
                              return;
                          }
                          navigator.geolocation.getCurrentPosition((pos) => {
                              this.shopLat = pos.coords.latitude.toFixed(6);
                              this.shopLng = pos.coords.longitude.toFixed(6);
                          }, () => {
                              alert('Could not fetch GPS coordinates. You can enter Latitude & Longitude manually.');
                          });
                      }
                  }">
                @csrf

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">1. Filter District (14 Districts)</label>
                    <select x-model="selectedDistrict" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-[#FAF7F2] text-stone-900 font-semibold">
                        <option value="">All 14 Kerala Districts (140 Places)</option>
                        @foreach($districts as $distName => $distAreas)
                            <option value="{{ $distName }}">{{ $distName }} ({{ $distAreas->count() }} places)</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">2. Select Place (1 Collaborator Per Place) *</label>
                    <select name="area_id" required @change="onAreaChange($event.target.value)" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-white text-stone-900 font-semibold">
                        <option value="">-- Choose Municipality / Area --</option>
                        @foreach($districts as $distName => $distAreas)
                            <optgroup label="{{ $distName }}" x-show="selectedDistrict === '' || selectedDistrict === '{{ $distName }}'">
                                @foreach($distAreas as $area)
                                    <option value="{{ $area->id }}" {{ $area->collaborator ? 'disabled' : '' }} {{ old('area_id') == $area->id ? 'selected' : '' }}>
                                        {{ $area->name }} — {{ $area->collaborator ? 'Assigned (' . $area->collaborator->shop_name . ')' : 'Available' }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Shop / Jeweller Name *</label>
                        <input type="text" name="shop_name" required value="{{ old('shop_name') }}" placeholder="e.g. Malabar Crown Jewels" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 bg-[#FAF7F2]">
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Admin Owner Name *</label>
                        <input type="text" name="name" required value="{{ old('name') }}" placeholder="Full Name" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 bg-[#FAF7F2]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Login Email *</label>
                        <input type="email" name="email" required value="{{ old('email') }}" placeholder="partner@example.com" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 bg-[#FAF7F2]">
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Login Password *</label>
                        <input type="password" name="password" required minlength="6" placeholder="Min 6 chars" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 bg-[#FAF7F2]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Phone Number *</label>
                        <input type="text" name="phone" required value="{{ old('phone') }}" placeholder="9876543210" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 bg-[#FAF7F2]">
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">WhatsApp Number</label>
                        <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="919876543210" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 bg-[#FAF7F2]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Service Radius (KM) *</label>
                        <input type="number" step="1" min="1" max="150" name="service_radius_km" required value="{{ old('service_radius_km', 15) }}" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 bg-[#FAF7F2] font-bold">
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Commission (%) *</label>
                        <input type="number" step="0.1" min="0" max="50" name="commission_percent" required value="{{ old('commission_percent', $defaultCommission) }}" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 bg-[#FAF7F2] font-bold">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Shop Address</label>
                    <input type="text" name="address" value="{{ old('address') }}" placeholder="Main Road, Town Center" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 bg-[#FAF7F2]">
                </div>

                <!-- Exact Shop Location Coordinates -->
                <div class="p-3.5 rounded-2xl bg-[#FAF7F2] border border-[#E8DFD1] space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-[#003829] text-[11px] uppercase tracking-wider">
                            <i class="fa-solid fa-location-dot text-gold-600 mr-1"></i> Shop Location (For Radius Matching)
                        </span>
                        <button type="button" @click="detectShopGps()" class="px-2.5 py-1 rounded-lg bg-[#003829] hover:bg-[#00563f] text-white font-semibold text-[10px] transition">
                            <i class="fa-solid fa-location-crosshairs mr-1"></i> Use Shop GPS
                        </button>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[10px] font-semibold text-stone-600 mb-0.5">Shop Latitude</label>
                            <input type="number" step="0.000001" name="latitude" x-model="shopLat" placeholder="e.g. 10.100400" class="w-full px-3 py-1.5 rounded-lg border border-stone-300 bg-white font-mono text-xs">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-stone-600 mb-0.5">Shop Longitude</label>
                            <input type="number" step="0.000001" name="longitude" x-model="shopLng" placeholder="e.g. 76.357000" class="w-full px-3 py-1.5 rounded-lg border border-stone-300 bg-white font-mono text-xs">
                        </div>
                    </div>
                    <p class="text-[10px] text-stone-500">Auto-filled from selected place; override with exact shop GPS so nearby customers within radius are recommended this shop.</p>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-[#003829] hover:bg-[#00563f] text-white font-bold text-xs uppercase tracking-wider shadow transition">
                    <i class="fa-solid fa-plus mr-1 text-gold-300"></i> Create Collaborator Admin
                </button>
            </form>
        </div>

        <!-- Assigned Collaborators Table (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-[#E8DFD1] shadow-sm overflow-hidden">
            <div class="p-5 border-b border-[#E8DFD1] flex flex-wrap items-center justify-between gap-3 bg-[#FAF7F2]">
                <h4 class="font-serif font-bold text-lg text-stone-900">Active &amp; Registered Area Collaborators</h4>
                <form method="GET" action="{{ route('admin.collaborators.index') }}" class="flex items-center gap-2 text-xs">
                    <select name="district" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl border border-stone-300 bg-white text-stone-800">
                        <option value="">All Districts</option>
                        @foreach($districts as $distName => $distAreas)
                            <option value="{{ $distName }}" {{ request('district') === $distName ? 'selected' : '' }}>{{ $distName }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F5EFEB] text-stone-700 uppercase text-[10px] tracking-wider border-b border-[#E8DFD1]">
                        <tr>
                            <th class="py-3 px-4">Area &amp; District</th>
                            <th class="py-3 px-4">Shop &amp; Admin</th>
                            <th class="py-3 px-4 text-center">Radius</th>
                            <th class="py-3 px-4 text-center">Comm %</th>
                            <th class="py-3 px-4 text-center">Activity</th>
                            <th class="py-3 px-4 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8DFD1]">
                        @forelse($collaborators as $collab)
                            <tr class="hover:bg-[#FAF7F2]">
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-[#003829]">{{ $collab->area?->name }}</div>
                                    <div class="text-[10px] text-stone-500">{{ $collab->area?->district }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-stone-900">{{ $collab->shop_name }}</div>
                                    <div class="text-[10px] text-stone-500">{{ $collab->user?->name }} • {{ $collab->user?->email }}</div>
                                    <div class="text-[10px] text-stone-400">{{ $collab->phone }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-center font-semibold text-stone-800">
                                    {{ number_format($collab->service_radius_km, 0) }} km
                                </td>
                                <td class="py-3.5 px-4 text-center font-bold text-gold-700">
                                    {{ number_format($collab->commission_percent, 2) }}%
                                </td>
                                <td class="py-3.5 px-4 text-center text-[11px] text-stone-600">
                                    <div>{{ $collab->items_count }} Items</div>
                                    <div>{{ $collab->orders_count }} Orders • {{ $collab->old_gold_evaluations_count }} Old Gold</div>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <form action="{{ route('admin.collaborators.toggle_status', $collab) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $collab->is_active ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-stone-100 text-stone-600 border border-stone-300' }}">
                                            {{ $collab->is_active ? 'Active' : 'Paused' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-stone-500">
                                    No area collaborators assigned yet. Use the form on the left to assign a collaborator to any of the 87 Kerala areas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-[#E8DFD1]">
                {{ $collaborators->links() }}
            </div>
        </div>

    </div>
</div>
@endsection
