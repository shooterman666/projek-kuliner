<?php

namespace App\Models;

use CodeIgniter\Model;

class PlaceTagModel extends Model
{
    protected $table            = 'place_tags';
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['place_id', 'tag_id'];
}
