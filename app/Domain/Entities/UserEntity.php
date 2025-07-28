<?php

namespace App\Domain\Entities;

class UserEntity
{
    private ?int $id;
    private string $first_name;
    private string $last_name;
    private string $email;
    private ?string $profile_img = null;
    private ?string $phone;
    private ?\DateTime $email_verified_at;
    private ?string $password_hash;
    private string $status;
    private array $roles = [];

    private ?string $remember_token;
    private ?\DateTime $created_at;
    private ?\DateTime $updated_at;

    public function __construct(
        ?int $id,
        string $first_name,
        string $last_name,
        string $email,
        ?string $profile_img = null,
        ?string $phone = null,
        ?\DateTime $email_verified_at = null,
        ?string $password_hash = null,
        string $status = 'pending',
        array $roles = [],
        ?string $remember_token = null,
        ?\DateTime $created_at = null,
        ?\DateTime $updated_at = null
    ) {
        $this->id = $id;
        $this->first_name = $first_name;
        $this->last_name = $last_name;
        $this->email = $email;
        $this->profile_img = $profile_img;
        $this->phone = $phone;
        $this->email_verified_at = $email_verified_at;
        $this->password_hash = $password_hash;
        $this->status = $status;
        $this->roles = $roles;
        $this->remember_token = $remember_token;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getFirstName(): string
    {
        return $this->first_name;
    }
    public function getLastName(): string
    {
        return $this->last_name;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getProfileImg(): ?string
    {
        return  $this->profile_img
            ? asset('storage/profile_images/' . $this->profile_img)
            : null;
    }
    public function getPhone(): ?string
    {
        return $this->phone;
    }
    public function getEmailVerifiedAt(): ?\DateTime
    {
        return $this->email_verified_at;
    }
    public function getPasswordHash(): string
    {
        return $this->password_hash;
    }
    public function getStatus(): string
    {
        return $this->status;
    }
    public function getRoles(): array
    {
        return $this->roles;
    }
    public function getRememberToken(): ?string
    {
        return $this->remember_token;
    }
    public function getCreatedAt(): ?\DateTime
    {
        return $this->created_at;
    }
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updated_at;
    }

    public function setPasswordHash(string $hash): void
    {
        $this->password_hash = $hash;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'profile_img' => $this->profile_img
                ? asset('storage/profile_images/' . $this->profile_img)
                : null,
            'phone' => $this->phone,
            'email_verified_at' => $this->email_verified_at?->format('Y-m-d H:i:s'),
            'password_hash' => $this->password_hash,
            'status' => $this->status,
            'roles' => $this->roles,
            'remember_token' => $this->remember_token,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
