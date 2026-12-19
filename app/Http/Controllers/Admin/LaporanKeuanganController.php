<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Support\SimpleXlsx;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanKeuanganController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.laporan-keuangan.index', $this->viewData($request));
    }

    public function cetak(Request $request): View
    {
        return view('admin.laporan-keuangan.cetak', $this->viewData($request));
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        $records = $this->laporanQuery($filters)->get();

        $columns = [
            ['title' => 'No', 'width' => 6, 'type' => 'number'],
            ['title' => 'Tanggal Dibuat', 'width' => 18],
            ['title' => 'Nama Penghuni', 'width' => 24],
            ['title' => 'Email', 'width' => 28],
            ['title' => 'Kamar', 'width' => 24],
            ['title' => 'Periode (Bulan)', 'width' => 16],
            ['title' => 'Nominal (Rp)', 'width' => 16, 'type' => 'money'],
            ['title' => 'Status', 'width' => 14],
            ['title' => 'Tanggal Pembayaran', 'width' => 20],
            ['title' => 'Catatan', 'width' => 22],
        ];

        $rows = $records->values()->map(fn (Pembayaran $r, int $i) => [
            $i + 1,
            $r->created_at?->format('Y-m-d H:i'),
            $r->nama_tampil,
            $r->email_tampil,
            $r->kamar_tampil,
            $r->bulan,
            $r->nominal,
            $r->status === 'lunas' ? 'Lunas' : 'Belum dibayar',
            $r->verified_at?->format('Y-m-d H:i'),
            $r->akun_dihapus ? 'Akun sudah dihapus' : null,
        ])->all();

        $rows[] = [null, null, null, null, null, 'TOTAL LUNAS', $records->where('status', 'lunas')->sum('nominal'), null, null, null];

        $binary = SimpleXlsx::build('Riwayat Transaksi', $columns, $rows, 1);
        $filename = 'riwayat-transaksi-'.now()->format('Ymd-His').'.xlsx';

        return response()->streamDownload(function () use ($binary) {
            echo $binary;
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function viewData(Request $request): array
    {
        $filters = $this->filters($request);
        $records = $this->laporanQuery($filters)->get();

        return $filters + [
            'records' => $records,
            'totalLunas' => $records->where('status', 'lunas')->sum('nominal'),
            'totalMenunggu' => $records->where('status', 'menunggu')->sum('nominal'),
            'jumlahLunas' => $records->where('status', 'lunas')->count(),
        ];
    }

    private function laporanQuery(array $filters): Builder
    {
        return Pembayaran::with(['user.kamar'])
            ->when($filters['bulan'] !== '', fn (Builder $q) => $q->where('bulan', $filters['bulan']))
            ->when($filters['status'] !== '', fn (Builder $q) => $q->where('status', $filters['status']))
            ->when($filters['q'] !== '', fn (Builder $q) => $q->where(function (Builder $w) use ($filters) {
                $w->where('nama_penghuni', 'like', '%'.$filters['q'].'%')
                    ->orWhere('email_penghuni', 'like', '%'.$filters['q'].'%');
            }))
            ->orderByDesc('bulan')
            ->orderByDesc('created_at');
    }

    /** @return array{bulan: string, status: string, q: string} */
    private function filters(Request $request): array
    {
        $bulan = $request->string('bulan')->toString();
        $status = $request->string('status')->toString();

        return [
            'bulan' => preg_match('/^\d{4}-\d{2}$/', $bulan) ? $bulan : '',
            'status' => in_array($status, ['lunas', 'menunggu'], true) ? $status : '',
            'q' => mb_substr(trim($request->string('q')->toString()), 0, 100),
        ];
    }
}
