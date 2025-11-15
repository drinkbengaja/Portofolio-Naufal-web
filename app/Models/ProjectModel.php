<?php
namespace App\Models;
use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table            = 'projects';
    protected $primaryKey       = 'id';

    // Pastiin semua kolom ada di sini
    protected $allowedFields    = [
        'title', 'description', 'long_description', 'image_url', 
        'github_link', 'live_link', 'local_link', 'tech_stack', 'screenshots'
    ];
}