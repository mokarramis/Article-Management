<?php

namespace App\Services;

class Datatable {

  public $request = null;
  public $query = null;

  public function __construct($query, $request)
  {
    $this->request = $request;
    $this->query = $this->queryBuilder($query, $request);  
  }

  public function toArray($data)
  {
    return json_decode($data, true);
  }

  public function like($query, $key, $value)
  {
    return $query->where($key, 'like', '%' . $value . '%');
  }

  public function where($query, $key, $value)
  {
    return $query->where($key, $value);
  }

  public function paginate()
  {
    return $this->query->paginate(15);
  }

  public function queryBuilder($query, $request)
  {
    $search = $request->input('search');
    $filter = $request->input('filter');

    if ($search) {
      $search = $this->toArray($search);
      
      foreach ($search as $key => $value) {
        $query = $this->like($query, $key, $value);
      }
    }

    if ($filter) {
      $filter = $this->toArray($filter);

      foreach ($filter as $key => $value) {
        $query = $this->where($query, $key, $value);
      }
    }

    return $query;

  }
}