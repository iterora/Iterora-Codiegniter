<?php

namespace App\Entities;

use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

// class kamu yang memiliki attribute kustom
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    private ?array $roles=null;
    private ?string $id=null;
    private ?string $email=null;
    private ?string $password=null;
    private ?bool $status=null;

    public function setRoles(?array $roles): void
    {
        $this->roles = $roles;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }
    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getStatus(): ?bool
    {
        return $this->status;
    }

    public function setStatus(?bool $status): void
    {
        $this->status = $status;
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function eraseCredentials(): void
    {
        $this->status = false;
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }
}