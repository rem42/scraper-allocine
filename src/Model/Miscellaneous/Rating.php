<?php

declare(strict_types=1);

namespace Scraper\ScraperAllocine\Model\Miscellaneous;

use Symfony\Component\Serializer\Attribute\SerializedName;

final class Rating
{
    public float $note;

    #[SerializedName('$')]
    public int $value;
}
