<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'cas_uid','username','password_hash','first_name','last_name','email','role'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function upsertFromCas(string $casUid, array $attrs): array
    {
        $email = $attrs['mail'] ?? $attrs['email'] ?? null;
        $first = $attrs['givenName'] ?? $attrs['first_name'] ?? null;
        $last  = $attrs['sn'] ?? $attrs['last_name'] ?? null;

        $existing = $this->where('cas_uid', $casUid)->first();

        $data = [
            'cas_uid' => $casUid,
            'email' => $email,
            'first_name' => $first,
            'last_name' => $last,
        ];

        if ($existing) {
            $this->update($existing['id'], $data);
            return $this->find($existing['id']);
        }

        $id = $this->insert($data, true);
        return $this->find($id);
    }
}