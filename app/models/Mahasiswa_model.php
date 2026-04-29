<?php

class Mahasiswa_model{
   private $table = 'mahasiswa';
   private $dbh;

    public function __construct()
    {
        $this->dbh = new Database();
    }

    public function getAllMahasiswa()
    {
     $this->dbh->query('SELECT * FROM ' . $this->table);
     return $this->dbh->resultSet();
    }

    public function getMahasiswaById($id)
    {
     $this->dbh->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
     $this->dbh->bind('id', $id);
     return $this->dbh->single();
    }
}