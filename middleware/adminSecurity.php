<?php

class AdminSecurity {

    public static function darAcceso() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        
        if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario']!=='admin'){
            header("Location: /index.php");
            exit;
        }

       
    }
    public static function darAccesoComprador() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        
        if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario']!=='comprador'){
            header("Location: /index.php");
            exit;
        }

       
    }
    public static function darAccesoVendedor() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        
        if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario']!=='vendedor'){
            header("Location: /index.php");
            exit;
        }

       
    }
}

