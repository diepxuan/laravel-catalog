<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Si\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một website Magento kèm store view + config.
 *
 * Cấu trúc lồng (giống view web):
 * ```
 * website { id, name, code, store_views: [ { id, name, code,
 *    store_config: { base_url, secure_base_url, ... } } ] }
 * ```
 */
final class WebsiteResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $storeViews = $this->raw('storeViews');

        return [
            'id'          => $this->raw('id'),
            'name'        => $this->str('name'),
            'code'        => $this->str('code'),
            'store_views' => $this->mapStoreViews($storeViews),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function mapStoreViews(mixed $storeViews): array
    {
        if (!\is_iterable($storeViews)) {
            return [];
        }

        $result = [];

        foreach ($storeViews as $storeView) {
            $config = $this->value($storeView, 'storeConfig');

            $result[] = [
                'id'           => $this->value($storeView, 'id'),
                'name'         => $this->stringValue($this->value($storeView, 'name')),
                'code'         => $this->stringValue($this->value($storeView, 'code')),
                'website_id'   => $this->value($storeView, 'website_id'),
                'store_config' => null === $config ? null : [
                    'base_url'        => $this->stringValue($this->value($config, 'base_url')),
                    'secure_base_url' => $this->stringValue($this->value($config, 'secure_base_url')),
                ],
            ];
        }

        return $result;
    }

    private function value(mixed $obj, string $key): mixed
    {
        if (null === $obj) {
            return null;
        }

        if (\is_array($obj)) {
            return $obj[$key] ?? $obj[strtoupper($key)] ?? null;
        }

        return $obj->{$key} ?? $obj->{strtoupper($key)} ?? null;
    }

    private function str(string $key): ?string
    {
        return $this->stringValue($this->raw($key));
    }

    private function stringValue(mixed $value): ?string
    {
        return null === $value ? null : (string) $value;
    }

    private function raw(string $key): mixed
    {
        return $this->value($this->resource, $key);
    }
}
