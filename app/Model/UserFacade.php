<?php

namespace App\Model;

use Nette\Database\Context;
use Nette\Security\Passwords;
use Nette\Security\AuthenticationException;

final class UserManager
{
    private $database;

    public function __construct(Context $database)
    {
        $this->database = $database;
    }

    public function add(array $data): void
    {
        $this->database->table('users')->insert($data);
    }

    public function findByEmail(string $email): ?\Nette\Database\Table\ActiveRow
    {
        return $this->database->table('users')
            ->where('email', $email)
            ->fetch();
    }
}


class UserFacade
{
    public function __construct(
        private UserManager $userManager,
        private Passwords   $passwords
    )
    {
    }

    public function getUserByEmail(string $email): ?\Nette\Database\Table\ActiveRow
    {
        return $this->userManager->findByEmail($email);

    }
    public function emailExists(string $email): bool
    {
        return (bool)$this->userManager->findByEmail($email);
    }

    public function register(string $email, string $password): void
    {
        $this->userManager->add([
            'email' => $email,
            'password' => $this->passwords->hash($password)
        ]);
    }

    public function authenticate(string $email, string $password): void
    {
        $user = $this->userManager->findByEmail($email);

        if (!$user || !$this->passwords->verify($password, $user->password)) {
            throw new AuthenticationException('Invalid credentials');
        }
    }
}