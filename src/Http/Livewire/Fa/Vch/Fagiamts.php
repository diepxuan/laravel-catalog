<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFADelGiamTS;
use Diepxuan\Simba\StoredProcedures\AsFAGetGiamTS;
use Diepxuan\Simba\StoredProcedures\AsFAUpdGiamTS;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 134 + 562 — FA: Khai báo giảm tài sản cố định (FAGiamTS), menu 20.10.11.
 *
 * Route: `fa.vch.fagiamts`.
 *
 * 🔑 Bằng chứng DLL `FAGiamTS.dll/.../frmFAGiamTS.cs`:
 * `frmFAGiamTS : frmDMView` — **KHÔNG ẩn nút nào** (cmdAdd/cmdEdit/cmdDel/
 * cmdChgCode/cmdPrint/cmdSearch đều visible) → **Mới/Sửa/Xoá/Đổi mã/In**.
 * Form sửa `frmFAGiamTSEdit` bind `ma_ts, ten_ts, t_ng_gia, so_ct_giam,
 * ngay_ct_giam, ngay_giam, ma_giam_ts`.
 *
 * 🔑 SP (DLL DAO + `OBJECT_DEFINITION`; `sysDAOInfo` không có bảng FAGiamTS
 * vì nó khai báo trên `FadmTs`):
 *  - đọc **`asFAGetGiamTS`** (2 `@pMa_cty, @pMa_ts`) →
 *    `Select ma_cty, ma_ts, ten_ts, dvt, ngay_bdkh, st_kh, so_ct_giam,
 *     ngay_ct_giam, so_luong, ngay_tang, ma_giam_ts, ngay_giam, ngay_gt_cl,
 *     t_ng_gia, luser from FadmTs where ... and ma_giam_ts <> ''`
 *    → **cty 001 = 0 dòng; cty 002 = 0 dòng** (bản ghi cty 002 có ma_giam_ts='')
 *  - `asFAUpdGiamTS` (9: `pMa_cty, pMa_ts, pMa_Giam_Ts, pNgay_Giam, pSo_Luong,
 *    pSo_ct_giam, pNgay_ct_giam, pUser, pRet`) — **upd-only** (DLL không có Ins!)
 *    cập nhật `FadmTs` + `FadmTs1` (file tăng giảm)
 *  - `asFADelGiamTS` (4: `pMa_cty, pMa_ts, pUser, pRet`)
 *  - `asFAChkGiamTs` (5: `pMa_cty, pMa_ts, pMoi_Sua, pNgay_giam, pRet`) — check
 *  - `sidmma` `MA_TS` → `fadmlk/fadmts/fadmts1.ma_ts`; `FadmTs.ma_giam_ts` theo
 *    `MA_LDTG` (tg='G')
 */
class Fagiamts extends Component
{
    public string $pMa_ts = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'ma_ts' => '', 'ten_ts' => '', 't_ng_gia' => 0, 'so_luong' => 1,
        'so_ct_giam' => '', 'ngay_ct_giam' => '', 'ngay_giam' => '', 'ma_giam_ts' => '',
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    public ?string $deleteMaTs = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'ma_ts' => '', 'ten_ts' => '', 't_ng_gia' => 0, 'so_luong' => 1,
            'so_ct_giam' => '', 'ngay_ct_giam' => date('Y-m-d'), 'ngay_giam' => date('Y-m-d'),
            'ma_giam_ts' => '',
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maTs): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maTs);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy tài sản giảm '.$maTs.'.';

            return;
        }

        $this->form = [
            'ma_ts' => (string) ($row['ma_ts'] ?? ''),
            'ten_ts' => (string) ($row['ten_ts'] ?? ''),
            't_ng_gia' => (float) ($row['t_ng_gia'] ?? 0),
            'so_luong' => (int) ($row['so_luong'] ?? 1),
            'so_ct_giam' => (string) ($row['so_ct_giam'] ?? ''),
            'ngay_ct_giam' => $this->dateOnly($row['ngay_ct_giam'] ?? null),
            'ngay_giam' => $this->dateOnly($row['ngay_giam'] ?? null),
            'ma_giam_ts' => (string) ($row['ma_giam_ts'] ?? ''),
        ];
        $this->isEditing = true;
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
            'form.so_ct_giam' => ['required', 'string', 'max:12'],
            'form.ngay_ct_giam' => ['required', 'date'],
            'form.ngay_giam' => ['required', 'date'],
            'form.ma_giam_ts' => ['required', 'string', 'max:20'],
        ], [
            'form.ma_ts.required' => 'Mã tài sản không được rỗng.',
            'form.so_ct_giam.required' => 'Số chứng từ không được rỗng.',
            'form.ngay_ct_giam.required' => 'Ngày chứng từ không được rỗng.',
            'form.ngay_giam.required' => 'Ngày giảm không được rỗng.',
            'form.ma_giam_ts.required' => 'Lý do giảm không được rỗng.',
        ]);

        try {
            // 🔑 DLL KHÔNG có Ins — chỉ có asFAUpdGiamTS (upd cả FadmTs + FadmTs1).
            $res = AsFAUpdGiamTS::call([
                'pMa_cty' => $this->companyId(),
                'pMa_ts' => trim((string) $this->form['ma_ts']),
                'pMa_Giam_Ts' => trim((string) $this->form['ma_giam_ts']),
                'pNgay_Giam' => trim((string) $this->form['ngay_giam']),
                'pSo_Luong' => (float) $this->form['so_luong'],
                'pSo_ct_giam' => trim((string) $this->form['so_ct_giam']),
                'pNgay_ct_giam' => trim((string) $this->form['ngay_ct_giam']),
                'pUser' => $this->lUser(),
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = "Đã lưu giảm tài sản {$this->form['ma_ts']}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maTs): void
    {
        $this->deleteMaTs = $maTs;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaTs = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaTs || '' === trim($this->deleteMaTs)) {
            return;
        }

        try {
            $res = AsFADelGiamTS::call([
                'pMa_cty' => $this->companyId(),
                'pMa_ts' => $this->deleteMaTs,
                'pUser' => $this->lUser(),
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa (pRet={$ret}).");
            }

            $this->statusMessage = "Đã xóa giảm tài sản {$this->deleteMaTs}.";
            $this->deleteMaTs = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsFAGetGiamTS::call([
                'pMa_cty' => $this->companyId(),
                'pMa_ts' => $this->pMa_ts,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh sách giảm tài sản: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_cty' => $item->ma_cty ?? '',
            'ma_ts' => $item->ma_ts ?? '',
            'ten_ts' => $item->ten_ts ?? '',
            'dvt' => $item->dvt ?? '',
            't_ng_gia' => (float) ($item->t_ng_gia ?? 0),
            'ngay_tang' => $item->ngay_tang ?? null,
            'ngay_bdkh' => $item->ngay_bdkh ?? null,
            'st_kh' => $item->st_kh ?? 0,
            'so_luong' => $item->so_luong ?? 0,
            'so_ct_giam' => $item->so_ct_giam ?? '',
            'ngay_ct_giam' => $item->ngay_ct_giam ?? null,
            'ngay_giam' => $item->ngay_giam ?? null,
            'ma_giam_ts' => $item->ma_giam_ts ?? '',
            'luser' => $item->luser ?? '',
        ]);

        return view('catalog::fa.vch.fagiamts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maTs): ?array
    {
        $rows = AsFAGetGiamTS::call([
            'pMa_cty' => $this->companyId(),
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

    private function dateOnly(mixed $value): string
    {
        if (null === $value || '' === (string) $value) {
            return '';
        }

        try {
            return \Illuminate\Support\Carbon::parse((string) $value)->format('Y-m-d');
        } catch (\Throwable) {
            return substr((string) $value, 0, 10);
        }
    }

    private function companyId(): string
    {
        return (string) \CatalogService::company()->id;
    }

    private function lUser(): string
    {
        try {
            return (string) (\CatalogService::simbaUser()->username ?? auth()->user()->name ?? 'SYSTEM');
        } catch (\Throwable) {
            return 'SYSTEM';
        }
    }
}
