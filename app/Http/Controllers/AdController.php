<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ad;
use App\Models\AdImage;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdController extends Controller
{
    public function index(Request $request)
    {
        $query = Ad::where('status_id', 2);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', '%' . $search . '%')
                ->orWhere('description', 'LIKE', '%' . $search . '%');
            });
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        if ($request->has('address') && $request->address != '') {
            $query->where('address', 'LIKE', '%' . $request->address . '%');
        }

        $ads = $query->orderBy('created_at', 'desc')->paginate(12);
        $ads->appends($request->all());

        $categories = Category::all();

        return view('ads.index', ['ads' => $ads, 'categories' => $categories]);
    }

    public function show($id) 
    {
        $ad = Ad::findOrFail($id);

        if ($ad->status_id != 2) {
            if (!Auth::check() || (Auth::id() != $ad->user_id && Auth::user()->role_id < 2)){
                abort(404);
            }
        }
        return view('ads.show', ['ad' => $ad]);
    }

    public function create()
    {
        $categories = Category::all();
        return view('ads.create', ['categories' => $categories]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'price' => 'nullable|numeric',
            'address' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

            $ad = new Ad();
            $ad->user_id = Auth::id();
            $ad->category_id = $request->category_id;
            $ad->status_id = 1;
            $ad->title = $request->title;
            $ad->description = $request->description;
            
            if ($request->has('is_negotiable')) {
                $ad->price = 0;
            } else {
                $ad->price = $request->price ?? 0;
            }

            $ad->address = $request->address;
            $ad->save();

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('ads', 'public');

                $image = new AdImage();
                $image->ad_id = $ad->id;
                $image->file_path = $path;
                $image->save();
            }
        }

        return redirect('/my-ads')->with('success', 'Объявление создано!');
    }

    public function edit($id)
    {
        $ad = Ad::findOrFail($id);

        if (Auth::id() != $ad->user_id && Auth::user()->role_id < 2) {
            abort(403);
        }

        $categories = Category::all();
        return view('ads.edit', ['ad' => $ad, 'categories' => $categories]);
    }

    public function update(Request $request, $id)
    {
        $ad = Ad::findOrFail($id);

        if (Auth::id() != $ad->user_id && Auth::user()->role_id < 2) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'price' => 'nullable|numeric|min:0',
            'address' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $ad->title = $request->title;
        $ad->description = $request->description;
        $ad->price = $request->price ?? 0;
        $ad->address = $request->address;
        $ad->category_id = $request->category_id;

        if (Auth::user()->role_id < 2) {
            $ad->status_id = 1;
        }

        $ad->save();

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('ads', 'public');
                $image = new AdImage();
                $image->ad_id = $ad->id;
                $image->file_path = $path;
                $image->save();
            }
        }

        return redirect('/my-ads')->with('success', 'Объявление обновлено!');
    }

    public function destroy($id)
    {
        $ad = Ad::findOrFail($id);

        if (Auth::id() != $ad->user_id && Auth::user()->role_id < 2) {
            abort(403);
        }

        foreach ($ad->images as $image) {
            Storage::disk('public')->delete($image->file_path);
        }

        $ad->delete();

        return redirect('/my-ads')->with('success', 'Объявление удалено!');
    }

    public function myAds()
    {
        $ads = Ad::where('user_id', Auth::id())->orderBy('created_at', 'desc')->paginate(10);
        
        return view('ads.my_ads', ['ads' => $ads]); 
    }

    public function deleteImage($id)
    {
        $image = AdImage::findOrFail($id);

        if (Auth::id() != $image->ad->user_id && Auth::user()->role_id < 2) {
            abort(403);
        }

        Storage::disk('public')->delete($image->file_path);
        $image->delete();

        return back()->with('success', 'Фото удалено.');
    }
}