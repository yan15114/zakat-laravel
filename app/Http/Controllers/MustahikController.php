<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Mustahik;

class MustahikController extends Controller
{
    public function create()
    {
        return view('mustahik.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'nullable|string|max:255',
            'pendapatan' => 'required|numeric|min:0',
            'tanggungan' => 'required|integer|min:0',
            'rumah' => 'required|integer|in:1,2,3',
            'pekerjaan' => 'required|integer|in:0,1',
        ]);

        // Call ML API
        try {
            $resp = Http::timeout(10)->post('http://127.0.0.1:8000/predict', [
                'pendapatan' => (float) $data['pendapatan'],
                'tanggungan' => (int) $data['tanggungan'],
                'rumah' => (int) $data['rumah'],
                'pekerjaan' => (int) $data['pekerjaan'],
            ]);
        } catch (\Exception $e) {
            // Jika API gagal, simpan data tanpa prediksi
            $must = Mustahik::create($data);
            return redirect()->route('mustahik.show', $must->id)
                ->with('error', 'Gagal koneksi ke ML API: '.$e->getMessage());
        }

        if ($resp->successful()) {
            $json = $resp->json();
            $data['pred'] = $json['pred'] ?? null;
            $data['confidence'] = isset($json['confidence']) ? round($json['confidence'], 3) : null;
            $data['label'] = $json['label'] ?? null;
        } else {
            $data['pred'] = null;
            $data['confidence'] = null;
            $data['label'] = 'error_api';
        }

        $must = Mustahik::create($data);
        return redirect()->route('mustahik.show', $must->id);
    }

    // index: ranking otomatis
    public function index()
    {
        // Urut: pred desc (1 dulu), confidence desc, tanggungan desc
        $list = Mustahik::orderByDesc('pred')
                        ->orderByDesc('confidence')
                        ->orderByDesc('tanggungan')
                        ->paginate(20);
        return view('mustahik.index', compact('list'));
    }

    public function show($id)
    {
        $m = Mustahik::findOrFail($id);
        return view('mustahik.show', compact('m'));
    }
}
