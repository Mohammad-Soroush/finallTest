<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Fleet;
use App\Models\Route;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AirlineController extends Controller
{
    // ۱. ثبت ناوگان جدید (فقط مدیر)
    public function storeFleet(Request $request)
    {
        if (!$request->user()->is_manager) {
            return response()->json(['message' => 'شما مدیر نیستید!'], 403);
        }

        $request->validate([
            'name' => 'required|string',
            'manufacture_year' => 'required|integer|min:1900|max:' . date('Y'),
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $path = $request->file('image')->store('fleets', 'public');

        $fleet = Fleet::create([
            'name' => $request->name,
            'manufacture_year' => $request->manufacture_year,
            'image_path' => $path
        ]);

        return response()->json(['message' => 'ناوگان با موفقیت ثبت شد', 'data' => $fleet]);
    }

    // ۲. ثبت مسیر پروازی (چک کردن سن ۱۰ سال)
    public function storeRoute(Request $request)
    {
        $request->validate([
            'fleet_id' => 'required|exists:fleets,id',
            'origin' => 'required|string',
            'destination' => 'required|string',
        ]);

        $fleet = Fleet::findOrFail($request->fleet_id);

        // محاسبه سن ناوگان
        $age = date('Y') - $fleet->manufacture_year;

        if ($age > 10) {
            return response()->json(['message' => 'این ناوگان بیش از ۱۰ سال عمر دارد و اجازه ثبت مسیر جدید ندارد!'], 400);
        }

        $route = Route::create($request->all());

        return response()->json(['message' => 'مسیر پروازی ثبت شد', 'data' => $route]);
    }

    // ۳. فروش بلیط به مسافران
    public function buyTicket(Request $request)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,id',
        ]);

        $ticket = Ticket::create([
            'route_id' => $request->route_id,
            'user_id' => $request->user()->id // آی‌دی مسافری که لاگین کرده
        ]);

        return response()->json(['message' => 'بلیط با موفقیت خریداری شد', 'data' => $ticket]);
    }

    // ۴. حذف ناوگان (فقط بالای ۱۰ سال و Soft Delete)
    public function destroyFleet(Fleet $fleet)
    {
        $age = date('Y') - $fleet->manufacture_year;

        if ($age <= 10) {
            return response()->json(['message' => 'فقط ناوگان بالای ۱۰ سال قابل حذف هستند!'], 400);
        }

        // حذف فیزیکی عکس از Storage قبل از SoftDelete
        if ($fleet->image_path) {
            Storage::disk('public')->delete($fleet->image_path);
        }

        $fleet->delete(); // این دستور Soft Delete انجام میده

        return response()->json(['message' => 'ناوگان حذف و تصویر آن پاک شد']);
    }
}
