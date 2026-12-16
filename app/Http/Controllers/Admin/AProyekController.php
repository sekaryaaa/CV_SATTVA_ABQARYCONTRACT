<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\proyek;
use App\Models\karyawan;
use App\Models\ProyekGaleri;
use App\Models\proyekdetail;

class AProyekController extends Controller
{
    /**
     * Menampilkan semua daftar proyek di halaman admin index.
     */
    public function index()
    {
        $proyek = proyek::with(['detail', 'galeri', 'karyawan'])->orderBy('created_at', 'desc')->get();

        $totalProyek = proyek::count();
        $totalKonstruksi = proyek::where('kategoriproyek', 'Kontruksi')->count();
        $totalDesain = proyek::where('kategoriproyek', 'Desain Arsitektur')->count();
        $totalSelesai = proyek::whereIn('status', ['Selesai Dokumen', 'Serah Terima Kunci', 'selesai'])->count();

        return view('admin.proyek.index', compact('proyek', 'totalProyek', 'totalKonstruksi', 'totalDesain', 'totalSelesai'));
    }

    /**
     * Membuka halaman form tambah proyek baru.
     */
    public function create()
    {
        $karyawan = karyawan::all();
        return view('admin.proyek.create', compact('karyawan'));
    }

    /**
     * Memproses penyimpanan seluruh data proyek, detail, media, dan tim ahli.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Data secara Ketat
        $request->validate([
            'namaproyek'         => 'required|string|max:255',
            'kategoriproyek'     => 'required|string',
            'jenisproyek'        => 'required|string',
            'lokasi'             => 'required|string',
            'klien'              => 'required|string',
            'tanggalmulai'       => 'required|date',
            'tanggalselesai'     => 'required|date',
            'status'             => 'required|string',
            'deskripsi'          => 'required|string',
            'gambarproyek'       => 'required|image|mimes:jpeg,png,jpg,svg|max:2048',
            'video'              => 'nullable|mimes:mp4,mov,avi,wmv|max:51200',
            'foto_galeri.*'      => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'detail_galeri.*'    => 'nullable|string', // Validasi input teks detail foto galeri
            'karyawan_ids'       => 'nullable|array',

            // Validasi Spek Detail
            'style'              => 'nullable|string',
            'ukuran_tanah'       => 'nullable|string',
            'luas_bangunan'      => 'nullable|string',
            'jumlah_kamar_tidur' => 'nullable|integer|min:0',
            'jumlah_kamar_mandi' => 'nullable|integer|min:0',
            'jumlah_powder_room' => 'nullable|integer|min:0',
            'jumlah_maid_room'   => 'nullable|integer|min:0',
            'jumlah_mobil'       => 'nullable|integer|min:0',
            'jumlah_lantai'      => 'nullable|integer|min:0',
            'keterangan_lain'    => 'nullable|string',

            // Spek Infrastruktur Umum
            'daya_listrik'       => 'nullable|string',
            'sumber_air'         => 'nullable|string',
            'material_utama'     => 'nullable|string',
        ]);

        // 2. Memulai DB Transaction
        DB::transaction(function () use ($request) {

            // [PROSES A] Upload File Cover Utama Proyek
            $gambarproyekPath = $request->file('gambarproyek')->store('gambarproyek', 'public');

            // [PROSES B] Upload File Video Proyek
            $videoPath = null;
            if ($request->hasFile('video')) {
                $videoPath = $request->file('video')->store('videos', 'public');
            }

            // Hitung persentase secara otomatis berdasarkan kategori dan status
            $persentase = 0;
            if ($request->status === 'Proyek Mandek / Stagnan') {
                $persentase = 0;
            } else {
                if ($request->kategoriproyek === 'Desain Arsitektur') {
                    $persentase = match ($request->status) {
                        'Konsep & Layout' => 20,
                        '3D Render & Modeling' => 50,
                        'Gambar Teknis DED & RAB' => 80,
                        'Selesai Dokumen' => 100,
                        default => 0,
                    };
                } elseif ($request->kategoriproyek === 'Kontruksi') {
                    $persentase = match ($request->status) {
                        'Pematangan Lahan & Fondasi' => 20,
                        'Struktur Utama Bangunan' => 50,
                        'Finishing & Utilitas' => 80,
                        'Serah Terima Kunci' => 100,
                        default => 0,
                    };
                }
            }

            // [PROSES C] Simpan Data ke Tabel Induk 'proyek'
            $proyekData = proyek::create([
                'namaproyek'     => $request->namaproyek,
                'kategoriproyek' => $request->kategoriproyek,
                'jenisproyek'    => $request->jenisproyek,
                'lokasi'         => $request->lokasi,
                'klien'          => $request->klien,
                'tanggalmulai'   => $request->tanggalmulai,
                'tanggalselesai' => $request->tanggalselesai,
                'status'         => $request->status,
                'persentase'     => $persentase,
                'deskripsi'      => $request->deskripsi,
                'gambarproyek'   => $gambarproyekPath,
                'video'          => $videoPath,
            ]);

            // [PROSES D] Simpan Data Spesifikasi ke Tabel Anak 'proyek_detail'
            $primaryKey = $proyekData->id ?? $proyekData->proyek_id;

            proyekdetail::create([
                'proyek_id'           => $primaryKey,
                'style'               => $request->style,
                'ukuran_tanah'        => $request->ukuran_tanah,
                'luas_bangunan'       => $request->jenisproyek === 'Taman' ? null : $request->luas_bangunan,
                'jumlah_kamar_tidur'  => $request->jenisproyek === 'Rumah' ? $request->jumlah_kamar_tidur : null,
                'jumlah_kamar_mandi'  => $request->jenisproyek === 'Rumah' ? $request->jumlah_kamar_mandi : null,
                'jumlah_powder_room'  => $request->jenisproyek === 'Rumah' ? $request->jumlah_powder_room : null,
                'jumlah_maid_room'    => $request->jenisproyek === 'Rumah' ? $request->jumlah_maid_room : null,
                'jumlah_mobil'        => $request->jenisproyek === 'Rumah' ? $request->jumlah_mobil : null,
                'jumlah_lantai'       => $request->jenisproyek === 'Taman' ? null : $request->jumlah_lantai,
                'keterangan_lain'     => $request->keterangan_lain,
                'daya_listrik'        => $request->daya_listrik,
                'sumber_air'          => $request->sumber_air,
                'material_utama'      => $request->material_utama,
            ]);

            // [PROSES E] Looping Multi-Upload Foto + Detail Keterangannya
            if ($request->hasFile('foto_galeri')) {
                $keteranganGaleri = $request->input('detail_galeri', []);

                foreach ($request->file('foto_galeri') as $index => $foto) {
                    $pathFoto = $foto->store('proyek_galeri', 'public');

                    // Ambil detail teks sesuai urutan/index foto yang diupload
                    $keteranganFoto = $keteranganGaleri[$index] ?? null;

                    ProyekGaleri::create([
                        'proyek_id'  => $primaryKey,
                        'foto'       => $pathFoto,
                        'keterangan' => $keteranganFoto // Menyimpan detail/keterangan foto
                    ]);
                }
            }

            // [PROSES F] Sinkronisasi Hubungan Many-to-Many Tim Karyawan
            if ($request->has('karyawan_ids')) {
                $karyawanIds = array_filter($request->karyawan_ids);
                if (!empty($karyawanIds)) {
                    $proyekData->karyawan()->sync($karyawanIds);
                }
            }
        });

        // 3. Kembalikan ke index jika sukses besar
        return redirect()->route('proyek.index')
            ->with('success', 'Mahakarya Proyek Baru Berhasil Dirilis!');
    }

    /**
     * Menampilkan form edit data proyek.
     */
    public function edit($id)
    {
        $proyek = proyek::with(['detail', 'galeri', 'karyawan'])->findOrFail($id);
        $karyawan = karyawan::all();
        return view('admin.proyek.edit', compact('proyek', 'karyawan'));
    }

    /**
     * Memproses pembaruan data proyek (Update).
     */
    public function update(Request $request, $id)
    {
        $proyek = proyek::with(['detail', 'galeri', 'karyawan'])->findOrFail($id);

        $request->validate([
            'namaproyek'         => 'required|string|max:255',
            'kategoriproyek'     => 'required|string',
            'jenisproyek'        => 'required|string',
            'lokasi'             => 'required|string',
            'klien'              => 'required|string',
            'tanggalmulai'       => 'required|date',
            'tanggalselesai'     => 'required|date',
            'status'             => 'required|string',
            'deskripsi'          => 'required|string',
            'gambarproyek'       => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'video'              => 'nullable|mimes:mp4,mov,avi,wmv|max:51200',
            'foto_galeri.*'      => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'detail_galeri.*'    => 'nullable|string',
            'karyawan_ids'       => 'nullable|array',

            // Validasi Detail Spek
            'style'              => 'nullable|string',
            'ukuran_tanah'       => 'nullable|string',
            'luas_bangunan'      => 'nullable|string',
            'jumlah_kamar_tidur' => 'nullable|integer|min:0',
            'jumlah_kamar_mandi' => 'nullable|integer|min:0',
            'jumlah_powder_room' => 'nullable|integer|min:0',
            'jumlah_maid_room'   => 'nullable|integer|min:0',
            'jumlah_mobil'       => 'nullable|integer|min:0',
            'jumlah_lantai'      => 'nullable|integer|min:0',
            'keterangan_lain'    => 'nullable|string',

            // Spek Infrastruktur Umum
            'daya_listrik'       => 'nullable|string',
            'sumber_air'         => 'nullable|string',
            'material_utama'     => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $proyek) {
            // [PROSES A] File Cover Utama
            $gambarproyekPath = $proyek->gambarproyek;
            if ($request->hasFile('gambarproyek')) {
                if ($proyek->gambarproyek && Storage::disk('public')->exists($proyek->gambarproyek)) {
                    Storage::disk('public')->delete($proyek->gambarproyek);
                }
                $gambarproyekPath = $request->file('gambarproyek')->store('gambarproyek', 'public');
            }

            // [PROSES B] File Video
            $videoPath = $proyek->video;
            if ($request->hasFile('video')) {
                if ($proyek->video && Storage::disk('public')->exists($proyek->video)) {
                    Storage::disk('public')->delete($proyek->video);
                }
                $videoPath = $request->file('video')->store('videos', 'public');
            }

            // Hitung persentase secara otomatis berdasarkan kategori dan status
            $persentase = 0;
            if ($request->status === 'Proyek Mandek / Stagnan') {
                $persentase = $proyek->persentase;
            } else {
                if ($request->kategoriproyek === 'Desain Arsitektur') {
                    $persentase = match ($request->status) {
                        'Konsep & Layout' => 20,
                        '3D Render & Modeling' => 50,
                        'Gambar Teknis DED & RAB' => 80,
                        'Selesai Dokumen' => 100,
                        default => 0,
                    };
                } elseif ($request->kategoriproyek === 'Kontruksi') {
                    $persentase = match ($request->status) {
                        'Pematangan Lahan & Fondasi' => 20,
                        'Struktur Utama Bangunan' => 50,
                        'Finishing & Utilitas' => 80,
                        'Serah Terima Kunci' => 100,
                        default => 0,
                    };
                }
            }

            // [PROSES C] Update data proyek
            $proyek->update([
                'namaproyek'     => $request->namaproyek,
                'kategoriproyek' => $request->kategoriproyek,
                'jenisproyek'    => $request->jenisproyek,
                'lokasi'         => $request->lokasi,
                'klien'          => $request->klien,
                'tanggalmulai'   => $request->tanggalmulai,
                'tanggalselesai' => $request->tanggalselesai,
                'status'         => $request->status,
                'persentase'     => $persentase,
                'deskripsi'      => $request->deskripsi,
                'gambarproyek'   => $gambarproyekPath,
                'video'          => $videoPath,
            ]);

            // [PROSES D] Update / Create data spesifikasi proyek detail
            $detailData = [
                'style'               => $request->style,
                'ukuran_tanah'        => $request->ukuran_tanah,
                'luas_bangunan'       => $request->jenisproyek === 'Taman' ? null : $request->luas_bangunan,
                'jumlah_kamar_tidur'  => $request->jenisproyek === 'Rumah' ? $request->jumlah_kamar_tidur : null,
                'jumlah_kamar_mandi'  => $request->jenisproyek === 'Rumah' ? $request->jumlah_kamar_mandi : null,
                'jumlah_powder_room'  => $request->jenisproyek === 'Rumah' ? $request->jumlah_powder_room : null,
                'jumlah_maid_room'    => $request->jenisproyek === 'Rumah' ? $request->jumlah_maid_room : null,
                'jumlah_mobil'        => $request->jenisproyek === 'Rumah' ? $request->jumlah_mobil : null,
                'jumlah_lantai'       => $request->jenisproyek === 'Taman' ? null : $request->jumlah_lantai,
                'keterangan_lain'     => $request->keterangan_lain,
                'daya_listrik'        => $request->daya_listrik,
                'sumber_air'          => $request->sumber_air,
                'material_utama'      => $request->material_utama,
            ];

            if ($proyek->detail) {
                $proyek->detail->update($detailData);
            } else {
                $detailData['proyek_id'] = $proyek->proyek_id;
                proyekdetail::create($detailData);
            }

            // [PROSES E] Update Galeri Eksis
            if ($request->has('galeri_id')) {
                $galeriIds = $request->input('galeri_id');
                $detailGaleriUpdate = $request->input('detail_galeri_update', []);
                $fotoGaleriUpdate = $request->file('foto_galeri_update', []);

                foreach ($galeriIds as $gId) {
                    $galeriItem = ProyekGaleri::find($gId);
                    if ($galeriItem) {
                        $fotoPath = $galeriItem->foto;
                        if (isset($fotoGaleriUpdate[$gId])) {
                            if (Storage::disk('public')->exists($galeriItem->foto)) {
                                Storage::disk('public')->delete($galeriItem->foto);
                            }
                            $fotoPath = $fotoGaleriUpdate[$gId]->store('proyek_galeri', 'public');
                        }

                        $galeriItem->update([
                            'foto'       => $fotoPath,
                            'keterangan' => $detailGaleriUpdate[$gId] ?? null
                        ]);
                    }
                }
            }

            // Hapus Galeri terpilih
            if ($request->has('deleted_galeri_ids')) {
                foreach ($request->input('deleted_galeri_ids') as $delId) {
                    $galeriItem = ProyekGaleri::find($delId);
                    if ($galeriItem) {
                        if (Storage::disk('public')->exists($galeriItem->foto)) {
                            Storage::disk('public')->delete($galeriItem->foto);
                        }
                        $galeriItem->delete();
                    }
                }
            }

            // Tambah Galeri Baru
            if ($request->hasFile('foto_galeri')) {
                $keteranganGaleri = $request->input('detail_galeri', []);
                foreach ($request->file('foto_galeri') as $index => $foto) {
                    $pathFoto = $foto->store('proyek_galeri', 'public');
                    $keteranganFoto = $keteranganGaleri[$index] ?? null;

                    ProyekGaleri::create([
                        'proyek_id'  => $proyek->proyek_id,
                        'foto'       => $pathFoto,
                        'keterangan' => $keteranganFoto
                    ]);
                }
            }

            // [PROSES F] Sinkronisasi Karyawan
            $karyawanIds = $request->input('karyawan_ids', []);
            $proyek->karyawan()->sync(array_filter($karyawanIds));
        });

        return redirect()->route('proyek.index')
            ->with('success', 'Mahakarya Informasi Proyek Berhasil Diperbarui!');
    }

    /**
     * Menghapus proyek secara permanen (Clean Cascade Delete).
     */
    public function destroy($id)
    {
        $proyek = proyek::findOrFail($id);

        if ($proyek->gambarproyek && Storage::disk('public')->exists($proyek->gambarproyek)) {
            Storage::disk('public')->delete($proyek->gambarproyek);
        }

        if ($proyek->video && Storage::disk('public')->exists($proyek->video)) {
            Storage::disk('public')->delete($proyek->video);
        }

        $galeriFoto = ProyekGaleri::where('proyek_id', $id)->get();
        foreach ($galeriFoto as $g) {
            if (Storage::disk('public')->exists($g->foto)) {
                Storage::disk('public')->delete($g->foto);
            }
        }

        $idKomentar = $proyek->komen()->pluck('komen_id');
        if ($idKomentar->isNotEmpty()) {
            DB::table('komen_admin')->whereIn('komen_id', $idKomentar)->delete();
            DB::table('komen')->whereIn('komen_id', $idKomentar)->delete();
        }

        $proyek->delete();

        return redirect()->route('proyek.index')
            ->with('success', 'Seluruh rangkaian data mega proyek berhasil dibersihkan dari server!');
    }

    public function grafik()
    {
        // Data kategori proyek
        $dataGrafik = proyek::select(
            'kategoriproyek',
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('kategoriproyek')
            ->get();


        // Total seluruh proyek
        $totalproyek = proyek::count();


        // Proyek selesai
        $proyekSelesai = proyek::whereIn('status', [
            'Selesai Dokumen',
            'Serah Terima Kunci',
            'selesai'
        ])->count();


        // Proyek sedang berjalan
        $sedangBerjalan = proyek::whereIn('status', [
            '3D Render & Modeling',
            'Gambar Teknis DED & RAB',
            'Pematangan Lahan & Fondasi',
            'Struktur Utama Bangunan',
            'Finishing & Utilitas',
            'sedang berjalan'
        ])->count();


        // Proyek perencanaan
        $proyekPerencanaan = proyek::whereIn('status', [
            'Konsep & Layout',
            'perencanaan'
        ])->count();


        // Proyek mandek
        $proyekMandek = proyek::whereIn('status', [
            'Proyek Mandek / Stagnan',
            'mandek'
        ])->count();


        return view('admin.proyek.grafik', compact(
            'dataGrafik',
            'totalproyek',
            'proyekSelesai',
            'sedangBerjalan',
            'proyekPerencanaan',
            'proyekMandek'
        ));
    }
}
