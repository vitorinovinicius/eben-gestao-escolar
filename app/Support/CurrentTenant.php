<?php

namespace App\Support;

use App\Models\Tenant;
use LogicException;

class CurrentTenant
{
    private ?Tenant $tenant = null;

    public function set(Tenant $tenant): void
    {
        $this->tenant = $tenant;
    }

    public function get(): Tenant
    {
        return $this->tenant ?? throw new LogicException('Nenhum tenant foi resolvido para esta requisição.');
    }

    public function id(): int
    {
        return $this->get()->getKey();
    }

    public function resolved(): bool
    {
        return $this->tenant !== null;
    }
}
