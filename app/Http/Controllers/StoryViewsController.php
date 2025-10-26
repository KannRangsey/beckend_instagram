<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StoreViewsModel;
class StoryViewsController extends Controller
{
    //
    public function showall() {
        $views = StoreViewsModel::all();
        return response()->json([
            'views' => $views,
        ]);
    }
}
