<?php

namespace App\Services;

use App\Entity\User;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;

class EmailingService
{
    public function __construct(private readonly MailerInterface $mailer, private LoggerInterface $logger)
    {}

    public function sendMailResetPassword(User $user, $activateAccount = 'reset'): Response
    {
        if ($_ENV['APP_ENV'] == 'dev') {
            $lienResetPassword = $_ENV['FRONT_URL'] . '/reset-password/' . $user->getTokenResetPassword() . '/' . $activateAccount;
        } else {
            $lienResetPassword = $_ENV['FRONT_URL_PROD'] . '/reset-password/' . $user->getTokenResetPassword() . '/' . $activateAccount;
        }

        try {
            $context = [
                'title' => 'Réinitialisation du mot de passe',
                'sujet' => 'Votre demande de réinitialisation de mot de passe a bien été prise en compte.',
                'user' => $user,
                'lien' => $lienResetPassword,
                'entreprise' => [
                    "nom" => 'MEDIA IMMO',
                    "adresse" => '124 rue Louis Baudoin',
                    "cp" => '91100',
                    "ville" => "Corbeil Essonnes",
                    "pays" => "France"
                ],

            ];

            $email = (new TemplatedEmail())
                ->from('charlie.bauduin@media-immo.fr')
                ->to($user->getUsername())
                ->subject('Commercial : Réinitialisation de mot de passe')
                ->textTemplate('/email/resetPassword.txt.twig')
                ->htmlTemplate('/email/resetPassword.html.twig')
                ->context($context);

            $this->mailer->send($email);
            return new Response('Email sent successfully');
        } catch (\Symfony\Component\Mailer\Exception\TransportExceptionInterface $e) {
            $this->logger->error($e->getMessage());
            return new Response($e->getMessage());
        }
    }

}