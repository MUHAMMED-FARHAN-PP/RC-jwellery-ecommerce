<?php

namespace App\Http\Controllers\Admin\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\Collaborator;
use App\Models\KeralaArea;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CollaboratorAdminController extends Controller
{
    /**
     * List all Kerala areas and area collaborator admins (1 collaborator per area).
     */
    public function index(Request $request): View
    {
        KeralaArea::ensureSeeded();

        $areas = KeralaArea::with('collaborator.user')
            ->orderBy('district')
            ->orderBy('name')
            ->get();

        $districts = $areas->groupBy('district');

        $collaboratorsQuery = Collaborator::with(['user', 'area'])
            ->withCount(['items', 'orders', 'oldGoldEvaluations', 'commissions'])
            ->latest();

        if ($request->filled('district')) {
            $district = $request->input('district');
            $collaboratorsQuery->whereHas('area', fn ($q) => $q->where('district', $district));
        }

        $collaborators = $collaboratorsQuery->paginate(20)->withQueryString();
        $defaultCommission = (float) Setting::get('default_collaborator_commission_percent', '2.00');

        return view('admin.jewellery.collaborators.index', compact(
            'areas',
            'districts',
            'collaborators',
            'defaultCommission'
        ));
    }

    /**
     * Create a new Area Collaborator Admin (enforcing 1 collaborator per Kerala area).
     */
    public function store(Request $request): RedirectResponse
    {
        KeralaArea::ensureSeeded();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'area_id' => 'required|exists:kerala_areas,id|unique:collaborators,area_id',
            'shop_name' => 'required|string|max:255',
            'phone' => 'required|string|max:25',
            'whatsapp_number' => 'nullable|string|max:25',
            'address' => 'nullable|string|max:500',
            'service_radius_km' => 'required|numeric|min:1|max:150',
            'commission_percent' => 'required|numeric|min:0|max:50',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ], [
            'area_id.unique' => 'This Kerala area already has an assigned collaborator. Each area can have only one collaborator.',
        ]);

        $area = KeralaArea::findOrFail($validated['area_id']);

        DB::transaction(function () use ($validated, $area): void {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'collaborator',
                'phone' => $validated['phone'],
                'address' => $validated['address'] ?? ($area->name . ', ' . $area->district . ', Kerala'),
                'city' => $area->name,
                'state' => 'Kerala',
                'is_active' => true,
            ]);

            Collaborator::create([
                'user_id' => $user->id,
                'area_id' => $area->id,
                'shop_name' => $validated['shop_name'],
                'phone' => $validated['phone'],
                'whatsapp_number' => $validated['whatsapp_number'] ?? $validated['phone'],
                'address' => $validated['address'] ?? ($area->name . ', ' . $area->district . ', Kerala'),
                'latitude' => $validated['latitude'] ?? $area->latitude,
                'longitude' => $validated['longitude'] ?? $area->longitude,
                'service_radius_km' => $validated['service_radius_km'],
                'commission_percent' => $validated['commission_percent'],
                'is_active' => true,
            ]);
        });

        return redirect()->route('admin.collaborators.index')
            ->with('success', "Collaborator Admin '{$validated['shop_name']}' created for {$area->name} ({$area->district}) with {$validated['service_radius_km']} km radius.");
    }

    /**
     * Update an existing Collaborator's radius, commission, or area.
     */
    public function update(Request $request, Collaborator $collaborator): RedirectResponse
    {
        $validated = $request->validate([
            'area_id' => ['required', 'exists:kerala_areas,id', Rule::unique('collaborators', 'area_id')->ignore($collaborator->id)],
            'shop_name' => 'required|string|max:255',
            'phone' => 'required|string|max:25',
            'whatsapp_number' => 'nullable|string|max:25',
            'address' => 'nullable|string|max:500',
            'service_radius_km' => 'required|numeric|min:1|max:150',
            'commission_percent' => 'required|numeric|min:0|max:50',
            'is_active' => 'nullable|boolean',
        ], [
            'area_id.unique' => 'This Kerala area already has an assigned collaborator.',
        ]);

        $area = KeralaArea::findOrFail($validated['area_id']);
        $isActive = $request->boolean('is_active');

        $collaborator->update([
            'area_id' => $area->id,
            'shop_name' => $validated['shop_name'],
            'phone' => $validated['phone'],
            'whatsapp_number' => $validated['whatsapp_number'] ?? $validated['phone'],
            'address' => $validated['address'] ?? $collaborator->address,
            'latitude' => $area->latitude,
            'longitude' => $area->longitude,
            'service_radius_km' => $validated['service_radius_km'],
            'commission_percent' => $validated['commission_percent'],
            'is_active' => $isActive,
        ]);

        if ($collaborator->user) {
            $collaborator->user->update(['is_active' => $isActive]);
        }

        return redirect()->route('admin.collaborators.index')
            ->with('success', "Updated collaborator '{$collaborator->shop_name}' ({$area->name}).");
    }

    /**
     * Toggle active status of a collaborator.
     */
    public function toggleStatus(Collaborator $collaborator): RedirectResponse
    {
        $newState = !$collaborator->is_active;
        $collaborator->update(['is_active' => $newState]);

        if ($collaborator->user) {
            $collaborator->user->update(['is_active' => $newState]);
        }

        return redirect()->back()->with('success', "Collaborator '{$collaborator->shop_name}' " . ($newState ? 'activated' : 'deactivated') . '.');
    }
}
