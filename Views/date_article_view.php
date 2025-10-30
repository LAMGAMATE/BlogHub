<?php

function afficherTempsRelatif($datePublication) {
    $date = new DateTime($datePublication);
    $now = new DateTime();
    $diff = $now->diff($date);

    // نفس اليوم (diff->days === 0) و $date ليس في المستقبل (invert === 0)
    if ($diff->days === 0 && $diff->invert === 0) {
        return "Aujourd'hui à " . $date->format('h:i A');  // 12h AM/PM
    }

    // البارح
    $hier = (clone $now)->modify('-1 day')->format('Y-m-d');
    if ($date->format('Y-m-d') === $hier) {
        return "Hier à " . $date->format('h:i A');  // 12h AM/PM
    }

    // تاريخ مختلف - نعرض التاريخ مع الوقت بصيغة 12 ساعة AM/PM
    return $date->format('d M Y à h:i A');
}
?>
