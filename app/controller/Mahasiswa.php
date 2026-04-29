<?php

class Mahasiswa extends Controller {
    public function index()
    { 
        $data['judul'] = 'Mahasiswa';
        $data['mhs'] = $this->model('Mahasiswa_model')->getAllMahasiswa();
        $this->view('templates/header', $data);
        $this->view('mahasiswa/index', $data);
        $this->view('templates/footer');
    }

    public function detail($id)
    { 
        $data['judul'] = 'Mahasiswa';
        $data['mhs'] = $this->model('Mahasiswa_model')->getMahasiswaById($id);
        $this->view('templates/header', $data);
        $this->view('mahasiswa/detail', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        if($this->model('Mahasiswa_model')->tambahDataMahasiswa($_POST) > 0)
            header('Location: ' . BASEURL . '/mahasiswa');
        exit;
    }

    public function tambahDataMahasiswa($data)
    {
        $query = "INSERT INTO mahasiswa
                    VALUES
                    ('', :nama, :nrp, :email, :jurusan)";

        $this->dbh->query($query);
        $this->dbh->bind('nama', $data['nama']);
        $this->dbh->bind('nrp', $data['nrp']);
        $this->dbh->bind('email', $data['email']);
        $this->dbh->bind('jurusan', $data['jurusan']);

        return $this->dbh->execute();
    }

}