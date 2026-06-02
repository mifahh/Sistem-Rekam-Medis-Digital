<?php

namespace App\Services;

use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mime\MessageConverter;
use Symfony\Component\Mime\RawMessage;
use GuzzleHttp\ClientInterface;

class BrevoService implements TransportInterface
{
    /**
     * The Guzzle client instance.
     *
     * @var \GuzzleHttp\ClientInterface
     */
    protected $client;

    /**
     * The Brevo API key.
     *
     * @var string
     */
    protected $apiKey;

    /**
     * The Brevo API endpoint.
     *
     * @var string
     */
    protected $apiUrl = 'https://api.brevo.com/v3';

    /**
     * Create a new Brevo transport instance.
     *
     * @param  \GuzzleHttp\ClientInterface  $client
     * @return void
     */
    public function __construct(ClientInterface $client)
    {
        $this->client = $client;
        $this->apiKey = config('services.brevo.key');
    }

    /**
     * Send the given message.
     *
     * @param  \Symfony\Component\Mime\RawMessage  $message
     * @param  callable|null  $failedRecipientCallback
     * @return \Symfony\Component\Mailer\SentMessage|null
     */
    public function send(RawMessage $message, callable $failedRecipientCallback = null): ?SentMessage
    {
        $message = MessageConverter::toEmail($message);

        $payload = [
            'sender' => [
                'name' => $message->getFrom()[0]->getName() ?? config('mail.from.name'),
                'email' => $message->getFrom()[0]->getAddress(),
            ],
            'to' => array_map(function ($email) {
                return [
                    'email' => $email->getAddress(),
                    'name' => $email->getName() ?? '',
                ];
            }, (array) $message->getTo()),
            'subject' => $message->getSubject(),
            'htmlContent' => $message->getHtmlBody() ?? $message->getTextBody(),
        ];

        // Add text content if available
        if ($message->getTextBody()) {
            $payload['textContent'] = $message->getTextBody();
        }

        // Add CC and BCC if present
        if ($message->getCc()) {
            $payload['cc'] = array_map(function ($email) {
                return [
                    'email' => $email->getAddress(),
                    'name' => $email->getName() ?? '',
                ];
            }, (array) $message->getCc());
        }

        if ($message->getBcc()) {
            $payload['bcc'] = array_map(function ($email) {
                return [
                    'email' => $email->getAddress(),
                    'name' => $email->getName() ?? '',
                ];
            }, (array) $message->getBcc());
        }

        // Add reply to if present
        if ($message->getReplyTo()) {
            $payload['replyTo'] = [
                'email' => $message->getReplyTo()[0]->getAddress(),
                'name' => $message->getReplyTo()[0]->getName() ?? '',
            ];
        }

        try {
            $response = $this->client->post(
                $this->apiUrl . '/smtp/email',
                [
                    'headers' => [
                        'api-key' => $this->apiKey,
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ],
                    'json' => $payload,
                ]
            );

            return new SentMessage($message, (array) $message->getTo());
        } catch (\Exception $e) {
            if ($failedRecipientCallback) {
                foreach ((array) $message->getTo() as $recipient) {
                    $failedRecipientCallback($recipient);
                }
            }
            throw $e;
        }
    }

    /**
     * Get the string representation of the transport.
     *
     * @return string
     */
    public function __toString(): string
    {
        return 'brevo';
    }
}
