<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show editable profile page for customer or admin.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return view('admin.profile.edit', compact('user'));
        }

        return view('jewellery.profile.edit', compact('user'));
    }

    /**
     * Update user or admin profile details.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'pan_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if (!empty($validated['pan_number'])) {
            $validated['pan_number'] = strtoupper(trim($validated['pan_number']));
        }

        if ($request->hasFile('avatar')) {
            $avatarDir = public_path('uploads/avatars');
            if (!is_dir($avatarDir)) {
                mkdir($avatarDir, 0755, true);
            }
            $file = $request->file('avatar');
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($avatarDir, $filename);
            $validated['avatar'] = 'uploads/avatars/' . $filename;
        }

        $user->update($validated);

        return redirect()->back()->with('success', 'Your profile has been updated successfully.');
    }

    /**
     * Update password for customer or admin.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->back()->with('success', 'Your password has been updated successfully.');
    }
}
