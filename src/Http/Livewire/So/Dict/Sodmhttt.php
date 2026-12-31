<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Simba\StoredProcedures\AsSIDelDMHTTT;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMHTTT;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMHTTT;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMHTTT;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 208 + 554 — SO/PO: Danh mục hình thức thanh toán `SiDmHttt`.
 *
 * Menu `06.90.05` (SO, par1=SO) và `10.90.02` (PO, par1=PO); IN `14.90.32`
 * (menu active=0).
 *
 * Ảnh SimbaERP (`sodmhttt-thanh-toan.webp` + `...-moi.webp`): lưới **15 cột**
 * (Mã HTTT, Tên HTTT, TK, TK thuế GTGT bán, TK thuế GTGT mua, TK thuế XK,
 * TK thuế GTGT XK, TK thuế TTĐB, TK chiết khấu, Người sửa, Người tạo,
 * Ngày tạo...) + **Mới/Sửa/Xoá** (KHÔNG Đổi mã, KHÔNG In).
 *
 * SP (sysDAOInfo table `SIDMHTTT`):
 *  - đọc **`asSIGetDMHTTT`** (4 `@pMa_cty, @pMa_httt, @pModuleid, @pStruct`) →
 *    **7 dòng SO / 6 dòng PO / 18 dòng IN** (cty 001)
 *  - `asSIInsDMHTTT` (17), `asSIUpdDMHTTT` (17), `asSIDelDMHTTT` (4)
 *  - khoá phức hợp `(ma_cty, ma_httt, moduleid)`
 */
class Sodmhttt extends Component
{
    public string $search = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** Module id lọc (SO/PO/IN) — override ở subclass. */
    protected string $moduleId = 'SO';

    /** @var array<string,mixed> */
    public array $form = [
        'ma_httt' => '', 'ten_httt' => '', 'tk' => '',
        'tk_thue_gtgt_mua' => '', 'tk_thue_gtgt_ban' => '', 'tk_thue_nk' => '',
        'tk_thue_xk' => '', 'tk_gtgt_nk_no' => '', 'tk_gtgt_nk_co' => '',
        'tk_thue_gtgt_xk' => '', 'tk_thue_ttdb' => '', 'tk_ck' => '', 'ksd' => false,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    public ?string $deleteMaHttt = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'ma_httt' => '', 'ten_httt' => '', 'tk' => '',
            'tk_thue_gtgt_mua' => '', 'tk_thue_gtgt_ban' => '', 'tk_thue_nk' => '',
            'tk_thue_xk' => '', 'tk_gtgt_nk_no' => '', 'tk_gtgt_nk_co' => '',
            'tk_thue_gtgt_xk' => '', 'tk_thue_ttdb' => '', 'tk_ck' => '', 'ksd' => false,
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maHttt): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maHttt);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy hình thức thanh toán '.$maHttt.'.';

            return;
        }

        $this->form = [
            'ma_httt' => (string) ($row['ma_httt'] ?? ''),
            'ten_httt' => (string) ($row['ten_httt'] ?? ''),
            'tk' => (string) ($row['tk'] ?? ''),
            'tk_thue_gtgt_mua' => (string) ($row['tk_thue_gtgt_mua'] ?? ''),
            'tk_thue_gtgt_ban' => (string) ($row['tk_thue_gtgt_ban'] ?? ''),
            'tk_thue_nk' => (string) ($row['tk_thue_nk'] ?? ''),
            'tk_thue_xk' => (string) ($row['tk_thue_xk'] ?? ''),
            'tk_gtgt_nk_no' => (string) ($row['tk_gtgt_nk_no'] ?? ''),
            'tk_gtgt_nk_co' => (string) ($row['tk_gtgt_nk_co'] ?? ''),
            'tk_thue_gtgt_xk' => (string) ($row['tk_thue_gtgt_xk'] ?? ''),
            'tk_thue_ttdb' => (string) ($row['tk_thue_ttdb'] ?? ''),
            'tk_ck' => (string) ($row['tk_ck'] ?? ''),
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
            'form.ma_httt' => ['required', 'string', 'max:20'],
            'form.ten_httt' => ['required', 'string', 'max:255'],
        ], [
            'form.ma_httt.required' => 'Mã hình thức thanh toán không được rỗng.',
            'form.ten_httt.required' => 'Tên hình thức thanh toán không được rỗng.',
        ]);

        $maHttt = trim((string) $this->form['ma_httt']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_httt' => $maHttt,
            'pModuleid' => $this->moduleId,
            'pTen_httt' => trim((string) $this->form['ten_httt']),
            'pTk' => trim((string) $this->form['tk']),
            'pTk_thue_gtgt_mua' => trim((string) $this->form['tk_thue_gtgt_mua']),
            'pTk_thue_gtgt_ban' => trim((string) $this->form['tk_thue_gtgt_ban']),
            'pTk_thue_nk' => trim((string) $this->form['tk_thue_nk']),
            'pTk_thue_xk' => trim((string) $this->form['tk_thue_xk']),
            'pTk_gtgt_nk_no' => trim((string) $this->form['tk_gtgt_nk_no']),
            'pTk_gtgt_nk_co' => trim((string) $this->form['tk_gtgt_nk_co']),
            'pTk_thue_gtgt_xk' => trim((string) $this->form['tk_thue_gtgt_xk']),
            'pTK_thue_ttdb' => trim((string) $this->form['tk_thue_ttdb']),
            'pTk_ck' => trim((string) $this->form['tk_ck']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $procedure = $this->isEditing ? 'asSIUpdDMHTTT' : 'asSIInsDMHTTT';
            $this->callWriteProcedure($procedure, $payload);
            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật hình thức thanh toán {$maHttt}."
                : "Đã thêm hình thức thanh toán {$maHttt}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maHttt): void
    {
        $this->deleteMaHttt = $maHttt;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaHttt = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaHttt || '' === trim($this->deleteMaHttt)) {
            return;
        }

        try {
            $this->callWriteProcedure('asSIDelDMHTTT', [
                'pMa_cty' => $this->companyId(),
                'pMa_httt' => $this->deleteMaHttt,
                'pModuleid' => $this->moduleId,
            ]);
            $this->statusMessage = "Đã xóa hình thức thanh toán {$this->deleteMaHttt}.";
            $this->deleteMaHttt = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsSIGetDMHTTT::call([
                'pMa_cty' => $this->companyId(),
                'pMa_httt' => '',
                'pModuleid' => $this->moduleId,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được hình thức thanh toán: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_httt' => $item->ma_httt ?? $item->MA_HTTT ?? '',
            'ten_httt' => $item->ten_httt ?? $item->TEN_HTTT ?? '',
            'tk' => $item->tk ?? $item->TK ?? '',
            'tk_thue_gtgt_ban' => $item->tk_thue_gtgt_ban ?? $item->TK_THUE_GTGT_BAN ?? '',
            'tk_thue_gtgt_mua' => $item->tk_thue_gtgt_mua ?? $item->TK_THUE_GTGT_MUA ?? '',
            'tk_thue_gtgt_xk' => $item->tk_thue_gtgt_xk ?? $item->TK_THUE_GTGT_XK ?? '',
            'tk_thue_ttdb' => $item->tk_thue_ttdb ?? $item->TK_THUE_TTDB ?? '',
            'tk_ck' => $item->tk_ck ?? $item->TK_CK ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
            'cdate' => $item->cdate ?? $item->CDATE ?? null,
            'cuser' => $item->cuser ?? $item->CUSER ?? '',
            'ldate' => $item->ldate ?? $item->LDATE ?? null,
            'luser' => $item->luser ?? $item->LUSER ?? '',
        ]);

        if ('' !== trim($this->search)) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_httt), $s)
                || str_contains(mb_strtolower((string) $it->ten_httt), $s)
                || str_contains(mb_strtolower((string) $it->tk), $s))->values();
        }

        return view('catalog::so.dict.sodmhttt', [
            'items' => $items,
            'moduleTitle' => $this->moduleTitle(),
            'moduleId' => $this->moduleId,
        ])->layout('catalog::layouts.app');
    }

    protected function moduleTitle(): string
    {
        return 'Hình thức thanh toán - Bán hàng';
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maHttt): ?array
    {
        $rows = AsSIGetDMHTTT::call([
            'pMa_cty' => $this->companyId(),
            'pMa_httt' => $maHttt,
            'pModuleid' => $this->moduleId,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_httt'] ?? $arr['MA_HTTT'] ?? '') === $maHttt) {
                return $arr;
            }
        }

        return null;
    }

    /** @param array<string,mixed> $params */
    private function callWriteProcedure(string $procedure, array $params): void
    {
        $class = match ($procedure) {
            'asSIInsDMHTTT' => AsSIInsDMHTTT::class,
            'asSIUpdDMHTTT' => AsSIUpdDMHTTT::class,
            'asSIDelDMHTTT' => AsSIDelDMHTTT::class,
            default => throw new \RuntimeException("SP không hỗ trợ: {$procedure}"),
        };

        $res = $class::call($params);
        $ret = $res->first()->pRet ?? null;
        if (null !== $ret && 0 !== (int) $ret) {
            throw new \RuntimeException("{$procedure} trả pRet={$ret}.");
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
