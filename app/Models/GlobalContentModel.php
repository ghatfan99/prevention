<?php

namespace App\Models;

use CodeIgniter\Model;

class GlobalContentModel extends Model
{
    protected $table      = 'global_content';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'title','body_html','pdf_path','portfolio_path','is_active'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getActive(): ?array
    {
        return $this->where('is_active', true)
            ->orderBy('id', 'DESC')
            ->first();
    }
}
