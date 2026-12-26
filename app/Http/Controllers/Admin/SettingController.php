<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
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

    public function update(SettingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        foreach ([
            'chair_name',
            'chair_role',
            'chair_period',
            'chair_title',
            'chair_message',
            'vision',
            'vision_note',
            'mission_title',
        ] as $key) {
            Setting::setValue($key, $data[$key]);
        }

        $missions = collect(preg_split('/\r\n|\r|\n+/', trim((string) $data['missions'])))
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values()
            ->all();

        Setting::setValue('missions', json_encode($missions, JSON_UNESCAPED_UNICODE));

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan sambutan dan visi-misi berhasil diperbarui.');
    }
}
