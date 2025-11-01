<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckPengujiAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Cek apakah pengguna adalah penguji
        if (!$user->hasRole('penguji')) {
            abort(403, 'Akses hanya untuk penguji.');
        }

        // Ambil parameter penting dari route atau query
        $kelasId = $request->route('kelas');    // misal: /penguji/nilai/kelas/{kelas}/mapel/{mapel}
        $mapelId = $request->route('mapel');
        // $periodeId = session('periode_aktif_id'); // atau bisa dari $request
        $periodeId = session('periode_aktif_id') ?? \DB::table('periodes')->where('is_active', 1)->value('id');


        // Cek relasi langsung (penguji asli)
        $adaRelasi = \DB::table('penguji_mapel_kelas')
            ->where('user_id', $user->id)
            ->where('kelas_id', $kelasId)
            ->where('mapel_id', $mapelId)
            ->where('periode_id', $periodeId)
            ->exists();

        // Cek relasi dari delegasi (jika ada)
        $delegasiAktif = \DB::table('delegasi_penguji')
            // ->where('pengganti_user_id', $user->id)
            ->where('pengganti_id', $user->id)

            ->where('kelas_id', $kelasId)
            ->where('mapel_id', $mapelId)
            ->where('periode_id', $periodeId)
            ->where('mulai', '<=', now())
            ->where('selesai', '>=', now())
            ->exists();

        if (!$adaRelasi && !$delegasiAktif) {
            abort(403, 'Anda tidak memiliki akses ke kelas/mapel/periode ini.');
        }

        return $next($request);
    }
}
