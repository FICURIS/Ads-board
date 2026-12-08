<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;

class ModerationController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check() || Auth::user()->role_id < 2) {
            abort(403, 'Доступ запрещен. Вы не являетесь модератором.');
        }

        $query = Ad::where('status_id', 1);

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

        if ($request->has('sort') && $request->sort == 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $ads = $query->paginate(10);
        $ads->appends($request->all());

        $categories = Category::all();

        return view('admin.moderation.index', ['ads' => $ads, 'categories' => $categories]);
    }

    public function approve($id)
    {
        if (!Auth::check() || Auth::user()->role_id < 2) {
            abort(403);
        }

        $ad = Ad::findOrFail($id);
        $ad->status_id = 2;
        $ad->save();

        return back()->with('success', 'Объявление одобрено!');
    }

    public function reject($id)
    {
        if (!Auth::check() || Auth::user()->role_id < 2) {
            abort(403);
        }

        $ad = Ad::findOrFail($id);
        $ad->status_id = 3;
        $ad->save();

        return back()->with('success', 'Объявление отклонено.');
    }
}