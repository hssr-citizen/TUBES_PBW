<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

class SyncUsersToShield extends Migration
{
    public function up()
    {
        $now = date('Y-m-d H:i:s');
        $users = $this->db->table('users')->get()->getResultArray();

        foreach ($users as $user) {
            $userId = (int) $user['id'];
            $email = strtolower(trim((string) $user['email']));
            $passwordHash = (string) $user['password_hash'];

            if ($email === '' || $passwordHash === '') {
                throw new RuntimeException('Every business account needs an email and a password hash before Shield synchronization.');
            }

            $shieldUser = $this->db->table('shield_users')->where('id', $userId)->get()->getRowArray();
            $shieldData = [
                'username'       => 'employee-' . $userId,
                'active'         => (int) $user['is_active'],
                'updated_at'     => $user['updated_at'] ?: $now,
                'deleted_at'     => null,
            ];

            if ($shieldUser) {
                $this->db->table('shield_users')->where('id', $userId)->update($shieldData);
            } else {
                $this->db->table('shield_users')->insert($shieldData + [
                    'id'         => $userId,
                    'created_at' => $user['created_at'] ?: $now,
                ]);
            }

            $identity = $this->db->table('shield_identities')
                ->where('user_id', $userId)
                ->where('type', 'email_password')
                ->get()
                ->getRowArray();

            $identityData = [
                'name'        => $email,
                'secret'      => $email,
                'secret2'     => $passwordHash,
                'force_reset' => 0,
                'updated_at'  => $now,
            ];

            if ($identity) {
                $emailOwner = $this->db->table('shield_identities')
                    ->where('type', 'email_password')
                    ->where('secret', $email)
                    ->where('user_id !=', $userId)
                    ->countAllResults();
                if ($emailOwner > 0) {
                    throw new RuntimeException('A business email is already assigned to a different Shield account.');
                }

                $this->db->table('shield_identities')->where('id', (int) $identity['id'])->update($identityData);
            } else {
                $this->db->table('shield_identities')->insert($identityData + [
                    'user_id'    => $userId,
                    'type'       => 'email_password',
                    'created_at' => $now,
                ]);
            }

            $role = in_array($user['role'], ['staff', 'manager', 'owner'], true) ? $user['role'] : 'staff';
            $this->db->table('shield_groups_users')->where('user_id', $userId)->delete();
            $this->db->table('shield_groups_users')->insert([
                'user_id'    => $userId,
                'group'      => $role,
                'created_at' => $now,
            ]);
        }
    }

    public function down()
    {
        // This is a data synchronization migration. Keep Shield accounts so a rollback cannot erase credentials.
    }
}
