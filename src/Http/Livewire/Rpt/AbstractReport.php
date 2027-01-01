<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Rpt;

use Diepxuan\Catalog\Services\ReportColumnLabels;
use Diepxuan\Catalog\Services\SimbaNumberFormat;
use Diepxuan\Catalog\Services\SimbaMenuRouteMetadata;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Base class cho tất cả màn BÁO CÁO của SimbaERP.
 *
 * Mục đích: mỗi báo cáo mới chỉ cần khai báo
 *   1. $sp (tên SP wrapper, vd AsGLRptBCT01::class)
 *   2. khai báo property lọc + procedurePayload()
 *   3. view tương ứng
 *
 * Toàn bộ phần dùng chung (rows/columns/selectRow/exportCsv/format) nằm ở đây,
 * tránh copy-paste ~200 dòng cho mỗi báo cáo (53 báo cáo Hạng A còn lại).
 *
 * KHÔNG đặt route trong base này — route do convention auto-registration
 * (xem diepxuan/laravel-catalog/routes/web.php) hoặc khai báo tường minh.
 */
abstract class AbstractReport extends Component
{
    public ?string $module = null;

    public ?string $kind = null;

    public ?string $slug = null;

    public ?string $errorMessage = null;

    /** @var list<array<string,mixed>> */
    /**
     * Resource key -> nhan tieng Viet, cho dong tong hop cua SP SimbaERP.
     *
     * Nguon: Model GlCt::dienGiai() (giu 1 nguon duy nhat cho key -> nhan).
     * Bo sung key moi o day khi gap bao cao khac tra ve.
     *
     * @var array<string,string>
     */
    protected const SYS_MESSAGES = [
        '#CARptTMNH_DDK' => 'Dư đầu kỳ',
        '#CARptTMNH_DCK' => 'Dư cuối kỳ',
        '#CARptTMNH_TPS' => 'Tổng phát sinh trong kỳ',
        '#GLRpt_TPS' => 'Tổng phát sinh',
    ];

    /**
     * Map `ma_ct` -> route name form sửa chứng từ.
     *
     * CHỈ khai báo loại chứng từ ĐÃ CÓ form edit trong Portal. Loại chưa port
     * (CA1 Phiếu thu, CA2 Phiếu chi...) không có ở đây -> nút "Mở chứng từ"
     * tự ẩn. Khi port thêm form, thêm 1 dòng vào map này.
     *
     * @var array<string,string>
     */
    protected const VOUCHER_EDIT_ROUTES = [
        'CA1' => 'ca.vch.cavchca1.edit',
        'CA2' => 'ca.vch.cavchca2.edit',
        'CA4' => 'ca.vch.cavchca4.edit',
        'PO3' => 'po.vch.povchpo3.edit',
        'SO3' => 'so.vch.sovchso3.edit',
    ];

    public array $rows = [];

    /** @var list<string> */
    public array $columns = [];

    public ?int $selectedRowIndex = null;

    /** @var array<string,mixed> */
    public array $selectedRow = [];

    /**
     * Map [ten_cot => label tieng Viet] lay tu sysReportResx.
     *
     * Null = chua resolve. Sau khi resolve, cot nao khong co trong map
     * se hien thi ten cot tho (khong tu dat label).
     *
     * @var null|array<string, string>
     */
    public ?array $columnLabelMap = null;

    /**
     * Du lieu CHI TIET cho bao cao Master-Detail (vd PORptBK01: bang ke phieu +
     * chi tiet tung phieu). Rong = bao cao 1 bang, khong hien panel chi tiet.
     *
     * Moi phan tu: ['stt_rec' => ..., ...cac cot chi tiet...]
     *
     * @var list<array<string, mixed>>
     */
    public array $detailRows = [];

    /**
     * Cot hien thi cua bang chi tiet.
     *
     * @var list<string>
     */
    public array $detailColumns = [];

    /**
     * @var null|array<string, string>
     */
    public ?array $detailColumnLabelMap = null;

    /**
     * Ten cot dung de noi master <-> detail (thuong la stt_rec).
     */
    public string $detailKey = 'stt_rec';

    /**
     * Map [ten_cot => ma format] cua bang master, tu sysReportResx F=...
     *
     * @var null|array<string, string>
     */
    public ?array $columnFormatMap = null;

    /**
     * Map [ten_cot => ma format] cua bang chi tiet.
     *
     * @var null|array<string, string>
     */
    public ?array $detailColumnFormatMap = null;

    /**
     * Tên class SP wrapper, vd: AsGLRptBCT01::class.
     *
     * @return class-string
     */
    abstract protected function spClass(): string;

    /**
     * Payload gửi SP — tên tham số đúng theo wrapper.
     *
     * @return array<string,mixed>
     */
    abstract public function procedurePayload(): array;

    /**
     * Tên file CSV (không gồm phần mở rộng).
     */
    protected function csvBasename(): string
    {
        $parts = explode('\\', static::class);

        return strtolower((string) end($parts));
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        $this->module = $module;
        $this->kind = $kind;
        $this->slug = $slug;

        $this->initialiseFilters();
        $this->rows = [];
    }

    /**
     * Gán giá trị mặc định cho các property lọc (ngày, tài khoản...).
     * Override nếu báo cáo cần mặc định riêng.
     */
    protected function initialiseFilters(): void
    {
        if (property_exists($this, 'pNgay1') && null === $this->pNgay1) {
            $this->pNgay1 = now()->startOfMonth()->toDateString();
        }

        if (property_exists($this, 'pNgay2') && null === $this->pNgay2) {
            $this->pNgay2 = now()->toDateString();
        }

        if (property_exists($this, 'pNgay_Ct1') && null === $this->pNgay_Ct1) {
            $this->pNgay_Ct1 = now()->startOfMonth()->toDateString();
        }

        if (property_exists($this, 'pNgay_Ct2') && null === $this->pNgay_Ct2) {
            $this->pNgay_Ct2 = now()->toDateString();
        }
    }

    public function submit(): void
    {
        $this->validateReport();
        $this->errorMessage = null;

        try {
            $sp = $this->spClass();
            $payload = $this->normalizePayload($this->procedurePayload());

            // Bao cao Master-Detail: SP tra 2 result set (phieu + chi tiet).
            if ($this->usesDataSets() && method_exists($sp, 'callWithDataSets')) {
                $dataSets = $sp::callWithDataSets($payload);
                $rows = $dataSets['ph'];
                $detailSource = $dataSets['ct'];
            } else {
                $rows = $sp::call($payload);
                $detailSource = null;
            }
        } catch (\Throwable $exception) {
            report($exception);
            $this->rows = [];
            $this->columns = [];
            $this->clearSelectedRow();
            $this->errorMessage = 'Không tải được dữ liệu báo cáo từ SP ' . $this->spShortName() . '.';

            return;
        }

        $this->rows = $rows->map(fn (mixed $row): array => $this->rowToArray($row))->values()->all();
        $this->columnLabelMap = null;
        $this->columns = [] !== $this->rows ? $this->resolveColumns($this->rows[0]) : [];

        // Chi tiet: chi nap khi bao cao khai bao Master-Detail.
        $this->detailColumnLabelMap = null;
        $this->columnFormatMap = null;
        $this->detailColumnFormatMap = null;
        $this->detailRows = null !== $detailSource
            ? $detailSource->map(fn (mixed $row): array => $this->rowToArray($row))->values()->all()
            : [];
        $this->detailColumns = [] !== $this->detailRows ? $this->resolveDetailColumns($this->detailRows[0]) : [];

        $this->clearSelectedRow();
        $this->dispatch('switch-tab', 'content');
    }

    /**
     * Chuan hoa tham so gui SP.
     *
     * Task 616: SP report SimbaERP loc theo mau `(@p = '' OR col = @p)`
     * (xem asINRptTHN02/asINRptTHN01...). Khi component khai bao property
     * `?string ... = null` va chua nhap, payload gui NULL; bieu thuc
     * `NULL = ''` ra UNKNOWN -> SP loai toan bo dong chi tiet, chi con dong
     * tong `#..._TC`/`#..._DDK`. Mac dinh cua Simba la chuoi rong '' = "tat ca",
     * nen chuyen moi gia tri null thanh '' truoc khi goi SP.
     *
     * Luu y: chi null -> ''; khong doi 0/false/'' hay cac gia tri da co.
     * Cac tham so ngay la required + date nen sau validate khong con null.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    protected function normalizePayload(array $payload): array
    {
        foreach ($payload as $key => $value) {
            if (null === $value) {
                $payload[$key] = '';
            }
        }

        return $payload;
    }

    /**
     * Validate điều kiện lọc. Override nếu cần rule riêng.
     */
    protected function validateReport(): void
    {
        $rules = [];

        foreach (['pNgay1', 'pNgay2', 'pNgay_Ct1', 'pNgay_Ct2'] as $prop) {
            if (property_exists($this, $prop)) {
                $rules[$prop] = ['required', 'date'];
            }
        }

        if ([] !== $rules) {
            $this->validate($rules);
        }
    }

    public function selectRow(int $index): void
    {
        if (!isset($this->rows[$index])) {
            $this->clearSelectedRow();

            return;
        }

        $this->selectedRowIndex = $index;
        $this->selectedRow = $this->rows[$index];
    }

    public function clearSelectedRow(): void
    {
        $this->selectedRowIndex = null;
        $this->selectedRow = [];
    }

    /**
     * URL form sửa của chứng từ đang chọn — dùng cho nút "Mở chứng từ".
     *
     * Trả `null` khi:
     *   - dòng không có `ma_ct` hoặc `stt_rec` (dòng tổng, dòng trống)
     *   - loại chứng từ CHƯA có form edit trong Portal (vd CA1, CA2)
     *
     * Nhờ vậy nút chỉ hiện với chứng từ mở được — không bao giờ dẫn tới 404.
     *
     * Map `ma_ct` -> route name. Cập nhật khi port thêm form chứng từ:
     *
     * | ma_ct | Chứng từ       | Route                     |
     * |-------|----------------|---------------------------|
     * | CA4   | Báo nợ NH      | ca.vch.cavchca4.edit      |
     * | PO3   | Hoá đơn mua    | po.vch.povchpo3.edit      |
     * | SO3   | Hoá đơn bán    | so.vch.sovchso3.edit      |
     *
     * @param array<string,mixed> $row
     */
    public function voucherEditUrl(array $row): ?string
    {
        $maCt = trim((string) ($row['ma_ct'] ?? ''));
        $sttRec = trim((string) ($row['stt_rec'] ?? ''));

        if ('' === $maCt || '' === $sttRec) {
            return null;
        }

        $routeName = self::VOUCHER_EDIT_ROUTES[$maCt] ?? null;

        if (null === $routeName || !\Illuminate\Support\Facades\Route::has($routeName)) {
            return null;
        }

        // Route edit dùng tham số {id} (không phải {stt_rec}) — truyền id.
        //
        // absolute = false: metadata SimbaERP chứa host riêng (portaldev...),
        // KHÔNG phải host đang chạy -> phải lấy path tương đối để link đúng
        // domain hiện tại của người dùng.
        return simbaroute($routeName, ['id' => $sttRec], false);
    }

    public function exportCsv(): ?StreamedResponse
    {
        if ([] === $this->rows || [] === $this->columns) {
            $this->errorMessage = 'Chưa có dữ liệu để xuất.';

            return null;
        }

        $rows = $this->rows;
        $columns = $this->columns;
        $filename = $this->csvBasename() . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(static function () use ($rows, $columns): void {
            $handle = fopen('php://output', 'wb');
            if (false === $handle) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $columns);

            foreach ($rows as $row) {
                fputcsv($handle, array_map(
                    static fn (string $column): string => AbstractReport::csvValue($row[$column] ?? null),
                    $columns
                ));
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Cot can hien thi.
     *
     * Uu tien 1: sysReportResx.formated_col_list (dinh nghia chinh thuc SimbaERP
     *            — vd menu 10.20.02 chi hien 14/40 cot, an cac cot ky thuat
     *            ma_cty/stt_rec/stt_rec0 va cac cot _nt khi la VND).
     * Uu tien 2: toan bo cot SP tra (neu bao cao khong co dinh nghia cot).
     *
     * Cot dinh nghia trong Resx nhung SP khong tra -> bo qua.
     *
     * @param array<string, mixed> $sampleRow
     *
     * @return list<string>
     */
    protected function resolveColumns(array $sampleRow): array
    {
        $available = array_keys($sampleRow);
        $availableLower = [];

        foreach ($available as $column) {
            $availableLower[mb_strtolower((string) $column)] = $column;
        }

        $configured = $this->configuredColumns();

        if ([] === $configured) {
            return $available;
        }

        $columns = [];

        foreach ($configured as $wanted) {
            if (isset($availableLower[$wanted])) {
                $columns[] = $availableLower[$wanted];
            }
        }

        // Neu cau hinh khong khop cot nao (du lieu loi/thieu) -> tra toan bo
        // de khong hien bang trong vo ly.
        return [] !== $columns ? $columns : $available;
    }

    /**
     * Danh sach cot cau hinh trong sysReportResx cho route hien tai.
     *
     * @return list<string>
     */
    protected function configuredColumns(): array
    {
        [$menuId, $maMau] = $this->reportMenuContext();

        return ReportColumnLabels::visibleColumns($menuId, $maMau);
    }

    /**
     * menuid + ma_mau cua bao cao hien tai, lay tu metadata route.
     *
     * @return array{0: null|string, 1: null|string}
     */
    protected function reportMenuContext(): array
    {
        if (null === $this->slug) {
            return [null, null];
        }

        $routeName = mb_strtolower((string) $this->module) . '.rpt.' . mb_strtolower((string) $this->slug);
        $metadata = app(SimbaMenuRouteMetadata::class)->getReport($routeName);

        if (!\is_array($metadata)) {
            return [null, null];
        }

        $menuId = $metadata['menuid'] ?? null;
        $maMau = $metadata['ma_mau'] ?? null;

        return [\is_string($menuId) ? $menuId : null, \is_string($maMau) ? $maMau : null];
    }

    /**
     * Bao cao nay co phai Master-Detail khong (SP tra 2 result set)?
     *
     * Component con override -> true va dam bao $sp co callWithDataSets().
     */
    protected function usesDataSets(): bool
    {
        return false;
    }

    /**
     * Cot hien thi cua bang chi tiet.
     *
     * Dung ct_formated_col_list tu sysReportResx (khac formated_col_list
     * cua bang master).
     *
     * @param array<string, mixed> $sampleRow
     *
     * @return list<string>
     */
    protected function resolveDetailColumns(array $sampleRow): array
    {
        $available = array_keys($sampleRow);
        $availableLower = [];

        foreach ($available as $column) {
            $availableLower[mb_strtolower((string) $column)] = $column;
        }

        [$menuId, $maMau] = $this->reportMenuContext();
        $configured = ReportColumnLabels::visibleDetailColumns($menuId, $maMau);

        if ([] === $configured) {
            return $available;
        }

        $columns = [];

        foreach ($configured as $wanted) {
            if (isset($availableLower[$wanted])) {
                $columns[] = $availableLower[$wanted];
            }
        }

        return [] !== $columns ? $columns : $available;
    }

    /**
     * Nhan hien thi cho 1 cot cua bang chi tiet.
     */
    public function detailColumnLabel(string $column): string
    {
        $manual = $this->reportDetailColumnLabels();

        if (isset($manual[$column])) {
            return $manual[$column];
        }

        $lower = mb_strtolower($column);

        if (isset($manual[$lower])) {
            return $manual[$lower];
        }

        return $this->detailColumnLabelMap()[$lower]
            ?? ReportColumnLabels::allLabels()[$lower]
            ?? $column;
    }

    /**
     * Component con override de khai bao label chi tiet thu cong.
     *
     * @return array<string, string>
     */
    protected function reportDetailColumnLabels(): array
    {
        return [];
    }

    /**
     * @return array<string, string>
     */
    protected function detailColumnLabelMap(): array
    {
        if (null !== $this->detailColumnLabelMap) {
            return $this->detailColumnLabelMap;
        }

        [$menuId, $maMau] = $this->reportMenuContext();

        return $this->detailColumnLabelMap = ReportColumnLabels::forDetail($menuId, $maMau);
    }

    /**
     * Cac dong chi tiet cua phieu dang chon.
     *
     * @return list<array<string, mixed>>
     */
    public function selectedDetailRows(): array
    {
        if ([] === $this->detailRows || [] === $this->selectedRow) {
            return [];
        }

        $key = $this->selectedRow[$this->detailKey] ?? null;

        if (null === $key) {
            return [];
        }

        return array_values(array_filter(
            $this->detailRows,
            fn (array $row): bool => (string) ($row[$this->detailKey] ?? '') === (string) $key
        ));
    }

    /**
     * Bao cao co bang chi tiet de hien khong.
     */
    public function hasDetail(): bool
    {
        return [] !== $this->detailRows && [] !== $this->detailColumns;
    }

    /**
     * Nhan hien thi cho 1 cot.
     *
     * Thu tu:
     *   1. Khai bao tay qua reportColumnLabels() cua component con
     *   2. sysReportResx.formated_col_list (nguon chinh thuc SimbaERP)
     *   3. Ten cot tho (khong tu dat)
     */
    public function columnLabel(string $column): string
    {
        $manual = $this->reportColumnLabels();

        if (isset($manual[$column])) {
            return $manual[$column];
        }

        $lower = mb_strtolower($column);

        if (isset($manual[$lower])) {
            return $manual[$lower];
        }

        $fromMenu = $this->columnLabelMap()[$lower] ?? null;

        // sysReportResx doi khi ghi nhan chinh ten cot lam nhan (vd
        // tien_nt -> 'Tien_nt') — do la du lieu SimbaERP chua dat nhan,
        // KHONG phai nhan that. Khi gap truong hop do, uu tien nhan chung
        // tu allLabels() de man hinh doc duoc.
        // mb_strcasecmp() KHONG ton tai trong PHP (chi co strcasecmp) ->
        // dung so sanh sau khi lowercase de an toan voi tieng Viet.
        if (null !== $fromMenu && mb_strtolower($fromMenu) !== $lower) {
            return $fromMenu;
        }

        return ReportColumnLabels::allLabels()[$lower]
            ?? $fromMenu
            ?? $column;
    }

    /**
     * Component con override de khai bao label thu cong (uu tien cao nhat).
     *
     * @return array<string, string>
     */
    protected function reportColumnLabels(): array
    {
        return [];
    }

    /**
     * Map label lay tu sysReportResx theo menuid + ma_mau cua route hien tai.
     *
     * @return array<string, string>
     */
    protected function columnLabelMap(): array
    {
        if (null !== $this->columnLabelMap) {
            return $this->columnLabelMap;
        }

        [$menuId, $maMau] = $this->reportMenuContext();

        return $this->columnLabelMap = ReportColumnLabels::for($menuId, $maMau);
    }

    /**
     * Gia tri hien thi cua 1 o — dung dinh dang SimbaERP.
     *
     * Format lay tu sysReportResx F=... roi anh xa sang cau hinh SiSetup
     * (QT/OA/FP/FA/OP) hoac pattern .NET truc tiep (dd/MM/yyyy, ### ### ###).
     *
     * Khong truyen $column -> tra gia tri tho (dung cho csvValue / debug).
     */
    public function displayValue(mixed $value, ?string $column = null): string
    {
        if (null === $column) {
            return self::csvValue($value);
        }

        // SP SimbaERP tra ve ten cot KHONG nhat quan ve hoa/thuong
        // (vd `Tien`, `Tien_nt`) trong khi sysReportResx dung chu thuong
        // (`tien`, `tien_nt`). Phai tra ca 2 dang, neu khong cot se khong
        // duoc format va hien so tho (vd 46040008.0000 thay vi 46 040 008.0000).
        $format = $this->columnFormatMap()[$column]
            ?? $this->columnFormatMap()[mb_strtolower($column)]
            ?? null;

        return $this->formatCellValue($value, $format);
    }

    /**
     * Gia tri hien thi cua 1 o bang CHI TIET.
     */
    public function displayDetailValue(mixed $value, ?string $column = null): string
    {
        if (null === $column) {
            return self::csvValue($value);
        }

        return $this->formatCellValue($value, $this->detailColumnFormatMap()
            [mb_strtolower((string) $column)] ?? null);
    }

    /**
     * Ap dung dinh dang theo ma F= cua SimbaERP.
     */
    protected function formatCellValue(mixed $value, ?string $code): string
    {
        if (null === $code || '' === trim($code)) {
            return self::csvValue($value);
        }

        if (preg_match('/^[dMyHhms\/\-: ]+$/', $code) && preg_match('/[dMy]/', $code)) {
            return SimbaNumberFormat::formatDate($value, $code);
        }

        if (is_numeric($value) || (\is_string($value) && '' !== trim($value) && is_numeric(trim($value)))) {
            return SimbaNumberFormat::format($value, $code);
        }

        return self::csvValue($value);
    }

    /**
     * @return array<string, string>
     */
    protected function columnFormatMap(): array
    {
        if (null !== $this->columnFormatMap) {
            return $this->columnFormatMap;
        }

        [$menuId, $maMau] = $this->reportMenuContext();

        return $this->columnFormatMap = ReportColumnLabels::formats($menuId, $maMau);
    }

    /**
     * @return array<string, string>
     */
    protected function detailColumnFormatMap(): array
    {
        if (null !== $this->detailColumnFormatMap) {
            return $this->detailColumnFormatMap;
        }

        [$menuId, $maMau] = $this->reportMenuContext();

        return $this->detailColumnFormatMap = ReportColumnLabels::detailFormats($menuId, $maMau);
    }

    public static function csvValue(mixed $value): string
    {
        $stringValue = match (\gettype($value)) {
            'boolean' => $value ? '1' : '0',
            'NULL' => '',
            'array' => '',
            'object' => method_exists($value, '__toString') ? (string) $value : '',
            default => (string) $value,
        };

        return function_exists('normalize_to_utf8')
            ? (string) normalize_to_utf8($stringValue)
            : $stringValue;
    }

    public function isNumericColumn(string $column): bool
    {
        $column = mb_strtolower($column);

        if (str_starts_with($column, 'ma_')
            || str_starts_with($column, 'ten_')
            || str_starts_with($column, 'ngay')
            || \in_array($column, ['tk', 'tk_du', 'so_ct', 'stt_rec', 'dien_giai', 'chi_tieu', 'tk_me'], true)
        ) {
            return false;
        }

        return str_contains($column, 'tien')
            || str_contains($column, 'amount')
            || str_starts_with($column, 'ps_')
            || str_starts_with($column, 'du_')
            || str_starts_with($column, 'no_')
            || str_starts_with($column, 'co_')
            || str_starts_with($column, 'lk_')
            || str_ends_with($column, '_nt');
    }

    /**
     * @return array<string,mixed>
     */
    protected function rowToArray(mixed $row): array
    {
        if (\is_array($row)) {
            return $this->translateSysMessages($row);
        }

        if ($row instanceof \JsonSerializable) {
            $data = $row->jsonSerialize();

            return \is_array($data) ? $this->translateSysMessages($data) : [];
        }

        if ($row instanceof \stdClass) {
            return $this->translateSysMessages(get_object_vars($row));
        }

        return $this->translateSysMessages((array) $row);
    }

    /**
     * Dich cac dong tong hop cua SP SimbaERP.
     *
     * SP tra them cot `bold` (1 = in dam) va `has_sysmsg` (1 = dien_giai la
     * resource key), vd dong tong phat sinh co dien_giai = '#GLRpt_TPS'.
     * Neu khong dich, nguoi dung thay chuoi '#GLRpt_TPS' vo nghia.
     *
     * Mapping lay tu Model GlCt::dienGiai() — cung nguon voi cac bao cao
     * dung Eloquent, de 1 key chi dinh nghia 1 noi.
     *
     * @param array<string,mixed> $row
     *
     * @return array<string,mixed>
     */
    protected function translateSysMessages(array $row): array
    {
        $message = (string) ($row['dien_giai'] ?? $row['Dien_giai'] ?? '');

        if ('' === $message || !str_starts_with($message, '#')) {
            return $row;
        }

        $translated = self::SYS_MESSAGES[$message] ?? self::sysMessageFromDb($message);

        if (null === $translated) {
            return $row;
        }

        if (\array_key_exists('dien_giai', $row)) {
            $row['dien_giai'] = $translated;
        } elseif (\array_key_exists('Dien_giai', $row)) {
            $row['Dien_giai'] = $translated;
        }

        return $row;
    }

    /**
     * Tra nhan tieng Viet cua message `#...` tu bang `sysLangSysMessageResx`.
     *
     * Truoc day chi map cung 4 key trong SYS_MESSAGES -> cac key khac (vd
     * `#GLRpt_DD` = "Dư đầu", `#GLRpt_CSPS` = "Cộng số phát sinh") hien thi
     * nguyen key tho tren UI. Nay doc them bang resx (co cache static) de
     * phu het cac key SimbaERP dinh nghia.
     */
    protected static function sysMessageFromDb(string $message): ?string
    {
        static $cache = null;

        if (null === $cache) {
            $cache = [];

            try {
                $rows = \Illuminate\Support\Facades\DB::connection('sqlsrv')
                    ->table('sysLangSysMessageResx')
                    ->where('language', 'vi-VN')
                    ->get(['ID', 'value']);
                foreach ($rows as $row) {
                    $id = (string) ($row->ID ?? '');
                    $value = (string) ($row->value ?? '');
                    if ('' !== $id && '' !== $value) {
                        $cache[$id] = $value;
                    }
                }
            } catch (\Throwable) {
                $cache = [];
            }
        }

        return $cache[$message] ?? null;
    }

    protected function spShortName(): string
    {
        $parts = explode('\\', $this->spClass());

        return (string) end($parts);
    }
}
