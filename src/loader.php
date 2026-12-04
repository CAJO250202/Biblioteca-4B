<?php
require_once("./src/FrontController.php");
require_once("./src/utils/SimpleLogger.php");
require_once("./src/persistence/MyConnection.php");

require_once("./src/persistence/entity/Usuario.php");
require_once("./src/persistence/entity/Libro.php");
require_once("./src/persistence/entity/Prestamo.php");
require_once("./src/persistence/entity/Autor.php");
require_once("./src/persistence/entity/Categoria.php");
require_once("./src/persistence/entity/Multa.php");

require_once("./src/persistence/repository/Repository.php");
require_once("./src/persistence/repository/RepositoryUsuario.php");
require_once("./src/persistence/repository/RepositoryLibro.php");
require_once("./src/persistence/repository/RepositoryPrestamo.php");
require_once("./src/persistence/repository/RepositoryAutor.php");
require_once("./src/persistence/repository/RepositoryCategoria.php");
require_once("./src/persistence/repository/RepositoryMulta.php");

require_once("./src/controller/Controller.php");
require_once("./src/controller/ControllerUsuario.php");
require_once("./src/controller/ControllerLibro.php");
require_once("./src/controller/ControllerPrestamo.php");
require_once("./src/controller/ControllerAutor.php");
require_once("./src/controller/ControllerCategoria.php");
require_once("./src/controller/ControllerMulta.php");

$frontController = new FrontController();

SimpleLogger::getInstance()->info("Aplicación inicializada", []);
MyConnection::getInstance()->connect();
