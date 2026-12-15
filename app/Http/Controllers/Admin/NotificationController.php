<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationLog;
use App\Models\NotificationSetting;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(NotificationService $notificationService)
    {
        $channels = $notificationService->getChannelStatus();
        $channelSettings = NotificationSetting::where('group', 'channel')->orderBy('id')->get();
        $eventSettings = NotificationSetting::where('group', 'event')->orderBy('id')->get();
        $logs = NotificationLog::latest()->paginate(25);

        return view('admin.notifications.index', compact('channels', 'channelSettings', 'eventSettings', 'logs'));
    }

    public function update(Request $request)
    {
        $enabledKeys = $request->input('settings', []);
        $allSettings = NotificationSetting::all();

        foreach ($allSettings as $setting) {
            $isEnabled = array_key_exists($setting->key, $enabledKeys);
            if ($setting->enabled !== $isEnabled) {
                $setting->enabled = $isEnabled;
                $setting->save();
            }
        }

        return back()->with('success', 'Notification settings updated successfully.');
    }
}
