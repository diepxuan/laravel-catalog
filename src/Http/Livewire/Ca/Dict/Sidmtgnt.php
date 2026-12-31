<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Dict;

use Diepxuan\Simba\StoredProcedures\AsSIDelDMTGNT;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMTGNT;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMTGNT;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMTGNT;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMNT;
use Diepxuan\Simba\StoredProcedures\ProcedureCaller;
use Diepxuan\Simba\SModel\SModel;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 479 + 538 — CA: Tỷ giá ngoại tệ (SiDmTgNt), menu 90.10.29.
 *
 * Route: `ca.dict.sidmtgnt`.
 *
 * Ảnh SimbaERP (`sidmtgnt-ty-gia-ngoai-te-moi.webp`): lưới **8 cột**
 * (Mã ntệ, Ngày tỷ giá, Tỷ giá, Ngày tạo, Người tạo, Ngày sửa, Người sửa) +
 * **Mới/Sửa/Xoá/Thoát** + modal Mới (Mã NT dropdown, Ngày tỷ giá, Tỷ giá).
 *
 * SP (sysDAOInfo table `SIDMTGNT`):
 *  - đọc **`asSIGetDMTGNT`** (1 `@pMa_cty`) → `Select a.ma_cty, a.ma_nt,
 *    a.ngay_tg, a.ty_gia, a.cdate, a.cuser, a.ldate, a.luser from SIDMTGNT a
 *    where a.Ma_cty = @pMa_cty` → **29 dòng cty 001**
 *  - `asSIInsDMTGNT` (6: `@pMa_cty, @pMa_nt, @pNgay_tg, @pTy_gia, @pLUser, @pRet`),
 *    `asSIUpdDMTGNT` (6), `asSIDelDMTGNT` (4: `+ @pNgay_tg`)
 *
 * `sysDictionaryComplexInfo` code_name `MA_TGNT`, table `SIDMTGNT`, menuid 90.10.29.
 * Dropdown Mã NT lấy từ `asSIGetDMNT`.
 */
class Sidmtgnt extends Component
{
    public string $pMa_nt = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = ['ma_nt' => '', 'ngay_tg' => '', 'ty_gia' => 0];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,string> */
    public array $maNtOptions = [];

    public ?string $deleteMaNt = null;

    public ?string $deleteNgayTg = null;

    public bool $showDeleteConfirm = false;

    public function mount(): void
    {
        $this->loadMaNtOptions();
        $this->form['ngay_tg'] = now()->toDateString();
    }

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_nt' => '', 'ngay_tg' => now()->toDateString(), 'ty_gia' => 0];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maNt, string $ngayTg): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maNt, $ngayTg);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy tỷ giá của '.$maNt.' ngày '.$ngayTg.'.';

            return;
        }

        $this->form = [
            'ma_nt' => (string) ($row['ma_nt'] ?? ''),
            'ngay_tg' => substr((string) ($row['ngay_tg'] ?? ''), 0, 10),
            'ty_gia' => (float) ($row['ty_gia'] ?? 0),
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
            'form.ma_nt' => ['required', 'string', 'max:20'],
            'form.ngay_tg' => ['required', 'date_format:Y-m-d'],
            'form.ty_gia' => ['required', 'numeric'],
        ], [
            'form.ma_nt.required' => 'Mã ngoại tệ không được rỗng.',
            'form.ngay_tg.required' => 'Ngày tỷ giá không được rỗng.',
            'form.ty_gia.required' => 'Tỷ giá không được rỗng.',
        ]);

        $maNt = trim((string) $this->form['ma_nt']);
        $ngayTg = (string) $this->form['ngay_tg'];
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_nt' => $maNt,
            'pNgay_tg' => $ngayTg,
            'pTy_gia' => (float) $this->form['ty_gia'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $procedure = $this->isEditing ? 'asSIUpdDMTGNT' : 'asSIInsDMTGNT';
            $this->callWriteProcedure($procedure, $payload);
            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật tỷ giá {$maNt} ngày {$ngayTg}."
                : "Đã thêm tỷ giá {$maNt} ngày {$ngayTg}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maNt, string $ngayTg): void
    {
        $this->deleteMaNt = $maNt;
        $this->deleteNgayTg = $ngayTg;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaNt = null;
        $this->deleteNgayTg = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaNt || null === $this->deleteNgayTg) {
            return;
        }

        try {
            $this->callWriteProcedure('asSIDelDMTGNT', [
                'pMa_cty' => $this->companyId(),
                'pMa_nt' => $this->deleteMaNt,
                'pNgay_tg' => $this->deleteNgayTg,
            ]);
            $this->statusMessage = "Đã xóa tỷ giá {$this->deleteMaNt} ngày {$this->deleteNgayTg}.";
            $this->deleteMaNt = null;
            $this->deleteNgayTg = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsSIGetDMTGNT::call([
                'pMa_cty' => $this->companyId(),
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được tỷ giá ngoại tệ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_nt' => $item->ma_nt ?? '',
            'ngay_tg' => isset($item->ngay_tg) ? substr((string) $item->ngay_tg, 0, 10) : '',
            'ty_gia' => $item->ty_gia ?? 0,
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== $this->pMa_nt) {
            $s = mb_strtolower($this->pMa_nt);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_nt), $s))->values();
        }

        return view('catalog::ca.dict.sidmtgnt', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maNt, string $ngayTg): ?array
    {
        $rows = AsSIGetDMTGNT::call(['pMa_cty' => $this->companyId()]);
        foreach ($rows as $row) {
            $arr = (array) $row;
            $rowNgay = substr((string) ($arr['ngay_tg'] ?? ''), 0, 10);
            if ((string) ($arr['ma_nt'] ?? '') === $maNt && $rowNgay === substr($ngayTg, 0, 10)) {
                return $arr;
            }
        }

        return null;
    }

    private function loadMaNtOptions(): void
    {
        try {
            $rows = AsSIGetDMNT::call([
                'pMa_cty' => $this->companyId(),
                'pMa_nt' => '',
                'pStruct' => '0',
            ]);
            $opts = [];
            foreach ($rows as $r) {
                $arr = (array) $r;
                $opts[(string) ($arr['ma_nt'] ?? '')] = (string) ($arr['ten_nt'] ?? '');
            }
            $this->maNtOptions = $opts;
        } catch (\Throwable) {
            $this->maNtOptions = [];
        }
    }

    /** @param array<string,mixed> $params */
    private function callWriteProcedure(string $procedure, array $params): void
    {
        $result = ProcedureCaller::call($procedure, $params, (new SModel())->getConnectionName());
        $ret = $result->first()->pRet ?? null;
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
