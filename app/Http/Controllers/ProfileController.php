<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();
        $user->fill(collect($validated)->only(['name', 'email'])->all());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $oldPhotoPath = $user->foto_profil;
        if ($request->hasFile('foto_profil')) {
            $newPhotoPath = $request->file('foto_profil')->store('profile-photos', 'public');

            if (!$newPhotoPath) {
                return Redirect::back()->withErrors([
                    'foto_profil' => 'Foto profil gagal disimpan. Silakan coba lagi.',
                ])->withInput();
            }

            $user->foto_profil = $newPhotoPath;
        }

        if (!$user->save()) {
            if (isset($newPhotoPath)) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            return Redirect::back()->withErrors([
                'name' => 'Perubahan profil akun gagal disimpan. Silakan coba lagi.',
            ])->withInput();
        }

        if (isset($newPhotoPath)
            && $oldPhotoPath
            && Str::startsWith($oldPhotoPath, 'profile-photos/')) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
