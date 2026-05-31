<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class NoteController extends Controller
{
    private $supabaseUrl;
    private $supabaseKey;

    public function __construct()
    {
        $this->supabaseUrl = env('SUPABASE_URL');
        $this->supabaseKey = env('SUPABASE_KEY');
    }

   public function index()
{
    $response = Http::withHeaders([
        'apikey'        => $this->supabaseKey,
        'Authorization' => 'Bearer ' . $this->supabaseKey,
    ])->get($this->supabaseUrl . '/rest/v1/notepad?select=*&order=created_at.desc');

    $data = $response->json();
    $notes = is_array($data) ? $data : [];

    return view('note.index', compact('notes'));
}

public function apiIndex()
{
    $response = Http::withHeaders([
        'apikey'        => $this->supabaseKey,
        'Authorization' => 'Bearer ' . $this->supabaseKey,
    ])->get($this->supabaseUrl . '/rest/v1/notepad?select=*&order=created_at.desc');

    $data = $response->json();
    $notes = is_array($data) ? $data : [];

    return response()->json($notes);
}
}