<?php

namespace App\Http\Controllers;

use App\Models\upload;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $path = $request->file('file')->store('uploads', 'public');

        upload::create([
            'filename' => $request->file('file')->getClientOriginalName(),
            'filepath' => $path,
        ]);

        return response()->json(['message' => 'File uploaded successfully'], 201);
    }
}
