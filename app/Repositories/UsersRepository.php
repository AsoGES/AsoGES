<?php
namespace App\Repositories;
use App\Users;
class UsersRepository {
    private $model;
    public function __construct() {
        $this->model= Users();
    }
}
