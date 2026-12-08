<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-07-09
 */

namespace Diepxuan\Catalog\Http\Livewire\Component;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Modelable;
use Livewire\Component;

/**
 * Component input chọn tài khoản với search thông minh.
 *
 * Features:
 * - Search theo mã tài khoản hoặc tên tài khoản
 * - Hiển thị cả mã và tên tài khoản trong dropdown
 * - Dropdown styling đẹp
 * - Support keyboard navigation
 *
 * Nguồn dữ liệu: SP asGLGetDMTK (table GLDMTK, code MA_TK / TK).
 *   - simba-docs/data/sysDictionaryInfo.md (MA_TK, TK -> GLDMTK)
 *   - simba-docs/data/sysDAOInfo.md        (GLDMTK -> asGLGetDMTK)
 *   - simba-docs/reference/CODE_REFERENCE.md (GetDmTk)
 */
class InputTaikhoan extends Component
{
    #[Modelable]
    public $pTk;

    /**
     * Giá trị hiển thị ban đầu ở lần render đầu (SSR), do parent truyền `:value`.
     *
     * Livewire chỉ seed prop `#[Modelable]` từ parent trên các request kế tiếp
     * (hydrate qua memo bindings); lần render đầu cần param tường minh để
     * Alpine hiển thị đúng selection khi mở form sửa chứng từ.
     */
    public ?string $value = null;

    /**
     * Chế độ chọn NHIỀU tài khoản.
     *
     * - false (mặc định): chọn 1 tài khoản, giá trị là mã TK (vd "111").
     * - true: chọn nhiều, giá trị là chuỗi phân cách bằng dấu phẩy (vd "111,112")
     *   — đúng định dạng SimbaERP dùng cho tham số @pTk_List / @pTkdu_List
     *   (nvarchar(100), dbo.Fn_InList tách theo dấu phẩy).
     *
     * Bật bằng cách truyền `multiple` khi gọi component:
     *   <livewire:catalog::component.input-taikhoan wire:model="pTk_List" multiple />
     */
    public bool $multiple = false;

    protected $glDmTks;

    public function boot(): void
    {
        // CatalogService::glDmTks() cache full list theo (ma_cty, pStruct),
        // rồi input-taikhoan ưu tiên search/filter bằng Alpine local JS.
        // Cách này tránh gọi SP lặp lại khi form có nhiều dòng chi tiết.
        $this->glDmTks = \CatalogService::glDmTks();
    }

    public function mount(): void {}

    /**
     * Danh sách mã tài khoản đã chọn (chỉ dùng ở chế độ multiple).
     *
     * Chuẩn hoá chuỗi "111, 112 ,113" -> ['111','112','113']: trim từng phần
     * và bỏ phần rỗng, giữ nguyên thứ tự người dùng chọn.
     *
     * @return array<int,string>
     */
    public function selectedCodes(): array
    {
        $raw = \is_string($this->pTk) ? $this->pTk : '';

        if ('' === trim($raw)) {
            return [];
        }

        $codes = array_map('trim', explode(',', $raw));

        return array_values(array_filter($codes, static fn (string $code): bool => '' !== $code));
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): \Closure|string|View
    {
        // Giữ $value bám theo lựa chọn hiện tại để khi component được tái tạo
        // (wire:key đổi) màn hình vẫn hiển thị mã mới nhất, không phải giá trị
        // ban đầu đã lỗi thời.
        if (\is_string($this->pTk) && '' !== $this->pTk) {
            $this->value = $this->pTk;
        }

        return view('catalog::components.input-taikhoan', [
            'glDmTks' => $this->glDmTks,
            'selectedCodes' => $this->selectedCodes(),
        ]);
    }
}
