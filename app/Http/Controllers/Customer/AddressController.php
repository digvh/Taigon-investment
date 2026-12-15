<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = UserAddress::where('user_id', Auth::id())
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return view('customer.addresses.index', compact('addresses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label' => 'required|string|max:60',
            'recipient_name' => 'required|string|max:120',
            'phone' => 'required|string|max:25',
            'city' => 'required|string|max:100',
            'region' => 'required|string|max:100',
            'address_line' => 'required|string|max:500',
            'is_default' => 'nullable|boolean',
        ]);

        $userId = Auth::id();
        $isDefault = $request->boolean('is_default')
            || !UserAddress::where('user_id', $userId)->exists();

        DB::transaction(function () use ($data, $userId, $isDefault) {
            if ($isDefault) {
                UserAddress::where('user_id', $userId)->update(['is_default' => false]);
            }

            UserAddress::create(array_merge($data, [
                'user_id' => $userId,
                'is_default' => $isDefault,
            ]));
        });

        return back()->with('success', 'Delivery address saved!');
    }

    public function setDefault(UserAddress $address)
    {
        if ((int) $address->user_id !== (int) Auth::id()) {
            abort(403);
        }

        DB::transaction(function () use ($address) {
            UserAddress::where('user_id', Auth::id())->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return back()->with('success', 'Default delivery address updated.');
    }

    public function destroy(UserAddress $address)
    {
        if ((int) $address->user_id !== (int) Auth::id()) {
            abort(403);
        }

        $address->delete();

        return back()->with('success', 'Delivery address removed.');
    }
}
