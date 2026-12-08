<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Component;

use Diepxuan\Catalog\Http\Livewire\Component\Concerns\HasKsdFilter;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMBP;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Modelable;
use Livewire\Component;

/**
 * Input autocomplete danh mục BỘ PHẬN (BP).
 *
 * Features:
 * - Search theo mã BP hoặc tên BP (Alpine local filter, debounce 150ms)
 * - Hiển thị mã + tên trong dropdown
 * - Support keyboard navigation (Arrow/Enter/Escape)
 * - Support wire:model qua #[Modelable] cho parent binding
 * - Có nút xoá selection
 *
 * Nguồn tra cứu:
 *   - simba-docs/data/sysDAOInfo.md  (SIDMBP -> asSIGetDMBP)
 *   - simba-docs/procedures/SI/procedures.md (asSIGetDMBP signature)
 *   - SP wrapper: diepxuan/laravel-simba/src/StoredProcedures/AsSIGetDMBP.php
 *
 * Bảng SIDMBP có cột: ma_cty, ma_bp, ten_bp, ksd, cdate, cuser, ldate, luser.
 *
 * Dùng cho tham số `pMa_Bp` của các báo cáo (vd asGLRptNKC03 — Sổ nhật ký
 * thu/chi tiền).
 */
class InputBophan extends Component
{
    use HasKsdFilter;

    #[Modelable]
    public ?string $value = null;

    /** Text hiển thị trên ô input. */
    public string $search = '';

    /** Placeholder text. */
    public string $placeholder = 'Chọn bộ phận...';

    /**
     * Cache danh sách BP trong lifecycle render.
     *
     * @var null|array<int, array<string, mixed>>
     */
    protected ?array $bpCache = null;

    public function mount(?string $value = null): void
    {
        if (null !== $value) {
            $this->value = $value;
            $this->refreshSearchFromValue();
        }
    }

    /**
     * Khi parent truyền sẵn giá trị qua wire:model, mount() không nhận được
     * -> phải sync ở hydrate.
     */
    public function hydrate(): void
    {
        if (null !== $this->value && '' !== trim((string) $this->value) && '' === trim($this->search)) {
            $this->refreshSearchFromValue();
        }
    }

    public function updatedValue($newValue): void
    {
        if (null !== $newValue && '' !== trim((string) $newValue)) {
            $row = $this->findOneByMaBp($newValue);
            $this->search = null !== $row ? (string) ($row['ten_bp'] ?? '') : (string) $newValue;
        }
    }

    /**
     * Chọn BP từ dropdown.
     */
    public function selectBp(string $ma_bp, string $ten_bp): void
    {
        $this->value = $ma_bp;
        $this->search = $ten_bp;
    }

    /**
     * Xoá selection.
     */
    public function clear(): void
    {
        $this->value = null;
        $this->search = '';
    }

    public function render(): View
    {
        if (null !== $this->value && '' !== trim((string) $this->value) && '' === trim($this->search)) {
            $this->refreshSearchFromValue();
        }

        return view('catalog::components.input-bophan', [
            'bpList' => $this->bpOptions(),
            'placeholder' => $this->placeholder,
        ]);
    }

    /**
     * @return array<int, array{ma_bp: string, ten_bp: string}>
     */
    protected function bpOptions(): array
    {
        if (null !== $this->bpCache) {
            return $this->bpCache;
        }

        $rows = AsSIGetDMBP::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_bp' => null,
            'pStruct' => '0',
        ])->all();

        $merged = [];

        foreach ($rows as $row) {
            $row = \is_array($row) ? $row : (array) $row;

            $ma = (string) ($row['ma_bp'] ?? '');
            if ('' === $ma) {
                continue;
            }

            if (!self::isActiveRow($row)) {
                continue;
            }

            $merged[] = [
                'ma_bp' => $ma,
                'ten_bp' => (string) ($row['ten_bp'] ?? ''),
            ];
        }

        return $this->bpCache = $merged;
    }

    protected function findOneByMaBp(string $maBp): ?array
    {
        foreach ($this->bpOptions() as $row) {
            if ($row['ma_bp'] === $maBp) {
                return $row;
            }
        }

        return null;
    }

    protected function refreshSearchFromValue(): void
    {
        if (null !== $this->value) {
            $row = $this->findOneByMaBp($this->value);
            $this->search = null !== $row ? (string) ($row['ten_bp'] ?? '') : (string) $this->value;
        }
    }
}
