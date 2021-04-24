<?php
namespace App\Repositories;
use App\Users;
class UsersRepository implements InterfaceRepositories{
    private $model;
    public function __construct(Users $usersmodel) {
        $this->model=$usersmodel;
    }
    public function getAll() {
        $this->model::getAll("112233");
    }
}
