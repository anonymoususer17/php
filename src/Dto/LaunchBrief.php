<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class LaunchBrief
{
    #[Assert\NotBlank(message: 'Give the project a name.')]
    #[Assert\Length(max: 60)]
    public ?string $projectName = null;

    #[Assert\NotBlank(message: 'Choose a launch target.')]
    #[Assert\Choice(choices: ['MVP', 'Public launch', 'Internal tool'])]
    public ?string $launchType = 'MVP';

    #[Assert\NotBlank(message: 'Describe the goal in a sentence.')]
    #[Assert\Length(min: 12, max: 180)]
    public ?string $goal = null;
}
