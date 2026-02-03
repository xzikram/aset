<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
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
        $validated = $request->validated();
        $user = $request->user();

        $user->fill($validated);

        // Handle Profile Photo
        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->profile_photo_path = $path;
        }

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update the user's digital signature.
     */
    public function updateSignature(Request $request): RedirectResponse
    {
        $request->validate([
            'signature_file' => ['nullable', 'image', 'max:5120'], // 5MB Max
            'signature_data' => ['nullable', 'string'],
        ]);

        $user = $request->user();
        $updated = false;

        // Handle Signature (File Upload)
        if ($request->hasFile('signature_file')) {
            $path = $request->file('signature_file')->store('signatures', 'public');
            $user->signature_path = $path;
            $updated = true;
        }
        // Handle Signature (Base64 Draw)
        elseif ($request->filled('signature_data')) {
            $imageData = $request->input('signature_data');
            // Check if it's a valid data URL
            if (strpos($imageData, 'data:image') !== false) {
                // Remove data:image/png;base64,
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $imageData = str_replace(' ', '+', $imageData);

                $fileName = 'signatures/sig_' . time() . '_' . $user->id . '.png';
                \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, base64_decode($imageData));

                $user->signature_path = $fileName;
                $updated = true;
            }
        }

        if ($updated) {
            $user->save();
            return Redirect::route('profile.edit')->with('status', 'signature-updated');
        }

        return Redirect::route('profile.edit')->withErrors(['signature_file' => 'Please upload or draw a signature.']);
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
