<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-06-18 20:10:00
 */

namespace Diepxuan\Catalog\Services;

use Diepxuan\Catalog\Models\Simba\SysMenu;

final class SimbaMenuRouteMetadata
{
    public const TYPE_DICTIONARY = 'dictionary';
    public const TYPE_VOUCHER    = 'voucher';
    public const TYPE_REPORT     = 'report';
    public const TYPE_CUSTOM     = 'custom';
    public const TYPE_UTILITY    = 'utility';

    /**
     * Canonical route overrides for Simba menus whose route name cannot be
     * derived from the sysMenu fields (utility type 3 has no source-type
     * mapping, but Portal already exposes a concrete /simba/si/vch/year).
     */
    private const MENU_ROUTE_OVERRIDES = [
        '90.30.02' => [
            'route_name'  => 'si.vch.year',
            'url'         => '/simba/si/vch/year',
            'source_type' => self::TYPE_UTILITY,
        ],
        // Menu "tiện ích" (type = 3) không có DLL/code_name nên không tự sinh
        // được route — phải map thủ công sang màn hình Portal tương ứng.
        '90.40.14' => [
            'route_name'  => 'system.balance.index',
            'url'         => '/hethong/balance',
            'source_type' => self::TYPE_UTILITY,
        ],
        '90.40.17' => [
            // Task 363: map sang route moi `si.vch.company` (/simba/si/vch/company).
            // Route cu /hethong/company (system.company) VAN GIU NGUYEN (navigation-menu dung).
            'route_name'  => 'si.vch.company',
            'url'         => '/simba/si/vch/company',
            'source_type' => self::TYPE_UTILITY,
        ],
        // Task 486: menu F5 co `type=''` (khong co DLL/code_name) -> khong tu
        // sinh route. Map thu cong sang bao cao F5 da port (Gl\Rpt\Glrptf5th01).
        '02.80.02' => [
            'route_name'  => 'gl.rpt.glrptf5th01',
            'url'         => '/simba/gl/rpt/glrptf5th01',
            'source_type' => self::TYPE_REPORT,
        ],
        // Task 487: menu F5 co `type=''` (khong co DLL/code_name) -> khong tu sinh
        // route. Map thu cong sang bao cao F5 da port (Gl\Rpt\Glrptf5nkc07).
        '02.80.08' => [
            'route_name'  => 'gl.rpt.glrptf5nkc07',
            'url'         => '/simba/gl/rpt/glrptf5nkc07',
            'source_type' => self::TYPE_REPORT,
        ],
        // Task 501: menu F5 `type=''` -> map thu cong (In\Rpt\Inrptf5cd01 —
        // F5 The kho / So chi tiet vat tu in tat ca).
        '14.80.08' => [
            'route_name'  => 'in.rpt.inrptf5cd01',
            'url'         => '/simba/in/rpt/inrptf5cd01',
            'source_type' => self::TYPE_REPORT,
        ],
        // 14.80.09 dung cung SP asINRptF5CD01 -> route_name RIENG (tranh suffix).
        '14.80.09' => [
            'route_name'  => 'in.rpt.inrptf5cd01_148009',
            'url'         => '/simba/in/rpt/inrptf5cd01148009',
            'source_type' => self::TYPE_REPORT,
        ],
        // Task 203: menu F5 `type=''` -> map thu cong (So\Rpt\Sorptf5th0 —
        // F5 Cac bao cao tong hop cua phan he ban hang).
        '06.80.14' => [
            'route_name'  => 'so.rpt.sorptf5th0',
            'url'         => '/simba/so/rpt/sorptf5th0',
            'source_type' => self::TYPE_REPORT,
        ],
        // Task 078: menu F5 `type=''` -> map thu cong (Po\Rpt\Porptf5th0 —
        // F5 Cac bao cao tong hop cho phan he mua hang).
        '10.80.05' => [
            'route_name'  => 'po.rpt.porptf5th0',
            'url'         => '/simba/po/rpt/porptf5th0',
            'source_type' => self::TYPE_REPORT,
        ],
    ];

    private ?array $routes = null;
    private ?array $dictionaries = null;
    private ?array $reports = null;
    private ?array $processes = null;
    private ?SimbaMetadataService $metadata = null;

    /**
     * @param null|iterable<int, SysMenu> $testMenus
     */
    public function __construct(private readonly ?SimbaMenuRepository $menus = null, private readonly ?iterable $testMenus = null)
    {
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function routes(): array
    {
        if (null !== $this->routes) {
            return $this->routes;
        }

        // Pass 1: classify every active leaf menu and collect base route-name
        // candidates, counting how many menus share the same (module, kind,
        // slug) group so we can decide deterministically whether to append
        // the compact menuId suffix.
        $rows = [];
        foreach ($this->activeLeafMenus() as $menu) {
            $override = self::MENU_ROUTE_OVERRIDES[(string) $menu->menuid] ?? null;
            $sourceType = $override['source_type'] ?? $this->sourceTypeFor($menu);
            if (null === $sourceType) {
                continue;
            }

            $rows[] = [
                'menu'       => $menu,
                'sourceType' => $sourceType,
                'base'       => $override['route_name'] ?? $this->baseRouteName($menu, $sourceType),
                'url'        => $override['url'] ?? null,
            ];
        }

        $groupCounts = [];
        foreach ($rows as $row) {
            $groupCounts[$row['base']] = ($groupCounts[$row['base']] ?? 0) + 1;
        }

        // Pass 2: build the route map. Only menus in groups of size 1 keep the
        // bare base name; menus in groups of size >= 2 always get the compact
        // menuId suffix. This guarantees the routeName does not depend on the
        // iteration order of SimbaMenuRepository::activeMenus().
        $routes = [];
        foreach ($rows as $row) {
            $menu       = $row['menu'];
            $sourceType = $row['sourceType'];
            $base       = $row['base'];
            $suffix     = $groupCounts[$base] >= 2
                ? $this->menuIdSuffix((string) $menu->menuid)
                : '';
            $routeName  = '' === $suffix ? $base : $base . $suffix;

            if (isset($routes[$routeName])) {
                continue;
            }

            $routes[$routeName] = $this->metadataFor($menu, $sourceType);
            if (null !== $row['url']) {
                $routes[$routeName]['url'] = $row['url'];
            }
        }

        return $this->routes = $routes;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function routesWithoutProcesses(): array
    {
        return array_filter(
            $this->routes(),
            static fn (array $metadata): bool => SimbaMenuRouteMetadata::TYPE_CUSTOM !== ($metadata['source_type'] ?? null)
        );
    }

    /**
     * @return null|array<string, mixed>
     */
    public function getRoute(string $routeName): ?array
    {
        return $this->routes()[$routeName] ?? null;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function dictionaries(): array
    {
        if (null !== $this->dictionaries) {
            return $this->dictionaries;
        }

        return $this->dictionaries = array_filter(
            $this->routes(),
            static fn (array $metadata): bool => SimbaMenuRouteMetadata::TYPE_DICTIONARY === ($metadata['source_type'] ?? null)
        );
    }

    /**
     * @return null|array<string, mixed>
     */
    public function getDictionary(string $routeName): ?array
    {
        return $this->dictionaries()[$routeName] ?? null;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function reports(): array
    {
        if (null !== $this->reports) {
            return $this->reports;
        }

        return $this->reports = array_filter(
            $this->routes(),
            static fn (array $metadata): bool => SimbaMenuRouteMetadata::TYPE_REPORT === ($metadata['source_type'] ?? null)
        );
    }

    /**
     * @return null|array<string, mixed>
     */
    public function getReport(string $routeName): ?array
    {
        return $this->reports()[$routeName] ?? null;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function processes(): array
    {
        if (null !== $this->processes) {
            return $this->processes;
        }

        return $this->processes = array_filter(
            $this->routes(),
            static fn (array $metadata): bool => SimbaMenuRouteMetadata::TYPE_CUSTOM === ($metadata['source_type'] ?? null)
        );
    }

    /**
     * @return null|array<string, mixed>
     */
    public function getProcess(string $routeName): ?array
    {
        return $this->processes()[$routeName] ?? null;
    }

    /**
     * @return iterable<int, SysMenu>
     */
    /**
     * Toàn bộ menu lá cần sinh route metadata.
     *
     * Dùng `allMenus()` thay `activeMenus()` để menu `active = 0` vẫn có URL
     * trong sidebar `SimbaERP Menus` — Sếp cần bấm vào được để xem trước
     * màn hình, dù menu đang tắt trên SimbaERP gốc.
     *
     * Trước đây chỉ menu `active = 1` mới có metadata -> 304 menu tắt hiển thị
     * dạng text không bấm được.
     */
    private function activeLeafMenus(): iterable
    {
        if (null !== $this->testMenus) {
            return $this->testMenus;
        }

        return ($this->menus ?? new SimbaMenuRepository())->allMenus();
    }

    private function sourceTypeFor(SysMenu $menu): ?string
    {
        $type = (string) $menu->type;
        if (SysMenu::TYPE_MODULE_ROOT === $type || SysMenu::TYPE_GROUP === $type) {
            return null;
        }

        if (!$this->hasSourceSlugMetadata($menu)) {
            return null;
        }

        if (SysMenu::TYPE_MASTER === $type) {
            return SimbaMenuRouteMetadata::TYPE_DICTIONARY;
        }

        if (SysMenu::TYPE_VOUCHER === $type) {
            return SimbaMenuRouteMetadata::TYPE_VOUCHER;
        }

        if (SysMenu::TYPE_REPORT === $type) {
            if ($this->hasCallableMetadata($menu) || null !== $this->reportRow($menu)) {
                return SimbaMenuRouteMetadata::TYPE_REPORT;
            }

            return null;
        }

        if (SysMenu::TYPE_SETUP === $type && $this->hasCallableMetadata($menu)) {
            return SimbaMenuRouteMetadata::TYPE_CUSTOM;
        }

        return null;
    }

    private function baseRouteName(SysMenu $menu, string $sourceType): string
    {
        $module = strtolower((string) $menu->moduleid);
        $kind = match ($sourceType) {
            SimbaMenuRouteMetadata::TYPE_DICTIONARY => 'dict',
            SimbaMenuRouteMetadata::TYPE_VOUCHER => 'vch',
            SimbaMenuRouteMetadata::TYPE_REPORT => 'rpt',
            default => 'proc',
        };
        $source = (string) ($menu->dllName ?: $menu->code_name);
        $slug = $this->slug($source);

        return "{$module}.{$kind}.{$slug}";
    }

    /**
     * @return array<string, mixed>
     */
    private function metadataFor(SysMenu $menu, string $sourceType): array
    {
        $base = $this->baseMetadata($menu, $sourceType);

        return match ($sourceType) {
            SimbaMenuRouteMetadata::TYPE_DICTIONARY => array_merge($base, $this->dictionaryMetadata($menu)),
            SimbaMenuRouteMetadata::TYPE_REPORT => array_merge($base, $this->reportMetadata($menu)),
            SimbaMenuRouteMetadata::TYPE_VOUCHER => array_merge($base, $this->voucherMetadata($menu)),
            SimbaMenuRouteMetadata::TYPE_CUSTOM => array_merge($base, $this->processMetadata($menu)),
            default => $base,
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function baseMetadata(SysMenu $menu, string $sourceType): array
    {
        return [
            'module'      => (string) $menu->moduleid,
            'menuid'      => (string) $menu->menuid,
            'source_type' => $sourceType,
            'title'       => $menu->getDisplayName(),
            'type'        => (string) $menu->type,
            'dll_name'    => (string) $menu->dllName,
            'command'     => (string) $menu->command,
            'code_name'   => (string) $menu->code_name,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function dictionaryMetadata(SysMenu $menu): array
    {
        $row = $this->dictionaryRow($menu);
        if (null === $row) {
            return ['metadata_missing' => 'dictionary_info'];
        }

        return [
            'code_name'     => (string) ($row->code_name ?: $menu->code_name),
            'table'         => (string) $row->table_name,
            'pk'            => $this->splitCsv((string) $row->PK),
            'fields'        => $this->splitCsv(strtolower((string) $row->carry_field_list)),
            'source_menuid' => (string) $row->menuid,
        ];
    }

    private function dictionaryRow(SysMenu $menu): mixed
    {
        if (null !== $this->testMenus) {
            return null;
        }

        $menuid = trim((string) $menu->menuid);
        $codeName = trim((string) $menu->code_name);
        $dllName = trim((string) $menu->dllName);

        $row = $this->metadata()->indexBy(SimbaMetadataService::DATASET_SYS_DICTIONARY_INFO, 'menuid')[$menuid] ?? null;
        if (null !== $row) {
            return $row;
        }

        if ('' !== $codeName) {
            $row = $this->metadata()->indexBy(SimbaMetadataService::DATASET_SYS_DICTIONARY_INFO, 'code_name')[$codeName] ?? null;
            if (null !== $row) {
                return $row;
            }
        }

        if ('' !== $dllName) {
            $row = $this->metadata()->indexBy(SimbaMetadataService::DATASET_SYS_DICTIONARY_INFO, 'table_name')[$dllName] ?? null;
            if (null !== $row) {
                return $row;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function reportMetadata(SysMenu $menu): array
    {
        $row = $this->reportRow($menu);
        if (null === $row) {
            return ['metadata_missing' => 'report_info'];
        }

        $metadata = [
            'ma_mau' => (string) $row->ma_mau,
            'spname' => (string) $row->spname,
            'rptname' => (string) $row->rptname,
        ];

        $menuid = (string) $menu->menuid;
        $drilldown = $this->metadata()->indexBy(SimbaMetadataService::DATASET_SYS_REPORT_DRILL_DOWN_INFO, 'menuid')[$menuid] ?? null;
        if (null !== $drilldown) {
            $metadata['press_key_name'] = (string) $drilldown->press_key_name;
        }

        return $metadata;
    }

    private function reportRow(SysMenu $menu): mixed
    {
        if (null !== $this->testMenus) {
            return null;
        }

        $menuid = (string) $menu->menuid;

        return $this->metadata()->indexBy(SimbaMetadataService::DATASET_SYS_REPORT_INFO, 'menuid')[$menuid] ?? null;
    }

    /**
     * @return array<string, mixed>
     */
    private function voucherMetadata(SysMenu $menu): array
    {
        $codeName = trim((string) $menu->code_name);
        if ('' === $codeName) {
            return ['metadata_missing' => 'voucher_code'];
        }

        return ['ma_ct' => $codeName];
    }

    /**
     * @return array<string, mixed>
     */
    private function processMetadata(SysMenu $menu): array
    {
        return [
            'name' => $menu->getDisplayName(),
            // Task 500: menu F5 `type=''` -> map thu cong (In\Rpt\Inrptf5cd05 —
        // F5 Bao cao ton kho cuoi ky theo chi tieu).
        '14.80.23' => [
            'route_name'  => 'in.rpt.inrptf5cd05',
            'url'         => '/simba/in/rpt/inrptf5cd05',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 499: menu F5 `type=''` -> map thu cong (In\Rpt\Inrptf5ct01 —
        // F5 Tong hop nhap/xuat - So chi tiet vat tu).
        '14.80.10' => [
            'route_name'  => 'in.rpt.inrptf5ct01',
            'url'         => '/simba/in/rpt/inrptf5ct01',
            'source_type' => self::TYPE_REPORT,
        ],
        // 14.80.12 dung cung SP asINRptF5CT01. Neu trung route_name voi 14.80.10
        // thi groupCount=2 -> route bi suffix thanh in.rpt.inrptf5ct01148010 (404
        // o URL /simba/in/rpt/inrptf5ct01). Dat route_name RIENG cho 14.80.12.
        '14.80.12' => [
            'route_name'  => 'in.rpt.inrptf5ct01_148012',
            'url'         => '/simba/in/rpt/inrptf5ct01148012',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 498: menu F5 `type=''` -> map thu cong (So\Rpt\Arrptf5bccn —
        // F5 Bang can doi phat sinh/Tong hop so du cong no).
        '06.80.26' => [
            'route_name'  => 'so.rpt.arrptf5bccn',
            'url'         => '/simba/so/rpt/arrptf5bccn',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 497: menu F5 `type=''` -> map thu cong (So\Rpt\Sorptlailohopdong
        // — F5 Bao cao chi tiet lai lo theo hop dong).
        '06.80.20' => [
            'route_name'  => 'so.rpt.sorptlailohopdong',
            'url'         => '/simba/so/rpt/sorptlailohopdong',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 496: menu F5 `type=''` -> map thu cong (So\Rpt\Sorptf5bcpt03 —
        // F5 Bao cao chi tiet lai lo theo mat hang).
        '06.80.17' => [
            'route_name'  => 'so.rpt.sorptf5bcpt03',
            'url'         => '/simba/so/rpt/sorptf5bcpt03',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 495: menu F5 `type=''` -> map thu cong (Po\Rpt\Porptf5th02 —
        // F5 Tong hop mua hang theo ky).
        '10.80.08' => [
            'route_name'  => 'po.rpt.porptf5th02',
            'url'         => '/simba/po/rpt/porptf5th02',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 494: menu F5 `type=''` -> map thu cong (So\Rpt\Sorptf5th02 —
        // F5 Tong hop ban hang theo ky).
        '06.80.02' => [
            'route_name'  => 'so.rpt.sorptf5th02',
            'url'         => '/simba/so/rpt/sorptf5th02',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 493: menu F5 `type=''` -> map thu cong (In\Rpt\Inrptf5thx02 —
        // F5 Tong hop hang xuat kho hai chi tieu).
        '14.80.20' => [
            'route_name'  => 'in.rpt.inrptf5thx02',
            'url'         => '/simba/in/rpt/inrptf5thx02',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 492: menu F5 `type=''` -> map thu cong (In\Rpt\Inrptf5thn02 —
        // F5 Tong hop hang nhap kho hai chi tieu).
        '14.80.14' => [
            'route_name'  => 'in.rpt.inrptf5thn02',
            'url'         => '/simba/in/rpt/inrptf5thn02',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 491: menu F5 `type=''` -> map thu cong (So\Rpt\Sorptf5bcpt04 —
        // F5 Bao cao doanh so ban hang theo nhan vien/bo phan).
        '06.80.11' => [
            'route_name'  => 'so.rpt.sorptf5bcpt04',
            'url'         => '/simba/so/rpt/sorptf5bcpt04',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 202: menu F5 `type=''` -> map thu cong (So\Rpt\Sorptf5bcpt06 —
        // F5 Bao cao ban hang hai chi tieu).
        '06.80.05' => [
            'route_name'  => 'so.rpt.sorptf5bcpt06',
            'url'         => '/simba/so/rpt/sorptf5bcpt06',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 490: menu F5 `type=''` -> map thu cong (Gl\Rpt\Glrptf5bcpt04ct —
        // F5 Bao cao KQHD SXKD theo ky - chi tiet).
        '02.80.23' => [
            'route_name'  => 'gl.rpt.glrptf5bcpt04ct',
            'url'         => '/simba/gl/rpt/glrptf5bcpt04ct',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 489: menu F5 `type=''` -> map thu cong (Gl\Rpt\Glrptf5nkc06 —
        // F5 So chi tiet mot tai khoan).
        '02.80.05' => [
            'route_name'  => 'gl.rpt.glrptf5nkc06',
            'url'         => '/simba/gl/rpt/glrptf5nkc06',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 310: menu F5 `type=''` -> map thu cong (Gl\Rpt\Glrptf5bctc03ct —
        // F5 KQHD SXKD / luu chuyen tien te - chi tiet).
        '02.80.32' => [
            'route_name'  => 'gl.rpt.glrptf5bctc03ct',
            'url'         => '/simba/gl/rpt/glrptf5bctc03ct',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 488: menu F5 `type=''` -> map thu cong (Gl\Rpt\Glrptf5bccn02 —
        // F5 Bang can doi phat sinh cong no).
        '02.80.17' => [
            'route_name'  => 'gl.rpt.glrptf5bccn02',
            'url'         => '/simba/gl/rpt/glrptf5bccn02',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 308: menu F5 `type=''` -> map thu cong (Gl\Rpt\Glrptf5bctc02 —
        // F5 Bang can doi ke toan - tong cong).
        '02.80.11' => [
            'route_name'  => 'gl.rpt.glrptf5bctc02',
            'url'         => '/simba/gl/rpt/glrptf5bctc02',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 309: menu F5 `type=''` -> map thu cong (Gl\Rpt\Glrptf5bctc02ct —
        // F5 Bang can doi ke toan / So chi tiet chu T mot tai khoan).
        '02.80.14' => [
            'route_name'  => 'gl.rpt.glrptf5bctc02ct',
            'url'         => '/simba/gl/rpt/glrptf5bctc02ct',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 141: menu F5 `type=''` -> map thu cong (Gl\Rpt\Glrptf5ctgs03 —
        // F5 So cai chung tu ghi so).
        '02.80.41' => [
            'route_name'  => 'gl.rpt.glrptf5ctgs03',
            'url'         => '/simba/gl/rpt/glrptf5ctgs03',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 312: menu F5 `type=''` -> map thu cong (Gl\Rpt\Glrptf5ctgs02 —
        // F5 Chung tu ghi so).
        '02.80.38' => [
            'route_name'  => 'gl.rpt.glrptf5ctgs02',
            'url'         => '/simba/gl/rpt/glrptf5ctgs02',
            'source_type' => self::TYPE_REPORT,
        ],

        // Task 311: menu F5 `type=''` -> map thu cong sang bao cao F5 da port
        // (Gl\Rpt\Glrptf5ctgs01 — F5 So dang ky chung tu ghi so).
        '02.80.35' => [
            'route_name'  => 'gl.rpt.glrptf5ctgs01',
            'url'         => '/simba/gl/rpt/glrptf5ctgs01',
            'source_type' => self::TYPE_REPORT,
        ],
    ];
    }

    private function hasCallableMetadata(SysMenu $menu): bool
    {
        return '' !== trim((string) $menu->dllName)
            || '' !== trim((string) $menu->command)
            || '' !== trim((string) $menu->code_name);
    }

    private function hasSourceSlugMetadata(SysMenu $menu): bool
    {
        return '' !== trim((string) $menu->dllName)
            || '' !== trim((string) $menu->code_name);
    }

    /**
     * @return list<string>
     */
    private function splitCsv(string $value): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $value))));
    }

    private function slug(string $value): string
    {
        $slug = strtolower((string) preg_replace('/[^A-Za-z0-9]+/', '-', $value));

        return trim($slug, '-');
    }

    private function menuIdSuffix(string $menuid): string
    {
        return preg_replace('/[^A-Za-z0-9]+/', '', $menuid) ?? '';
    }

    private function metadata(): SimbaMetadataService
    {
        return $this->metadata ??= app(SimbaMetadataService::class);
    }
}
