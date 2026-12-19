<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
abstract class BaseController extends Controller {
 protected $helpers = ['url','form'];
 public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger) {
  parent::initController($request,$response,$logger);
 }
 protected function render($view, $data=[]) {
  $data['sessionUser'] = session()->get('user');
  return view('layouts/header',$data).view($view,$data).view('layouts/footer',$data);
 }
}
