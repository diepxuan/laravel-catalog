<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Vch;

use Diepxuan\Simba\StoredProcedures\AsGLDKCTGS;
use Diepxuan\Simba\StoredProcedures\AsGLGetDMCTGS;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 255 — GL: Đăng ký chứng từ ghi sổ (GLDKCTGS), menu 02.20.05.
 *
 * Route: `gl.vch.gldkctgs` (tự sinh từ `Gl/Vch/Gldkctgs.php` — menu active,
 * `type = 4`).
 *
 * Nguồn form gốc `frmGLDKCTGS.cs` + DAO `MsSqlGLDKCTGSDAO.cs`:
 *   - `GetData()`       → **`asGLGetDMCTGS`** (`@pMa_cty`) → đọc `GlDmCtgs`
 *     (**52 dòng cty 001**; `pMa_ct=''` → **26 dòng / 14 cột** / **0**).
 *   - `DangKyCTGS(...)` → **`asGLDKCTGS`** (9 tham số incl. `@pRet` OUTPUT) —
 *     đăng ký từng dòng được chọn (checkbox `tag`): `pThang`, `pNam`,
 *     `pMa_ct`, `pTk`, `pTen_ctgs`, `pSo_hieu`, `pNgay`.
 *
 * ⚠️ Các bảng chứng từ: `GlCtGs` = 0 dòng (chưa đăng ký), `GlDmCtgs` = 52,
 * `GlDmCtgsResx` = 136.
 *
 * Form gốc: `frmGLDKCTGS` — `cboKyBc` (Kỳ báo cáo — `GetKyBaoCao`),
 * `txtNgay1/2`, `dgvCTGS` (Danh sách chứng từ: `tag`, `ma_ct`, `tk`,
 * `ten_ctgs`, `so_hieu`, `ngay`), `cmdExecute` ("Đăng Ký"), `cmdExit`.
 */
class Gldkctgs extends Component
{
    public string $pKy_bc = '';

    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pSearch = '';

    /** Các hàng được chọn (ma_ct) — map checkbox `tag` của form gốc. */
    public array $chon = [];

    public ?string $errorMessage = null;

    public ?string $successMessage = null;

    public function mount(): void
    {
        $this->pNgay1 = now()->startOfMonth()->toDateString();
        $this->pNgay2 = now()->toDateString();
    }

    public function dangKy(): void
    {
        $this->successMessage = null;
        $maCty = (string) \CatalogService::company()->id;

        try {
            $rows = AsGLGetDMCTGS::call(['pMa_cty' => $maCty, 'pMa_ct' => '']);
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Không tải được danh mục chứng từ ghi sổ: '.$e->getMessage();

            return;
        }

        $map = collect($rows)->keyBy('ma_ct');
        $n = 0;
        foreach ($this->chon as $maCt) {
            $r = $map->get($maCt);
            if (null === $r) {
                continue;
            }
            try {
                AsGLDKCTGS::call([
                    'pMa_cty' => $maCty,
                    'pThang' => (int) now()->month,
                    'pNam' => (int) now()->year,
                    'pMa_ct' => (string) $r->ma_ct,
                    'pTk' => (string) ($r->tk ?? ''),
                    'pTen_ctgs' => (string) ($r->ten_ctgs ?? ''),
                    'pSo_hieu' => (string) ($r->so_hieu ?? ''),
                    'pNgay' => (int) ($r->ngay !== '' ? $r->ngay : 30),
                ]);
                ++$n;
            } catch (\Throwable $e) {
                report($e);
                $this->errorMessage = 'Lỗi đăng ký chứng từ '.$maCt.': '.$e->getMessage();

                return;
            }
        }

        $this->errorMessage = null;
        $this->successMessage = 'Đã đăng ký '.$n.' chứng từ ghi sổ.';
    }

    public function render(): View
    {
        $maCty = (string) \CatalogService::company()->id;

        try {
            $rows = AsGLGetDMCTGS::call(['pMa_cty' => $maCty, 'pMa_ct' => '']);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục chứng từ ghi sổ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($r) => (object) [
            'ma_ct' => $r->ma_ct ?? '',
            'tk' => $r->tk ?? '',
            'ten_ctgs' => $r->ten_ctgs ?? '',
            'so_hieu' => $r->so_hieu ?? '',
            'ngay' => $r->ngay ?? '',
        ]);

        if ('' !== $this->pSearch) {
            $s = mb_strtolower($this->pSearch);
            $items = $items->filter(static fn ($i) => str_contains(mb_strtolower($i->ma_ct.' '.$i->ten_ctgs.' '.$i->so_hieu), $s));
        }

        return view('catalog::gl.vch.gldkctgs', [
            'items' => $items->slice(0, 300)->values(),
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
