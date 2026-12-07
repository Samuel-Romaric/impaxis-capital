<?php

namespace App\Http\Controllers\Dashboard\Users;

use App\Http\Controllers\Controller;
use App\Mail\UserCredentialsMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
    public function usersCreate() {
        return view('back.users.create');
    }

    public function userStore(Request $request) 
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:5', 'max:255'],
            'firstname' => ['required', 'string', 'min:5', 'max:255'],
            'email' => ['required', 'string'],
            'role' => ['required', 'in:user,admin'],
            'is_blocked' => ['boolean'],
        ]);

        $plainPassword = Str::password(length: 8, symbols: true);

        $user = User::create([
            'name' => $validated['name'],
            'firstname' => $validated['firstname'],
            'email' => $validated['email'],
            'password' => Hash::make($plainPassword),
            'role' => $validated['role'],
            'is_blocked' => $validated['is_blocked'],
        ]);

        if ($request->hasFile('avatar')) {
            $user->addMediaFromRequest('avatar')->toMediaCollection('avatar');
        }

        Mail::to($user->email)->send(new UserCredentialsMail($user, $plainPassword));

        return to_route('admin.users.all')
            ->with('success', "L’utilisateur a été enregistré avec succès.");
    }

    public function userResetPassword(int $item_id) 
    {
        if (!is_null($item_id)) {
            $item = User::where('id', $item_id)->first();
            
            $plainPassword = Str::password(length: 8, symbols: true);

            $item->password = Hash::make($plainPassword);
            $item->save();

            Mail::to($item->email)->send(new UserCredentialsMail($item, $plainPassword));

            return to_route('admin.users.all')
                ->with('success', "Modification effectuée avec succès.");
        }
    }

    public function userEdit(int $item_id) 
    {
        $item = User::where('id', $item_id)->first();
        return view('back.users.edit', compact('item'));
    }

    public function userBlocked(int $item_id) 
    {
        if (!is_null($item_id)) {
            $item = User::where('id', $item_id)->first();

            if ($item->isBlocked()) {
                $item->update(['is_blocked' => 1]);

                return to_route('admin.users.all')
                    ->with('success', "Utilisateur débloqué avec succès");
            }

            $item->update(['is_blocked' => 0]);

            return to_route('admin.users.all')
                ->with('success', "Utilisateur bloqué avec succès");
        }
    }
    

    public function userProfile() 
    {
        $item = Auth::user();
        return view('back.users.setting.profile', compact('item'));
    }

    public function userSetting() 
    {
        $item = Auth::user();
        return view('back.users.setting.edit', compact('item'));
    }

    public function userUpdate(Request $request)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'min:5', 'max:255'],
            'firstname' => ['required', 'string', 'min:5', 'max:255'],
            'email' => ['required', 'string'],
        ]);

        $item = User::where('id', $validated['item_id'])->first();

        if (!is_null($item)) {
            $item->update([
                'name' => $validated['name'],
                'firstname' => $validated['firstname'],
                'email' => $validated['email'],
            ]);

            if ($request->hasFile('avatar')) {
                $item->deleteMediaImage();
                $item->addMediaFromRequest('avatar')->toMediaCollection('avatar');
            }

            return to_route('admin.users.profile')
                ->with('success', "Modification effectuée avec succès.");
        }
    }

    public function userPasswordUpdate(Request $request)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'integer'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $item = User::where('id', $validated['item_id'])->first();

        if (! Hash::check($request->current_password, $request->user()->password)) {
            return back()->withErrors([
                'current_password' => 'Le mot de passe actuel est incorrect.',
            ]);
        }

        if (!is_null($item)) {
            $item->update([
                'password' => Hash::make($validated['new_password']),
            ]);

            return to_route('admin.users.profile')
                ->with('success', "Mot de passe modifié avec succès.");
        }
    }

    public function userAddPrivilege(int $item_id) 
    {
        if (!is_null($item_id)) {
            $item = User::where('id', $item_id)->where('is_blocked', 1)->first();

            if (!is_null($item)) {
                if (!$item->isAdmin()) {
                    $item->update([
                        'role' => 'admin',
                    ]);

                    return to_route('admin.users.all')
                        ->with('success', "Mise à jour éffectuée avec succès.");
                }

                $item->update([
                    'role' => 'user',
                ]);

                return to_route('admin.users.all')
                    ->with('success', "Mise à jour éffectuée avec succès.");
            }

            return to_route('admin.users.all')
                ->with('error', "Votre utilisateur est inactif, veillez l'activer.");
        }
    }

    public function userDelete(Request $request) 
    {
        $item = User::where('id', $request->item_id)->first();

        $item->delete();

        return to_route('admin.users.all')
                ->with('success', "Suppression éffectuée avec succès.");
    }
}
