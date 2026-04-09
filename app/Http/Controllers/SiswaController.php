<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $query = Siswa::where('user_id', $userId);

        $siswas = $query->with(['jurusan', 'mataPelajarans'])->paginate(10);
        $jurusans = Jurusan::where('user_id', $userId)->get();
        $mata_pelajarans = MataPelajaran::where('user_id', $userId)->get();
        $stats = [
            'total_siswa' => Siswa::where('user_id', $userId)->count(),
            'laki_laki' => Siswa::where('user_id', $userId)->where('jenis_kelamin', 'Laki Laki')->count(),
            'perempuan' => Siswa::where('user_id', $userId)->where('jenis_kelamin', 'Perempuan')->count(),
            'jurusan' => Jurusan::where('user_id', $userId)->count(),
        ];

        return view('siswas.index', compact(
            'siswas',
            'jurusans',
            'mata_pelajarans',
            'stats'
        ));
    }

    public function create()
    {
        return redirect()->route('siswas.index');
    }

    public function store(Request $request)
    {
        $userId = Auth::id();
        $validated = $request->validate([
            'nis' => [
                'required',
                'string',
                'max:20',
                Rule::unique('siswas', 'nis')->where('user_id', $userId),
            ],
            'nama' => 'required|string|max:255',
            'jurusan_id' => [
                'required',
                Rule::exists('jurusans', 'id')->where('user_id', $userId),
            ],
            'no_telepon' => 'required|string|max:15',
            'jenis_kelamin' => 'required|in:Laki Laki,Perempuan',
            'mata_pelajaran_ids' => 'nullable|array',
            'mata_pelajaran_ids.*' => [
                Rule::exists('mata_pelajarans', 'id')->where('user_id', $userId),
            ],
        ]);

        $siswa = Siswa::create([
            'user_id' => $userId,
            'nis' => $validated['nis'],
            'nama' => $validated['nama'],
            'jurusan_id' => $validated['jurusan_id'],
            'no_telepon' => $validated['no_telepon'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
        ]);

        if ($request->has('mata_pelajaran_ids')) {
            $siswa->mataPelajarans()->sync($request->mata_pelajaran_ids);
        }

        return redirect()->route('siswas.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa)
    {
        abort_unless($siswa->user_id === Auth::id(), 404);
        return view('siswas.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        abort_unless($siswa->user_id === Auth::id(), 404);
        $userId = Auth::id();
        $jurusans = Jurusan::where('user_id', $userId)->get();
        $mata_pelajarans = MataPelajaran::where('user_id', $userId)->get();

        return view('siswas.edit', compact('siswa', 'jurusans', 'mata_pelajarans'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        abort_unless($siswa->user_id === Auth::id(), 404);
        $userId = Auth::id();
        $validated = $request->validate([
            'nis' => [
                'required',
                'string',
                'max:20',
                Rule::unique('siswas', 'nis')
                    ->where('user_id', $userId)
                    ->ignore($siswa->id),
            ],
            'nama' => 'required|string|max:255',
            'jurusan_id' => [
                'required',
                Rule::exists('jurusans', 'id')->where('user_id', $userId),
            ],
            'no_telepon' => 'required|string|max:15',
            'jenis_kelamin' => 'required|in:Laki Laki,Perempuan',
            'mata_pelajaran_ids' => 'nullable|array',
            'mata_pelajaran_ids.*' => [
                Rule::exists('mata_pelajarans', 'id')->where('user_id', $userId),
            ],
        ]);

        $siswa->update([
            'nis' => $validated['nis'],
            'nama' => $validated['nama'],
            'jurusan_id' => $validated['jurusan_id'],
            'no_telepon' => $validated['no_telepon'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
        ]);

        $siswa->mataPelajarans()->sync($request->mata_pelajaran_ids ?? []);

        return redirect()->route('siswas.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        abort_unless($siswa->user_id === Auth::id(), 404);
        $siswa->delete();
        return redirect()->route('siswas.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
