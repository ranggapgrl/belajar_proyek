<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use chriskacerguis\RestServer\RestController;

class Mhs extends RestController {

    public function __construct(){
        parent::__construct();
    }

    // GET - ambil semua data
    public function index_get() {
        $data = $this->db->get('mahasiswa')->result();
        $this->response(array(
            'status' => 'sukses',
            'data'   => $data
        ), RestController::HTTP_OK);
    }

    // POST - tambah data
    public function index_post() {
        $data = array(
            'nim'     => $this->post('nim'),
            'nama'    => $this->post('nama'),
            'jurusan' => $this->post('jurusan'),
            'jk'      => $this->post('jk'),
            'alamat'  => $this->post('alamat'),
        );
        $insert = $this->db->insert('mahasiswa', $data);
        if ($insert) {
            $this->response(array(
                'status' => 'sukses',
                'data'   => $data
            ), RestController::HTTP_OK);
        } else {
            $this->response(array('status' => 'gagal'), 404);
        }
    }

    // PUT - update data
    public function index_put() {
        $nim  = $this->put('nim');
        $nama = $this->put('nama');
        $jur  = $this->put('jurusan');
        $jk   = $this->put('jk');
        $alamat = $this->put('alamat');
        $data = [];
        $data['nim'] = $nim;
        if ($nama   != '') $data['nama']    = $nama;
        if ($jur    != '') $data['jurusan'] = $jur;
        if ($jk     != '') $data['jk']      = $jk;
        if ($alamat != '') $data['alamat']  = $alamat;
        $this->db->where('nim', $nim);
        $this->db->update('mahasiswa', $data);
        $result = $this->db->get_where('mahasiswa', ['nim' => $nim])->row();
        if ($result) {
            $this->response(array(
                'status' => 'sukses',
                'data'   => $result
            ), RestController::HTTP_OK);
        } else {
            $this->response(array('status' => 'gagal'), 404);
        }
    }

    // DELETE - hapus data
    public function index_delete() {
        $nim       = $this->delete('nim');
        $checkdata = $this->db->get_where('mahasiswa', ['nim' => $nim])->row_array();
        if ($checkdata) {
            $this->db->where('nim', $nim);
            $this->db->delete('mahasiswa');
            $this->response(array(
                'status' => 'sukses',
                'pesan'  => 'Data nim '.$nim.' berhasil dihapus'
            ), 200);
        } else {
            $this->response(array(
                'status' => 'gagal',
                'pesan'  => 'Data nim '.$nim.' tidak ditemukan'
            ), 404);
        }
    }
}