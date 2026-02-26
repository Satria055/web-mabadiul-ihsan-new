<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryModel extends Model
{
    protected $table            = 'galleries';
    protected $primaryKey       = 'id';
    
    // Set return type ke array
    protected $returnType       = 'array';
    
    protected $allowedFields    = ['title', 'category', 'image'];
    protected $useTimestamps    = true;
}