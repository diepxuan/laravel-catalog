<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Vch;

use Diepxuan\Simba\StoredProcedures\AsGLDelBudget;
use Diepxuan\Simba\StoredProcedures\AsGLGetBudget;
use Diepxuan\Simba\StoredProcedures\AsGLInsBudget;
use Diepxuan\Simba\StoredProcedures\AsGLUpdBudget;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 254 + 558 — GL: Khai báo kế hoạch ngân sách (GLBUDGET), menu 02.10.24.
 *
 * Route: `gl.vch.glbudget` (metadata source_type voucher, dll GLBudget).
 *
 * Ảnh SimbaERP (`glbudget-khai-bao-ke-hoach-ngan-sach.webp` + `...-moi.webp`):
 * lưới rộng ngang **TK, Tên TK, TK đ/ư, Mã BP, Mã phi, Mã SPCT, Tháng 01 ...
 * Tháng 12**; nút **Mới · Sửa · Xoá · In · Thoát** — **KHÔNG Đổi mã**
 * (`frmGLBudget` ẩn `cmdChgCode`).
 *
 * 🔑 SP (sysDAOInfo table `GLBUDGET`):
 *  - đọc **`asGLGetBudget`** (9 param: `@pMa_cty, @pNam, @pStt_rec, @pMa_tk,
 *    @pMa_tk_du, @pMa_bp, @pMa_phi, @pMa_spct, @pTtps_no_co`) — LEFT JOIN
 *    `gldmtk` (tk + tk_du) `sidmbp` `sidmphi` `sidmspct` lấy tên → **cty 001
 *    = 0 dòng** (bảng `GLBUDGET` rỗng — đúng như task 254 kết luận BLOCKED vì
 *    thiếu dữ liệu)
 *  - `asGLInsBudget` (23: `pStt_rec, pMa_cty, pNam, pTk, pTk_du, pTtps_no_co,
 *    pMa_bp, pMa_phi, pMa_spct, pUser, pT1..pT12, pRet`)
 *  - `asGLUpdBudget` (23), `asGLDelBudget` (2: `pStt_rec, pMa_cty`)
 *  - form sửa `frmGLBudgetEdit` bind 12 tháng (`pT1..pT12`)
 *
 * ⚠️ Không còn BLOCKED: dù bảng 0 dòng, UI (cột, nút, modal 12 tháng) verify
 * được; CRUD dùng SP gốc.
 */
class Glbudget extends Component
{
    public string $pNam = '';

    public string $pMa_tk = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [];

    public bool $showForm = false;

    public bool $isEditing = false;

    public ?string $deleteSttRec = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'stt_rec' => '', 'nam' => (int) date('Y'), 'tk' => '', 'tk_du' => '',
            'ttps_no_co' => 'N', 'ma_bp' => '', 'ma_phi' => '', 'ma_spct' => '',
            't1' => 0, 't2' => 0, 't3' => 0, 't4' => 0, 't5' => 0, 't6' => 0,
            't7' => 0, 't8' => 0, 't9' => 0, 't10' => 0, 't11' => 0, 't12' => 0,
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $sttRec): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($sttRec);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy kế hoạch ngân sách '.$sttRec.'.';

            return;
        }

        $this->form = [
            'stt_rec' => (string) ($row['stt_rec'] ?? ''),
            'nam' => (int) ($row['nam'] ?? 0),
            'tk' => (string) ($row['tk'] ?? ''),
            'tk_du' => (string) ($row['tk_du'] ?? ''),
            'ttps_no_co' => (string) ($row['ttps_no_co'] ?? ''),
            'ma_bp' => (string) ($row['ma_bp'] ?? ''),
            'ma_phi' => (string) ($row['ma_phi'] ?? ''),
            'ma_spct' => (string) ($row['ma_spct'] ?? ''),
            't1' => (float) ($row['t1'] ?? 0), 't2' => (float) ($row['t2'] ?? 0),
            't3' => (float) ($row['t3'] ?? 0), 't4' => (float) ($row['t4'] ?? 0),
            't5' => (float) ($row['t5'] ?? 0), 't6' => (float) ($row['t6'] ?? 0),
            't7' => (float) ($row['t7'] ?? 0), 't8' => (float) ($row['t8'] ?? 0),
            't9' => (float) ($row['t9'] ?? 0), 't10' => (float) ($row['t10'] ?? 0),
            't11' => (float) ($row['t11'] ?? 0), 't12' => (float) ($row['t12'] ?? 0),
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
            'form.nam' => ['required', 'integer', 'min:1990', 'max:2100'],
            'form.tk' => ['required', 'string', 'max:20'],
        ], [
            'form.nam.required' => 'Năm không được rỗng.',
            'form.tk.required' => 'Tài khoản không được rỗng.',
        ]);

        $payload = [
            'pStt_rec' => trim((string) $this->form['stt_rec']),
            'pMa_cty' => $this->companyId(),
            'pNam' => (int) $this->form['nam'],
            'pTk' => trim((string) $this->form['tk']),
            'pTk_du' => trim((string) $this->form['tk_du']),
            'pTtps_no_co' => trim((string) $this->form['ttps_no_co']),
            'pMa_bp' => trim((string) $this->form['ma_bp']),
            'pMa_phi' => trim((string) $this->form['ma_phi']),
            'pMa_spct' => trim((string) $this->form['ma_spct']),
            'pUser' => $this->lUser(),
        ];
        for ($i = 1; $i <= 12; ++$i) {
            $payload['pT'.$i] = (float) $this->form['t'.$i];
        }

        try {
            $class = $this->isEditing ? AsGLUpdBudget::class : AsGLInsBudget::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? null;
            if (null !== $ret && 0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? 'Đã cập nhật kế hoạch ngân sách năm '.$payload['pNam'].'.'
                : 'Đã thêm kế hoạch ngân sách năm '.$payload['pNam'].'.';
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $sttRec): void
    {
        $this->deleteSttRec = $sttRec;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteSttRec = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteSttRec || '' === trim($this->deleteSttRec)) {
            return;
        }

        try {
            $res = AsGLDelBudget::call([
                'pStt_rec' => $this->deleteSttRec,
                'pMa_cty' => $this->companyId(),
            ]);
            $ret = $res->first()->pRet ?? null;
            if (null !== $ret && 0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa (pRet={$ret}).");
            }

            $this->statusMessage = 'Đã xóa kế hoạch ngân sách '.$this->deleteSttRec.'.';
            $this->deleteSttRec = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsGLGetBudget::call([
                'pMa_cty' => $this->companyId(),
                'pNam' => '' !== trim($this->pNam) ? (int) $this->pNam : null,
                'pStt_rec' => null,
                'pMa_tk' => '' !== trim($this->pMa_tk) ? $this->pMa_tk : null,
                'pMa_tk_du' => null,
                'pMa_bp' => null,
                'pMa_phi' => null,
                'pMa_spct' => null,
                'pTtps_no_co' => null,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được kế hoạch ngân sách: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'nam' => $item->nam ?? '',
            'tk' => $item->tk ?? '',
            'ten_tk' => $item->ten_tk ?? '',
            'tk_du' => $item->tk_du ?? '',
            'ten_tk_du' => $item->ten_tk_du ?? '',
            'ttps_no_co' => $item->ttps_no_co ?? '',
            'ma_bp' => $item->ma_bp ?? '',
            'ten_bp' => $item->ten_bp ?? '',
            'ma_phi' => $item->ma_phi ?? '',
            'ten_phi' => $item->ten_phi ?? '',
            'ma_spct' => $item->ma_spct ?? '',
            'ten_spct' => $item->ten_spct ?? '',
            't1' => $item->t1 ?? 0, 't2' => $item->t2 ?? 0, 't3' => $item->t3 ?? 0,
            't4' => $item->t4 ?? 0, 't5' => $item->t5 ?? 0, 't6' => $item->t6 ?? 0,
            't7' => $item->t7 ?? 0, 't8' => $item->t8 ?? 0, 't9' => $item->t9 ?? 0,
            't10' => $item->t10 ?? 0, 't11' => $item->t11 ?? 0, 't12' => $item->t12 ?? 0,
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        return view('catalog::gl.vch.glbudget', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $sttRec): ?array
    {
        $rows = AsGLGetBudget::call([
            'pMa_cty' => $this->companyId(),
            'pNam' => null,
            'pStt_rec' => $sttRec,
            'pMa_tk' => null,
            'pMa_tk_du' => null,
            'pMa_bp' => null,
            'pMa_phi' => null,
            'pMa_spct' => null,
            'pTtps_no_co' => null,
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['stt_rec'] ?? '') === $sttRec) {
                return $arr;
            }
        }

        return null;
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
