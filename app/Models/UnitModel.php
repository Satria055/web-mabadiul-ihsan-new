<?php

namespace App\Models;

use CodeIgniter\Model;

class UnitModel extends Model
{
    protected $table            = 'units';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $returnType       = 'array'; 

    // Menambahkan 'link_siakad' ke daftar allowed fields
    protected $allowedFields    = [
        'name', 'slug', 'type', 'link_siakad', 
        'headmaster_name', 'headmaster_photo', 'logo', 'hero_image',
        'description', 'facilities', 'meta_description'
    ];
    protected $useTimestamps    = true;
}