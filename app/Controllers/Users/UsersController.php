<?php

namespace App\Controllers\Users;

use App\Controllers\BaseController;
use App\Models\Home\UsersModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class UsersController extends BaseController
{
    protected $db;
    protected $title;
    protected $userModel;

    public function __construct()
    {
       $this->db = Database::connect();
       $this->title = "Users";
       $this->userModel = new UsersModel();
    }
    public function index()
    {
        $data['title'] = $this->title;
        return view('users/index', $data);
    }

    public function getUsers()
    {
        try {
            $request = service('request');
            $draw = (int) $this->request->getPost('draw');
            $start = (int) $this->request->getPost('start');
            $length = (int) $this->request->getPost('length');
            $searchValue = $this->request->getPost('search')['value'];
            
            $builder = $this->userModel->where('deleted_at', null);

            if ($searchValue) {
                $builder->groupStart()
                    ->like('nama', $searchValue)
                    ->orLike('jenis_kelamin', $searchValue);
            }

            $totalData = $builder->countAllResults(false);
            $data = $builder->get($length, $start)->getResultArray();

            $mapping = [];
            foreach($data as $row) {
                $mapping[] = [
                    'nama_user'     => $row['nama'],
                    'jenis_kelamin' => $row['jenis_kelamin'],
                    'email'         => $row['email'],
                    'status'        => $row['deleted_at'] === null ? 'Aktif' : 'Tidak Aktif'
                ];
            }

            return $this->response->setJSON([
                'draw'              => $draw,
                'recordsTotal'      => $totalData,
                'recordsFiltered'   => $totalData,
                'data'              => $mapping
            ]);
            
        } catch (\Exception $e) {
            log_message('error', 'Gagal load data users: ' . $e->getMessage());
            setToast('error', 'Terjadi kesalahan sistem.');
            return redirect()->back();
        }
    }

    public function new()
    {
        try {
            $data['title'] = $this->title;
            $data['roles'] = $this->db->table('tbl_roles')->get()->getResultArray();

            return view('users/new', $data);
        } catch (\Exception $e) {
            log_message('error', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function create()
    {
        try {
            if (!$this->validate($this->userModel->validationRules, $this->userModel->validationMessages)) {

                $errors = $this->validator->getErrors();

                // Kirim toast
                setToast('error', implode('<br>', $errors));
                return redirect()->back()->withInput();
            }

            $this->db->transBegin();

            $data = [
                'nama' => $this->request->getPost('nama'),
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                'email' => $this->request->getPost('email'),
                'password'  => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
                'role_id' => $this->request->getPost('role_id'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $inserted = $this->userModel->insert($data);

            if ($this->db->transStatus() === false || !$inserted) {
                $this->db->transRollback();
                setToast('error', 'Gagal menyimpan data');
                return redirect()->back()->withInput();
            }

            $this->db->transCommit();
            setToast('success', 'Berhasil menyimpan data.');
            return redirect()->to('/users');
        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
            setToast('error', 'Terjadi kesalahan sistem.');
            return redirect()->back()->withInput();
        }
        
    }

    public function store()
    {
        $this->userModel->insert([
            'nama_user' => $this->request->getPost('nama_user'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'email' => $this->request->getPost('email'),
            'status' => 'Aktif'
        ]);

        return $this->response->setJSON(['success' => true]);
    }

}
