<?php

namespace App\Controllers; // virtualni slozka pro tridy, abych mohl vytvaret tridy se stejnym nazvem

use App\Controllers\BaseController; // neco jako import v jave
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Main extends BaseController
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }
    public function index()
    {
        echo view("main_page");
    }
    public function page2(){
        echo view("main_page2");
    }
    public function page3(){
        echo view("main_page3");
    }
    public function page4(){
        echo view("main_page4");
    }
}
