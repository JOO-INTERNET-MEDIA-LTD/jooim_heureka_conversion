<?php
/** Copyright (c) 2026 JOO INTERNET MEDIA LTD. See LICENSE. */
namespace Joobox\HeurekaConversion;

if (!defined('_PS_VERSION_')) { exit; }

final class ConversionPayload
{
    /** Use historical order values: never recalculate an order with today's tax rules. */
    public static function build($order, array $rows, $currency, array $settings)
    {
        if (!preg_match('/^[A-Z]{3}$/D', $currency)) { return null; }
        $inclusive = $settings['tax'] === 'incl';
        $rawTotal = $inclusive ? ($order->total_paid_tax_incl ?? null) : ($order->total_paid_tax_excl ?? null);
        if (!is_numeric($rawTotal)) { return null; }
        $total = (float) $rawTotal;
        if (!is_finite($total) || $total < 0 || !$rows) { return null; }
        $items = [];
        $sum = 0.0;
        foreach ($rows as $row) {
            $priceKey = $inclusive ? 'unit_price_tax_incl' : 'unit_price_tax_excl';
            if (!is_array($row) || !is_numeric($row['product_quantity'] ?? null)
                || !is_numeric($row[$priceKey] ?? null) || !is_string($row['product_name'] ?? null)) { return null; }
            $rawQuantity = (float) $row['product_quantity'];
            if (!is_finite($rawQuantity) || floor($rawQuantity) !== $rawQuantity || $rawQuantity > PHP_INT_MAX) { return null; }
            $quantity = (int) $rawQuantity;
            $price = (float) $row[$priceKey];
            if (!isset($row['product_id'], $row['product_attribute_id']) || (int) $row['product_id'] < 1
                || (int) $row['product_attribute_id'] < 0) { return null; }
            $id = (string) (int) $row['product_id'];
            if ($settings['item_id'] === 'combination' && (int) $row['product_attribute_id'] > 0) {
                $id .= $settings['separator'] . (int) $row['product_attribute_id'];
            } elseif ($settings['item_id'] === 'reference') {
                if (!is_string($row['product_reference'] ?? null)) { return null; }
                $id = trim($row['product_reference']);
            }
            $name = trim((string) $row['product_name']);
            if ($id === '' || $id === '0' || $name === '' || $quantity < 1 || !is_finite($price) || $price < 0) {
                return null;
            }
            // Merge split order detail rows only when identity AND unit price agree.
            $key = $id;
            if (isset($items[$key])) {
                if ($items[$key]['name'] !== $name || abs($items[$key]['price'] - $price) > 0.000001) {
                    return null; // Do not send duplicate ITEM_ID with conflicting values.
                }
                $items[$key]['quantity'] += $quantity;
            } else {
                $items[$key] = ['id' => $id, 'name' => $name, 'price' => $price, 'quantity' => $quantity];
            }
            $sum += $price * $quantity;
        }
        if (!is_finite($sum)) { return null; }
        return [
            'orderId' => (string) (int) $order->id,
            'currency' => $currency,
            'total' => $total,
            'items' => array_values($items),
            // Reconcile shipping, wrapping, discounts and rounding without fabricating products.
            'adjustment' => round($total - $sum, 6),
        ];
    }
}
