<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class CustomVerifyEmail extends VerifyEmail implements ShouldQueue
{
    use Queueable;
    /**
     * Build the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject(__('Verify Your Email Address - Neura Cakrawira Solusi'))
            ->view('emails.verify', [
                'url' => $verificationUrl,
                'user' => $notifiable,
            ]);
    }

    /**
     * Get the verification URL for the given notifiable.
     *
     * @param  mixed  $notifiable
     * @return string
     */
    protected function verificationUrl($notifiable)
    {
        $ngrokUrl = null;

        // Try to fetch active ngrok tunnel to generate the URL with a secure public URL
        try {
            $ctx = stream_context_create(['http' => ['timeout' => 1.0]]);
            $ngrokJson = @file_get_contents('http://127.0.0.1:4040/api/tunnels', false, $ctx);
            if ($ngrokJson) {
                $data = json_decode($ngrokJson, true);
                if (!empty($data['tunnels'][0]['public_url'])) {
                    $ngrokUrl = rtrim($data['tunnels'][0]['public_url'], '/');
                }
            }
        } catch (\Throwable $e) {
            // Fallback silently if ngrok is not running or accessible
        }

        // Temporarily force root URL so the cryptographic signature is calculated based on the public ngrok domain
        if ($ngrokUrl) {
            \Illuminate\Support\Facades\URL::forceRootUrl($ngrokUrl);
        }

        $url = parent::verificationUrl($notifiable);

        // Reset forced root URL so it does not affect any other URLs
        if ($ngrokUrl) {
            \Illuminate\Support\Facades\URL::forceRootUrl(null);
        }

        return $url;
    }
}
