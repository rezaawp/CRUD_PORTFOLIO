<?php

namespace App\Http\Resources;

use App\Models\Client;
use App\Repositories\Implementations\ClientRepositoryImpl;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "username" => $this->username,
            "password" => $this->password,
            "photo" => $this->photo,
            "role_id" => $this->role_id,
            "employee_id" => $this->employee_id,
            // "client_id" => $this->client_id ? new ClientResource($client) : null,
            "role" => $this->role,
            "position" => $this->position,
        ];

    }
}
