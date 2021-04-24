<?php
namespace App\Repositories;
use App\Partners;
class PartnersRepository implements InterfaceRepositories{
    private $model;
    public function __construct(Partners $partnersmodel) {
        $this->model=$partnersmodel;
    }
    public function getAll() {
        $this->model::getAll("112233");
    }
}
