<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExaminerController extends Controller
{
    public function index()
    {
        return response()->json(['message' => 'Examiner questionnaires index not implemented'], 501);
    }

    public function store(Request $request)
    {
        return response()->json(['message' => 'Examiner questionnaire store not implemented'], 501);
    }

    public function show($id)
    {
        return response()->json(['message' => 'Examiner questionnaire show not implemented'], 501);
    }

    public function update(Request $request, $id)
    {
        return response()->json(['message' => 'Examiner questionnaire update not implemented'], 501);
    }

    public function destroy($id)
    {
        return response()->json(['message' => 'Examiner questionnaire delete not implemented'], 501);
    }

    public function publish(Request $request, $id)
    {
        return response()->json(['message' => 'Publish questionnaire not implemented'], 501);
    }

    public function archive(Request $request, $id)
    {
        return response()->json(['message' => 'Archive questionnaire not implemented'], 501);
    }
}
