<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\Home\UsersModel;
use App\Models\RoleMenuModel;
use App\Models\RolePermissionsModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class AuthController extends BaseController
{

    protected $db;
    protected $userModel;
    protected $roleMenuModel;
    protected $rolePermissionsModel;

    public function __construct()
    {
       $this->db = Database::connect();
       $this->userModel = new UsersModel();
       $this->roleMenuModel = new RoleMenuModel();
       $this->rolePermissionsModel = new RolePermissionsModel();
    }

    public function index()
    {
        return view('auth/login');
    }

    public function login()
    {
        try {
            $session = session();

            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');
            
            $user = $this->userModel->where('email', $email)->first();

            if (!$user) {
                setToast('error', 'Data user tidak ditemukan.');
                return redirect()->to('/');
            }

            if (!password_verify($password, $user['password'])) {
                setToast('error', 'Password yang anda masukan salah.');
                return redirect()->to('/');
            }

            $menus = $this->roleMenuModel
                    ->select('tbl_menus.*')
                    ->join('tbl_menus', 'tbl_menus.id_menu = tbl_role_menu.id_menu')
                    ->where('tbl_role_menu.id_role', $user['role_id'])
                    ->findAll();

            $permissions = $this->rolePermissionsModel
                    ->select('tbl_permissions.*')
                    ->join('tbl_permissions', 'tbl_permissions.id_permissions = tbl_role_permissions.id_permissions')
                    ->where('tbl_role_permissions.id_role', $user['role_id'])
                    ->findAll();

            $permissionList = array_column($permissions, 'permission_name');

            session()->set([
                'isLoggedIn' => true,
                'id_user' => $user['id_user'],
                'role_id' => $user['role_id'],
                'menus' => $menus,
                'permissions' => $permissionList
            ]);

            return redirect()->to('/home');
            setToast('success', 'Login berhasil.');

        } catch (\Exception $e) {
            log_message('error', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
