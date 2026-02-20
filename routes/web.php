<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\OrangTuaController;
use App\Http\Controllers\KesehataanController;
use App\Http\Controllers\Akademik\{JenjangController, KelasController, MapelController, NilaiController, AbsensiSekolahController};
use App\Http\Controllers\Keuangan\{JenisTagihanController, TarifTagihanController, TagihanController, PembayaranController};

Route::get('/', function () {
    return view('welcome');
});

// Public Auth Routes (no auth required)
Route::post('/api/login', [AuthController::class, 'login'])->name('login');

// Auth-protected API routes (using simple token-based auth)
Route::middleware(['api_auth'])->group(function () {
    // Get current user
    Route::get('/api/me', [UserController::class, 'me'])->name('user.me');

    // Logout and refresh token
    Route::post('/api/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/api/refresh', [AuthController::class, 'refresh'])->name('refresh');

    // Admin routes - User management
    Route::middleware(['role:admin,kepala_sekolah'])->prefix('/api')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::post('/users/{user}/assign-role', [UserController::class, 'assignRole'])->name('users.assign-role');
        Route::get('/roles', [UserController::class, 'listRoles'])->name('roles.list');
    });

    // Akademik Routes
    Route::prefix('/api')->middleware(['permission:manage_kelas|manage_mapel|manage_nilai|manage_absensi'])->group(function () {
        // Jenjang
        Route::apiResource('jenjang', JenjangController::class)
            ->middleware('permission:manage_kelas');

        // Kelas
        Route::apiResource('kelas', KelasController::class)
            ->middleware('permission:manage_kelas');

        // Mapel
        Route::apiResource('mapel', MapelController::class)
            ->middleware('permission:manage_mapel');

        // Nilai
        Route::apiResource('nilai', NilaiController::class)
            ->middleware('permission:manage_nilai');
        Route::get('nilai/siswa/{siswaId}', [NilaiController::class, 'bySiswa'])
            ->middleware('permission:view_nilai')
            ->name('nilai.by-siswa');

        // Absensi Sekolah
        Route::apiResource('absensi', AbsensiSekolahController::class)
            ->middleware('permission:manage_absensi');
        Route::get('absensi/siswa/{siswaId}', [AbsensiSekolahController::class, 'bySiswa'])
            ->middleware('permission:view_absensi')
            ->name('absensi.by-siswa');
    });

    Route::middleware('role:siswa')->prefix('/api')->group(function () {
        Route::get('my-nilai', function (Request $request) {
            $siswa = $request->user()->siswa;
            if (!$siswa) {
                return response()->json(['error' => 'Not a student'], 403);
            }
            return response()->json([
                'message' => 'My grades',
                'data' => $siswa->nilai()->with('mapel', 'jenisNilai')->get(),
            ]);
        })->name('my.nilai');

        Route::get('my-absensi', function (Request $request) {
            $siswa = $request->user()->siswa;
            if (!$siswa) {
                return response()->json(['error' => 'Not a student'], 403);
            }
            return response()->json([
                'message' => 'My attendance',
                'data' => $siswa->absensi()->with('jadwalMengajar')->get(),
            ]);
        })->name('my.absensi');
    });

    // Keuangan Routes
    Route::prefix('/api')->middleware(['permission:manage_tagihan|manage_pembayaran'])->group(function () {
        // Jenis Tagihan
        Route::apiResource('jenis-tagihan', JenisTagihanController::class)
            ->middleware('permission:manage_tagihan');

        // Tarif Tagihan
        Route::apiResource('tarif-tagihan', TarifTagihanController::class)
            ->middleware('permission:manage_tagihan');

        // Tagihan
        Route::apiResource('tagihan', TagihanController::class)
            ->middleware('permission:manage_tagihan');
        Route::get('tagihan/subjek/{subjekId}', [TagihanController::class, 'bySubjek'])
            ->middleware('permission:view_tagihan')
            ->name('tagihan.by-subjek');

        // Pembayaran
        Route::apiResource('pembayaran', PembayaranController::class)
            ->middleware('permission:manage_pembayaran');
        Route::get('pembayaran/tagihan/{tagihanId}', [PembayaranController::class, 'byTagihan'])
            ->middleware('permission:view_pembayaran')
            ->name('pembayaran.by-tagihan');
    });

    // Users can view their related tagihan & pembayaran
    Route::middleware('role:siswa,santri,orang_tua')->prefix('/api')->group(function () {
        Route::get('my-tagihan', [TagihanController::class, 'bySubjek'])
            ->name('my.tagihan');
        Route::get('my-pembayaran', [PembayaranController::class, 'byTagihan'])
            ->name('my.pembayaran');
    });

    // Student, Santri, Teacher, Parent Management Routes
    Route::prefix('/api')->middleware(['permission:manage_siswa|manage_santri|manage_guru|manage_orang_tua|manage_kesehatan'])->group(function () {
        // Siswa
        Route::apiResource('siswa', SiswaController::class)
            ->middleware('permission:manage_siswa');
        Route::get('siswa/kelas/{kelasId}', [SiswaController::class, 'byKelas'])
            ->middleware('permission:view_siswa')
            ->name('siswa.by-kelas');
        Route::get('siswa/orang-tua/{orangTuaId}', [SiswaController::class, 'byOrangTua'])
            ->middleware('permission:view_siswa')
            ->name('siswa.by-orang-tua');

        // Santri
        Route::apiResource('santri', SantriController::class)
            ->middleware('permission:manage_santri');
        Route::get('santri/orang-tua/{orangTuaId}', [SantriController::class, 'byOrangTua'])
            ->middleware('permission:view_santri')
            ->name('santri.by-orang-tua');

        // Guru
        Route::apiResource('guru', GuruController::class)
            ->middleware('permission:manage_guru');
        Route::get('guru/{guru}/mapel', [GuruController::class, 'mapel'])
            ->middleware('permission:view_guru')
            ->name('guru.mapel');
        Route::get('guru/{guru}/jadwal', [GuruController::class, 'jadwal'])
            ->middleware('permission:view_guru')
            ->name('guru.jadwal');

        // Orang Tua
        Route::apiResource('orang-tua', OrangTuaController::class)
            ->parameter('orang-tua', 'orangTua')
            ->middleware('permission:manage_orang_tua');
        Route::get('orang-tua/{orangTua}/anak', [OrangTuaController::class, 'anak'])
            ->middleware('permission:view_orang_tua')
            ->name('orang-tua.anak');

        // Kesehatan
        Route::apiResource('kesehatan', KesehataanController::class)
            ->middleware('permission:manage_kesehatan');
        Route::get('kesehatan/santri/{santriId}', [KesehataanController::class, 'bySantri'])
            ->middleware('permission:view_kesehatan')
            ->name('kesehatan.by-santri');
    });

    // Students and Parents can view their own data
    Route::middleware('role:siswa,santri,orang_tua')->prefix('/api')->group(function () {
        Route::get('my-siswa', function (Request $request) {
            if ($request->user()->siswa) {
                return response()->json([
                    'message' => 'My student info',
                    'data' => $request->user()->siswa->load('kelas', 'orangTua'),
                ]);
            }
            return response()->json(['error' => 'Not a student'], 403);
        })->name('my.siswa');

        Route::get('my-santri', function (Request $request) {
            if ($request->user()->santri) {
                return response()->json([
                    'message' => 'My santri info',
                    'data' => $request->user()->santri->load('orangTua', 'kesehatan'),
                ]);
            }
            return response()->json(['error' => 'Not a santri'], 403);
        })->name('my.santri');
    });

    // Teachers can view their own data
    Route::middleware('role:guru')->prefix('/api')->group(function () {
        Route::get('my-guru', function (Request $request) {
            if ($request->user()->guru) {
                return response()->json([
                    'message' => 'My teacher info',
                    'data' => $request->user()->guru->load('mapel', 'jadwalMengajar'),
                ]);
            }
            return response()->json(['error' => 'Not a teacher'], 403);
        })->name('my.guru');
    });

    // Parents can view their children
    Route::middleware('role:orang_tua')->prefix('/api')->group(function () {
        Route::get('my-anak', function (Request $request) {
            if ($request->user()->orangTua) {
                return response()->json([
                    'message' => 'My children',
                    'data' => $request->user()->orangTua->load('siswa', 'santri'),
                ]);
            }
            return response()->json(['error' => 'Not a parent'], 403);
        })->name('my.anak');
    });
});
