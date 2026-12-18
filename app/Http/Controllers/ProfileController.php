<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Support\NomorWhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function whatsapp(Request $request): Response
    {
        $request->merge(['phone' => NomorWhatsApp::normalisasi($request->input('phone'))]);
        $data = $request->validate(['phone' => NomorWhatsApp::aturan()], NomorWhatsApp::pesan());
        $request->user()->update($data);

        return response()->noContent();
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return redirect()->route('profile.edit')->with('status', 'Profil tersimpan.');
    }
}
