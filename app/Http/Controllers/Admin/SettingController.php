<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingsRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => Setting::allValues(),
        ]);
    }

    public function update(SettingsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Store the WhatsApp number as digits only (matches wa.me format).
        if (array_key_exists('wa_number', $data)) {
            $data['wa_number'] = preg_replace('/\D+/', '', (string) $data['wa_number']);
        }

        Setting::setMany($data);

        return redirect()->route('admin.settings.edit')->with('status', 'Contenido y ajustes guardados.');
    }
}
