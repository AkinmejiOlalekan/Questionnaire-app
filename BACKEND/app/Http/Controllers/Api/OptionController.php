<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OptionController extends Controller
{
    public function index($questionId)
    {
        return response()->json(['message' => 'Options index not implemented'], 501);
    }

    public function store(Request $request, $questionId)
    {
        return response()->json(['message' => 'Option store not implemented'], 501);
    }

    public function update(Request $request, $id)
    {
        return response()->json(['message' => 'Option update not implemented'], 501);
    }

    public function destroy($id)
    {
        return response()->json(['message' => 'Option delete not implemented'], 501);
    }
}
