<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show the authenticated user's profile settings.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'orders_count' => $user->orders()->where('status', 'completed')->count(),
            'orders_total' => (int) $user->orders()->where('status', 'completed')->sum('total_amount'),
        ];

        return view('profile.edit', compact('user', 'stats'));
    }

    /**
     * Update the authenticated user's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            $uploadDir = public_path('uploads/avatars');
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            if ($user->avatar && str_starts_with($user->avatar, 'uploads/avatars/') && file_exists(public_path($user->avatar))) {
                @unlink(public_path($user->avatar));
            }

            $file = $request->file('avatar');
            $filename = Str::uuid().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $validated['avatar'] = 'uploads/avatars/'.$filename;
        }

        $user->update($validated);

        return redirect()->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Update the authenticated user's password.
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

        return redirect()->route('profile.edit')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
