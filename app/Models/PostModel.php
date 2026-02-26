<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table            = 'posts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    
    // Field yang boleh diisi (Wajib didefinisikan agar aman)
    protected $allowedFields = [
        'title', 'slug', 'meta_description', 'category', 
        'content', 'thumbnail', 'status', 'views', 'author_id',
        'event_date', 'published_at'
    ];

    // Dates (Otomatis mengisi created_at & updated_at)
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}