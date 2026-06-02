<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        return response()->json(['message' => 'Questions index not implemented'], 501);
    }

    public function store(Request $request)
    {
        return response()->json(['message' => 'Question store not implemented'], 501);
    }

    public function show($id)
    {
        return response()->json(['message' => 'Question show not implemented'], 501);
    }

    public function update(Request $request, $id)
    {
        return response()->json(['message' => 'Question update not implemented'], 501);
    }

    public function destroy($id)
    {
        return response()->json(['message' => 'Question delete not implemented'], 501);
    }

    public function import(Request $request)
    {
        return response()->json(['message' => 'Question import not implemented'], 501);
    }

    public function duplicate(Request $request, $id)
    {
        return response()->json(['message' => 'Question duplicate not implemented'], 501);
    }
}
