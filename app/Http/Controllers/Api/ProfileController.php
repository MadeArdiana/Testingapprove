<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\SerializesPengajuan;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    use SerializesPengajuan;

    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $this->userBrief($request->user()),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'nik' => ['required', 'string', 'max:16'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'nip' => ['nullable', 'string', 'max:50'],
            'jabatan' => ['nullable', 'string', 'max:150'],
            'departemen' => ['nullable', 'string', 'max:150'],
            'current_password' => ['nullable', 'string', 'required_with:password'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        if ($request->filled('password') && ! Hash::check($validated['current_password'], $user->password)) {
            return response()->json(['message' => 'Password saat ini salah.', 'errors' => [
                'current_password' => ['Password saat ini salah.'],
            ]], 422);
        }

        $user->fill([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'nik' => $validated['nik'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'nip' => $validated['nip'],
            'jabatan' => $validated['jabatan'],
            'departemen' => $validated['departemen'],
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return response()->json([
            'message' => 'Profil berhasil diperbarui.',
            'user' => $this->userBrief($user),
        ]);
    }
}
