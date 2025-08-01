<?php

require __DIR__ . '/inc/all.inc.php';

$container = new App\Support\Container();

$container->bind('pdo', function (){
    return require __DIR__ . '/inc/db-connect.inc.php';
});

$container->bind('authService', function () use($container){
    $pdo = $container->getInstances('pdo');
    return new App\Admin\Support\AuthService($pdo);
});

$container->bind('pagesRepository', function() use($container){
    $pdo = $container->getInstances('pdo');
    return new \App\Repository\PagesRepository($pdo);
});

$container->bind('pagesController', function() use($container){
    $pagesRepository = $container->getInstances('pagesRepository');
    return new \App\Frontend\Controller\PagesController(
        $pagesRepository
    );
});

$container->bind('notFoundController', function() use($container){
    $pagesRepository = $container->getInstances('pagesRepository');
    return new \App\Frontend\Controller\NotFoundController(
        $pagesRepository
    );
});

$container->bind('pagesAdminController', function() use($container){
    $pagesRepository = $container->getInstances('pagesRepository');
    $authService = $container->getInstances('authService');
    return new \App\Admin\Controller\PagesAdminController($authService, $pagesRepository);
});

$container->bind('loginController', function() use($container){
    $authService = $container->getInstances('authService');
    return new \App\Admin\Controller\LoginController($authService);
});

$container->bind('csrfHelper', function(){
    return new \App\Support\CsrfHelper();
});

$csrfHelper = $container->getInstances('csrfHelper');
$csrfHelper->handle();

function csrf_token(){
    global $container;
    $csrfHelper = $container->getInstances('csrfHelper');
    return $csrfHelper->generateToken();
}

$route = @(string) ($_GET['route'] ?? 'pages');
// 'pages' is default value of the route variable 

if($route === 'pages'){
    $page = @(string) ($_GET['page'] ?? 'index');

    $pagesController = $container->getInstances('pagesController');
    $pagesController->showPage($page); 
}
else if($route === 'admin/login'){
    $loginController = $container->getInstances('loginController');
    $loginController->login();
}
else if($route === 'admin/logout'){
    $loginController = $container->getInstances('loginController');
    $loginController->logout();
}
else if($route === 'admin/pages'){
    $authService = $container->getInstances('authService');
    $authService->ensureLoggedIn();

    $pagesAdminController = $container->getInstances('pagesAdminController');
    $pagesAdminController->index();
}
else if($route === 'admin/pages/create'){
    $authService = $container->getInstances('authService');
    $authService->ensureLoggedIn();

    $pagesAdminController = $container->getInstances('pagesAdminController');
    $pagesAdminController->create();
}
else if($route === 'admin/pages/edit'){
    $authService = $container->getInstances('authService');
    $authService->ensureLoggedIn();

    $pagesAdminController = $container->getInstances('pagesAdminController');
    $pagesAdminController->edit();
}
else if($route === 'admin/pages/delete'){
    $authService = $container->getInstances('authService');
    $authService->ensureLoggedIn();

    $id = @(int) ($_GET['id'] || 0);
    $pagesAdminController = $container->getInstances('pagesAdminController');
    $pagesAdminController->delete($id);
}
else{
    $notFoundController = $container->getInstances('notFoundController');
    $notFoundController->error404();
}