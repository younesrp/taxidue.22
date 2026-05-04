<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::orderBy('created_at', 'desc')->get();
        return view('admin.news.index', compact('news'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'cropped_image' => 'nullable|string',
            'active' => 'boolean',
        ]);

        if ($request->cropped_image) {
            $image = $request->cropped_image;
            $image = str_replace('data:image/jpeg;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $imageName = 'news/' . uniqid() . '.jpg';
            Storage::disk('public')->put($imageName, base64_decode($image));
            $validated['image'] = $imageName;
            unset($validated['cropped_image']);
        } elseif ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        News::create($validated);

        return redirect()->back()->with('success', 'Actualité ajoutée avec succès');
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'cropped_image' => 'nullable|string',
            'active' => 'boolean',
        ]);

        if ($request->cropped_image) {
            if ($news->image) {
                Storage::disk('public')->delete($news->image);
            }
            $image = $request->cropped_image;
            $image = str_replace('data:image/jpeg;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $imageName = 'news/' . uniqid() . '.jpg';
            Storage::disk('public')->put($imageName, base64_decode($image));
            $validated['image'] = $imageName;
            unset($validated['cropped_image']);
        } elseif ($request->hasFile('image')) {
            if ($news->image) {
                Storage::disk('public')->delete($news->image);
            }
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        $news->update($validated);

        return redirect()->back()->with('success', 'Actualité modifiée avec succès');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);
        
        if ($news->image) {
            Storage::disk('public')->delete($news->image);
        }
        
        $news->delete();

        return redirect()->back()->with('success', 'Actualité supprimée avec succès');
    }
}
