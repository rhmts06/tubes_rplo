<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user() ?: auth()->user();

        return view('store.show', [
            'user' => $user,
        ]);
    }

    public function edit(Request $request): View
    {
        $user = $request->user() ?: auth()->user();

        return view('store.edit', [
            'user' => $user,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name'    => ['required', 'string', 'max:100'],
            'name'          => ['required', 'string', 'max:100'],
            'store_address' => ['required', 'string', 'max:255'],
            'store_phone'   => ['required', 'string', 'max:30'],
        ], [
            'store_name.required'    => 'Nama warung wajib diisi.',
            'name.required'          => 'Nama pemilik warung wajib diisi.',
            'store_address.required' => 'Alamat warung wajib diisi.',
            'store_phone.required'   => 'Nomor HP warung wajib diisi.',
        ]);

        $user = $request->user() ?: auth()->user();
        $user->update($validated);

        return redirect()->route('store.show')->with('success', 'Informasi warung berhasil diperbarui.');
    }
}
