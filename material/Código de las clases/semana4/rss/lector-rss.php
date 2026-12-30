<?php
// Lee un canal RSS (XML) y muestra sus entradas.
$canal = simplexml_load_file(__DIR__ . '/ofertas.xml');
if ($canal === false) {
    exit('No se pudo leer el canal RSS.');
}
echo '<h1>' . htmlspecialchars($canal->channel->title) . '</h1><ul>';
foreach ($canal->channel->item as $item) {
    $fecha = date('d/m/Y', strtotime((string) $item->pubDate));
    printf('<li><a href="%s">%s</a> (%s)</li>',
        htmlspecialchars($item->link), htmlspecialchars($item->title), $fecha);
}
echo '</ul>';
