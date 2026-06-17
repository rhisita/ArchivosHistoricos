<?php

namespace SisArchivos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Base extends Model
{
	const PAGINATE = true;
    public $filters = [];

    public function search(array $data = array(), $paginate = true) 
    {
        $data = array_only($data, $this->filters);
        $data = array_filter($data, 'strlen');  

        $q = self::select();

        foreach ($data as $field => $value) {
            
            if (isset ($data[$field]))
            {
                $filterMethod = 'filterBy' . studly_case($field);

                if (method_exists(get_called_class(), $filterMethod))
                {
                    $this->$filterMethod($q, $value);
                }
                else
                {
                   $q->where($field, 'LIKE', "%{$data[$field]}%");
                }    
            }
        }

       return $paginate ?
            $q->paginate()->appends($data)
            : $q->get();
    }
}
