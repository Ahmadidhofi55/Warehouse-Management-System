<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('admin.profile', [
            'user' => $request->user(),
        ]);
    }

     public function edit2(Request $request): View
    {
        return view('manager.profile', [
            'user' => $request->user(),
        ]);
    }

      public function edit3(Request $request): View
    {
        return view('staff.profile', [
            'user' => $request->user(),
        ]);
    }
    /**
     * Update the user's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $user          = $request->user();
        $validatedData = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
        ]);

        $user->fill($validatedData);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Profile: ' . $user->name,
        ]);
        return Redirect::route('admin.admin.profile.edit')->with('status', 'profile-updated');
    }

    public function update2(Request $request): RedirectResponse
    {
        $user          = $request->user();
        $validatedData = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
        ]);

        $user->fill($validatedData);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Profile: ' . $user->name,
        ]);
        return Redirect::route('manager.manager.profile.edit')->with('status', 'profile-updated');
    }

     public function update3(Request $request): RedirectResponse
    {
        $user          = $request->user();
        $validatedData = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
        ]);

        $user->fill($validatedData);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Profile: ' . $user->name,
        ]);
        return Redirect::route('staff.profile.edit')->with('status', 'profile-updated');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = User::find(Auth::id());

        $validatedData = $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($validatedData['current_password'], $user->password)) {
            return Redirect::back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = Hash::make($validatedData['password']);
        $user->save();
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Password',
        ]);
        return Redirect::route('admin.admin.profile.edit')->with('status', 'password-updated');
    }

     public function updatePassword2(Request $request): RedirectResponse
    {
        $user = User::find(Auth::id());

        $validatedData = $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($validatedData['current_password'], $user->password)) {
            return Redirect::back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = Hash::make($validatedData['password']);
        $user->save();
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Password',
        ]);
        return Redirect::route('manager.manager.profile.edit')->with('status', 'password-updated');
    }

      public function updatePassword3(Request $request): RedirectResponse
    {
        $user = User::find(Auth::id());

        $validatedData = $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($validatedData['current_password'], $user->password)) {
            return Redirect::back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = Hash::make($validatedData['password']);
        $user->save();
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Password',
        ]);
        return Redirect::route('staff.profile.edit')->with('status', 'password-updated');
    }
}
