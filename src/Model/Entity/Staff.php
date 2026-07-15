<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Staff Entity
 *
 * @property int $staff_id
 * @property string $username
 * @property string $password
 * @property string $full_name
 * @property string $role
 * @property string $status
 * @property \Cake\I18n\DateTime|null $created_at
 */
class Staff extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'username' => true,
        'password' => true,
        'full_name' => true,
        'role' => true,
        'status' => true,
        'created_at' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'password',
    ];

    /**
     * Hash new staff passwords before persistence.
     *
     * @param string|null $password Raw password value.
     * @return string|null
     */
    protected function _setPassword(?string $password): ?string
    {
        if ($password === null || $password === '') {
            return $password;
        }

        if (str_starts_with($password, '$2y$') || str_starts_with($password, '$argon')) {
            return $password;
        }

        return password_hash($password, PASSWORD_DEFAULT);
    }
}
