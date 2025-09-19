<?php

namespace App\Models;

use CodeIgniter\Model;

class homeModel extends Model
{
    protected $table = 'home';
    protected $useTimestamps = true;
    //  protected $returnType     = 'array';
    // protected $useSoftDeletes = true;
    protected $allowedFields = ['headline','deskripsi','Gambar'];

    public function getHome()
    {
        $builder = $this->db->table('home');
        $builder->select('*');
        $query = $builder->get();
        return $query->getResultArray();
    }

    public function updateHome($id, $data)
    {
        return $this->update($id, $data);
    }

}