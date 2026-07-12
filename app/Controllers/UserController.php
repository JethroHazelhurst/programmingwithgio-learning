<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\Attributes\Get;
use App\Attributes\Post;
use App\View;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class UserController
{
    public function __construct(private MailerInterface $mailer)
    {  
    }

    #[Get('/users/register')]
    public function create(): View
    {
        return View::make('users/register');
    }

    #[Post('/users')]
    public function register()
    {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $firstName = explode(' ', $name)[0];

        $text = <<<Body
            
        Hello $firstName,

        Thank you for signing up!

        Body;

        $html = <<<HTMLBody
        <h1 style="text-align: center; color: blue;">Welcome</h1>
        Hello $firstName,
        <br>
        Thank you for signing up!
        HTMLBody;

        $message = (new Email())
            ->from('support@example.com')
            ->to($email)
            ->subject('Welcome!')
            ->attach('This is some attachment', 'attachment.txt')
            ->text($text)
            ->html($html);

        $this->mailer->send($message);
    }
}
