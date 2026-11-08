<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Book
 */
class Book extends Model
{
    public ?int $id = null;
    public ?string $title = null;
    public ?string $author = null;
    public ?string $genre = null;
    public ?int $year = null;
    public int $available = 1;
}
