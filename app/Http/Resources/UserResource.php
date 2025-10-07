<?php

namespace App\Http\Resources;

use App\Models\Client;
use App\Repositories\Implementations\ClientRepositoryImpl;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request)
    {

        if($this->client_id != null){
            // $client_service = app()->make(ClientRepositoryImpl::class);
            // $client = $client_service->findById($this->client_id);
            $client = Client::find($this->client_id);
        }
        
        return [
            "id" => $this->id,
            "name" => $this->name,
            "username" => $this->username,
            "password" => $this->password,
            "photo" => $this->photo,
            "role_id" => $this->role_id,
            "employee_id" => $this->employee_id,
            "client_id" => $this->client_id ? new ClientResource($client) : null,
            "role" => $this->role,
            "position" => $this->position,
        ];
    
    }
}
