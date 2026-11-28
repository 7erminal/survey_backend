<?php

namespace App\Enums;

enum UserRole: string
{
    case Reader = 'reader';
    case Author = 'author';
    case Admin = 'admin';

    /**
     * Whether the role may create and manage branching stories.
     */
    public function canAuthorStories(): bool
    {
        return in_array($this, [self::Author, self::Admin], true);
    }

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
