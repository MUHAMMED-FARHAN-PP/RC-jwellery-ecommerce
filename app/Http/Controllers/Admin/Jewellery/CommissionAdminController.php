<?php

namespace App\Http\Controllers\Admin\Jewellery;

use App\Http\Controllers\Controller;
use App\Models\Collaborator;
use App\Models\CollaboratorCommission;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommissionAdminController extends Controller
{
    /**
     * Super Admin Collaborator Commission Dashboard & Ledger.
     */
    public function index(Request $request): View
    {
        $query = CollaboratorCommission::with(['collaborator.user', 'area'])->latest();

        if ($request->filled('collaborator_id')) {
            $query->where('collaborator_id', $request->input('collaborator_id'));
        }

        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->input('transaction_type'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $commissions = $query->paginate(20)->withQueryString();
        $collaborators = Collaborator::with(['area', 'user'])
            ->withSum('commissions as total_gross_sum', 'gross_amount')
            ->withSum('commissions as total_commission_sum', 'commission_amount')
            ->get();

        $stats = [
            'total_sales_gross' => CollaboratorCommission::where('transaction_type', 'jewellery_sale')->sum('gross_amount'),
            'total_old_gold_gross' => CollaboratorCommission::where('transaction_type', 'old_gold_buy')->sum('gross_amount'),
            'total_commission' => CollaboratorCommission::sum('commission_amount'),
            'pending_commission' => CollaboratorCommission::where('status', 'pending')->sum('commission_amount'),
            'paid_commission' => CollaboratorCommission::where('status', 'paid')->sum('commission_amount'),
        ];

        $defaultCommission = (float) Setting::get('default_collaborator_commission_percent', '2.00');

        return view('admin.jewellery.commissions.index', compact(
            'commissions',
            'collaborators',
            'stats',
            'defaultCommission'
        ));
    }

    /**
     * Mark a commission entry as Paid.
     */
    public function markPaid(CollaboratorCommission $commission): RedirectResponse
    {
        $commission->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return redirect()->back()->with('success', "Commission for {$commission->reference_number} marked as Paid.");
    }

    /**
     * Update default collaborator commission percentage.
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'default_collaborator_commission_percent' => 'required|numeric|min:0|max:50',
        ]);

        Setting::set('default_collaborator_commission_percent', (string) $validated['default_collaborator_commission_percent']);

        return redirect()->back()->with('success', 'Default collaborator commission rate updated.');
    }
}
