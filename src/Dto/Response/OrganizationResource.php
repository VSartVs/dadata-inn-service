<?php

namespace App\Dto\Response;

use App\Entity\Organization;
use App\Enum\OrganizationStatus;

final class OrganizationResource
{
    public function __construct(
        public string $name,
        public string $inn,
        public OrganizationStatus $status,
        public string $okved,
    ) {}

    public static function fromEntity(Organization $org): self
    {
        return new self(
            $org->getName(),
            $org->getInn(),
            $org->getStatus(),
            $org->getOkved(),
        );
    }
}
