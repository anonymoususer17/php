<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class Feedback
{
    #[Assert\NotBlank(message: 'Please tell us who you are.')]
    #[Assert\Length(max: 60)]
    public ?string $name = null;

    #[Assert\NotBlank(message: 'Please add a message.')]
    #[Assert\Length(min: 12, max: 280, minMessage: 'Use at least {{ limit }} characters.')]
    public ?string $message = null;

    #[Assert\Choice(choices: ['Question', 'Idea', 'Hello'])]
    public ?string $topic = 'Hello';
}
