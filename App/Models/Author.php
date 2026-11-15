<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Author
 * Autor kníh (tabuľka `authors`). Vzťah 1:N: jeden autor má viac kníh (books.author_id).
 */
class Author extends Model
{
    public ?int $id = null;
    public ?string $name = null;
    public ?string $country = null;
    public ?int $born = null;
}
