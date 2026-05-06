<?php

namespace App\Dto\Request;
use Symfony\Component\Validator\Constraints as Assert;

final class CheckInnRequest
{
    #[Assert\NotBlank(message: 'Inn is required')]
    #[Assert\Regex(pattern: '/^\d{10}$|^\d{12}$/', message: 'Inn in incorrect format')]
    public string $inn;
}
