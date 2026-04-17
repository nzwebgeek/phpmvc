<?php
// parse url get the path and action
$path =parse_url($_SERVER["REQUEST_URI"],PHP_URL_PATH);

//require "src/router.php"; // get Router class auto
// only need to add this once, will run for all classes
spl_autoload_register(function (string $class_name){
    // replace forward slashes with back slashes
    require "src/" . str_replace("\\", "/",$class_name) . ".php";
    // name space to call class with same name
});
$router = new Framework\Router;

//Routes - controller-action
$router->add("/home/index", ["controller" => "home", "action" => "index"]);
$router->add("/products",["controller" => "products", "action" => "index"]);
$router->add("/",["controller" => "home", "action" => "index"]);
// returns boolean if true then this else run below check
$params = $router->match($path);

//var_dump($params);
//exit;

//$segments = explode("/",$path); // splits up into a string of segments retrieved from the url

//$action = $segments[2]; // action
//$controller = $segments[1]; // controller

if ($params === false) {
    exit("No Routes Matched");
}

$action = $params["action"]; // capitalize first letter
$controller = "App\Controllers\\" . ucwords($params["controller"]);
//require "src/controllers/$controller.php";
// interpolation
$controller_object = new $controller;

$controller_object->$action(); 


// front controller - gets requests