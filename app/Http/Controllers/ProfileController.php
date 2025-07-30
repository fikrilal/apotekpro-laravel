<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        
        // Return role-based profile view
        if ($user->role === 'customer') {
            return view('customer.profile.edit', [
                'user' => $user,
            ]);
        }
        
        // Default admin/pharmacist profile view
        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Display profile information page.
     */
    public function information(Request $request): View
    {
        $user = $request->user();
        
        // Return role-based profile information view
        if ($user->role === 'customer') {
            return view('customer.profile.information', [
                'user' => $user,
            ]);
        }
        
        // Default admin/pharmacist profile information view
        return view('profile.information', [
            'user' => $user,
        ]);
    }

    /**
     * Display password change page.
     */
    public function password(Request $request): View
    {
        $user = $request->user();
        
        // Return role-based password view
        if ($user->role === 'customer') {
            return view('customer.profile.password', [
                'user' => $user,
            ]);
        }
        
        // Default admin/pharmacist password view
        return view('profile.password', [
            'user' => $user,
        ]);
    }

    /**
     * Display delete account page.
     */
    public function delete(Request $request): View
    {
        $user = $request->user();
        
        // Return role-based delete view
        if ($user->role === 'customer') {
            return view('customer.profile.delete', [
                'user' => $user,
            ]);
        }
        
        // Default admin/pharmacist delete view
        return view('profile.delete', [
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.information')->with('status', 'profile-updated');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return Redirect::route('profile.password')->with('status', 'password-updated');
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
