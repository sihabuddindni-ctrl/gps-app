<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        $user->load('profile');
        return view('userprofile.index', compact('user'));
    }

    public function create()
    {
        return view('userprofile.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|unique:user_profiles,user_id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'avatar_url' => 'nullable|url',
            'bio' => 'nullable|string',
            'religion' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'picture_url' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Simpan foto profil
        if ($request->hasFile('picture_url')) {
            $file = $request->file('picture_url');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('profile_pictures'), $filename);
            $validatedData['picture_url'] = 'profile_pictures/' . $filename;
        }

        UserProfile::create($validatedData);

        return redirect()->route('userprofile.index')->with('success', 'Profil berhasil dibuat.');
    }

    public function edit(UserProfile $userProfile)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        return view('userprofile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Buat profil otomatis kalau belum ada
        if (!$user->profile) {
            $user->profile()->create(['user_id' => $user->id]);
        }

        // Validasi input
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'religion' => 'nullable|string|max:255',
            'picture_url' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update tabel users
        $user->update([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
        ]);

        // Upload foto baru (langsung ke public/profile_pictures)
        if ($request->hasFile('picture_url')) {
            $file = $request->file('picture_url');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('profile_pictures'), $filename);
            $validatedData['picture_url'] = 'profile_pictures/' . $filename;

            // Hapus foto lama kalau ada
            if ($user->profile && $user->profile->picture_url) {
                $oldFile = public_path($user->profile->picture_url);
                if (file_exists($oldFile)) {
                    unlink($oldFile);
                }
            }
        }

        // Update atau buat profil
        $user->profile->update([
            'first_name' => $validatedData['name'],
            'last_name' => $user->profile->last_name ?? '',
            'phone' => $validatedData['phone'] ?? null,
            'address' => $validatedData['address'] ?? null,
            'date_of_birth' => $validatedData['date_of_birth'] ?? null,
            'religion' => $validatedData['religion'] ?? null,
            'picture_url' => $validatedData['picture_url'] ?? $user->profile->picture_url,
        ]);

        return redirect()->route('userprofile.index')->with('success', 'Profil berhasil diperbarui.');
    }

    public function destroy(UserProfile $userProfile)
    {
        $userProfile->delete();
        return redirect()->route('userprofile.index')->with('success', 'Profil berhasil dihapus.');
    }
}