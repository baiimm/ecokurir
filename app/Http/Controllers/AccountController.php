<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function edit()
    {
        return view('account.edit');
    }

    public function update(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|max:2048',
        ]);
        $me = $r->user();
        $me->name = $data['name'];
        $me->phone = $data['phone'] ?? null;

        if ($r->hasFile('avatar')) {
            if ($me->avatar) Storage::disk('public')->delete($me->avatar);
            $me->avatar = $r->file('avatar')->store('avatars', 'public');
        } elseif ($r->boolean('remove_avatar') && $me->avatar) {
            Storage::disk('public')->delete($me->avatar);
            $me->avatar = null;
        }
        $me->save();
        return back()->with('ok', 'Akun diperbarui.');
    }

    public function password(Request $r)
    {
        $r->validate(['current_password' => 'required', 'password' => 'required|min:6|confirmed']);
        if (!Hash::check($r->current_password, $r->user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }
        $r->user()->update(['password' => $r->password]);
        return back()->with('ok', 'Password diganti.');
    }
}
