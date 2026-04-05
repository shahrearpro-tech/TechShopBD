<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    public function index()
    {
        return response()->json(Slider::orderBy('display_order')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string',
            'subtitle' => 'nullable|string',
            'image_file' => 'nullable|image|max:5120',
            'image_path' => 'nullable|string',
            'link' => 'nullable|string',
            'display_order' => 'integer',
            'is_active' => 'boolean'
        ]);

        $path = $request->image_path;

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('sliders', 'public');
        }

        if (!$path) {
            return response()->json(['message' => 'Image is required (upload or URL)'], 422);
        }

        $slider = Slider::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image_path' => $path,
            'link' => $request->link,
            'display_order' => $request->display_order ?? 0,
            'is_active' => $request->is_active ?? true,
        ]);

        return response()->json($slider, 201);
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string',
            'subtitle' => 'nullable|string',
            'image_file' => 'nullable|image|max:5120',
            'image_path' => 'nullable|string',
            'link' => 'nullable|string',
            'display_order' => 'integer',
            'is_active' => 'boolean'
        ]);

        $data = $request->only(['title', 'subtitle', 'link', 'display_order', 'is_active']);

        if ($request->hasFile('image_file')) {
            if ($slider->image_path && !filter_var($slider->image_path, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($slider->image_path);
            }
            $data['image_path'] = $request->file('image_file')->store('sliders', 'public');
        } elseif ($request->image_path) {
            $data['image_path'] = $request->image_path;
        }

        $slider->update($data);

        return response()->json($slider);
    }

    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);
        if ($slider->image_path) {
            Storage::disk('public')->delete($slider->image_path);
        }
        $slider->delete();

        return response()->json(['message' => 'Slider deleted successfully']);
    }

    public function toggleActive($id)
    {
        $slider = Slider::findOrFail($id);
        $slider->is_active = !$slider->is_active;
        $slider->save();
        return response()->json($slider);
    }
}
