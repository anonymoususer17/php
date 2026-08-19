<?php

namespace App\Service;

final class FeatureCatalog
{
    /** @return list<array{icon: string, title: string, description: string, tag: string}> */
    public function all(): array
    {
        return [
            ['icon' => '↗', 'title' => 'Routing & controllers', 'description' => 'Attribute routes map friendly URLs to PHP controller actions.', 'tag' => 'HTTP'],
            ['icon' => '⌘', 'title' => 'Twig templates', 'description' => 'A reusable layout renders data safely with expressive template syntax.', 'tag' => 'View'],
            ['icon' => '✓', 'title' => 'Forms & validation', 'description' => 'The feedback form combines CSRF protection, data mapping and constraints.', 'tag' => 'Input'],
            ['icon' => '{ }', 'title' => 'JSON API', 'description' => 'A second route returns the same feature data as a JSON response.', 'tag' => 'API'],
            ['icon' => '⚙', 'title' => 'Services & DI', 'description' => 'This catalog is autowired into the controller by Symfony’s service container.', 'tag' => 'Backend'],
            ['icon' => '✦', 'title' => 'Sessions & flashes', 'description' => 'Submitting feedback stores a short-lived confirmation for the next page load.', 'tag' => 'State'],
        ];
    }
}
