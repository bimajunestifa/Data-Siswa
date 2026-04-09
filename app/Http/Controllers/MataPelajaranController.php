<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\Jurusan;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $mata_pelajarans = MataPelajaran::with('jurusan')
            ->where('user_id', $userId)
            ->paginate(10);
        $jurusans = Jurusan::where('user_id', $userId)->get();
        $stats = [
            'total_mata_pelajaran' => MataPelajaran::where('user_id', $userId)->count(),
            'total_siswa' => Siswa::where('user_id', $userId)->count(),
            'total_jurusan' => Jurusan::where('user_id', $userId)->count(),
            'total_jam' => MataPelajaran::where('user_id', $userId)->sum('jam_pelajaran'),
        ];
        
        return view('mata_pelajarans.index', compact('mata_pelajarans', 'jurusans', 'stats'));
    }

    public function create()
    {
        return redirect()->route('mata_pelajarans.index');
    }

    public function store(Request $request)
    {
        $userId = Auth::id();
        $validated = $request->validate([
            'nama_pelajaran' => 'required|string|max:255',
            'nama_guru' => 'required|string|max:255',
            'jurusan_id' => [
                'required',
                Rule::exists('jurusans', 'id')->where('user_id', $userId),
            ],
            'jam_pelajaran' => 'required|integer|min:1',
        ]);

        $validated['user_id'] = $userId;
        MataPelajaran::create($validated);

        return redirect()->route('mata_pelajarans.index')
                        ->with('success', 'Mata Pelajaran berhasil ditambahkan!');
    }

    public function show(MataPelajaran $mata_pelajaran)
    {
        abort_unless($mata_pelajaran->user_id === Auth::id(), 404);
        return view('mata_pelajarans.show', compact('mata_pelajaran'));
    }

    public function edit(MataPelajaran $mata_pelajaran)
    {
        abort_unless($mata_pelajaran->user_id === Auth::id(), 404);
        $jurusans = Jurusan::where('user_id', Auth::id())->get();

        return view('mata_pelajarans.edit', compact('mata_pelajaran', 'jurusans'));
    }

    public function update(Request $request, MataPelajaran $mata_pelajaran)
    {
        abort_unless($mata_pelajaran->user_id === Auth::id(), 404);
        $userId = Auth::id();
        $validated = $request->validate([
            'nama_pelajaran' => 'required|string|max:255',
            'nama_guru' => 'required|string|max:255',
            'jurusan_id' => [
                'required',
                Rule::exists('jurusans', 'id')->where('user_id', $userId),
            ],
            'jam_pelajaran' => 'required|integer|min:1',
        ]);

        $mata_pelajaran->update($validated);

        return redirect()->route('mata_pelajarans.index')
                        ->with('success', 'Mata Pelajaran berhasil diperbarui!');
    }

    public function destroy(MataPelajaran $mata_pelajaran)
    {
        abort_unless($mata_pelajaran->user_id === Auth::id(), 404);
        $mata_pelajaran->delete();

        return redirect()->route('mata_pelajarans.index')
                        ->with('success', 'Mata Pelajaran berhasil dihapus!');
    }
}
