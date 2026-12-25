<?php
function formatPrice(float $price): string {
    return number_format($price, 2);
}
function stockValue(float $price, int $qty): float {
    return $price * $qty;
}
function stockStatus(int $qty): string {
    return $qty > 0 ? "มีสินค้า" : "สินค้าหมด";
}
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
