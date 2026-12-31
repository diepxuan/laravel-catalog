<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Simba\StoredProcedures\AsGLDelDMCTGS;
use Diepxuan\Simba\StoredProcedures\AsGLGetDMCTGS;
use Diepxuan\Simba\StoredProcedures\AsGLInsDMCTGS;
use Diepxuan\Simba\StoredProcedures\AsGLUpdDMCTGS;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 472 + 553 — GL: Khai báo cách đánh chứng từ ghi sổ (GLDMCTGS), menu 02.20.02.
 *
 * 🔑 **Sửa sai nghiệp vụ** (giống task 523–526 CA voucher): `frmGLDMCTGS` kế thừa
 * **`frmDMView`** (dictionary CRUD) — DLL ẩn `cmdPrint` + `cmdChgCode`:
 *  - Lưới **13 cột**: tag, Mã ctừ, TK, Tên ctừ ghi sổ, Số hiệu, Số ngày, KSD,
 *    Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối
 *  - Nút **Mới / Sửa / Xoá** (KHÔNG Đổi mã, KHÔNG In)
 * Trước đây Portal port thành **report** (`AbstractReport` + report shell) dù
 * menu là dictionary CRUD → chỉ đọc, không sửa/xoá được.
 *
 * SP (sysDAOInfo table `GLDMCTGS`):
 *  - đọc **`asGLGetDMCTGS`** (2 `@pMa_cty, @pMa_ct`) →
 *    `SELECT CAST(0 AS BIT) AS tag, a.ma_cty, a.ma_ct, a.tk, b.ten_tk, a.ten_ctgs,
 *     a.so_hieu, a.ngay, a.stt, a.ksd, a.cuser, a.cdate, a.luser, a.ldate FROM
 *     GLDMCTGS a LEFT JOIN gldmtk b ...` → **26 dòng cả 2 cty (001 & 002)**
 *  - `asGLInsDMCTGS` (10), `asGLUpdDMCTGS` (10)
 *  - `asGLDelDMCTGS` (3: `@pMa_cty, @pMa_ct, @pRet`) — `afChkExistsCodeDict`
 *    → **pRet=50004** nếu chứng từ đã dùng
 *
 * Route giữ nguyên `gl.rpt.gldmctgs` (menu metadata 02.20.02).
 * `GldmctgsQuery` vẫn dùng cho API `api.v1.gl.rpt.gldmctgs`.
 */
class Gldmctgs extends Component
{
    public string $pMa_ct = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'ma_ct' => '', 'tk' => '', 'ten_ctgs' => '', 'so_hieu' => '',
        'ngay' => 30, 'stt' => 1, 'ksd' => false,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    public ?string $deleteMaCt = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'ma_ct' => '', 'tk' => '', 'ten_ctgs' => '', 'so_hieu' => '',
            'ngay' => 30, 'stt' => 1, 'ksd' => false,
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maCt): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maCt);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy khai báo '.$maCt.'.';

            return;
        }

        $this->form = [
            'ma_ct' => (string) ($row['ma_ct'] ?? ''),
            'tk' => (string) ($row['tk'] ?? ''),
            'ten_ctgs' => (string) ($row['ten_ctgs'] ?? ''),
            'so_hieu' => (string) ($row['so_hieu'] ?? ''),
            'ngay' => (int) ($row['ngay'] ?? 30),
            'stt' => (int) ($row['stt'] ?? 0),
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
            'form.ma_ct' => ['required', 'string', 'max:3'],
            'form.ten_ctgs' => ['required', 'string', 'max:50'],
            'form.so_hieu' => ['required', 'string', 'max:3'],
        ], [
            'form.ma_ct.required' => 'Mã chứng từ không được rỗng.',
            'form.ten_ctgs.required' => 'Tên chứng từ ghi sổ không được rỗng.',
            'form.so_hieu.required' => 'Số hiệu không được rỗng.',
        ]);

        $maCt = trim((string) $this->form['ma_ct']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_ct' => $maCt,
            'pTk' => trim((string) $this->form['tk']),
            'pTen_ctgs' => trim((string) $this->form['ten_ctgs']),
            'pSo_hieu' => trim((string) $this->form['so_hieu']),
            'pNgay' => (int) $this->form['ngay'],
            'pStt' => (int) $this->form['stt'],
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $procedure = $this->isEditing ? 'asGLUpdDMCTGS' : 'asGLInsDMCTGS';
            $this->callWriteProcedure($procedure, $payload);
            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật khai báo {$maCt}."
                : "Đã thêm khai báo {$maCt}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maCt): void
    {
        $this->deleteMaCt = $maCt;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaCt = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaCt || '' === trim($this->deleteMaCt)) {
            return;
        }

        try {
            $this->callWriteProcedure('asGLDelDMCTGS', [
                'pMa_cty' => $this->companyId(),
                'pMa_ct' => $this->deleteMaCt,
            ]);
            $this->statusMessage = "Đã xóa khai báo {$this->deleteMaCt}.";
            $this->deleteMaCt = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsGLGetDMCTGS::call([
                'pMa_cty' => $this->companyId(),
                'pMa_ct' => $this->pMa_ct,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được khai báo cách đánh chứng từ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'tag' => $item->tag ?? '',
            'ma_ct' => $item->ma_ct ?? '',
            'tk' => $item->tk ?? '',
            'ten_tk' => $item->ten_tk ?? '',
            'ten_ctgs' => $item->ten_ctgs ?? '',
            'so_hieu' => $item->so_hieu ?? '',
            'ngay' => $item->ngay ?? '',
            'stt' => $item->stt ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        $needle = trim($this->pMa_ct);
        if ('' !== $needle) {
            $s = mb_strtolower($needle);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ct), $s)
                || str_contains(mb_strtolower((string) $it->ten_ctgs), $s))->values();
        }

        return view('catalog::gl.rpt.gldmctgs', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maCt): ?array
    {
        $rows = AsGLGetDMCTGS::call([
            'pMa_cty' => $this->companyId(),
            'pMa_ct' => $maCt,
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_ct'] ?? '') === $maCt) {
                return $arr;
            }
        }

        return null;
    }

    /** @param array<string,mixed> $params */
    private function callWriteProcedure(string $procedure, array $params): void
    {
        $class = match ($procedure) {
            'asGLInsDMCTGS' => AsGLInsDMCTGS::class,
            'asGLUpdDMCTGS' => AsGLUpdDMCTGS::class,
            'asGLDelDMCTGS' => AsGLDelDMCTGS::class,
            default => throw new \RuntimeException("SP không hỗ trợ: {$procedure}"),
        };

        $res = $class::call($params);
        $ret = $res->first()->pRet ?? null;
        if (null !== $ret && 0 !== (int) $ret) {
            if (50004 === (int) $ret) {
                throw new \RuntimeException('Không thể lưu/xoá: mã chứng từ đã được sử dụng (pRet=50004).');
            }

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
