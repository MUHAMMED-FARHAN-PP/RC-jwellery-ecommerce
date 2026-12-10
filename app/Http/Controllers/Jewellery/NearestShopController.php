<?php

namespace App\Http\Controllers\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\Collaborator;
use App\Models\KeralaArea;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NearestShopController extends Controller
{
    /**
     * Show nearest Kerala Collaborator Jewellers by user radius (GPS or Area selection).
     */
    public function index(Request $request): View|JsonResponse
    {
        KeralaArea::ensureSeeded();

        $areas = KeralaArea::orderBy('district')->orderBy('name')->get();
        $districts = $areas->groupBy('district');

        $selectedArea = null;
        $lat = $request->filled('lat') ? (float) $request->input('lat') : session('user_lat');
        $lng = $request->filled('lng') ? (float) $request->input('lng') : session('user_lng');

        if ($request->filled('area_id')) {
            $selectedArea = KeralaArea::find($request->input('area_id'));
            if ($selectedArea) {
                $lat = (float) $selectedArea->latitude;
                $lng = (float) $selectedArea->longitude;
                session([
                    'selected_area_id' => $selectedArea->id,
                    'user_lat' => $lat,
                    'user_lng' => $lng,
                ]);
            }
        } elseif (session('selected_area_id')) {
            $selectedArea = KeralaArea::find(session('selected_area_id'));
        }

        if ($request->filled('lat') && $request->filled('lng')) {
            session([
                'user_lat' => $lat,
                'user_lng' => $lng,
            ]);
        }

        $nearestCollaborators = ($lat !== null && $lng !== null)
            ? KeralaArea::findNearestCollaborators((float) $lat, (float) $lng)
            : Collaborator::with(['area', 'user'])->where('is_active', true)->get()->map(function (Collaborator $c): Collaborator {
                $c->distance_km = null;
                $c->within_radius = true;
                return $c;
            });

        $withinRadiusCount = $nearestCollaborators->where('within_radius', true)->count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'lat' => $lat,
                'lng' => $lng,
                'within_radius_count' => $withinRadiusCount,
                'collaborators' => $nearestCollaborators->values(),
            ]);
        }

        $activeCollaboratorId = session('selected_collaborator_id');

        return view('jewellery.nearest_shops.index', compact(
            'areas',
            'districts',
            'selectedArea',
            'lat',
            'lng',
            'nearestCollaborators',
            'withinRadiusCount',
            'activeCollaboratorId'
        ));
    }

    /**
     * Select a nearest collaborator shop for purchasing & old gold exchange.
     */
    public function selectCollaborator(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'collaborator_id' => 'nullable|exists:collaborators,id',
        ]);

        if (empty($validated['collaborator_id'])) {
            session()->forget('selected_collaborator_id');
            return redirect()->back()->with('success', 'Showing all RC Jewellery & Collaborator collections.');
        }

        $collab = Collaborator::with('area')->findOrFail($validated['collaborator_id']);
        session([
            'selected_collaborator_id' => $collab->id,
            'selected_area_id' => $collab->area_id,
        ]);

        return redirect()->back()->with('success', "Selected nearest partner: {$collab->shop_name} ({$collab->area?->name}).");
    }
}
