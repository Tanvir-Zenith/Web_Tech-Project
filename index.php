<?php
session_start();  
require_once 'config.php';  

$controller = isset($_GET['controller']) ? $_GET['controller'] : 'auth';
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

$controllerFile = "controllers/{$controller}Controller.php";
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerClass = ucfirst($controller) . 'Controller'; 
    if (class_exists($controllerClass)) {
        $instance = new $controllerClass();
        if (method_exists($instance, $action)) {
            $instance->$action();  
        } else {
            echo "Action not found.";
        }
    } else {
        echo "Controller not found.";
    }
} else {
    echo "Page not found.";
}
?>