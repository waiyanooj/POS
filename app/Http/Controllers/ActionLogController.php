<?php

namespace App\Http\Controllers;

use App\Models\ActionLog;
use Illuminate\Http\Request;

class ActionLogController extends Controller
{
    public function action(Request $request){
        ActionLog::updateOrCreate([
            'user_id' => $request->userId,
            'product_id' => $request->productId,
            'action' => 'view'
        ]);

        return to_route('user#productDetail',$request->productId);
    }
}
