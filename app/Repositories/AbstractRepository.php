<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;

class AbstractRepository
{
    public $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    //Operaction DQL
    public function selectAtributosRelacionados($atributos)
    {
        $this->model = $this->model->with($atributos);
    }

    public function selectAtributos($atributos)
    {
        $this->model = $this->model->selectRaw($atributos);
    }

    public function getModel()
    {
        return $this->model->get();
    }

    public function getAll()
    {
        return $this->model->all();
    }

    public function findBy($field, $value)
    {
        return $this->model->where($field, $value)->first();
    }

    public function findById(int $id)
    {
        return $this->model->find($id);
    }

    public function findByField($field, $value)
    {
        return $this->model->where($field, $value);
    }

    //Operaction DML
    public function create(array $request)
    {
        return $this->model->create($request);
    }

    public function update(int $id, array $request)
    {
        $model = $this->model->find($id);

        if ($model === null)
        {
            return null;
        }

        $model->update($request);

        return $model;
    }

    public function delete(int $id)
    {
        $model = $this->model->find($id);

        if ($model === null)
        {
            return false;
        }

        return $model->delete();
    }
}
