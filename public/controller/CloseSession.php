<?php

class CloseSession {

    public static function cerrarSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        unset($_SESSION['nombre']);
        unset($_SESSION['usuario_id']);
        unset($_SESSION['tipo_usuario']);

        session_destroy();

        header("Location: index.php");
        exit;
    }
}