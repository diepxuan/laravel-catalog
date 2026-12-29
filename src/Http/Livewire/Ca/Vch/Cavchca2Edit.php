<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-04-15 23:57:08
 */

namespace Diepxuan\Catalog\Http\Livewire\Ca\Vch;

use Diepxuan\Catalog\Models\Simba\ArDmKh;
use Diepxuan\Catalog\Models\Simba\CaCt2;
use Diepxuan\Simba\StoredProcedures\AsCADelCT2;
use Diepxuan\Simba\StoredProcedures\AsCAGetPH2;
use Diepxuan\Simba\StoredProcedures\AsCAInsCT2;
use Diepxuan\Simba\StoredProcedures\AsCAInsPH2;
use Diepxuan\Simba\StoredProcedures\AsCAUpdPH2;
use Diepxuan\Simba\StoredProcedures\AsChkSoCt;
use Diepxuan\Simba\StoredProcedures\AsGetSoCt;
use Diepxuan\Simba\StoredProcedures\AsGetSoDuKh;
use Diepxuan\Simba\StoredProcedures\AsGetSttRec;
use Diepxuan\Simba\StoredProcedures\AsPostCaPh2_glct;
use Diepxuan\Simba\StoredProcedures\AsProcessCT;
use Illuminate\Support\Collection;
use Livewire\Component;

class Cavchca2Edit extends Component
{
    // Constants cho cấu hình
    const MA_CT          = 'CA2';
    const DEFAULT_TK_CO  = '1111'; // TK Có mặc định cho phiếu chi (tiền ra khỏi quỹ)
    const DEFAULT_TK_NO  = '331';  // TK Nợ mặc định cho dòng chi tiết (phải trả NCC)
    const DEFAULT_MA_NT  = 'VND';
    const DEFAULT_TY_GIA = 1;
    // Property nhận từ bên ngoài (Baono component)
    public ?string $sttRec = '';

    public ?string $pMa_Kh = null;
    public $pKh;
    public string $pDien_Giai = '';
    public $pTk_Co            = self::DEFAULT_TK_CO;
    public $pNgay_Ct;
    public $pSo_Ct;
    public $pNgay_Lap;
    public $pDia_Chi    = '';
    public $pNguoi_Gd   = '';
    public $pMa_Nt      = self::DEFAULT_MA_NT;
    public $pTy_Gia     = self::DEFAULT_TY_GIA;
    public $pT_Tien_Nt  = 0;
    public $pT_Thue     = 0; // Tự động = 0
    public $pT_TT       = 0; // Tự động = tổng cộng
    public $pT_Thue_Nt  = 0; // Tự động = 0
    public $pT_TT_Nt    = 0; // Tự động = tổng NT
    public $pKht_Tain   = '0'; // Tự động = 0
    public $pTrang_Thai = ''; // Tự động = '' (theo SQL history)
    public $pPost2Gl    = ''; // Tự động = '' (theo SQL history)

    public Collection $pCts;
    public $pSoDu;
    public $pTong_Ps_No = 0;

    // Properties cho sửa phiếu
    public $pStt_Rec = ''; // stt_rec của phiếu cần sửa (nếu có)
    public $pMode    = 'create'; // 'create' hoặc 'edit'

    // Số dư cho từng dòng chi tiết
    public Collection $pSoDuCts;

    protected $rules = [
        'pMa_Kh'          => 'required',
        'pTk_Co'          => 'required',
        'pNgay_Ct'        => 'required|date',
        'pNgay_Lap'       => 'required|date',
        'pDia_Chi'        => 'nullable|string|max:255',
        'pNguoi_Gd'       => 'nullable|string|max:30',
        'pMa_Nt'          => 'required|string|size:3',
        'pTy_Gia'         => 'required|numeric|min:0',
        'pCts.*.ma_tk'    => 'required',
        'pCts.*.ps_no'    => 'required|numeric|min:0',
        'pCts.*.ps_co'    => 'nullable|numeric|min:0',
        'pCts.*.ps_no_nt' => 'nullable|numeric|min:0',
        'pCts.*.ps_co_nt' => 'nullable|numeric|min:0',
        'pCts.*.ma_kh'    => 'nullable|string|max:20',
        'pCts.*.ma_hd'    => 'nullable|string|max:20',
        'pCts.*.ma_bp'    => 'nullable|string|max:20',
        'pCts.*.ma_phi'   => 'nullable|string|max:20',
        'pCts.*.ma_spct'  => 'nullable|string|max:20',
        'pCts.*.ma_lo'    => 'nullable|string|max:20',
        'pCts.*.ma_ku'    => 'nullable|string|max:20',
    ];

    protected $messages = [
        'pMa_Kh.required'       => 'Vui lòng chọn khách hàng',
        'pTk_Co.required'       => 'Vui lòng chọn tài khoản Có',
        'pNgay_Ct.required'     => 'Vui lòng chọn ngày chứng từ',
        'pNgay_Ct.date'         => 'Ngày chứng từ không hợp lệ',
        'pNgay_Lap.required'    => 'Vui lòng chọn ngày lập',
        'pNgay_Lap.date'        => 'Ngày lập không hợp lệ',
        'pMa_Nt.required'       => 'Vui lòng chọn mã ngoại tệ',
        'pMa_Nt.size'           => 'Mã ngoại tệ phải có 3 ký tự',
        'pTy_Gia.required'      => 'Vui lòng nhập tỷ giá',
        'pTy_Gia.numeric'       => 'Tỷ giá phải là số',
        'pTy_Gia.min'           => 'Tỷ giá phải lớn hơn hoặc bằng 0',
        'pCts.*.ma_tk.required' => 'Vui lòng chọn tài khoản Nợ',
        'pCts.*.ps_no.required' => 'Vui lòng nhập số tiền',
        'pCts.*.ps_no.numeric'  => 'Số tiền phải là số',
        'pCts.*.ps_no.min'      => 'Số tiền phải lớn hơn hoặc bằng 0',
        'pCts.*.ps_co.numeric'  => 'Số tiền phải là số',
        'pCts.*.ps_co.min'      => 'Số tiền phải lớn hơn hoặc bằng 0',
    ];

    /**
     * @param null|string $id stt_rec khi route la {id}/edit (auto-register
     *                        truyen tham so route vao mount). Khong co khi /create.
     */
    public function mount(?string $id = null): void
    {
        // Route {id}/edit truyen id -> nap phieu de sua. Truoc day mount()
        // khong nhan tham so nen form LUON o che do tao moi (bug CA2/CA4).
        if (null !== $id && '' !== trim($id)) {
            $this->sttRec = trim($id);
        }

        $this->pNgay_Ct  = now()->toDateString();
        $this->pNgay_Lap = now()->toDateString();
        $this->pNguoi_Gd = \Auth::user()->name ?? '';
        $this->pCts      = collect();
        $this->pSoDuCts  = collect();
        $this->addRow();

        $this->pSo_Ct = AsGetSoCt::call([
            'pMa_ct'   => self::MA_CT,
            'pMa_Cty'  => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pNgay_Ct' => $this->pNgay_Ct,
        ]);

        // Lấy mã ngoại tệ mặc định từ CatalogService
        $this->pMa_Nt = \CatalogService::ma_Nt() ?: self::DEFAULT_MA_NT;

        // Nếu có stt_rec từ bên ngoài truyền vào, load phiếu để sửa
        if (!empty($this->sttRec)) {
            $this->pStt_Rec = $this->sttRec;
            $this->loadPhieu();
        } elseif (!empty($this->pStt_Rec)) {
            $this->loadPhieu();
        }
    }

    /**
     * Xử lý khi sttRec thay đổi từ bên ngoài.
     *
     * @param mixed $value
     */
    public function updatedSttRec($value): void
    {
        if (!empty($value)) {
            $this->pStt_Rec = $value;
            $this->loadPhieu();
        } else {
            // Reset form khi sttRec rỗng
            $this->resetForm();
        }
    }

    /**
     * Chuan hoa gia tri ngay tu SP (co the la string hoac Carbon) ve 'Y-m-d'.
     */
    protected function toDate(mixed $value): ?string
    {
        if (null === $value || '' === $value) {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        $timestamp = strtotime((string) $value);

        return false === $timestamp ? null : date('Y-m-d', $timestamp);
    }

    public function loadPhieu(): void
    {
        if (empty($this->pStt_Rec)) {
            return;
        }

        // Load header từ stored procedure
        $result = AsCAGetPH2::call([
            // Phai truyen ma cong ty: khong co fallback, thieu se nem loi.
            // Truoc day bo trong -> SP nhan null -> loc sai cong ty.
            'pMa_cty'  => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pStt_rec' => $this->pStt_Rec,
            // SP asCAGetPH1/PH2 BAT BUOC @pMa_ct: neu thieu -> tra 0 dong
            // -> form luon o che do tao moi du mo dung /{id}/edit.
            'pMa_ct'   => self::MA_CT,
        ]);
        $caPh2 = $result->first();

        if ($caPh2) {
            $this->pMode     = 'edit';
            $this->pSo_Ct    = $caPh2->so_ct;
            // SP raw tra ve string (khong phai Carbon) -> phai chuan hoa
            // truoc khi goi toDateString(), neu khong se fatal.
            $this->pNgay_Ct  = $this->toDate($caPh2->ngay_ct ?? null);
            $this->pNgay_Lap = $this->toDate($caPh2->ngay_lct ?? $caPh2->ngay_ct ?? null);
            // Không load các trường tự động: pKht_Tain, pTrang_Thai, pPost2Gl
            // Chỉ load các trường cần thiết từ phiếu cũ
            $this->pMa_Kh     = $caPh2->ma_kh;
            $this->pDia_Chi   = $caPh2->dia_chi;
            $this->pNguoi_Gd  = $caPh2->nguoi_gd;
            $this->pDien_Giai = $caPh2->dien_giai;
            $this->pTk_Co     = $caPh2->tk_co;
            $this->pMa_Nt     = $caPh2->ma_nt;
            $this->pTy_Gia    = $caPh2->ty_gia;
            // Các trường pT_Thue, pT_TT, pT_Thue_Nt, pT_TT_Nt sẽ tự động tính toán lại

            // Load chi tiết
            // Bat buoc loc ma_cty tuong minh (global scope onlyFirstCompany da bo).
            $caCt2s = CaCt2::query()
                ->where('ma_cty', \Diepxuan\Catalog\Support\CompanyCode::current())
                ->where('stt_rec', $this->pStt_Rec)
                ->orderBy('stt_rec0')
                ->get()
            ;

            $this->pCts     = collect();
            $this->pSoDuCts = collect();

            foreach ($caCt2s as $index => $caCt2) {
                $this->pCts->push([
                    'ma_tk'     => $caCt2->tk,
                    'dien_giai' => $caCt2->dien_giai,
                    'ps_no'     => $caCt2->ps_no,
                    'ps_co'     => $caCt2->ps_co,
                    'ps_no_nt'  => $caCt2->ps_no_nt,
                    'ps_co_nt'  => $caCt2->ps_co_nt,
                    'ma_kh'     => $caCt2->ma_kh,
                    'ma_hd'     => $caCt2->ma_hd,
                    'ma_bp'     => $caCt2->ma_bp,
                    'ma_phi'    => $caCt2->ma_phi,
                    'ma_spct'   => $caCt2->ma_spct,
                    'ma_lo'     => $caCt2->ma_lo,
                    'ma_ku'     => $caCt2->ma_ku,
                ]);

                // Khởi tạo số dư cho từng dòng (sẽ được tính sau)
                $this->pSoDuCts->put($index, null);
            }

            // Tính tổng
            $this->calculateTotal();
            $this->calculateForeignCurrency();

            // Update khách hàng info và số dư
            $this->updateKhachHang();
            $this->updateSoDu();
            $this->updateSoDuTungDong();
        }
    }

    public function updatedPMaKh($value): void
    {
        $this->updateKhachHang($value);
    }

    public function updated($property): void
    {

        if ('pDien_Giai' === $property) {
            // Auto-fill diễn giải mới vào tất cả các dòng chi tiết
            $this->pCts = $this->pCts->map(function ($row) {
                $row['dien_giai'] = $this->pDien_Giai;

                return $row;
            });
        }

        if ('pNgay_Ct' === $property) {
            // Khi thay đổi ngày chứng từ, cập nhật số dư
            $this->updateSoDu();
        }

        if ('pMa_Kh' === $property) {
            // Khi thay đổi mã KH, cập nhật số dư
            $this->updateSoDu();
        }

        if (str_contains($property, 'pCts')) {
            $this->calculateTotal();
            $this->calculateForeignCurrency();

            // Nếu thay đổi tài khoản trong chi tiết, cập nhật số dư
            if (str_contains($property, 'ma_tk')) {
                $this->updateSoDuChiTiet();
            }
        }

        if (\in_array($property, ['pTong_Ps_No', 'pTy_Gia'], true)) {
            $this->calculateForeignCurrency();
        }
    }

    public function calculateTotal(): void
    {
        $this->pTong_Ps_No = $this->pCts->sum(static fn ($item) => (float) ($item['ps_no'] ?? 0));

        // Tổng thanh toán = Tổng phát sinh nợ (vì không có thuế)
        $this->pT_TT   = $this->pTong_Ps_No;
        $this->pT_Thue = 0; // Luôn = 0
    }

    public function calculateForeignCurrency(): void
    {
        // Tính tiền ngoại tệ
        $this->pT_Tien_Nt = $this->pTong_Ps_No * $this->pTy_Gia;
        $this->pT_Thue_Nt = 0; // Luôn = 0
        $this->pT_TT_Nt   = $this->pT_Tien_Nt; // = tổng NT (vì không có thuế)

        // Cập nhật ps_no_nt và ps_co_nt cho từng dòng
        $this->pCts = $this->pCts->map(function ($row) {
            $row['ps_no_nt'] = ($row['ps_no'] ?? 0) * $this->pTy_Gia;
            $row['ps_co_nt'] = ($row['ps_co'] ?? 0) * $this->pTy_Gia;

            return $row;
        });
    }

    /**
     * Xử lý khi nhấn Enter trong ô số tiền
     * Tự động thêm dòng mới và focus vào dòng tiếp theo.
     *
     * @param mixed $index
     */
    public function handleEnter($index): void
    {
        // Nếu đang ở dòng cuối cùng, thêm dòng mới
        if ($index === $this->pCts->count() - 1) {
            $this->addRow();
        }
    }

    public function submit(): void
    {
        // Loại bỏ các dòng có số tiền = 0 trước khi validate
        $this->removeEmptyRows();

        $this->validate();

        // Kiểm tra khóa sổ liệu kỳ (SiSetup.ngay_ks) — tương đương validation
        // `ngay_ct > ngay_ks` của CAVchCA3.dll trước khi post GL.
        try {
            app(\Diepxuan\Catalog\Services\KhoaSo::class)
                ->assertDocumentDateNotLocked($this->pNgay_Ct);
        } catch (\Diepxuan\Catalog\Services\KhoaSoException $exception) {
            $this->addError('pNgay_Ct', $exception->getMessage());

            return;
        }

        if ($this->pTong_Ps_No <= 0) {
            $this->addError('pCts', 'Tổng phát sinh nợ phải lớn hơn 0');

            return;
        }

        // Generate So Ct if empty
        if (empty($this->pSo_Ct)) {
            $this->pSo_Ct = AsGetSoCt::call([
                'pMa_ct'   => self::MA_CT,
                'pMa_Cty'  => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pNgay_Ct' => $this->pNgay_Ct,
            ]);
        }

        $maCty = \Diepxuan\Catalog\Support\CompanyCode::current();
        $user  = \CatalogService::simbaUser();
        $lUser = $user->username ?? '';

        // Xác định mode: create hoặc edit
        $isEditMode = !empty($this->pStt_Rec) && 'edit' === $this->pMode;

        // Check số chứng từ
        $checkSoCt = AsChkSoCt::call([
            'pMa_Cty'  => $maCty,
            'pMa_Ct'   => 'CA2',
            'pStt_Rec' => $isEditMode ? $this->pStt_Rec : '0', // 0 cho tạo mới
            'pSo_ct'   => $this->pSo_Ct,
            'pNgay_ct' => $this->pNgay_Ct,
        ]);

        // Transaction to ensure atomicity
        \DB::transaction(function () use ($maCty, $lUser, $isEditMode): void {
            if ($isEditMode) {
                // MODE SỬA PHIẾU
                $stt_rec = $this->pStt_Rec;

                // 1. Process chứng từ để unlock (mode 2 = sửa/xóa)
                AsProcessCT::call([
                    'pMa_cty'  => $maCty,
                    'pMa_Ct'   => 'CA2',
                    'pStt_rec' => $stt_rec,
                    'pMode'    => '2',
                ]);

                // 2. Xóa chi tiết cũ
                $deleteDetailsResult = AsCADelCT2::call([
                    'pMa_cty'  => $maCty,
                    'pStt_rec' => $stt_rec,
                ]);

                // Lấy giá trị output parameter pRet
                $deleteDetailsRet = $deleteDetailsResult->first()->pRet ?? null;

                if (0 !== $deleteDetailsRet) {
                    throw new \Exception('Không thể xóa chi tiết cũ. Lỗi SQL: ' . $deleteDetailsRet);
                }

                // 3. Update Header bằng stored procedure
                $updateHeaderResult = AsCAUpdPH2::call([
                    'pMa_cty'     => $maCty,
                    'pStt_rec'    => $stt_rec,
                    'pMa_ct'      => 'CA2',
                    'pSo_ct'      => $this->pSo_Ct,
                    'pNgay_ct'    => $this->pNgay_Ct,
                    'pNgay_lct'   => $this->pNgay_Lap,
                    'pKht_tain'   => $this->pKht_Tain,
                    'pMa_kh'      => $this->pMa_Kh,
                    'pDia_chi'    => $this->pDia_Chi,
                    'pNguoi_gd'   => $this->pNguoi_Gd,
                    'pDien_giai'  => $this->pDien_Giai,
                    'pTk_co'      => $this->pTk_Co,
                    'pMa_nt'      => $this->pMa_Nt,
                    'pTy_gia'     => $this->pTy_Gia,
                    'pT_tien_nt'  => $this->pT_Tien_Nt,
                    'pT_tien'     => $this->pTong_Ps_No,
                    'pT_Thue'     => $this->pT_Thue,
                    'pT_Tt_nt'    => $this->pT_TT_Nt,
                    'pT_Tt'       => $this->pT_TT,
                    'pTrang_thai' => '', // Luôn rỗng theo SQL history
                    'pPost2gl'    => '', // Luôn rỗng theo SQL history
                    'pLUser'      => $lUser,
                ]);

                // Lấy giá trị output parameter pRet
                $updateHeaderRet = $updateHeaderResult->first()->pRet ?? null;

                if (0 !== $updateHeaderRet) {
                    throw new \Exception('Không thể cập nhật phiếu chi. Lỗi SQL: ' . $updateHeaderRet);
                }
            } else {
                // MODE TẠO MỚI
                // Lấy stt_rec từ stored procedure
                $stt_rec_result = AsGetSttRec::call([
                    'pMa_cty' => $maCty,
                    'pMa_Ct'  => 'CA2',
                ]);


                $stt_rec = $stt_rec_result->first()->pStt_rec ?? '';


                if (empty($stt_rec)) {
                    throw new \Exception('Không thể lấy stt_rec từ AsGetSttRec. Vui lòng kiểm tra stored procedure.');
                }

                // 1. Insert Header bằng stored procedure
                $insertHeaderResult = AsCAInsPH2::call([
                    'pMa_cty'     => $maCty,
                    'pStt_rec'    => $stt_rec,
                    'pMa_ct'      => 'CA2',
                    'pSo_ct'      => $this->pSo_Ct,
                    'pNgay_ct'    => $this->pNgay_Ct,
                    'pNgay_lct'   => $this->pNgay_Lap,
                    'pKht_tain'   => $this->pKht_Tain,
                    'pMa_kh'      => $this->pMa_Kh,
                    'pDia_chi'    => $this->pDia_Chi,
                    'pNguoi_gd'   => $this->pNguoi_Gd,
                    'pDien_giai'  => $this->pDien_Giai,
                    'pTk_co'      => $this->pTk_Co,
                    'pMa_nt'      => $this->pMa_Nt,
                    'pTy_gia'     => $this->pTy_Gia,
                    'pT_tien_nt'  => $this->pT_Tien_Nt,
                    'pT_tien'     => $this->pTong_Ps_No,
                    'pT_Thue'     => $this->pT_Thue,
                    'pT_Tt_nt'    => $this->pT_TT_Nt,
                    'pT_Tt'       => $this->pT_TT,
                    'pTrang_thai' => '', // Luôn rỗng theo SQL history
                    'pPost2gl'    => '', // Luôn rỗng theo SQL history
                    'pLUser'      => $lUser,
                ]);

                // Lấy giá trị output parameter pRet
                $insertHeaderRet = (int) ($insertHeaderResult->first()->pRet ?? 0);

                if (0 !== $insertHeaderRet) {
                    throw new \Exception('Không thể lưu phiếu chi. Lỗi SQL: ' . $insertHeaderRet);
                }
            }

            // 4. Insert Details bằng stored procedure (chung cho cả create và edit)
            foreach ($this->pCts as $index => $row) {
                if (empty($row['ma_tk']) || empty($row['ps_no'])) {
                    continue;
                }

                $stt_rec0 = str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);

                $insertDetailResult = AsCAInsCT2::call([
                    'pMa_cty'    => $maCty,
                    'pStt_rec'   => $stt_rec,
                    'pStt_rec0'  => $stt_rec0,
                    'pTk'        => $row['ma_tk'],
                    'pPs_no'     => $row['ps_no'] ?? 0,
                    'pPs_co'     => $row['ps_co'] ?? 0,
                    'pPs_no_nt'  => $row['ps_no_nt'] ?? 0,
                    'pPs_co_nt'  => $row['ps_co_nt'] ?? 0,
                    'pDien_giai' => $row['dien_giai'] ?? $this->pDien_Giai,
                    'pMa_kh'     => $row['ma_kh'] ?? $this->pMa_Kh,
                    'pMa_ku'     => $row['ma_ku'] ?? '',
                    'pMa_lo'     => $row['ma_lo'] ?? '',
                    'pMa_bp'     => $row['ma_bp'] ?? '',
                    'pMa_hd'     => $row['ma_hd'] ?? '',
                    'pMa_phi'    => $row['ma_phi'] ?? '',
                    'pMa_spct'   => $row['ma_spct'] ?? '',
                ]);

                // Lấy giá trị output parameter pRet
                $insertDetailRet = $insertDetailResult->first()->pRet ?? null;

                if (0 !== $insertDetailRet) {
                    throw new \Exception('Không thể lưu chi tiết dòng ' . ($index + 1) . '. Lỗi SQL: ' . $insertDetailRet);
                }
            }

            // 5. Process chứng từ (mode 1 = tạo mới/xác nhận sửa)
            AsProcessCT::call([
                'pMa_cty'  => $maCty,
                'pMa_Ct'   => 'CA2',
                'pStt_rec' => $stt_rec,
                'pMode'    => '1',
            ]);

            // 6. Post to GL
            AsPostCaPh2_glct::call([
                'pMa_cty'  => $maCty,
                'pStt_rec' => $stt_rec,
            ]);
        });

        $message = $isEditMode
            ? 'Cập nhật phiếu chi thành công.'
            : 'Lưu phiếu chi thành công.';
        session()->flash('message', $message);

        // Reset form
        $this->reset([
            'pDien_Giai', 'pCts', 'pSo_Ct', 'pTong_Ps_No',
            'pDia_Chi', 'pNguoi_Gd', 'pSoDu', 'pSoDuCts',
        ]);
        // Các trường pT_Thue, pT_TT, pKht_Tain, pTrang_Thai, pPost2Gl sẽ tự động set giá trị mặc định

        // Nếu đang ở chế độ tạo mới, reset hoàn toàn
        if ('create' === $this->pMode) {
            // Giữ nguyên pMa_Nt = 'VND' và pTy_Gia = 1
            // Các trường ngoại tệ sẽ tự động tính toán lại
            $this->mount();
        } else {
            // Nếu đang sửa, chỉ reset một phần và giữ stt_rec
            $this->pCts     = collect();
            $this->pSoDuCts = collect();
            $this->addRow();
            $this->calculateTotal();
            $this->calculateForeignCurrency();
        }
    }

    public function updateKhachHang($ma_kh = null): void
    {
        // Nếu có ma_kh từ parameter, cập nhật pMa_Kh
        if ($ma_kh) {
            $this->pMa_Kh = $ma_kh;
        }


        $this->pKh = ArDmKh::query()->where('ma_cty', \Diepxuan\Catalog\Support\CompanyCode::current())->where('ma_kh', $this->pMa_Kh)->first();
        if ($this->pKh) {
            $this->pDien_Giai = 'Thanh toán nhà cung cấp ' . $this->pKh->ten_kh;
            $this->pDia_Chi   = $this->pKh->dia_chi ?? '';
            $this->pNguoi_Gd  = $this->pKh->nguoi_gd ?? '';

            // Auto-fill mã khách hàng và diễn giải vào các dòng chi tiết
            $this->pCts = $this->pCts->map(function ($row) {
                $row['ma_kh']     = $this->pMa_Kh;
                $row['dien_giai'] = $this->pDien_Giai;

                return $row;
            });

            // Lấy số dư khách hàng nếu có đủ thông tin
            $this->updateSoDu();
        }
    }

    public function updateSoDu(): void
    {
        if (empty($this->pMa_Kh) || empty($this->pNgay_Ct)) {
            $this->pSoDu = 0;

            return;
        }

        try {
            // Lấy số dư tổng - lấy số dư của tài khoản đầu tiên trong chi tiết
            $tk = null;
            foreach ($this->pCts as $row) {
                if (!empty($row['ma_tk'])) {
                    $tk = $row['ma_tk'];

                    break;
                }
            }

            if ($tk) {
                $soDuResult = AsGetSoDuKh::call([
                    'pMa_Cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                    'pMa_kh'  => $this->pMa_Kh,
                    'pTk'     => $tk,
                    'pNgay'   => $this->pNgay_Ct,
                ]);

                // SP class đã được sửa để luôn trả về float
                $this->pSoDu = is_numeric($soDuResult) ? (float) $soDuResult : 0;
            } else {
                $this->pSoDu = 0;
            }
        } catch (\Exception $e) {
            $this->pSoDu = 0;
        }

        // Cập nhật số dư cho từng dòng
        $this->updateSoDuTungDong();
    }

    public function updateSoDuChiTiet(): void
    {
        // Cập nhật số dư khi thay đổi tài khoản trong chi tiết
        $this->updateSoDu();
        $this->updateSoDuTungDong();
    }

    public function updateSoDuTungDong(): void
    {
        // Tính số dư cho từng dòng chi tiết
        $this->pSoDuCts = collect();

        foreach ($this->pCts as $index => $row) {
            $soDuValue = 0;

            if (!empty($row['ma_tk']) && !empty($this->pMa_Kh) && !empty($this->pNgay_Ct)) {
                try {
                    $soDuResult = AsGetSoDuKh::call([
                        'pMa_Cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                        'pMa_kh'  => $this->pMa_Kh,
                        'pTk'     => $row['ma_tk'],
                        'pNgay'   => $this->pNgay_Ct,
                    ]);

                    // SP class đã được sửa để luôn trả về float
                    $soDuValue = is_numeric($soDuResult) ? (float) $soDuResult : 0;
                } catch (\Exception $e) {
                    $soDuValue = 0;
                }
            }

            $this->pSoDuCts->put($index, $soDuValue);
        }
    }

    public function updateCt(): void
    {
        // This seems unused or redundant if we use valid Livewire binding
    }

    public function addRow(): void
    {
        $newIndex = $this->pCts->count();
        $this->pCts->push([
            'ma_tk'     => self::DEFAULT_TK_NO, // TK Nợ mặc định = 331
            'dien_giai' => $this->pDien_Giai,
            'ps_no'     => 0,
            'ps_co'     => 0,
            'ps_no_nt'  => 0,
            'ps_co_nt'  => 0,
            'ma_kh'     => $this->pMa_Kh ?? '',
            'ma_hd'     => '',
            'ma_bp'     => '',
            'ma_phi'    => '',
            'ma_spct'   => '',
            'ma_lo'     => '',
            'ma_ku'     => '',
        ]);

        // Thêm entry số dư cho dòng mới
        $this->pSoDuCts->put($newIndex, null);
    }

    public function removeRow($index): void
    {
        $this->pCts->forget($index);
        $this->pCts = $this->pCts->values(); // Re-index

        $this->pSoDuCts->forget($index);
        $this->pSoDuCts = $this->pSoDuCts->values()->mapWithKeys(static fn ($value, $newIndex) => [$newIndex => $value]);

        if ($this->pCts->isEmpty()) {
            $this->addRow();
        }

        $this->calculateTotal();
    }

    /**
     * Xóa phiếu chi.
     */
    public function deletePhieu(): void
    {
        if (empty($this->pStt_Rec)) {
            $this->dispatch('action-message', ['on' => 'delete-error', 'message' => 'Không có phiếu nào được chọn để xóa']);

            return;
        }

        // Kiểm tra khóa sổ liệu kỳ (SiSetup.ngay_ks). Nhóm SP asCADelCT2/asCADelPH2
        // không có tham số pNgay_ks nên SQL không tự chặn — form phải guard.
        try {
            app(\Diepxuan\Catalog\Services\KhoaSo::class)
                ->assertDocumentDateNotLocked($this->pNgay_Ct);
        } catch (\Diepxuan\Catalog\Services\KhoaSoException $exception) {
            $this->dispatch('action-message', ['on' => 'delete-error', 'message' => $exception->getMessage()]);

            return;
        }

        $maCty = \Diepxuan\Catalog\Support\CompanyCode::current();
        $lUser = \Auth::user()->name ?? '';

        try {
            \DB::transaction(function () use ($maCty): void {
                // 1. Process chứng từ để unlock (mode 2 = sửa/xóa)
                AsProcessCT::call([
                    'pMa_cty'  => $maCty,
                    'pMa_Ct'   => 'CA2',
                    'pStt_rec' => $this->pStt_Rec,
                    'pMode'    => '2',
                ]);

                // 2. Xóa chi tiết
                $deleteDetailsResult = AsCADelCT2::call([
                    'pMa_cty'  => $maCty,
                    'pStt_rec' => $this->pStt_Rec,
                ]);

                // Lấy giá trị output parameter pRet
                $deleteDetailsRet = $deleteDetailsResult->first()->pRet ?? null;

                if (0 !== $deleteDetailsRet) {
                    throw new \Exception('Không thể xóa chi tiết phiếu chi. Lỗi SQL: ' . $deleteDetailsRet);
                }

                // 3. Xóa header (dùng AsCADelPH2 nếu có, hoặc xóa trực tiếp)
                // Lưu ý: Cần stored procedure AsCADelPH2 để xóa header
                // Nếu chưa có, cần tạo hoặc dùng cách khác
            });

            // Reset form sau khi xóa thành công
            $this->resetForm();

            $this->dispatch('action-message', ['on' => 'phieu-deleted']);
        } catch (\Exception $e) {
            $this->dispatch('action-message', ['on' => 'delete-error', 'message' => 'Lỗi: ' . $e->getMessage()]);
        }
    }

    /**
     * Reset form về trạng thái mặc định.
     */
    public function resetForm(): void
    {
        $this->pStt_Rec   = '';
        $this->pMode      = 'create';
        $this->pMa_Kh     = '';
        $this->pKh        = '';
        $this->pDien_Giai = '';
        $this->pTk_Co     = self::DEFAULT_TK_CO;
        $this->pNgay_Ct   = now()->toDateString();
        $this->pSo_Ct     = AsGetSoCt::call([
            'pMa_ct'   => self::MA_CT,
            'pMa_Cty'  => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pNgay_Ct' => $this->pNgay_Ct,
        ]);
        $this->pNgay_Lap   = now()->toDateString();
        $this->pDia_Chi    = '';
        $this->pNguoi_Gd   = \Auth::user()->name ?? '';
        $this->pMa_Nt      = \CatalogService::ma_Nt() ?: self::DEFAULT_MA_NT;
        $this->pTy_Gia     = self::DEFAULT_TY_GIA;
        $this->pT_Tien_Nt  = 0;
        $this->pT_Thue     = 0;
        $this->pT_TT       = 0;
        $this->pT_Thue_Nt  = 0;
        $this->pT_TT_Nt    = 0;
        $this->pKht_Tain   = '0';
        $this->pTrang_Thai = '';
        $this->pPost2Gl    = '';
        $this->pCts        = collect();
        $this->pSoDu       = 0;
        $this->pTong_Ps_No = 0;
        $this->pSoDuCts    = collect();
        $this->addRow();
    }

    public function render()
    {
        // diepxuan/laravel-catalog/resources/views/ca/vch/baono/phieubaono.blade.php
        return view('catalog::ca.vch.cavchca2-edit', [
            'arDmKhs' => ArDmKh::query()->where('ma_cty', \Diepxuan\Catalog\Support\CompanyCode::current())->orderBy('ma_kh')->get(),
            // Task 609 — ảnh `cavchca2-phieu-chi.webp` header "Mã khách hàng CCVINA
            // Vina" + "Tài khoản có 1111" và lưới DLL frmCaVchCA2 (dòng 1312-1328):
            // TK, Tên tài khoản, Ps nợ, Ps nợ VNĐ, Mã KH, Tên khách, Dư, Diễn giải,
            // Hạn HƯ, B.phận, Phí, H.đồng, Khế ước, SPCT (`sn_hn` + `ma_ku`
            // `Visible = false`).
            'pKh'   => $this->pKh,
            'pTkCo' => self::DEFAULT_TK_CO,
        ]);
    }

    /**
     * Loại bỏ các dòng có số tiền = 0 trước khi lưu.
     */
    protected function removeEmptyRows(): void
    {
        $this->pCts = $this->pCts->filter(static function ($row) {
            $ps_no = (float) ($row['ps_no'] ?? 0);

            return $ps_no > 0;
        })->values();

        // Nếu không còn dòng nào, thêm 1 dòng trống
        if ($this->pCts->isEmpty()) {
            $this->addRow();
        }

        // Tính lại tổng
        $this->calculateTotal();
        $this->calculateForeignCurrency();
    }
}
