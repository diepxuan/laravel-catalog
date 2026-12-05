<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Diepxuan\Catalog\Queries\System;

use Diepxuan\Catalog\Models\Simba\SysMenu;
use Diepxuan\Catalog\Services\SimbaMenuRepository;
use Diepxuan\Catalog\Services\SimbaMenuRouteMetadata;
use Diepxuan\Catalog\Services\SimbaMenuTargetResolver;
use Illuminate\Support\Collection;

/**
 * Cây menu SimbaERP — NGUỒN DUY NHẤT cho cả web và API.
 *
 * | Ngữ cảnh | Dùng |
 * |---|---|
 * | Web (`System\SimbaErpMenus`) | `flat()` + `routeMap()` + `stats()` |
 * | API (`Api\V1\System\MenuController`) | `tree()`, `flat()`, `find()`, `stats()` |
 *
 * Nhờ vậy danh sách menu, cờ `active`, URL Portal và số liệu thống kê luôn
 * khớp nhau giữa sidebar web và app mobile — không thể lệch do 2 nơi tự dựng.
 *
 * Bao gồm cả menu `active = 0` (chấm đỏ trên web). App dùng `is_active` để
 * quyết định ẩn hay làm mờ — xem PROJECT_CONVENTIONS §10.
 */
final class MenuQuery
{
    /** @var null|Collection<int, SysMenu> */
    private ?Collection $menusCache = null;

    /** @var null|array<string, array{route:string,url:string,type:string,label:string}> */
    private ?array $routeMapCache = null;

    public function __construct(
        private readonly SimbaMenuRepository $menus,
        private readonly SimbaMenuRouteMetadata $routeMetadata,
        private readonly SimbaMenuTargetResolver $resolver,
    ) {}

    /**
     * Danh sách PHẲNG mọi menu theo thứ tự hiển thị (đã gồm node tổng hợp F5).
     *
     * Đây là dữ liệu web dùng để render sidebar (view duyệt tuần tự và tự tính
     * collapse theo `depth`/`parentId`).
     *
     * @param null|string $search Lọc theo menuid / tên / dllName / route name
     *
     * @return Collection<int, object>
     */
    public function flat(?string $search = null): Collection
    {
        $allMenus = $this->filteredMenus($search);
        $routeMap = $this->routeMap();
        $menuIds  = $allMenus->pluck('menuid')->flip();

        $childrenMap = $allMenus
            ->groupBy(static fn ($menu): string => (string) ($menu->getParentMenuId() ?? ''))
            ->map(static fn (Collection $items): Collection => $items
                ->sortBy(static fn ($menu): string => (string) ($menu->stt ?: $menu->menuid))
                ->values())
        ;

        return $this->buildFlat($childrenMap, '', 0, $menuIds, $routeMap);
    }

    /**
     * Cây menu lồng nhau (dùng cho API — app tự render sidebar).
     *
     * @return list<array<string, mixed>>
     */
    public function tree(?string $search = null): array
    {
        return $this->toTree($this->flat($search));
    }

    /**
     * Cây chỉ gồm menu đang bật (`active = 1`).
     *
     * Giữ nhóm nếu còn menu con đang bật, kể cả bản thân nhóm đang tắt — để
     * không mất nhánh con còn dùng được.
     *
     * @return list<array<string, mixed>>
     */
    public function activeTree(?string $search = null): array
    {
        return $this->filterActive($this->tree($search));
    }

    /**
     * Một menu theo menuid.
     *
     * @return null|array<string, mixed>
     */
    public function find(string $menuid): ?array
    {
        foreach ($this->flat() as $node) {
            if ((string) $node->menuid === $menuid) {
                return $this->nodeToArray($node);
            }
        }

        return null;
    }

    /**
     * Map menuid -> thông tin route Portal (URL, loại, nhãn).
     *
     * @return array<string, array{route:string,url:string,type:string,label:string}>
     */
    public function routeMap(): array
    {
        if (null !== $this->routeMapCache) {
            return $this->routeMapCache;
        }

        $map = [];

        foreach ($this->routeMetadata->routes() as $routeName => $metadata) {
            $menuid = $metadata['menuid'] ?? '';

            if ('' === $menuid || isset($map[$menuid])) {
                continue;
            }

            $url = $this->resolver->urlForRouteName($routeName, $metadata);

            if (null === $url) {
                continue;
            }

            $map[$menuid] = [
                'route' => $routeName,
                'url'   => $url,
                'type'  => $metadata['source_type'],
                'label' => $this->sourceTypeLabel($metadata['source_type']),
            ];
        }

        return $this->routeMapCache = $map;
    }

    /**
     * Số liệu tổng hợp — web hiển thị badge, API trả trong `meta`.
     *
     * @return array{total:int, active:int, disabled:int, mapped:int}
     */
    public function stats(): array
    {
        $menus  = $this->menus();
        $total  = $menus->count();
        $active = $menus->filter(static fn ($menu): bool => (bool) $menu->active)->count();

        return [
            'total'    => $total,
            'active'   => $active,
            'disabled' => max(0, $total - $active),
            'mapped'   => \count($this->routeMap()),
        ];
    }

    // -----------------------------------------------------------------
    // Internal
    // -----------------------------------------------------------------

    /**
     * @return Collection<int, SysMenu>
     */
    private function menus(): Collection
    {
        return $this->menusCache ??= $this->menus->allMenus();
    }

    /**
     * @return Collection<int, SysMenu>
     */
    private function filteredMenus(?string $search): Collection
    {
        $menus = $this->menus();

        if (null === $search || '' === trim($search)) {
            return $menus;
        }

        $needle   = mb_strtolower(trim($search));
        $routeMap = $this->routeMap();

        return $menus->filter(
            static fn ($menu): bool => str_contains(mb_strtolower((string) $menu->menuid), $needle)
                || str_contains(mb_strtolower($menu->getDisplayName()), $needle)
                || str_contains(mb_strtolower((string) ($menu->dllName ?? '')), $needle)
                || str_contains(mb_strtolower((string) ($routeMap[$menu->menuid]['route'] ?? '')), $needle),
        );
    }

    /**
     * Dựng danh sách phẳng đúng thứ tự hiển thị.
     *
     * Node "F5" tổng hợp: nhóm `XX.80.00` có menu con nhưng bản thân không tồn
     * tại trong `sysMenu` — tạo node giả để hiển thị được các menu mồ côi đó.
     *
     * @param Collection<string, Collection>      $childrenMap
     * @param Collection<string, mixed>|null      $menuIds        flip menuid -> index
     * @param array<string, array<string, mixed>> $routeMap
     *
     * @return Collection<int, object>
     */
    private function buildFlat(
        Collection $childrenMap,
        ?string $parentId,
        int $depth = 0,
        ?Collection $menuIds = null,
        array $routeMap = [],
    ): Collection {
        $result = [];

        foreach ($childrenMap->get($parentId ?? '', collect()) as $menu) {
            $result[] = $this->makeNode($menu, $menu->menuid, $depth, $parentId, $childrenMap, $routeMap);
            $result   = array_merge(
                $result,
                $this->buildFlat($childrenMap, (string) $menu->menuid, $depth + 1, $menuIds, $routeMap)->all()
            );
        }

        // Chèn node F5 cho nhóm mồ côi — chỉ ở cấp gốc.
        if (0 !== $depth || null === $menuIds) {
            return collect($result);
        }

        return collect($this->insertF5Nodes($result, $childrenMap, $menuIds, $routeMap));
    }

    /**
     * @param array<int, object>             $nodes
     * @param Collection<string, Collection> $childrenMap
     * @param Collection<string, mixed>      $menuIds
     * @param array<string, array<string, mixed>> $routeMap
     *
     * @return array<int, object>
     */
    private function insertF5Nodes(array $nodes, Collection $childrenMap, Collection $menuIds, array $routeMap): array
    {
        $ordered = [];

        // Gốc theo thứ tự xuất hiện.
        $rootIds = [];

        foreach ($nodes as $node) {
            if (0 === $node->depth) {
                $rootIds[] = $node->menuid;
            }
        }

        foreach ($rootIds as $rootId) {
            $rootIndex = null;

            foreach ($nodes as $i => $node) {
                if ($node->menuid === $rootId && 0 === $node->depth) {
                    $rootIndex = $i;

                    break;
                }
            }

            if (null === $rootIndex) {
                continue;
            }

            // Hết cây con của gốc này = node tiếp theo ở depth 0.
            $subtreeEnd = null;

            for ($j = $rootIndex + 1, $count = \count($nodes); $j < $count; ++$j) {
                if (0 === $nodes[$j]->depth) {
                    $subtreeEnd = $j;

                    break;
                }
            }

            $sliceEnd = $subtreeEnd ?? \count($nodes);

            for ($i = $rootIndex; $i < $sliceEnd; ++$i) {
                $ordered[] = $nodes[$i];
            }

            $ordered = array_merge($ordered, $this->f5GroupFor($rootId, $childrenMap, $menuIds, $routeMap));
        }

        return $ordered;
    }

    /**
     * Node F5 (nếu cần) + toàn bộ menu con mồ côi của nó.
     *
     * @param Collection<string, Collection>      $childrenMap
     * @param Collection<string, mixed>           $menuIds
     * @param array<string, array<string, mixed>> $routeMap
     *
     * @return array<int, object>
     */
    private function f5GroupFor(string $rootId, Collection $childrenMap, Collection $menuIds, array $routeMap): array
    {
        $parts = explode('.', $rootId);

        if (3 !== \count($parts) || '00' !== $parts[1] || '00' !== $parts[2]) {
            return [];
        }

        $f5Parent = $parts[0] . '.80.00';

        if ($menuIds->has($f5Parent)) {
            return [];
        }

        $orphans = $childrenMap->get($f5Parent, collect());

        if ($orphans->isEmpty()) {
            return [];
        }

        $nodes = [(object) [
            'menuid'        => $f5Parent,
            'name'          => 'F5',
            'dllName'       => null,
            'depth'         => 1,
            'parentId'      => $rootId,
            'type'          => SysMenu::TYPE_GROUP,
            'isRoot'        => false,
            'isGroup'       => true,
            'isVoucher'     => false,
            'isMasterData'  => false,
            'isReport'      => false,
            'isSetup'       => false,
            'isActive'      => true,
            'hasChildren'   => true,
            'isAlreadyUsed' => false,
            'portalUrl'     => null,
            'portalRoute'   => null,
            'portalType'    => null,
            'portalLabel'   => null,
        ]];

        foreach ($orphans as $menu) {
            $nodes[] = $this->makeNode($menu, $f5Parent, 2, $f5Parent, $childrenMap, $routeMap);
        }

        return $nodes;
    }

    /**
     * @param Collection<string, Collection>      $childrenMap
     * @param array<string, array<string, mixed>> $routeMap
     */
    private function makeNode(
        SysMenu $menu,
        string $menuid,
        int $depth,
        ?string $parentId,
        Collection $childrenMap,
        array $routeMap,
    ): object {
        $target = $routeMap[$menu->menuid] ?? null;

        return (object) [
            'menuid'        => $menu->menuid,
            'name'          => $menu->getDisplayName(),
            'dllName'       => $menu->dllName,
            'depth'         => $depth,
            'parentId'      => $parentId,
            'type'          => $menu->type,
            'isRoot'        => $menu->isRoot(),
            'isGroup'       => $menu->isGroup(),
            'isVoucher'     => $menu->isVoucher(),
            'isMasterData'  => $menu->isMasterData(),
            'isReport'      => $menu->isReport(),
            'isSetup'       => $menu->isSetup(),
            'isActive'      => (bool) $menu->active,
            'hasChildren'   => $childrenMap->has($menu->menuid),
            'isAlreadyUsed' => false,
            'portalUrl'     => $target['url'] ?? null,
            'portalRoute'   => $target['route'] ?? null,
            'portalType'    => $target['type'] ?? null,
            'portalLabel'   => $target['label'] ?? null,
        ];
    }

    /**
     * Chuyển danh sách phẳng sang cây (dùng cho API).
     *
     * @param Collection<int, object> $flat
     *
     * @return list<array<string, mixed>>
     */
    private function toTree(Collection $flat): array
    {
        $nodes = [];

        foreach ($flat as $node) {
            $nodes[(string) $node->menuid] = $this->nodeToArray($node) + ['children' => []];
        }

        $roots = [];

        foreach ($nodes as $menuid => $node) {
            $parentId = $node['parent_id'];

            if ('' !== $parentId && isset($nodes[$parentId])) {
                $nodes[$parentId]['children'][] = &$nodes[$menuid];
            } else {
                $roots[] = &$nodes[$menuid];
            }
        }

        // Bỏ tham chiếu trước khi trả ra ngoài.
        return json_decode(json_encode($roots), true) ?? [];
    }

    /**
     * @return array<string, mixed>
     */
    private function nodeToArray(object $node): array
    {
        return [
            'menuid'       => (string) $node->menuid,
            'name'         => (string) $node->name,
            'dll_name'     => $node->dllName,
            'type'         => (string) $node->type,
            'parent_id'    => (string) ($node->parentId ?? ''),
            'depth'        => (int) $node->depth,
            'is_active'    => (bool) $node->isActive,
            'has_children' => (bool) $node->hasChildren,
            'is_group'     => (bool) $node->isGroup,
            'portal'       => null === $node->portalUrl ? null : [
                'route' => $node->portalRoute,
                'url'   => $node->portalUrl,
                'type'  => $node->portalType,
                'label' => $node->portalLabel,
            ],
        ];
    }

    /**
     * @param list<array<string, mixed>> $nodes
     *
     * @return list<array<string, mixed>>
     */
    private function filterActive(array $nodes): array
    {
        $result = [];

        foreach ($nodes as $node) {
            $children = $this->filterActive($node['children'] ?? []);

            if (!$node['is_active'] && [] === $children) {
                continue;
            }

            $node['children'] = $children;
            $result[] = $node;
        }

        return $result;
    }

    private function sourceTypeLabel(string $sourceType): string
    {
        return match ($sourceType) {
            SimbaMenuRouteMetadata::TYPE_REPORT     => 'Report',
            SimbaMenuRouteMetadata::TYPE_DICTIONARY => 'Danh muc',
            SimbaMenuRouteMetadata::TYPE_VOUCHER    => 'Chung tu',
            SimbaMenuRouteMetadata::TYPE_CUSTOM     => 'Portal',
            SimbaMenuRouteMetadata::TYPE_UTILITY    => 'Tien ich',
            default                             => 'Portal',
        };
    }
}
