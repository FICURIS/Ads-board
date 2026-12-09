<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = \App\Models\Favorite::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('ads.favorites', ['favorites' => $favorites]);
    }

    public function toggle($adId)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        $favorite = Favorite::where('user_id', $user->id)
                            ->where('ad_id', $adId)
                            ->first();

        if ($favorite) {
            $favorite->delete();
            $message = 'Объявление удалено из избранного.';
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'ad_id' => $adId
            ]);
            $message = 'Объявление добавлено в избранное!';
        }

        return back()->with('success', $message);
    }
}