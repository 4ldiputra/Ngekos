<?php

namespace App\Repositories;
use App\Interfaces\CityRepositoryInterface;
use App\Models\City;

class CityRepository implements CityRepositoryInterface
{
    public function getAllCities()
    {
        return City::all();
    }

    // public function getCityById($id)
    // {
    //     return City::find($id);
    // }

    // public function createCity(array $data)
    // {
    //     return City::create($data);
    // }

    // public function updateCity($id, array $data)
    // {
    //     $city = City::find($id);
    //     $city->update($data);
    //     return $city;
    // }

    // public function deleteCity($id)
    // {
    //     $city = City::find($id);
    //     $city->delete();
    //     return $city;
    // }
}
