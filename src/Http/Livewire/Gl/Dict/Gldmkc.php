<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Dict;

use Diepxuan\Simba\StoredProcedures\AsGLDelDMKC;
use Diepxuan\Simba\StoredProcedures\AsGLGetDMKC;
use Diepxuan\Simba\StoredProcedures\AsGLInsDMKC;
use Diepxuan\Simba\StoredProcedures\AsGLUpdDMKC;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 470 + 551 — GL: Danh mục bút toán kết chuyển tự động (GLDMKC),
 * 2 menu: `18.90.17` (module CO, par1=CO) và `02.90.05` (module GL, par1=GL).
 *
 * Ảnh SimbaERP (`gldmkc-khai-bao-but-toan-ket-chuyen.webp` + `...-moi.webp`):
 * lưới **11 cột** (STT, Tên bút toán, Loại KC, Tài khoản, TK đ/ư, KC bộ,
 * KC hợp, KC, KC phí, KSD, Số CT) + **Mới/Sửa/Xoá/In** —
 * **KHÔNG có Đổi mã** (`frmGLDMKC` ẩn `cmdChgCode`).
 *
 * SP (sysDAOInfo table `GLDMKC`):
 *  - đọc **`asGLGetDMKC`** (3 `@pMa_cty, @pModuleid, @pStruct`) → module GL:
 *    **13 dòng cty 001 / 15 cty 002**; module CO: 0 cty 001 / 1 cty 002
 *  - `asGLInsDMKC` (18 `pMa_cty,pStt,pTen_bt,pLoai_kc,pKc_ps,pTk,pTk_du,pSo_ct,
 *    pModuleID,pKc_spct,pKc_bp,pKc_hd,pKc_phi,pKc_dt_ps,pKc_lo,pkSd,pCUser,pRet`)
 *  - `asGLUpdDMKC` (20, thêm `pOld_Tk, pOld_Tk_du`; wrapper key `pso_ct`, `pkSd`)
 *  - `asGLDelDMKC` (7 `pMa_cty,pModuleID,pTk,pTk_du,pMa_ct,pSTT,pRet`) —
 *    `pMa_ct`: `afChkExistsCodeDMKC` kiểm `glct` theo `ma_ct`; SP header ví dụ
 *    **`GL3`** (asGLCrtKC '999','GL3',...) và `glct` cty 001 có **282 dòng GL3**
 *  - ⚠️ Bảng khoá chính **6 cột** (`ma_cty, moduleid, tk, tk_du, id, stt`) →
 *    sửa/xoá phải truyền đủ `tk`, `tk_du`, `stt`.
 */
class Gldmkc extends Component
{
    public string $pModuleid = 'GL';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'stt' => 1,
        'ten_bt' => '',
        'loai_kc' => '2',
        'tk' => '',
        'tk_du' => '',
        'kc_bp' => false,
        'kc_hd' => false,
        'kc_spct' => false,
        'kc_phi' => false,
        'ksd' => false,
        'so_ct' => '',
        'kc_dt_ps' => false,
        'kc_lo' => false,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    public ?string $oldTk = null;

    public ?string $oldTkDu = null;

    public ?string $deleteId = null;

    public ?string $deleteTk = null;

    public ?string $deleteTkDu = null;

    public ?string $deleteStt = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'stt' => 1, 'ten_bt' => '', 'loai_kc' => '2', 'tk' => '', 'tk_du' => '',
            'kc_bp' => false, 'kc_hd' => false, 'kc_spct' => false, 'kc_phi' => false,
            'ksd' => false, 'so_ct' => '', 'kc_dt_ps' => false, 'kc_lo' => false,
        ];
        $this->oldTk = null;
        $this->oldTkDu = null;
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $id): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($id);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy bút toán kết chuyển id '.$id.'.';

            return;
        }

        $this->form = [
            'stt' => (int) ($row['stt'] ?? 1),
            'ten_bt' => (string) ($row['ten_bt'] ?? ''),
            'loai_kc' => (string) ($row['loai_kc'] ?? ''),
            'tk' => (string) ($row['tk'] ?? ''),
            'tk_du' => (string) ($row['tk_du'] ?? ''),
            'kc_bp' => (bool) ($row['kc_bp'] ?? false),
            'kc_hd' => (bool) ($row['kc_hd'] ?? false),
            'kc_spct' => (bool) ($row['kc_spct'] ?? false),
            'kc_phi' => (bool) ($row['kc_phi'] ?? false),
            'ksd' => (bool) ($row['ksd'] ?? false),
            'so_ct' => (string) ($row['so_ct'] ?? ''),
            'kc_dt_ps' => (bool) ($row['kc_dt_ps'] ?? false),
            'kc_lo' => (bool) ($row['kc_lo'] ?? false),
        ];
        $this->oldTk = (string) ($row['tk'] ?? '');
        $this->oldTkDu = (string) ($row['tk_du'] ?? '');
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
            'form.stt' => ['required', 'integer', 'min:1'],
            'form.ten_bt' => ['required', 'string', 'max:255'],
            'form.tk' => ['required', 'string', 'max:20'],
            'form.loai_kc' => ['required', 'string', 'max:5'],
        ], [
            'form.ten_bt.required' => 'Tên bút toán không được rỗng.',
            'form.tk.required' => 'Tài khoản không được rỗng.',
            'form.stt.required' => 'STT không được rỗng.',
        ]);

        $payload = [
            'pMa_cty' => $this->companyId(),
            'pStt' => (int) $this->form['stt'],
            'pModuleID' => $this->pModuleid,
            'pTen_bt' => trim((string) $this->form['ten_bt']),
            'pLoai_kc' => trim((string) $this->form['loai_kc']),
            'pKc_ps' => false,
            'pTk' => trim((string) $this->form['tk']),
            'pTk_du' => trim((string) $this->form['tk_du']),
            'pKc_spct' => (bool) $this->form['kc_spct'],
            'pKc_bp' => (bool) $this->form['kc_bp'],
            'pKc_hd' => (bool) $this->form['kc_hd'],
            'pKc_phi' => (bool) $this->form['kc_phi'],
            'pKc_dt_ps' => (bool) $this->form['kc_dt_ps'],
            'pKc_lo' => (bool) $this->form['kc_lo'],
            'pkSd' => (bool) $this->form['ksd'],
            'pCUser' => $this->lUser(),
        ];

        try {
            if ($this->isEditing) {
                $payload['pso_ct'] = trim((string) $this->form['so_ct']);
                $payload['pOld_Tk'] = (string) $this->oldTk;
                $payload['pOld_Tk_du'] = (string) $this->oldTkDu;
                $ret = (int) (AsGLUpdDMKC::call($payload)->first()->pRet ?? 0);
            } else {
                $payload['pSo_ct'] = trim((string) $this->form['so_ct']);
                $ret = (int) (AsGLInsDMKC::call($payload)->first()->pRet ?? 0);
            }

            if (0 !== $ret && 50004 === $ret) {
                $this->errorMessage = 'Không lưu được: bút toán đã phát sinh dữ liệu (pRet=50004).';

                return;
            }
            if (0 !== $ret && 1 !== $ret && $ret < 0) {
                $this->errorMessage = "Không lưu được bút toán kết chuyển (pRet={$ret}).";

                return;
            }

            $this->statusMessage = $this->isEditing
                ? 'Đã cập nhật bút toán kết chuyển #'.$payload['pStt'].'.'
                : 'Đã thêm bút toán kết chuyển #'.$payload['pStt'].'.';
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $id, string $tk, string $tkDu, string $stt): void
    {
        $this->deleteId = $id;
        $this->deleteTk = $tk;
        $this->deleteTkDu = $tkDu;
        $this->deleteStt = $stt;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteId = null;
        $this->deleteTk = null;
        $this->deleteTkDu = null;
        $this->deleteStt = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteStt) {
            return;
        }

        try {
            $ret = (int) (AsGLDelDMKC::call([
                'pMa_cty' => $this->companyId(),
                'pModuleID' => $this->pModuleid,
                'pTk' => (string) $this->deleteTk,
                'pTk_du' => (string) $this->deleteTkDu,
                'pMa_ct' => 'GL3',
                'pSTT' => (int) $this->deleteStt,
            ])->first()->pRet ?? 0);

            if (50004 === $ret) {
                $this->errorMessage = 'Không thể xóa: bút toán đã phát sinh chứng từ GLCT.';

                return;
            }
            if (0 !== $ret) {
                $this->errorMessage = "Không xóa được bút toán kết chuyển (pRet={$ret}).";

                return;
            }

            $this->statusMessage = 'Đã xóa bút toán kết chuyển #'.$this->deleteStt.'.';
            $this->deleteId = null;
            $this->deleteTk = null;
            $this->deleteTkDu = null;
            $this->deleteStt = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsGLGetDMKC::call([
                'pMa_cty' => $this->companyId(),
                'pModuleid' => $this->pModuleid,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục bút toán kết chuyển: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'id' => $item->id ?? '',
            'moduleid' => $item->moduleid ?? '',
            'ten_bt' => $item->ten_bt ?? '',
            'tk' => $item->tk ?? '',
            'tk_du' => $item->tk_du ?? '',
            'loai_kc' => $item->loai_kc ?? '',
            'ten_loai' => $item->ten_loai ?? '',
            'so_ct' => $item->so_ct ?? '',
            'stt' => $item->stt ?? '',
            'kc_bp' => (bool) ($item->kc_bp ?? false),
            'kc_hd' => (bool) ($item->kc_hd ?? false),
            'kc_spct' => (bool) ($item->kc_spct ?? false),
            'kc_phi' => (bool) ($item->kc_phi ?? false),
            'kc_lo' => (bool) ($item->kc_lo ?? false),
            'kc_dt_ps' => (bool) ($item->kc_dt_ps ?? false),
            'ksd' => (bool) ($item->ksd ?? false),
        ]);

        return view('catalog::gl.dict.gldmkc', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $id): ?array
    {
        $rows = AsGLGetDMKC::call([
            'pMa_cty' => $this->companyId(),
            'pModuleid' => $this->pModuleid,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['id'] ?? '') === $id) {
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
