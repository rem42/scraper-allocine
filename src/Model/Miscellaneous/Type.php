<?php

declare(strict_types=1);

namespace Scraper\ScraperAllocine\Model\Miscellaneous;

use Symfony\Component\Serializer\Attribute\SerializedName;

class Type
{
    public int $code;

    #[SerializedName('$')]
    public string $value;
}
