<?php

namespace App\Repositories\Ecoparques;

use App\Models\Ecoparque;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EcoparqueRepository {
    public function paginate(?string $search, int $perPage): LengthAwarePaginator {
        return Ecoparque::query()
            ->when($search, fn($q,$s)=>$q->where(fn($qq)=>$qq->where('name','like',"%$s%")->orWhere('slug','like',"%$s%")))
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function create(array $data): Ecoparque { return Ecoparque::create($data); }

    public function update(Ecoparque $eco, array $data): Ecoparque { $eco->update($data); return $eco; }

    public function delete(Ecoparque $eco): void { $eco->delete(); }
}
