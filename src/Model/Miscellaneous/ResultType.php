<?php

declare(strict_types=1);

namespace Scraper\ScraperAllocine\Model\Miscellaneous;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ResultType
{
    public string $type;

    #[SerializedName('$')]
    public int $value;
}
