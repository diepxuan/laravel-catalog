<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\AsSIDelDMHD;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMHD;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMHD;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMHD;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 098 + 570 — SO/PO/IN: Danh mục hợp đồng `SiDmHd` (3 menu dùng chung DLL
 * SIDMHD): `06.90.32` SO, `10.90.08` PO, `14.90.26` IN (type=2, active=1);
 * `90.10.17` SI active=0.
 *
 * Ảnh SimbaERP (`sidmhd-hop-dong.webp` + `...-moi.webp`): lưới **Loại HĐ, Mã HĐ,
 * Số HĐ, Tên HĐ, Mã KH, Ngày HĐ, Ngày hết hạn, Nội dung, Giá t...** +
 * **Mới · Sửa · Xoá · Đổi mã · In** — DLL `frmSIDMHD : frmDMView` **KHÔNG ẩn nút
 * nào** (KHÔNG có `cmdChgCode.Visible=false`).
 *
 * 🔑 SP (`sysDAOInfo` table `SIDMHD`):
 *  - đọc **`asSIGetDMHD`** (3 `@pMa_cty, @pMa_hd, @pStruct`) →
 *    `Select a.ma_cty, a.ma_hd, a.so_hd, a.ma_nhhd, nh.ten_nhhd, a.loai,
 *     ten_loai=CASE loai 1='Bán' 2='Mua', a.ngay_hd, a.ngay_hh, a.ten_hd,
 *     a.ma_kh, kh.ten_kh, a.noi_dung, a.ma_nt, a.tien, a.tien_nt, a.ksd, ...`
 *    → `LEFT JOIN ardmkh` + `sidmnhhd` → **cty 001 = 0 dòng** (cả 2 cty 0)
 *  - `asSIInsDMHD` (16), `asSIUpdDMHD` (16), `asSIDelDMHD` (3: `pMa_cty, pMa_hd, pRet`)
 *  - đổi mã: `asDoiMa` (`code_name='MA_HD'`, `table_name='SIDMHD'`);
 *    `sidmma` MA_HD có `sidmhd.ma_hd`, `apct1/3/4.ma_hd`
 *  - `SiDmHd` còn `ma_kh` (ARDMKH) và `ma_nhhd` (SIDMNHHD)
 *  - khoá **`(ma_cty, ma_hd)`**
 */
class Sidmhd extends Component
{
    public string $search = '';

    public string $pMa_hd = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'ma_hd' => '', 'so_hd' => '', 'ma_nhhd' => '', 'loai' => '1',
        'ngay_hd' => '', 'ngay_hh' => '', 'ten_hd' => '', 'ma_kh' => '',
        'noi_dung' => '', 'ma_nt' => 'VND', 'tien' => 0, 'tien_nt' => 0, 'ksd' => false,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_hd' => '', 'new_ma_hd' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaHd = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'ma_hd' => '', 'so_hd' => '', 'ma_nhhd' => '', 'loai' => '1',
            'ngay_hd' => date('Y-m-d'), 'ngay_hh' => '', 'ten_hd' => '', 'ma_kh' => '',
            'noi_dung' => '', 'ma_nt' => 'VND', 'tien' => 0, 'tien_nt' => 0, 'ksd' => false,
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maHd): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maHd);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy hợp đồng '.$maHd.'.';

            return;
        }

        $this->form = [
            'ma_hd' => (string) ($row['ma_hd'] ?? ''),
            'so_hd' => (string) ($row['so_hd'] ?? ''),
            'ma_nhhd' => (string) ($row['ma_nhhd'] ?? ''),
            'loai' => (string) ($row['loai'] ?? ''),
            'ngay_hd' => $this->dateOnly($row['ngay_hd'] ?? null),
            'ngay_hh' => $this->dateOnly($row['ngay_hh'] ?? null),
            'ten_hd' => (string) ($row['ten_hd'] ?? ''),
            'ma_kh' => (string) ($row['ma_kh'] ?? ''),
            'noi_dung' => (string) ($row['noi_dung'] ?? ''),
            'ma_nt' => (string) ($row['ma_nt'] ?? ''),
            'tien' => (float) ($row['tien'] ?? 0),
            'tien_nt' => (float) ($row['tien_nt'] ?? 0),
            'ksd' => (bool) ($row['ksd'] ?? false),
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
            'form.ma_hd' => ['required', 'string', 'max:20'],
            'form.ten_hd' => ['required', 'string', 'max:255'],
            'form.so_hd' => ['required', 'string', 'max:20'],
        ], [
            'form.ma_hd.required' => 'Mã hợp đồng không được rỗng.',
            'form.ten_hd.required' => 'Tên hợp đồng không được rỗng.',
            'form.so_hd.required' => 'Số hợp đồng không được rỗng.',
        ]);

        $maHd = trim((string) $this->form['ma_hd']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_hd' => $maHd,
            'pSo_hd' => trim((string) $this->form['so_hd']),
            'pMa_nhhd' => trim((string) $this->form['ma_nhhd']),
            'pLoai' => trim((string) $this->form['loai']),
            'pNgay_hd' => trim((string) $this->form['ngay_hd']),
            'pNgay_hh' => trim((string) $this->form['ngay_hh']),
            'pTen_hd' => trim((string) $this->form['ten_hd']),
            'pMa_kh' => trim((string) $this->form['ma_kh']),
            'pNoi_dung' => trim((string) $this->form['noi_dung']),
            'pMa_nt' => trim((string) $this->form['ma_nt']),
            'pTien' => (float) $this->form['tien'],
            'pTien_nt' => (float) $this->form['tien_nt'],
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $class = $this->isEditing ? AsSIUpdDMHD::class : AsSIInsDMHD::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật hợp đồng {$maHd}."
                : "Đã thêm hợp đồng {$maHd}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maHd): void
    {
        $this->deleteMaHd = $maHd;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaHd = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaHd || '' === trim($this->deleteMaHd)) {
            return;
        }

        try {
            $res = AsSIDelDMHD::call([
                'pMa_cty' => $this->companyId(),
                'pMa_hd' => $this->deleteMaHd,
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa: hợp đồng đã sử dụng (pRet={$ret}).");
            }

            $this->statusMessage = "Đã xóa hợp đồng {$this->deleteMaHd}.";
            $this->deleteMaHd = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maHd): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_hd' => $maHd, 'new_ma_hd' => $maHd];
        $this->showRenameForm = true;
    }

    public function cancelRename(): void
    {
        $this->showRenameForm = false;
        $this->errorMessage = null;
    }

    public function renameItem(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;

        $this->validate([
            'renameForm.old_ma_hd' => ['required', 'string'],
            'renameForm.new_ma_hd' => ['required', 'string', 'max:20'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_hd']);
        $new = trim((string) $this->renameForm['new_ma_hd']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_HD',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'SIDMHD',
            ]);
            $this->statusMessage = "Đã đổi mã hợp đồng {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsSIGetDMHD::call([
                'pMa_cty' => $this->companyId(),
                'pMa_hd' => '' !== trim($this->pMa_hd) ? $this->pMa_hd : '',
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục hợp đồng: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_cty' => $item->ma_cty ?? '',
            'ma_hd' => $item->ma_hd ?? '',
            'so_hd' => $item->so_hd ?? '',
            'ma_nhhd' => $item->ma_nhhd ?? '',
            'ten_nhhd' => $item->ten_nhhd ?? '',
            'loai' => $item->loai ?? '',
            'ten_loai' => $item->ten_loai ?? '',
            'ngay_hd' => $item->ngay_hd ?? null,
            'ngay_hh' => $item->ngay_hh ?? null,
            'ten_hd' => $item->ten_hd ?? '',
            'ma_kh' => $item->ma_kh ?? '',
            'ten_kh' => $item->ten_kh ?? '',
            'noi_dung' => $item->noi_dung ?? '',
            'ma_nt' => $item->ma_nt ?? '',
            'tien' => (float) ($item->tien ?? 0),
            'tien_nt' => (float) ($item->tien_nt ?? 0),
            'ksd' => (bool) ($item->ksd ?? false),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== trim($this->search)) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_hd), $s)
                || str_contains(mb_strtolower((string) $it->ten_hd), $s)
                || str_contains(mb_strtolower((string) $it->so_hd), $s))->values();
        }

        return view('catalog::so.dict.sidmhd', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maHd): ?array
    {
        $rows = AsSIGetDMHD::call([
            'pMa_cty' => $this->companyId(),
            'pMa_hd' => $maHd,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_hd'] ?? '') === $maHd) {
                return $arr;
            }
        }

        return null;
    }

    protected function dateOnly(mixed $value): string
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

    protected function companyId(): string
    {
        return (string) \CatalogService::company()->id;
    }

    protected function lUser(): string
    {
        try {
            return (string) (\CatalogService::simbaUser()->username ?? auth()->user()->name ?? 'SYSTEM');
        } catch (\Throwable) {
            return 'SYSTEM';
        }
    }
}
