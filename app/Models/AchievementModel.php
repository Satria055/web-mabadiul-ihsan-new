<?php

namespace App\Models;

use CodeIgniter\Model;

class AchievementModel extends Model
{
    protected $table            = 'achievements';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['title', 'description', 'rank_badge', 'event_date', 'image'];
    protected $useTimestamps    = false; // Tabel ini tidak punya created_at/updated_at di migration awal
}