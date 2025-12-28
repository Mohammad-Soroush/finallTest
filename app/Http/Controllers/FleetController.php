<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FleetController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'manufacture_year' => 'required|integer|min:1900|max:'.date('Y'),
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

    public function update(Request $request, Fleet $fleet)
    {
        // شرط: فقط اگر بالای ۱۰ سال باشد امکان ویرایش (طبق سناریوی شما)
        if ($fleet->age <= 10) {
            return response()->json(['error' => 'ویرایش فقط برای ناوگان بالای ۱۰ سال مقدور است'], 403);
        }

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($fleet->image_path);
            $fleet->image_path = $request->file('image')->store('fleets', 'public');
        }

        $fleet->update($request->only('name', 'manufacture_year'));
        return response()->json(['message' => 'بروزرسانی انجام شد']);
    }

    public function destroy(Fleet $fleet)
    {
        if ($fleet->age <= 10) {
            return response()->json(['error' => 'حذف فقط برای ناوگان بالای ۱۰ سال مقدور است'], 403);
        }

        $fleet->delete(); // تصویر بصورت خودکار توسط booted حذف می‌شود
        return response()->json(['message' => 'ناوگان حذف (Soft Delete) و تصویر از حافظه پاک شد']);
    }
}
