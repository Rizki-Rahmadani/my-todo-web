<?php

namespace App\Controllers\Todo;

use App\Controllers\BaseController;
use App\Models\Todo\KategoriModel;
use App\Models\Todo\TodoModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class TodoController extends BaseController
{

    protected $db;
    protected $title;
    protected $kategoriModel;
    protected $todoModel;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->title = 'TODO LIST';
        $this->kategoriModel = new KategoriModel();
        $this->todoModel = new TodoModel();
    }

    public function index()
    {
        try {
            $data['title'] = $this->title;

            return view('todo/index', $data);
        } catch (\Exception $e) {
            log_message('error', 'Terjadi kesalahan load data: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function getTodoPendingProgress()
    {
        try {
            $request = service('request');
            $draw = (int) $request->getPost('draw');
            $start = (int) $request->getPost('start');
            $length = (int) $request->getPost('length');
            $searchValue = $request->getPost('search')['value'];

            $builder = $this->db->table('tbl_todos')
            ->select('tbl_todos.*, tbl_kategori.kategori_name, tbl_priority.nama_priority')
            ->join('tbl_kategori', 'tbl_kategori.id_kategori = tbl_todos.id_kategori')
            ->join('tbl_priority', 'tbl_priority.id_priority = tbl_todos.id_priority')
            ->where('tbl_todos.status !=', 'done')
            ->where('tbl_todos.deleted_at', null);

            if ($searchValue) {
                $builder->groupStart()
                    ->like('kategori_name', $searchValue)
                    ->orLike('todo_name', $searchValue)
                    ->orLike('tbl_todos.status', $searchValue)
                    ->groupEnd();
            }

            $totalData = $builder->countAllResults(false);
            $data = $builder->get($length, $start)->getResultArray();

            $formattedData = [];

            foreach($data as $row) {
                $formattedData[] = [
                    'id'            => $row['id_todo'],
                    'encrypted_id'  => stringEncryptions('encrypt', $row['id_todo']),
                    'kategori'      => $row['kategori_name'],
                    'todo'          => $row['todo_name'],
                    'priority'      => $row['nama_priority'],
                    'status'        => $row['status']
                ];
            }

            return $this->response->setJSON([
                'draw'              => $draw,
                'recordsTotal'      => $totalData,
                'recordsFiltered'   => $totalData,
                'data'              => $formattedData
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Gagal menampilkan data todo pending / progress: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal menampilkan data todo pending / progress'
            ]);
        }
    }

    public function getTodoDone()
    {
        try {
            $request = service('request');
            $draw = (int) $request->getPost('draw');
            $start = (int) $request->getPost('start');
            $length = (int) $request->getPost('length');
            $searchValue = $request->getPost('search')['value'];

            $builder = $this->db->table('tbl_todos')
            ->select('tbl_todos.*, tbl_kategori.kategori_name, tbl_priority.nama_priority')
            ->join('tbl_kategori', 'tbl_kategori.id_kategori = tbl_todos.id_kategori')
            ->join('tbl_priority', 'tbl_priority.id_priority = tbl_todos.id_priority')
            ->where('tbl_todos.status', 'done')
            ->where('tbl_todos.deleted_at', null);

            if ($searchValue) {
                $builder->groupStart()
                    ->like('kategori_name', $searchValue)
                    ->orLike('todo_name', $searchValue)
                    ->orLike('tbl_todos.status', $searchValue)
                    ->groupEnd();
            }

            $totalData = $builder->countAllResults(false);
            $data = $builder->get($length, $start)->getResultArray();

            $formattedData = [];

            foreach($data as $row) {
                $formattedData[] = [
                    'id'            => $row['id_todo'],
                    'encrypted_id'  => stringEncryptions('encrypt', $row['id_todo']),
                    'kategori'      => $row['kategori_name'],
                    'todo'          => $row['todo_name'],
                    'priority'      => $row['nama_priority'],
                    'status'        => $row['status']
                ];
            }

            return $this->response->setJSON([
                'draw'              => $draw,
                'recordsTotal'      => $totalData,
                'recordsFiltered'   => $totalData,
                'data'              => $formattedData
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Gagal menampilkan data todo done: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal menampilkan data todo done'
            ]);
        }
    }

    public function new()
    {
        try {
            $data['title'] = $this->title;
            $data['priority'] = $this->db->table('tbl_priority')
                ->select('nama_priority, nama_priority')
                ->where('status', 'Aktif')
                ->get()
                ->getResultArray();
            return view('todo/new', $data);
        } catch (\Exception $e) {
            log_message('error', 'Terjadi kesalahan memuat data: ' . $e->getMessage());
            setToast('error', 'Terjadi kesalahan, silahkan hubungi IT.');
            return redirect()->back();
        }
    }

    public function create()
    {
        try {
            // Validasi input kategori
            if (!$this->validate($this->kategoriModel->validationRules, $this->kategoriModel->validationMessages)) {
                setToast('error', implode('<br>', $this->validator->getErrors()));
                return redirect()->back()->withInput();
            }

            if (!$this->validate($this->todoModel->validationRules, $this->todoModel->validationMessages)) {
                setToast('error', implode('<br>', $this->validator->getErrors()));
                return redirect()->back()->withInput();
            }

            $today = date('Y-m-d H:i:s');

            $this->db->transBegin();

            $dataKategori = [
                'kategori_name' => $this->request->getPost('kategori_name'),
                'status'        => 'aktif',
                'created_at'    => $today
            ];

            $insertKategori = $this->kategoriModel->insert($dataKategori);

            if ($this->db->transStatus() === false || !$insertKategori) {
                $this->db->transRollback();

                setToast('error', 'Gagal menyimpan data kategori.');
                return redirect()->back()->withInput();
            }

            $dataTodo = [
                'id_kategori'   => $insertKategori,
                'todo_name'     => $this->request->getPost('todo_name'),
                'id_priority'   => $this->request->getPost('id_priority'),
                'created_at'    => $today
            ];

            $insertTodo = $this->todoModel->insert($dataTodo);

            if ($this->db->transStatus() === false || !$insertTodo) {
                $this->db->transRollback();
                setToast('error', 'Gagal menyimpan todo list.');
                return redirect()->back()->withInput();
            }

            $this->db->transCommit();

            setToast('success', 'Berhasil menyimpan data.');
            return redirect()->to('todo');

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Gagal menyimpan data: ' . $e->getMessage());
            setToast('error', 'Gagal menyimpan data.');
            return redirect()->back();
        }
    }

    public function updateProgress($id = null)
    {
        try {
            $real_id = stringEncryptions('decrypt', $id);

            $data = $this->todoModel->find($real_id);
            if (!$data) {
                setToast('error', 'Data tidak ditemukan.');
                return redirect()->back();
            }

            $dataProgress = [
                'status'    => 'progress',
                'updated_at'=> date('Y-m-d H:i:s')
            ];

            $this->todoModel->update($real_id, $dataProgress);
            setToast('success', 'Berhasil update data.');
            return redirect()->back();

        } catch (\Exception $e) {
            log_message('error', 'Gagal update data progress: ' . $e->getMessage());
            setToast('error', 'Gagal update data.');
            return redirect()->back();
        }
    }

    public function updateDone($id = null)
    {
        try {
            $real_id = stringEncryptions('decrypt', $id);

            $data = $this->todoModel->find($real_id);
            if (!$data) {
                setToast('error', 'Data tidak ditemukan.');
                return redirect()->back();
            }

            $dataDone = [
                'status'    => 'done',
                'updated_at'=> date('Y-m-d H:i:s')
            ];

            $this->todoModel->update($real_id, $dataDone);
            setToast('success', 'Berhasil update data.');
            return redirect()->back();

        } catch (\Exception $e) {
            log_message('error', 'Gagal update data done: ' . $e->getMessage());
            setToast('error', 'Gagal update data.');
            return redirect()->back();
        }
    }
}
