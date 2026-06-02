<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return response()->json(['message' => 'Admin users index not implemented'], 501);
    }

    public function store(Request $request)
    {
        return response()->json(['message' => 'Admin user store not implemented'], 501);
    }

    public function show($id)
    {
        return response()->json(['message' => 'Admin user show not implemented'], 501);
    }

    public function update(Request $request, $id)
    {
        return response()->json(['message' => 'Admin user update not implemented'], 501);
    }

    public function destroy($id)
    {
        return response()->json(['message' => 'Admin user delete not implemented'], 501);
    }

    public function assignQuestionnaires(Request $request, $id)
    {
        return response()->json(['message' => 'Assign questionnaires not implemented'], 501);
    }

    public function setRetakePolicy(Request $request, $id)
    {
        return response()->json(['message' => 'Set retake policy not implemented'], 501);
    }

    public function auditLogs()
    {
        return response()->json(['message' => 'Audit logs not implemented'], 501);
    }
}
