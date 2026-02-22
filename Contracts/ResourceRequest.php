<?php

namespace App\Integrations\Contracts;


interface ResourceRequest
{
    /**
     * @return array
     */
    public function toArray(): array;

    /**
     * @param array $data
     * @return ResourceRequest
     */
    public static function fromArray(array $data): self;

    /**
     * @return $this
     */
    public function validated(): static;
}
