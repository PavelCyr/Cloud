<?php

namespace App\Presentation\Auth;

use Nette\Application\UI\Form;
use Nette\Application\UI\Presenter;
use App\Model\UserFacade;
use Nette\Security\AuthenticationException;

class AuthPresenter extends Presenter
{
    private $userFacade;

    public function injectUserFacade(UserFacade $userFacade): void
    {
        $this->userFacade = $userFacade;
    }

    public function actionLogin(): void
    {
        if ($this->user->isLoggedIn()) {
            $this->redirect('Home:');
        }
    }

    public function actionLogout(): void
    {
        $this->user->logout();
        $this->redirect('login');
    }

    protected function createComponentLoginForm(): Form
    {
        $form = new Form;
        $form->addEmail('email')->setRequired();
        $form->addPassword('password')->setRequired();
        $form->addSubmit('login');

        $form->onSuccess[] = function (Form $form, array $values) {
            try {
                $this->userFacade->authenticate($values['email'], $values['password']);
                $user = $this->userFacade->getUserByEmail($values['email']);
                $this->getUser()->login(new \Nette\Security\SimpleIdentity ($user['id'], $user['email']));
                $this->redirect('Home:');
            } catch (AuthenticationException $e) {
                $form->addError('Invalid credentials');
            }
        };

        return $form;
    }


    protected function createComponentRegisterForm(): Form
    {
        $form = new Form;
        $form->addEmail('email', 'Email:')
            ->setRequired('Please enter your email');

        $form->addPassword('password', 'Password:')
            ->setRequired('Please enter a password');

        $form->addSubmit('register', 'Register');

        $form->onValidate[] = function (Form $form) {
            $values = $form->getValues();
            if ($this->userFacade->emailExists($values->email)) {
                $form['email']->addError('This email is already registered');
            }
        };

        $form->onSuccess[] = function (Form $form, array $values) {
            try {
                $this->userFacade->register($values['email'], $values['password']);
                $this->redirect('Auth:login:');
            } catch (\Exception $e) {
                $form->addError('Registration failed: ' . $e->getMessage());
            }
        };

        return $form;
    }
}
