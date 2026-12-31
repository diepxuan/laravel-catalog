<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFAGetKhTs;
use Diepxuan\Simba\StoredProcedures\AsFAUpdKhTs;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 240 + 566 — FA: Điều chỉnh khấu hao tài sản (FAAdjustKHTS), menu 20.10.26.
 *
 * Route: `fa.vch.faadjustkhts` (metadata voucher, dll FAAdjustKHTS,
 * `sysDictionaryComplexInfo` menuid 20.10.26 code_name **MA_FADCKH** table
 * **FAKHTS**).
 *
 * 🔑 DLL `FAAdjustKHTS.dll/.../frmFAAdjustKHTS.cs`: `frmFAAdjustKHTS :
 * frmDMComplexView` — **ẩn** `cmdChgCode`, `cmdAdd`, `cmdDel`, `cmdPrint`,
 * `cmdSearch`, `cboFilter`, `txtValue`, `lblTen` → **CHỈ nút Sửa** (đổi nhãn
 * "**Điều &chỉnh**" — `cmdEdit.Text = "Điều &chỉnh"`). KHÔNG Mới/Xoá/Đổi mã/In.
 * `frmFAAdjustKHTSEdit` bind `Ma_Ts, ma_ts_tgng, Ten_Ts, T_Ng_gia, T_Gt_Da_Kh,
 * T_gt_cl, sua_kh, Kh_N1..4, T_Kh_Th`.
 *
 * 🔑 SP (`sysDAOInfo` table **`FAKHTS`**, get `asFAGetKhTs` (4 `pMa_cty, pNam,
 * pThang, pMa_ts`), upd `asFAUpdKhTs` (16: `pMa_cty, pNam, pThang, pMa_ts,
 * pMa_ts_tgng, pKh_n1..4, pMa_spct, pMa_phi, pma_bpsd, ptk_kh, ptk_cp, pSua_kh,
 * pRet`), del `asFADelKhTs`) → cty 001 = **0 dòng** / cty 002 = 1 dòng
 * (khoá `(ma_cty, nam, thang, ma_ts)`).
 */
class Faadjustkhts extends Component
{
    public string $pNam = '';

    public string $pThang = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [];

    public bool $showForm = false;

    public function openEdit(string $maTs): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maTs);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy khấu hao tài sản '.$maTs.'.';

            return;
        }

        $this->form = [
            'ma_ts' => (string) ($row['ma_ts'] ?? ''),
            'ma_ts_tgng' => (string) ($row['ma_ts_tgng'] ?? ''),
            'nam' => (int) ($row['nam'] ?? 0),
            'thang' => (int) ($row['thang'] ?? 0),
            'kh_n1' => (float) ($row['kh_n1'] ?? 0),
            'kh_n2' => (float) ($row['kh_n2'] ?? 0),
            'kh_n3' => (float) ($row['kh_n3'] ?? 0),
            'kh_n4' => (float) ($row['kh_n4'] ?? 0),
            'ma_spct' => (string) ($row['ma_spct'] ?? ''),
            'ma_phi' => (string) ($row['ma_phi'] ?? ''),
            'ma_bpsd' => (string) ($row['ma_bpsd'] ?? ''),
            'tk_kh' => (string) ($row['tk_kh'] ?? ''),
            'tk_cp' => (string) ($row['tk_cp'] ?? ''),
            'sua_kh' => (bool) ($row['sua_kh'] ?? false),
        ];
        $this->showForm = true;
    }

    public function cancelForm(): void
    {
        $this->showForm = false;
        $this->errorMessage = null;
    }

    public function save(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;

        $this->validate([
            'form.ma_ts' => ['required', 'string', 'max:20'],
            'form.nam' => ['required', 'integer'],
            'form.thang' => ['required', 'integer', 'min:1', 'max:12'],
        ], [
            'form.ma_ts.required' => 'Mã tài sản không được rỗng.',
        ]);

        try {
            $res = AsFAUpdKhTs::call([
                'pMa_cty' => $this->companyId(),
                'pNam' => (int) $this->form['nam'],
                'pThang' => (int) $this->form['thang'],
                'pMa_ts' => trim((string) $this->form['ma_ts']),
                'pMa_ts_tgng' => trim((string) $this->form['ma_ts_tgng']),
                'pKh_n1' => (float) $this->form['kh_n1'],
                'pKh_n2' => (float) $this->form['kh_n2'],
                'pKh_n3' => (float) $this->form['kh_n3'],
                'pKh_n4' => (float) $this->form['kh_n4'],
                'pMa_spct' => trim((string) $this->form['ma_spct']),
                'pMa_phi' => trim((string) $this->form['ma_phi']),
                'pma_bpsd' => trim((string) $this->form['ma_bpsd']),
                'ptk_kh' => trim((string) $this->form['tk_kh']),
                'ptk_cp' => trim((string) $this->form['tk_cp']),
                'pSua_kh' => (bool) $this->form['sua_kh'],
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = "Đã điều chỉnh khấu hao {$this->form['ma_ts']}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsFAGetKhTs::call([
                'pMa_cty' => $this->companyId(),
                'pNam' => '' !== trim($this->pNam) ? (int) $this->pNam : null,
                'pThang' => '' !== trim($this->pThang) ? (int) $this->pThang : null,
                'pMa_ts' => '',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được khấu hao tài sản: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_cty' => $item->ma_cty ?? '',
            'nam' => $item->nam ?? '',
            'thang' => $item->thang ?? '',
            'ma_ts' => $item->ma_ts ?? '',
            'ma_ts_tgng' => $item->ma_ts_tgng ?? '',
            'ma_bpsd' => $item->ma_bpsd ?? '',
            'ma_phi' => $item->ma_phi ?? '',
            'ma_spct' => $item->ma_spct ?? '',
            'tk_kh' => $item->tk_kh ?? '',
            'tk_cp' => $item->tk_cp ?? '',
            'kh_n1' => (float) ($item->kh_n1 ?? 0),
            'kh_n2' => (float) ($item->kh_n2 ?? 0),
            'kh_n3' => (float) ($item->kh_n3 ?? 0),
            'kh_n4' => (float) ($item->kh_n4 ?? 0),
            'tang_giam' => $item->tang_giam ?? '',
            'sua_kh' => (bool) ($item->sua_kh ?? false),
            'ngay' => $item->ngay ?? null,
        ]);

        return view('catalog::fa.vch.faadjustkhts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maTs): ?array
    {
        $rows = AsFAGetKhTs::call([
            'pMa_cty' => $this->companyId(),
            'pNam' => null,
            'pThang' => null,
            'pMa_ts' => $maTs,
        ]);
        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_ts'] ?? '') === $maTs) {
                return $arr;
            }
        }

        return null;
    }

    private function companyId(): string
    {
        return (string) \CatalogService::company()->id;
    }
}
