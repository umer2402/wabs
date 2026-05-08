<?php

namespace App\Services;

use InvalidArgumentException;

class PhoneNumberService
{
    public function normalize(?string $number): ?string
    {
        $clean = preg_replace('/\D+/', '', (string) $number);

        if (! $clean) {
            return null;
        }

        if (str_starts_with($clean, '0092')) {
            $clean = substr($clean, 2);
        }

        if (preg_match('/^92\d{10}$/', $clean)) {
            return $clean;
        }

        if (preg_match('/^0\d{10}$/', $clean)) {
            return '92'.substr($clean, 1);
        }

        if (preg_match('/^3\d{9}$/', $clean)) {
            return '92'.$clean;
        }

        return null;
    }

    public function formatDisplay(?string $number): ?string
    {
        $normalized = $this->normalize($number);

        return $normalized ? '+'.$normalized : null;
    }

    public function isValidPakistanNumber(?string $number): bool
    {
        return (bool) preg_match('/^(?:\+92|92|0)3\d{9}$/', trim((string) $number));
    }

    public function toWaMeLink(string $number, string $message = ''): string
    {
        $normalized = $this->normalize($number);

        if (! $normalized) {
            throw new InvalidArgumentException('Invalid Pakistan phone number.');
        }

        $url = 'https://wa.me/'.$normalized;

        if ($message !== '') {
            $url .= '?text='.rawurlencode($message);
        }

        return $url;
    }
}
