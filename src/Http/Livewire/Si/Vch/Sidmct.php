<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Si\Vch;

use Diepxuan\Simba\StoredProcedures\AsSIDelDMCT;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMCT;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMCT;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMCT;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 477 + 557 — SI: Khai báo các màn hình nhập chứng từ (SIDMCT), menu 90.10.02.
 *
 * 🔑 **Bằng chứng DLL** `SIDMCT.dll/.../frmSIDMCT.cs`:
 * `cmdChgCode.Visible = false`, `cmdDel.Visible = false`,
 * `cmdAdd.Visible = false` → chỉ có **Sửa · Tìm · In · Thoát**
 * (KHÔNG Mới, KHÔNG Xoá, KHÔNG Đổi mã). Danh mục này điều khiển TOÀN BỘ
 * màn hình chứng từ nên SimbaERP khoá thêm/xoá.
 * Form sửa `frmSIDMCTEdit` (kế thừa `frmDMEdit`) — 22 field binding:
 * ma_ct, ma_ct_me, vn_pattern, phan_he, vn_prefix, vn_sequence, vn_postfix,
 * so_lien, stt_nkc, stt_ntxt, ten_ct, tk_co, tk_no, loc_nsd, bp, lo, phi, spct,
 * vv, Vn_width, kieu_trung_so_ct.
 *
 * SP (sysDAOInfo table `SIDMCT`):
 *  - đọc **`asSIGetDMCT`** (5 `@pMa_cty, @pMa_ct, @pPhan_he, @pLanguage, @pStruct`)
 *    → `left join sidmctResX b ... where ... and sd = '1'` → **31 dòng cty 001**
 *  - `asSIInsDMCT` (30), `asSIUpdDMCT` (32 — thêm `pVn_postfix, pLanguage`)
 *  - `asSIDelDMCT` (3: `@pMa_cty, @pMa_ct, @pRet`)
 */
class Sidmct extends Component
{
    public string $pPhan_he = '';

    public string $pMa_ct = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [];

    public bool $showForm = false;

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
            'phan_he' => (string) ($row['phan_he'] ?? ''),
            'ma_ct_me' => (string) ($row['ma_ct_me'] ?? ''),
            'ten_ct' => (string) ($row['ten_ct'] ?? ''),
            'tk_no' => (string) ($row['tk_no'] ?? ''),
            'tk_co' => (string) ($row['tk_co'] ?? ''),
            'ma_nt' => (string) ($row['ma_nt'] ?? ''),
            'so_lien' => (int) ($row['so_lien'] ?? 0),
            'stt_nkc' => (int) ($row['stt_nkc'] ?? 0),
            'stt_ntxt' => (int) ($row['stt_ntxt'] ?? 0),
            'ct_dc' => (bool) ($row['ct_dc'] ?? false),
            'loc_nsd' => (bool) ($row['loc_nsd'] ?? false),
            'vv' => (bool) ($row['vv'] ?? false),
            'spct' => (bool) ($row['spct'] ?? false),
            'phi' => (bool) ($row['phi'] ?? false),
            'bp' => (bool) ($row['bp'] ?? false),
            'lo' => (bool) ($row['lo'] ?? false),
            'sp_post' => (string) ($row['sp_post'] ?? ''),
            'sp_process' => (string) ($row['sp_process'] ?? ''),
            'ph' => (string) ($row['ph'] ?? ''),
            'sd' => (bool) ($row['sd'] ?? true),
            'nxt' => (string) ($row['nxt'] ?? ''),
            'menuid' => (string) ($row['menuid'] ?? ''),
            'vn_prefix' => (string) ($row['vn_prefix'] ?? ''),
            'vn_postfix' => (string) ($row['vn_postfix'] ?? $row['Vn_postfix'] ?? ''),
            'vn_sequence' => (int) ($row['vn_sequence'] ?? 0),
            'vn_pattern' => (string) ($row['vn_pattern'] ?? ''),
            'vn_width' => (int) ($row['vn_width'] ?? 0),
            'kieu_trung_so_ct' => (int) ($row['kieu_trung_so_ct'] ?? 0),
        ];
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
            'form.ma_ct' => ['required', 'string', 'max:20'],
            'form.ten_ct' => ['required', 'string', 'max:255'],
        ], [
            'form.ma_ct.required' => 'Mã chứng từ không được rỗng.',
            'form.ten_ct.required' => 'Tên chứng từ không được rỗng.',
        ]);

        $maCt = trim((string) $this->form['ma_ct']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_ct' => $maCt,
            'pPhan_he' => trim((string) $this->form['phan_he']),
            'pMa_ct_me' => trim((string) $this->form['ma_ct_me']),
            'pTen_ct' => trim((string) $this->form['ten_ct']),
            'pTk_no' => trim((string) $this->form['tk_no']),
            'pTk_co' => trim((string) $this->form['tk_co']),
            'pMa_nt' => trim((string) $this->form['ma_nt']),
            'pSo_lien' => (int) $this->form['so_lien'],
            'pStt_nkc' => (int) $this->form['stt_nkc'],
            'pStt_ntxt' => (int) $this->form['stt_ntxt'],
            'pCt_dc' => (bool) $this->form['ct_dc'],
            'pLoc_nsd' => (bool) $this->form['loc_nsd'],
            'pVv' => (bool) $this->form['vv'],
            'pSpct' => (bool) $this->form['spct'],
            'pPhi' => (bool) $this->form['phi'],
            'pBp' => (bool) $this->form['bp'],
            'pLo' => (bool) $this->form['lo'],
            'pSp_post' => trim((string) $this->form['sp_post']),
            'pSp_process' => trim((string) $this->form['sp_process']),
            'pPh' => trim((string) $this->form['ph']),
            'pSd' => (bool) $this->form['sd'],
            'pNxt' => trim((string) $this->form['nxt']),
            'pMenuid' => trim((string) $this->form['menuid']),
            'pVn_prefix' => trim((string) $this->form['vn_prefix']),
            'pVn_sequence' => (int) $this->form['vn_sequence'],
        ];
        $payload['pVn_postfix'] = trim((string) $this->form['vn_postfix']);
        $payload['pVn_pattern'] = trim((string) $this->form['vn_pattern']);
        $payload['pVn_width'] = (int) $this->form['vn_width'];
        $payload['pKieu_trung_so_ct'] = (int) $this->form['kieu_trung_so_ct'];
        $payload['pLanguage'] = 'vi-VN';

        try {
            $res = AsSIUpdDMCT::call($payload);
            $ret = $res->first()->pRet ?? null;
            if (null !== $ret && 0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = "Đã cập nhật khai báo chứng từ {$maCt}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsSIGetDMCT::call([
                'pMa_cty' => $this->companyId(),
                'pMa_ct' => $this->pMa_ct,
                'pPhan_he' => $this->pPhan_he,
                'pLanguage' => 'vi-VN',
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được khai báo màn hình chứng từ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_ct' => $item->ma_ct ?? '',
            'phan_he' => $item->phan_he ?? '',
            'ten_ct' => $item->ten_ct ?? '',
            'ma_ct_me' => $item->ma_ct_me ?? '',
            'tk_no' => $item->tk_no ?? '',
            'tk_co' => $item->tk_co ?? '',
            'ma_nt' => $item->ma_nt ?? '',
            'so_lien' => $item->so_lien ?? '',
            'stt_nkc' => $item->stt_nkc ?? '',
            'stt_ntxt' => $item->stt_ntxt ?? '',
            'sd' => (bool) ($item->sd ?? false),
            'menuid' => $item->menuid ?? '',
            'vn_prefix' => $item->vn_prefix ?? '',
            'vn_sequence' => $item->vn_sequence ?? '',
            'vn_postfix' => $item->vn_postfix ?? $item->Vn_postfix ?? '',
            'vn_pattern' => $item->vn_pattern ?? '',
            'vn_width' => $item->vn_width ?? '',
            'kieu_trung_so_ct' => $item->kieu_trung_so_ct ?? '',
            'sp_post' => $item->sp_post ?? '',
            'sp_process' => $item->sp_process ?? '',
            'ph' => $item->ph ?? '',
            'nxt' => $item->nxt ?? '',
            'ct_dc' => (bool) ($item->ct_dc ?? false),
            'loc_nsd' => (bool) ($item->loc_nsd ?? false),
            'vv' => (bool) ($item->vv ?? false),
            'spct' => (bool) ($item->spct ?? false),
            'phi' => (bool) ($item->phi ?? false),
            'bp' => (bool) ($item->bp ?? false),
            'lo' => (bool) ($item->lo ?? false),
        ]);

        if ('' !== trim($this->pPhan_he)) {
            $s = mb_strtolower($this->pPhan_he);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->phan_he), $s))->values();
        }
        if ('' !== trim($this->pMa_ct)) {
            $s = mb_strtolower($this->pMa_ct);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ct), $s)
                || str_contains(mb_strtolower((string) $it->ten_ct), $s))->values();
        }

        return view('catalog::si.vch.sidmct', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maCt): ?array
    {
        $rows = AsSIGetDMCT::call([
            'pMa_cty' => $this->companyId(),
            'pMa_ct' => $maCt,
            'pPhan_he' => '',
            'pLanguage' => 'vi-VN',
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_ct'] ?? '') === $maCt) {
                return $arr;
            }
        }

        return null;
    }

    private function companyId(): string
    {
        return (string) \CatalogService::company()->id;
    }
}
