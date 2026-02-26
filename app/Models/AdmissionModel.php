<?php

namespace App\Models;

use CodeIgniter\Model;

class AdmissionModel extends Model
{
    protected $table            = 'admissions';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['step_number', 'title', 'description', 'icon'];
    protected $useTimestamps    = false; 
}