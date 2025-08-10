<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
class BannerController extends Controller
{
    /**
     * Get the store banners.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $banners = Setting::whereIn('key', ['store_banner', 'store_banner_kedua'])->get()->keyBy('key');
        
        return response()->json([
            'success' => true,
            'data' => [
                'store_banner' => $banners->get('store_banner'),
                'store_banner_kedua' => $banners->get('store_banner_kedua'),
            ]
        ]);
    }
}

