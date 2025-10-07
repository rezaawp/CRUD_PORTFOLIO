<?php

namespace App\Repositories\Implementations;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class UserRepositoryImpl implements UserRepository
{
    /**
     * {@inheritdoc}
     */
    public function findAll($filters = []): LengthAwarePaginator
    {
        $perPage = config('app.pagination_per_page');
        $filters = collect($filters);

        if ($filters->has('per_page')) {
            $perPage = (int) $filters->get('per_page');
        }

        $query = User::query();

        if ($filters->has('search')) {
            $query->where('name', 'LIKE', '%' . $filters->get('search') . '%');
        }



        $query->orderBy('created_at', 'DESC');

        return $query->paginate((int) $perPage);
    }

    /**
     * {@inheritdoc}
     */
    public function findById($id): User
    {
        $user = User::findOrFail($id);

        return $user;
    }

    public function findByEmployee($employee_id): User
    {
        $user = User::query()->where('employee_id', '=', $employee_id)->first();

        return $user;
    }

    function findByClientId($id): User
    {
        $user = User::query()->where('client_id', '=', $id)->first();

        if (!$user) {
            \Log::info("sebenarnya ini masuk ke log");
            throw new UnprocessableEntityHttpException('User not found');
        }

        return $user;
    }

    public function findByEmail($email): User
    {
        $user = User::query()->where('username', '=', $email)->first();

        if (!$user) {
            throw new UnprocessableEntityHttpException('User not found');
        }

        return $user;
    }

    public function findByClient($id): User
    {
        $user = User::query()->where('client_id', '=', $id)->first();

        if (!$user) {
            \Log::info("sebenarnya ini masuk ke log");
            throw new UnprocessableEntityHttpException('User not found');
        }

        return $user;
    }

    /**
     * {@inheritdoc}
     */
    public function create(array $data): User
    {
        $user = new User($data);

        $user->save();

        return $user;
    }

    /**
     * {@inheritdoc}
     */
    public function update($id, array $data): User
    {
        $user = $this->findById($id);
        if ($user->count() < 0) {
            throw new UnprocessableEntityHttpException('User not found');
        }

        $user->forceFill($data)->save();

        return $user;
    }

    public function updateByEmployee($id, array $data): User
    {
        $user = $this->findByEmployee($id);
        if ($user->count() < 0) {
            throw new UnprocessableEntityHttpException('User not found');
        }

        $user->forceFill($data)->save();

        return $user;
    }

    public function updateByClient($id, array $data): User
    {
        $user = $this->findByClient($id);
        if ($user->count() < 0) {
            throw new UnprocessableEntityHttpException('User not found');
        }

        $user->forceFill($data)->save();

        return $user;
    }

    public function deleteByClient($id): bool
    {
        $user = $this->findByClient($id);

        if ($user->count() < 0) {
            throw new UnprocessableEntityHttpException('User not found');
        }

        return $user->delete();
    }

    public function deleteByEmployee($id): bool
    {
        $user = $this->findByEmployee($id);

        if ($user->count() < 0) {
            throw new UnprocessableEntityHttpException('User not found');
        }

        return $user->delete();
    }

    public function updateByEmail($email, array $data): User
    {
        $user = $this->findByEmail($email);
        if ($user->count() < 0) {
            throw new UnprocessableEntityHttpException('User not found');
        }

        $user->forceFill($data)->save();

        return $user;
    }

    /**
     * {@inheritdoc}
     */
    public function delete($id): bool
    {
        $user = $this->findById($id);

        if ($user->count() < 0) {
            throw new UnprocessableEntityHttpException('User not found');
        }

        return $user->delete();
    }
}
