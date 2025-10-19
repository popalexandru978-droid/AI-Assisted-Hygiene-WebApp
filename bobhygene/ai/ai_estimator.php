<?php
function estimeazaZileConsum($product, $user) {
    // Calculează câți membri are gospodăria
    $adulti = (int)($user['men'] ?? 0) + (int)($user['women'] ?? 0);
    $copii = (int)($user['children'] ?? 0);
    $teens = (int)($user['teens'] ?? 0);
    $total = max(1, $adulti + $copii + $teens); // minim 1

    // Nume produs (simplificat)
    $prod = strtolower($product['title']);

    // Extrage cantitatea numerică din fieldul quantity (ex: 75ml → 75)
    $qty_numeric = floatval(preg_replace('/[^0-9.]/', '', $product['quantity']));
    if ($qty_numeric <= 0) $qty_numeric = 1; // fallback de siguranță

    // Estimare pe tip produs
    if (strpos($prod, 'pastă de dinți') !== false) {
        // 2x/zi = 2ml/zi ⇒ 75ml durează ~37.5 zile/pers
        return round(($qty_numeric / 2) / $total);
    }

    if (strpos($prod, 'șampon') !== false) {
        // ~3 spălări/săptămână x 10ml = ~4.2ml/zi
        return round(($qty_numeric / 4.2) / $total);
    }

    if (strpos($prod, 'periuță') !== false) {
        // O periuță = 90 zile
        return 90;
    }

    if (strpos($prod, 'săpun') !== false) {
        // ~2g/zi/pers
        return round(($qty_numeric / 2) / $total);
    }

    if (strpos($prod, 'apă de gură') !== false) {
        // ~20ml/zi
        return round(($qty_numeric / 20) / $total);
    }

    if (strpos($prod, 'gel de duș') !== false) {
        // ~10ml/zi
        return round(($qty_numeric / 10) / $total);
    }

    // Default fallback pentru orice produs
    return 30;
}
