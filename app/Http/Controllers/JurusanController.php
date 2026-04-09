<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = Auth::id();
        $jurusans = Jurusan::with('siswas')
            ->where('user_id', $userId)
            ->paginate(10);
        $mata_pelajarans = MataPelajaran::where('user_id', $userId)->get();
        $stats = [
            'total_jurusan' => Jurusan::where('user_id', $userId)->count(),
            'total_siswa' => Siswa::where('user_id', $userId)->count(),
            'aktif' => Jurusan::where('user_id', $userId)->where('is_active', true)->count(),
            'mata_pelajaran' => MataPelajaran::where('user_id', $userId)->count(),
        ];

        return view('jurusans.index', compact('jurusans', 'mata_pelajarans', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mata_pelajarans = MataPelajaran::where('user_id', Auth::id())->get();
        return view('jurusans.create', compact('mata_pelajarans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $userId = Auth::id();
        $validated = $request->validate([
            'nama_jurusan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('jurusans', 'nama_jurusan')->where('user_id', $userId),
            ],
            'deskripsi' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['user_id'] = $userId;
        Jurusan::create($validated);

        return redirect()->route('jurusans.index')->with('success', 'Jurusan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Jurusan $jurusan)
    {
        abort_unless($jurusan->user_id === Auth::id(), 404);
        if (request()->expectsJson() || request()->header('Accept') === 'application/json') {
            return view('jurusans.modal-show', compact('jurusan'))->render();
        }
        return view('jurusans.show', compact('jurusan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jurusan $jurusan)
    {
        abort_unless($jurusan->user_id === Auth::id(), 404);
        $mata_pelajarans = MataPelajaran::where('user_id', Auth::id())->get();

        if (request()->expectsJson() || request()->header('Accept') === 'application/json') {
            return view('jurusans.modal-edit', compact('jurusan', 'mata_pelajarans'))->render();
        }
        return view('jurusans.edit', compact('jurusan', 'mata_pelajarans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jurusan $jurusan)
    {
        abort_unless($jurusan->user_id === Auth::id(), 404);
        $userId = Auth::id();
        $validated = $request->validate([
            'nama_jurusan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('jurusans', 'nama_jurusan')
                    ->where('user_id', $userId)
                    ->ignore($jurusan->id),
            ],
            'deskripsi' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $jurusan->update($validated);

        return redirect()->route('jurusans.index')->with('success', 'Jurusan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jurusan $jurusan)
    {
        abort_unless($jurusan->user_id === Auth::id(), 404);
        $jurusan->delete();
        return redirect()->route('jurusans.index')->with('success', 'Jurusan berhasil dihapus.');
    }
}
