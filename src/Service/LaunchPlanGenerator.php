<?php

namespace App\Service;

use App\Dto\LaunchBrief;

final class LaunchPlanGenerator
{
    /** @return list<array{title: string, owner: string, state: string}> */
    public function generate(LaunchBrief $brief): array
    {
        $items = [
            ['title' => 'Define the success signal for '.$brief->projectName, 'owner' => 'Product', 'state' => 'Ready'],
            ['title' => 'Build the core '.$brief->launchType.' experience', 'owner' => 'Engineering', 'state' => 'In progress'],
            ['title' => 'Review the user journey and edge cases', 'owner' => 'Design', 'state' => 'Planned'],
            ['title' => 'Prepare launch metrics for: '.$brief->goal, 'owner' => 'Growth', 'state' => 'Planned'],
        ];

        return $items;
    }
}
