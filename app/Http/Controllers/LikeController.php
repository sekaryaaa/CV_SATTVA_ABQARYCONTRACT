<?php

namespace App\Http\Controllers;

use App\Models\proyek;
use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request, $id)
{
    $ip = $request->ip();

    $like = Like::where('proyek_id', $id)
                ->where('ip_address', $ip)
                ->first();

    if ($like) {
        $like->delete();

        return response()->json([
            'liked' => false,
            'count' => Like::where('proyek_id', $id)->count()
        ]);
    }

    Like::create([
        'proyek_id' => $id,
        'ip_address' => $ip
    ]);

    return response()->json([
        'liked' => true,
        'count' => Like::where('proyek_id', $id)->count()
    ]);
}
}