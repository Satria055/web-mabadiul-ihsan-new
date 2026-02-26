<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table            = 'messages';
    protected $primaryKey       = 'id';
    protected $returnType = 'array';
    protected $allowedFields    = ['name', 'email', 'subject', 'message', 'status'];
    protected $useTimestamps    = true;
}