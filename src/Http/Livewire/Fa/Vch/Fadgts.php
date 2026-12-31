<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFaDelDMTS1;
use Diepxuan\Simba\StoredProcedures\AsFaGetDMTS1;
use Diepxuan\Simba\StoredProcedures\AsFaInsDmTs1;
use Diepxuan\Simba\StoredProcedures\AsFaUpdDmTs1;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 124 + 563 — FA: Thay đổi nguyên giá TSCĐ (FADGTS), menu 20.10.05.
 *
 * Route: `fa.vch.fadgts` (metadata voucher, dll FADGTS, `sysDictionaryComplexInfo`
 * menuid 20.10.05 code_name **MA_TS1** table **fadmts1**).
 *
 * 🔑 Bằng chứng DLL `FADGTS.dll/.../frmFADGTS.cs`:
 * `frmFADGTS : frmDMComplexView` — **ẩn** `cmdChgCode`, `cmdPrint`, `cmdSearch`,
 * `cboFilter`, `txtValue`, `lblTen` → chỉ còn **Mới · Sửa · Xoá** (KHÔNG Đổi mã,
 * KHÔNG In, KHÔNG tìm kiếm).
 * `frmFADGTSEdit : frmDMComplexEdit` bind 25+ field (`ma_ts, ten_ts, ma_ts_tgng,
 * dien_giai, tang_giam, so_ct, ngay_ct, ngay_tg, ma_ldtg, so_luong, ngay_bdkh,
 * ngay_gt_cl, st_kh, tl_kh, sua_kh, ng_gia_n1..4, t_ng_gia, kh_th_n1..4, t_kh_th`).
 *
 * 🔑 SP (`sysDAOInfo` table `fadmts1`):
 *  - đọc **`asFaGetDMTS1`** (1 `@pMa_cty`) → `Select ... from FaDmTs1 f
 *    INNER JOIN fadmts f2 ...` → **cty 001 = 0 dòng**
 *  - `asFaInsDmTs1` (63 param — 61 must-provide), `asFaUpdDmTs1` (63)
 *  - `asFaDelDMTS1` (4: `pMa_cty, pMa_ts, pMa_ts_tgng, pRet`)
 *  - khoá phức hợp **`(ma_cty, ma_ts, ma_ts_tgng)`**
 *  - `sysDAOInfo` chỉ có 1 SP Check: `asFaCheckDgtsSauGiamTS`
 */
class Fadgts extends Component
{
    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** Các cột nhập liệu chính trên form (khớp binding DLL). */
    private const MAIN_FIELDS = [
        'ma_ts', 'ma_ts_tgng', 'dien_giai', 'tang_giam', 'ma_ldtg', 'so_ct',
        'ngay_ct', 'ngay_tg', 'ngay_gt_cl', 'ngay_bdkh', 'ngay_tkh', 'ngay_giam',
        'tinh_kh', 'st_kh', 'tl_kh', 'so_luong', 'sua_kh', 'is_giam', 'is_tkh', 'ksd',
        'ng_gia_n1', 'ng_gia_n2', 'ng_gia_n3', 'ng_gia_n4', 't_ng_gia',
        'gt_kh_n1', 'gt_kh_n2', 'gt_kh_n3', 'gt_kh_n4', 't_gt_kh',
        'gt_cl_n1', 'gt_cl_n2', 'gt_cl_n3', 'gt_cl_n4', 't_gt_cl',
        'kh_th_n1', 'kh_th_n2', 'kh_th_n3', 'kh_th_n4', 't_kh_th',
        'ng_gia_n10', 'ng_gia_n20', 'ng_gia_n30', 'ng_gia_n40', 't_ng_gia0',
        'gt_kh_n10', 'gt_kh_n20', 'gt_kh_n30', 'gt_kh_n40', 't_gt_kh0',
        'gt_cl_n10', 'gt_cl_n20', 'gt_cl_n30', 'gt_cl_n40', 't_gt_cl0',
        'kh_th_n10', 'kh_th_n20', 'kh_th_n30', 'kh_th_n40', 't_kh_th0',
    ];

    /** @var array<string,mixed> */
    public array $form = [];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array{ma_ts:string,ma_ts_tgng:string} */
    public array $deleteRow = ['ma_ts' => '', 'ma_ts_tgng' => ''];

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = array_fill_keys(self::MAIN_FIELDS, '');
        foreach (['tinh_kh', 'sua_kh', 'is_giam', 'is_tkh', 'ksd', 'tang_giam'] as $b) {
            $this->form[$b] = false;
        }
        foreach (['so_luong', 'st_kh', 'tl_kh', 'ng_gia_n1', 'ng_gia_n2', 'ng_gia_n3', 'ng_gia_n4',
            't_ng_gia', 'gt_kh_n1', 'gt_kh_n2', 'gt_kh_n3', 'gt_kh_n4', 't_gt_kh',
            'gt_cl_n1', 'gt_cl_n2', 'gt_cl_n3', 'gt_cl_n4', 't_gt_cl',
            'kh_th_n1', 'kh_th_n2', 'kh_th_n3', 'kh_th_n4', 't_kh_th'] as $n) {
            $this->form[$n] = 0;
        }
        $this->form['ngay_ct'] = date('Y-m-d');
        $this->form['ngay_tg'] = date('Y-m-d');
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maTs, string $maTsTgng): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maTs, $maTsTgng);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy thay đổi nguyên giá '.$maTsTgng.'.';

            return;
        }

        $this->form = [];
        foreach (self::MAIN_FIELDS as $f) {
            $v = $row[$f] ?? '';
            if (in_array($f, ['tinh_kh', 'sua_kh', 'is_giam', 'is_tkh', 'ksd', 'tang_giam'], true)) {
                $this->form[$f] = (bool) $v;
            } elseif (in_array($f, ['so_luong', 'st_kh', 'tl_kh', 'ng_gia_n1', 'ng_gia_n2', 'ng_gia_n3', 'ng_gia_n4',
                't_ng_gia', 'gt_kh_n1', 'gt_kh_n2', 'gt_kh_n3', 'gt_kh_n4', 't_gt_kh',
                'gt_cl_n1', 'gt_cl_n2', 'gt_cl_n3', 'gt_cl_n4', 't_gt_cl',
                'kh_th_n1', 'kh_th_n2', 'kh_th_n3', 'kh_th_n4', 't_kh_th'], true)) {
                $this->form[$f] = (float) $v;
            } elseif (str_starts_with($f, 'ngay_')) {
                $this->form[$f] = $this->dateOnly($v);
            } else {
                $this->form[$f] = (string) $v;
            }
        }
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
            'form.ma_ts_tgng' => ['required', 'string', 'max:20'],
            'form.so_ct' => ['required', 'string', 'max:12'],
            'form.ma_ldtg' => ['required', 'string', 'max:20'],
        ], [
            'form.ma_ts.required' => 'Mã tài sản không được rỗng.',
            'form.ma_ts_tgng.required' => 'Mã đánh giá không được rỗng.',
            'form.so_ct.required' => 'Số chứng từ không được rỗng.',
            'form.ma_ldtg.required' => 'Lý do tăng giảm không được rỗng.',
        ]);

        // Bảng map field form → tên param SP gốc (đúng case theo sys.parameters).
        $spMap = [
            'ma_ts' => 'pMa_ts', 'ma_ts_tgng' => 'pMa_ts_tgng', 'dien_giai' => 'pDien_giai',
            'tang_giam' => 'pTang_giam', 'ma_ldtg' => 'pMa_ldtg', 'so_ct' => 'pSo_ct',
            'ngay_ct' => 'pNgay_ct', 'ngay_tg' => 'pNgay_tg', 'ngay_gt_cl' => 'pNgay_gt_cl',
            'ngay_bdkh' => 'pNgay_bdkh', 'ngay_tkh' => 'pNgay_tkh', 'ngay_giam' => 'pNgay_giam',
            'tinh_kh' => 'pTinh_kh', 'st_kh' => 'pSt_kh', 'tl_kh' => 'pTl_kh',
            'so_luong' => 'pSo_luong', 'sua_kh' => 'pSua_kh', 'is_giam' => 'pIs_giam',
            'is_tkh' => 'pIs_tkh', 'ksd' => 'pKsd',
            'ng_gia_n1' => 'pNg_gia_n1', 'ng_gia_n2' => 'pNg_gia_n2',
            'ng_gia_n3' => 'pNg_gia_n3', 'ng_gia_n4' => 'pNg_gia_n4', 't_ng_gia' => 'pT_ng_gia',
            'gt_kh_n1' => 'pGt_kh_n1', 'gt_kh_n2' => 'pGt_kh_n2', 'gt_kh_n3' => 'pGt_kh_n3',
            'gt_kh_n4' => 'pGt_kh_n4', 't_gt_kh' => 'pT_gt_kh',
            'gt_cl_n1' => 'pGt_cl_n1', 'gt_cl_n2' => 'pGt_cl_n2', 'gt_cl_n3' => 'pGt_cl_n3',
            'gt_cl_n4' => 'pGt_cl_n4', 't_gt_cl' => 'pT_gt_cl',
            'kh_th_n1' => 'pKh_th_n1', 'kh_th_n2' => 'pKh_th_n2', 'kh_th_n3' => 'pKh_th_n3',
            'kh_th_n4' => 'pKh_th_n4', 't_kh_th' => 'pT_kh_th',
        ];
        $payload = ['pMa_cty' => $this->companyId(), 'pCUser' => $this->lUser()];

        foreach ($spMap as $field => $param) {
            $value = $this->form[$field] ?? '';
            if (in_array($field, ['tinh_kh', 'sua_kh', 'is_giam', 'is_tkh', 'ksd', 'tang_giam'], true)) {
                $payload[$param] = (bool) $value;
            } elseif (in_array($field, ['so_luong', 'st_kh', 'tl_kh', 'ng_gia_n1', 'ng_gia_n2', 'ng_gia_n3', 'ng_gia_n4',
                't_ng_gia', 'gt_kh_n1', 'gt_kh_n2', 'gt_kh_n3', 'gt_kh_n4', 't_gt_kh',
                'gt_cl_n1', 'gt_cl_n2', 'gt_cl_n3', 'gt_cl_n4', 't_gt_cl',
                'kh_th_n1', 'kh_th_n2', 'kh_th_n3', 'kh_th_n4', 't_kh_th'], true)) {
                $payload[$param] = (float) $value;
            } else {
                $payload[$param] = trim((string) $value);
            }
        }

        // Các param còn lại của SP (4 nguồn vốn dạng "0" — cột Ng_gia_n10...) — gửi 0 để không NULL.
        foreach (['pNg_gia_n10', 'pNg_gia_n20', 'pNg_gia_n30', 'pNg_gia_n40', 'pT_ng_gia0',
            'pGt_kh_n10', 'pGt_kh_n20', 'pGt_kh_n30', 'pGt_kh_n40', 'pT_gt_kh0',
            'pGt_cl_n10', 'pGt_cl_n20', 'pGt_cl_n30', 'pGt_cl_n40', 'pT_gt_cl0',
            'pKh_th_n10', 'pKh_th_n20', 'pKh_th_n30', 'pKh_th_n40', 'pT_kh_th0'] as $k) {
            $payload[$k] = 0;
        }

        if ($this->isEditing) {
            // asFaUpdDmTs1 nhận pLUser (asFaInsDmTs1 chỉ có pCUser).
            $payload['pLUser'] = $this->lUser();
        }

        try {
            $class = $this->isEditing ? AsFaUpdDmTs1::class : AsFaInsDmTs1::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật thay đổi nguyên giá {$payload['pMa_ts_tgng']}."
                : "Đã thêm thay đổi nguyên giá {$payload['pMa_ts_tgng']}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maTs, string $maTsTgng): void
    {
        $this->deleteRow = ['ma_ts' => $maTs, 'ma_ts_tgng' => $maTsTgng];
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if ('' === trim((string) ($this->deleteRow['ma_ts'] ?? ''))) {
            return;
        }

        try {
            $res = AsFaDelDMTS1::call([
                'pMa_cty' => $this->companyId(),
                'pMa_ts' => (string) $this->deleteRow['ma_ts'],
                'pMa_ts_tgng' => (string) $this->deleteRow['ma_ts_tgng'],
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa (pRet={$ret}).");
            }

            $this->statusMessage = 'Đã xóa thay đổi nguyên giá '.$this->deleteRow['ma_ts_tgng'].'.';
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsFaGetDMTS1::call([
                'pMa_cty' => $this->companyId(),
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được thay đổi nguyên giá: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_cty' => $item->ma_cty ?? '',
            'ma_ts' => $item->ma_ts ?? '',
            'ten_ts' => $item->ten_ts ?? '',
            'ma_ts_tgng' => $item->ma_ts_tgng ?? '',
            'dien_giai' => $item->dien_giai ?? '',
            'tang_giam' => (bool) ($item->tang_giam ?? false),
            'ma_ldtg' => $item->ma_ldtg ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => $item->ngay_ct ?? null,
            'ngay_tg' => $item->ngay_tg ?? null,
            'so_luong' => $item->so_luong ?? 0,
            'st_kh' => $item->st_kh ?? 0,
            'tl_kh' => $item->tl_kh ?? 0,
            't_ng_gia' => (float) ($item->t_ng_gia ?? 0),
            't_gt_kh' => (float) ($item->t_gt_kh ?? 0),
            't_gt_cl' => (float) ($item->t_gt_cl ?? 0),
            't_kh_th' => (float) ($item->t_kh_th ?? 0),
            'sua_kh' => (bool) ($item->sua_kh ?? false),
            'is_giam' => (bool) ($item->is_giam ?? false),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        return view('catalog::fa.vch.fadgts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maTs, string $maTsTgng): ?array
    {
        $rows = AsFaGetDMTS1::call(['pMa_cty' => $this->companyId()]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_ts'] ?? '') === $maTs
                && (string) ($arr['ma_ts_tgng'] ?? '') === $maTsTgng) {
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
