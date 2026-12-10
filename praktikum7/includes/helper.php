<?php
function e($value): string
{
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

function rupiah($angka): string
{
    return "Rp" . number_format((int)$angka, 0, ",", ".");
}
