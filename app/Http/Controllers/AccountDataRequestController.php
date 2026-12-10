<?php

namespace App\Http\Controllers;

use App\Models\AccountDataRequest;
use Illuminate\Http\Request;

class AccountDataRequestController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'request_type' => ['required', 'in:access,correction,anonymization'],
            'details' => ['nullable', 'string', 'max:3000'],
        ]);
        $item = AccountDataRequest::create($data + ['user_id' => $request->user()->id]);
        return response()->json(['created' => true, 'id' => $item->id, 'status' => $item->status], 201);
    }
}
