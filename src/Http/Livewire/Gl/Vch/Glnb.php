<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Vch;

use Diepxuan\Simba\StoredProcedures\AsGLDelNB;
use Diepxuan\Simba\StoredProcedures\AsGLGetNB;
use Diepxuan\Simba\StoredProcedures\AsGLInsNB;
use Diepxuan\Simba\StoredProcedures\AsGLUpdNB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 284 + 561 — GL: Chứng từ ngoại bảng (GLNB), menu 02.10.17.
 *
 * Route: `gl.vch.glnb` (metadata voucher, `sysVoucherInfo` voucher_code **NB1**).
 *
 * Ảnh SimbaERP (`glnb-chung-tu-ngoai-bang.webp` + `...-moi.webp`):
 * lưới **14 cột** (Số CT, Ngày CT, Tài khoản, Tỷ giá, Mã ntệ, PS nợ NT, PS có NT,
 * PS nợ, PS có, Diễn giải, cdate, cuser, ldate, luser) + **Mới/Sửa/Xoá/In**
 * (**KHÔNG Đổi mã** — DLL `frmGLNB` ẩn `cmdChgCode`).
 * Modal Mới: Số chứng từ, Ngày chứng từ, Tài khoản, Ngoại tệ, Phát sinh nợ NT,
 * Phát sinh nợ, Phát sinh có NT, Phát sinh có, Diễn giải.
 *
 * 🔑 SP (`sysDAOInfo` table `GLNB`):
 *  - đọc **`asGLGetNB`** (3 `@pMa_cty, @pStt_rec, @pStruct`) →
 *    `Select a.ma_cty, a.ma_ct, a.stt_rec, a.so_ct, a.ngay_ct, a.ma_nt, a.ty_gia,
 *     a.tk, a.dien_giai, a.ps_co, a.ps_co_nt, a.ps_no, a.ps_no_nt, a.luser,
 *     a.ldate, a.cuser, a.cdate from GLNB ...` → **cty 001 = 0 dòng**
 *  - `asGLInsNB` (15: `pMa_cty, pMa_ct, pStt_rec, pSo_ct, pNgay_ct, pMa_nt,
 *    pTy_gia, pTk, pDien_giai, pPs_co, pPs_co_nt, pPs_no, pPs_no_nt, pLUser, pRet`)
 *  - `asGLUpdNB` (15), `asGLDelNB` (3: `pMa_cty, pStt_rec, pRet`)
 *  - `sysVoucherInfo`: voucher_code **NB1**, `ph_table_name=GLNB`,
 *    `ct_table_name=GLNB`, `menuid=02.10.17`; `SiDmCt.ma_ct = NB1` (ph/ct trống)
 */
class Glnb extends Component
{
    public string $pStt_rec = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'ma_ct' => 'NB1', 'stt_rec' => '', 'so_ct' => '', 'ngay_ct' => '',
        'ma_nt' => 'VND', 'ty_gia' => 1, 'tk' => '', 'dien_giai' => '',
        'ps_co' => 0, 'ps_co_nt' => 0, 'ps_no' => 0, 'ps_no_nt' => 0,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    public ?string $deleteSttRec = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'ma_ct' => 'NB1', 'stt_rec' => '', 'so_ct' => '', 'ngay_ct' => date('Y-m-d'),
            'ma_nt' => 'VND', 'ty_gia' => 1, 'tk' => '', 'dien_giai' => '',
            'ps_co' => 0, 'ps_co_nt' => 0, 'ps_no' => 0, 'ps_no_nt' => 0,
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
            $this->errorMessage = 'Không tìm thấy chứng từ ngoại bảng '.$sttRec.'.';

            return;
        }

        $this->form = [
            'ma_ct' => (string) ($row['ma_ct'] ?? ''),
            'stt_rec' => (string) ($row['stt_rec'] ?? ''),
            'so_ct' => (string) ($row['so_ct'] ?? ''),
            'ngay_ct' => $this->dateOnly($row['ngay_ct'] ?? null),
            'ma_nt' => (string) ($row['ma_nt'] ?? ''),
            'ty_gia' => (float) ($row['ty_gia'] ?? 0),
            'tk' => (string) ($row['tk'] ?? ''),
            'dien_giai' => (string) ($row['dien_giai'] ?? ''),
            'ps_co' => (float) ($row['ps_co'] ?? 0),
            'ps_co_nt' => (float) ($row['ps_co_nt'] ?? 0),
            'ps_no' => (float) ($row['ps_no'] ?? 0),
            'ps_no_nt' => (float) ($row['ps_no_nt'] ?? 0),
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
            'form.so_ct' => ['required', 'string', 'max:20'],
            'form.ngay_ct' => ['required', 'date'],
            'form.tk' => ['required', 'string', 'max:20'],
        ], [
            'form.so_ct.required' => 'Số chứng từ không được rỗng.',
            'form.ngay_ct.required' => 'Ngày chứng từ không được rỗng.',
            'form.tk.required' => 'Tài khoản không được rỗng.',
        ]);

        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_ct' => trim((string) $this->form['ma_ct']),
            'pStt_rec' => trim((string) $this->form['stt_rec']),
            'pSo_ct' => trim((string) $this->form['so_ct']),
            'pNgay_ct' => trim((string) $this->form['ngay_ct']),
            'pMa_nt' => trim((string) $this->form['ma_nt']),
            'pTy_gia' => (float) $this->form['ty_gia'],
            'pTk' => trim((string) $this->form['tk']),
            'pDien_giai' => trim((string) $this->form['dien_giai']),
            'pPs_co' => (float) $this->form['ps_co'],
            'pPs_co_nt' => (float) $this->form['ps_co_nt'],
            'pPs_no' => (float) $this->form['ps_no'],
            'pPs_no_nt' => (float) $this->form['ps_no_nt'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $class = $this->isEditing ? AsGLUpdNB::class : AsGLInsNB::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? null;
            if (null !== $ret && 0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật chứng từ ngoại bảng {$payload['pSo_ct']}."
                : "Đã thêm chứng từ ngoại bảng {$payload['pSo_ct']}.";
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
            $res = AsGLDelNB::call([
                'pMa_cty' => $this->companyId(),
                'pStt_rec' => $this->deleteSttRec,
            ]);
            $ret = $res->first()->pRet ?? null;
            if (null !== $ret && 0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa (pRet={$ret}).");
            }

            $this->statusMessage = 'Đã xóa chứng từ ngoại bảng '.$this->deleteSttRec.'.';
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
            $rows = AsGLGetNB::call([
                'pMa_cty' => $this->companyId(),
                'pStt_rec' => $this->pStt_rec,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được chứng từ ngoại bảng: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_cty' => $item->ma_cty ?? '',
            'ma_ct' => $item->ma_ct ?? '',
            'stt_rec' => $item->stt_rec ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => $item->ngay_ct ?? null,
            'ma_nt' => $item->ma_nt ?? '',
            'ty_gia' => (float) ($item->ty_gia ?? 0),
            'tk' => $item->tk ?? '',
            'dien_giai' => $item->dien_giai ?? '',
            'ps_co' => (float) ($item->ps_co ?? 0),
            'ps_co_nt' => (float) ($item->ps_co_nt ?? 0),
            'ps_no' => (float) ($item->ps_no ?? 0),
            'ps_no_nt' => (float) ($item->ps_no_nt ?? 0),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        return view('catalog::gl.vch.glnb', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $sttRec): ?array
    {
        $rows = AsGLGetNB::call([
            'pMa_cty' => $this->companyId(),
            'pStt_rec' => $sttRec,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['stt_rec'] ?? '') === $sttRec) {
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
