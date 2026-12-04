<?php
class FrontController {
    private string $prefix;

    public function __construct() {
        $this->prefix = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    }

    public function getRoute(): void {
        $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

        if ($this->prefix !== '' && stripos($uri, $this->prefix) === 0) {
            $route = substr($uri, strlen($this->prefix));
        } else {
            $route = $uri;
        }

        if ($route === '' || $route === '/index.php') {
            $route = '/';
        }

        switch ($route) {
            case "/":
            case "/inicio":
                require_once("./view/inicio.php");
                break;

            case "/libros/main":
                ControllerLibro::getInstance()->main();
                break;
            case "/libros/new":
                ControllerLibro::getInstance()->new();
                break;
            case "/libros/edit":
                ControllerLibro::getInstance()->edit();
                break;
            case "/libros/delete":
                ControllerLibro::getInstance()->delete();
                break;

            case "/autores/main":
                ControllerAutor::getInstance()->main();
                break;
            case "/autores/new":
                ControllerAutor::getInstance()->new();
                break;
            case "/autores/edit":
                ControllerAutor::getInstance()->edit();
                break;
            case "/autores/delete":
                ControllerAutor::getInstance()->delete();
                break;

            case "/categorias/main":
                ControllerCategoria::getInstance()->main();
                break;
            case "/categorias/new":
                ControllerCategoria::getInstance()->new();
                break;
            case "/categorias/edit":
                ControllerCategoria::getInstance()->edit();
                break;
            case "/categorias/delete":
                ControllerCategoria::getInstance()->delete();
                break;

            case "/prestamos/main":
                ControllerPrestamo::getInstance()->main();
                break;
            case "/prestamos/new":
                ControllerPrestamo::getInstance()->new();
                break;
            case "/prestamos/edit":
                ControllerPrestamo::getInstance()->edit();
                break;
            case "/prestamos/delete":
                ControllerPrestamo::getInstance()->delete();
                break;

            case "/multas/main":
                ControllerMulta::getInstance()->main();
                break;
            case "/multas/new":
                ControllerMulta::getInstance()->new();
                break;
            case "/multas/edit":
                ControllerMulta::getInstance()->edit();
                break;
            case "/multas/delete":
                ControllerMulta::getInstance()->delete();
                break;

            case "/user/main":
                ControllerUsuario::getInstance()->main();
                break;
            case "/user/new":
                ControllerUsuario::getInstance()->new();
                break;
            case "/user/edit":
                ControllerUsuario::getInstance()->edit();
                break;
            case "/user/delete":
                ControllerUsuario::getInstance()->delete();
                break;
            case "/user/register":
                ControllerUsuario::getInstance()->register();
                break;
            case "/user/login":
                ControllerUsuario::getInstance()->login();
                break;
            case "/user/logout":
                ControllerUsuario::getInstance()->logout();
                break;

            default:
                require_once("./view/inicio.php");
                break;
        }
    }
}
