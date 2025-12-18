<?php

namespace App\Controllers\Home;

use App\Controllers\BaseController;
use App\Models\Home\UsersModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class HomeController extends BaseController
{

    protected $db;
    protected $title;
    protected $userModel;

    public function __construct()
    {
       $this->db = Database::connect();
       $this->title = "Dashboard";
       $this->userModel = new UsersModel();
    }
    public function index()
    {
        $data['title'] = $this->title;
        return view('Home/index', $data);
    }
}
