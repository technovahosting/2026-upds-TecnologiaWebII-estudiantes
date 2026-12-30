<?php
// Dirección del servicio TiendaApi (puerto de Properties/launchSettings.json, clase 16).
// No es un secreto: el navegador la ve. Lo secreto (clave del JWT y contraseña
// de la base de datos) se queda en el servicio .NET.
define('API_URL', getenv('TIENDA_API_URL') ?: 'http://localhost:5000');
