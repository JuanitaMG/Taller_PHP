<?php

namespace App\Controllers;

use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mime\Email;

class MailController
{
    public function enviar()
    {
        try {

            // CONFIGURACIÓN SMTP (CAMBIA SOLO ESTOS DATOS)
            $correo = "juanitamartinezgutierrez9@gmail.com";
            $password = "JuanitaM0108";

            $transport = Transport::fromDsn(
                "smtp://$correo:$password@smtp.gmail.com:587"
            );

            $mailer = new Mailer($transport);

            // CONTENIDO DEL CORREO
            $email = (new Email())
                ->from($correo)
                ->to($correo)
                ->subject('Prueba de correo PHP')
                ->html('<h1>Correo enviado correctamente 💜</h1>');

            // ENVÍO
            $mailer->send($email);

            echo "<h2>Correo enviado correctamente</h2>";

        } catch (\Exception $e) {

            echo "<h2> Error al enviar correo</h2>";
            echo $e->getMessage();
        }
    }
}