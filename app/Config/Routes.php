<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Main::index'); // presmeruje nas na spravnou metodu do controloru a kontroler diriguje nebo ridi cely system a komunikuje s modelem viewem
$routes->get("page2", "Main::page2"); // za zavorkou jsou parametry obecne cast adresy ktera je za base url 
$routes->get("page3", "Main::page3"); // za zavorkou jsou parametry obecne cast adresy ktera je za base url 
$routes->get("page4", "Main::page4"); // za zavorkou jsou parametry obecne cast adresy ktera je za base url 