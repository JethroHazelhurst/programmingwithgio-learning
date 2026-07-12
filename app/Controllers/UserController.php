<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\Attributes\Get;
use App\Attributes\Post;
use App\View;
use Symfony\Component\Mime\Address;

class UserController
{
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

        // Storing the email in a database with status 0 - aka, scheduled. Then we call it with a cron-job and send scheduled emails.
        (new \App\Models\Email)->queue(
            new Address($email),
            new Address('support@example.com', 'Support'),
            'Welcome!',
            $html,
            $text
        );

        // $message = (new Email())
        //     ->from('support@example.com')
        //     ->to($email)
        //     ->subject('Welcome!')
        //     ->attach('This is some attachment', 'attachment.txt')
        //     ->text($text)
        //     ->html($html);

        // $this->mailer->send($message);
    }
}
