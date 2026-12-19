<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Support\SimpleXlsx;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RiwayatKeluhanController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $laporans = $this->query($filters)->get();

        return view('admin.riwayat-keluhan.index', $filters + [
            'laporans' => $laporans,
            'jumlah' => [
                'aktif' => $laporans->where('status', 'aktif')->count(),
                'proses' => $laporans->where('status', 'proses')->count(),
                'selesai' => $laporans->where('status', 'selesai')->count(),
                'dibatalkan' => $laporans->where('status', 'dibatalkan')->count(),
            ],
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $laporans = $this->query($this->filters($request))->get();

        $columns = [
            ['title' => 'No', 'width' => 6, 'type' => 'number'],
            ['title' => 'Tanggal Lapor', 'width' => 18],
            ['title' => 'Nama Penghuni', 'width' => 24],
            ['title' => 'Email', 'width' => 28],
            ['title' => 'Kamar', 'width' => 24],
            ['title' => 'Judul Keluhan', 'width' => 28],
            ['title' => 'Deskripsi', 'width' => 50],
            ['title' => 'Jumlah Foto', 'width' => 12, 'type' => 'number'],
            ['title' => 'Status', 'width' => 14],
            ['title' => 'Terakhir Diperbarui', 'width' => 20],
            ['title' => 'Catatan', 'width' => 22],
        ];

        $rows = $laporans->values()->map(fn (Laporan $l, int $i) => [
            $i + 1,
            $l->created_at?->format('Y-m-d H:i'),
            $l->nama_tampil,
            $l->email_tampil,
            $l->kamar_tampil,
            $l->judul,
            $l->deskripsi,
            count($l->foto ?? []),
            $l->status_label,
            $l->updated_at?->format('Y-m-d H:i'),
            $l->akun_dihapus ? 'Akun sudah dihapus' : null,
        ])->all();

        $binary = SimpleXlsx::build('Riwayat Keluhan', $columns, $rows);
        $filename = 'riwayat-keluhan-'.now()->format('Ymd-His').'.xlsx';

        return response()->streamDownload(function () use ($binary) {
            echo $binary;
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function query(array $filters): Builder
    {
        return Laporan::with(['user', 'kamar'])
            ->when($filters['status'] !== '', fn (Builder $q) => $q->where('status', $filters['status']))
            ->when($filters['q'] !== '', fn (Builder $q) => $q->where(function (Builder $w) use ($filters) {
                $like = '%'.$filters['q'].'%';
                $w->where('nama_penghuni', 'like', $like)
                    ->orWhere('email_penghuni', 'like', $like)
                    ->orWhere('judul', 'like', $like);
            }))
            ->latest();
    }

    /** @return array{status: string, q: string} */
    private function filters(Request $request): array
    {
        $status = $request->string('status')->toString();

        return [
            'status' => in_array($status, ['aktif', 'proses', 'selesai', 'dibatalkan'], true) ? $status : '',
            'q' => mb_substr(trim($request->string('q')->toString()), 0, 100),
        ];
    }
}
