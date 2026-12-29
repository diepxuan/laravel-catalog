<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Task 482 — GL: Thuyết minh báo cáo tài chính (GLRptTMBCTC), menu 02.50.20.
 *
 * Route: `gl.rpt.glrpttmbctc`.
 *
 * 32 mẫu (sysReportInfo menuid 02.50.20) — mỗi mẫu 1 SP `asGLRptBCTCTM*`:
 * `X`, `I`, `IX`, `VI01`, `VI02a`, ... `VIII`.
 *
 * ⚠️ `@pMau` phải = **'200'** (giá trị `mau` trong `GlMauBctcTm*`), KHÔNG phải
 * tên mẫu (`VII`, `X`, `15`...). Với `pMau='200'` + cty **002** → cả 32 mẫu đều
 * có dữ liệu (cộng 500+ dòng).
 */
class Glrpttmbctc extends AbstractReport
{
    /** @var array<string,class-string> mẫu => wrapper class (sysReportInfo menuid 02.50.20) */
    private const MAU_SP = [
        'I' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMI::class,
        'IX' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMIX::class,
        'VI01' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI01::class,
        'VI02a' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI02a::class,
        'VI02B' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI02B::class,
        'VI02c' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI02c::class,
        'VI03' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI03::class,
        'VI04' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI04::class,
        'VI05' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI05::class,
        'VI06' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI06::class,
        'VI0708' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI0708::class,
        'VI08b' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI08b::class,
        'VI09' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI09::class,
        'VI10' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI10::class,
        'VI11' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI11::class,
        'VI12' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI12::class,
        'VI13' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI13::class,
        'VI15A' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI15a::class,
        'VI15c' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTmVI15c::class,
        'VI15D' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI15D::class,
        'VI16' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI16::class,
        'VI17' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI17::class,
        'VI18' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI18::class,
        'VI211' => \Diepxuan\Simba\StoredProcedures\AsGLRptBctcTmVI211::class,
        'VI212' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI212::class,
        'VI23' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI23::class,
        'VI25a' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI25a::class,
        'VI25b' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI25b::class,
        'VI29B' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI29b::class,
        'VII' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVII::class,
        'VIII' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVIII::class,
        'X' => \Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTM::class,
    ];

    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    /** Mẫu báo cáo — hiển thị tên (`VI18`), gửi SP với `pMau='200'`. */
    public string $pMa_mau = 'VII';

    /** Giá trị `mau` thật trong DB (`GlMauBctcTm*`). */
    public string $pMauValue = '200';

    /** Tiêu đề báo cáo (txtTieu_De) — ảnh: "THUYẾT MINH BÁO CÁO TÀI CHÍNH". */
    public string $pTieu_de = 'THUYẾT MINH BÁO CÁO TÀI CHÍNH';

    protected function initialiseFilters(): void
    {
        $this->pNgay1 ??= now()->startOfMonth()->toDateString();
        $this->pNgay2 ??= now()->endOfMonth()->toDateString();
    }

    protected function spClass(): string
    {
        return self::MAU_SP[$this->pMa_mau] ?? self::MAU_SP['VII'];
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pMau'    => $this->pMauValue,
            'pNgay1'  => $this->pNgay1,
            'pNgay2'  => $this->pNgay2,
        ];
    }

    /**
     * Gioi han 300 dong (nhat quan cac report khac).
     */
    public function submit(): void
    {
        parent::submit();

        if (count($this->rows) > 300) {
            $this->rows = array_slice($this->rows, 0, 300);
        }
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrpttmbctc', [
            'rows'    => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
