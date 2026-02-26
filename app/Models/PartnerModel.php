<?php

namespace App\Models;

use CodeIgniter\Model;

class PartnerModel extends Model
{
    protected $table            = 'partners';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    
    // Pastikan data selalu dikembalikan dalam bentuk Array
    protected $returnType       = 'array'; 

    protected $allowedFields    = ['name', 'logo', 'url'];
    protected $useTimestamps    = false; 
}