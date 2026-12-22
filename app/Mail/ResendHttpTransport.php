<?php

namespace App\Mail;

use Illuminate\Support\Facades\Http;
use RuntimeException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

class ResendHttpTransport extends AbstractTransport
{
    public function __construct(
        private readonly string $apiKey,
    ) {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());

        $from = $email->getFrom()[0] ?? null;
        if (! $from instanceof Address) {
            throw new RuntimeException('Email must include a valid From address.');
        }

        $formatAddress = static fn (Address $address): string => $address->getName() !== ''
            ? sprintf('%s <%s>', $address->getName(), $address->getAddress())
            : $address->getAddress();

        $payload = array_filter([
            'from' => $formatAddress($from),
            'to' => array_map($formatAddress, $email->getTo()),
            'cc' => array_map($formatAddress, $email->getCc()),
            'bcc' => array_map($formatAddress, $email->getBcc()),
            'reply_to' => array_map($formatAddress, $email->getReplyTo()),
            'subject' => $email->getSubject(),
            'html' => $email->getHtmlBody(),
            'text' => $email->getTextBody(),
        ], static fn ($value): bool => $value !== null && $value !== '' && $value !== []);

        $response = Http::withToken($this->apiKey)
            ->timeout(15)
            ->acceptJson()
            ->post('https://api.resend.com/emails', $payload);

        if ($response->failed()) {
            throw new RuntimeException(
                'Resend API error ('.$response->status().'): '.$response->body()
            );
        }
    }

    public function __toString(): string
    {
        return 'resend+https://api.resend.com';
    }
}
