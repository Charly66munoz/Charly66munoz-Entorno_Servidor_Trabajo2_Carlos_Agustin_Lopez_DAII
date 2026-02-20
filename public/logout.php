<?php
require_once __DIR__ . '/controller/CloseSession.php';

CloseSession::cerrarSession();
#Este archivo unicamente esta creado para hacer el llamado a la clase CloseSession, la cual no reedirigiara al home sin un usuario inciado