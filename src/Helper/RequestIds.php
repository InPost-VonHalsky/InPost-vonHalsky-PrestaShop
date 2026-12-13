<?php
/**
 * RequestIds Helper
 *
 * Normalizes lists of numeric ids coming from requests (bulk actions, AJAX).
 *
 * @author    SII Poland
 * @copyright 2025 SII Poland
 * @license   Commercial
 */

declare(strict_types=1);

namespace Inpost\VonHalsky\Helper;

use Symfony\Component\HttpFoundation\ParameterBag;

final class RequestIds
{
    /**
     * Cast to int, drop non-positive values and duplicates, re-index.
     *
     * @param mixed $ids Scalar or array from the request
     * @return int[]
     */
    public static function positiveUnique($ids): array
    {
        return array_values(array_unique(array_filter(
            array_map('intval', (array) $ids),
            static fn (int $id): bool => $id > 0
        )));
    }

    /**
     * Raw request parameter that may be an array (e.g. offer_ids[]).
     *
     * Symfony 6 (PrestaShop 9) throws BadRequestException when InputBag::get()
     * meets an array, and Symfony 4.4 (PrestaShop 8) has no InputBag::all($key).
     * Reading from all() works on both.
     *
     * @param mixed $default
     * @return mixed
     */
    public static function rawParam(ParameterBag $bag, string $key, $default = null)
    {
        $all = $bag->all();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }
}
