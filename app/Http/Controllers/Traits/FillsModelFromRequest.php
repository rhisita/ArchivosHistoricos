<?php

namespace SisArchivos\Http\Controllers\Traits;

use Illuminate\Http\Request;

trait FillsModelFromRequest
{
    /**
     * Fill model attributes from request data.
     *
     * @param  mixed                     $model  The Eloquent model instance.
     * @param  \Illuminate\Http\Request  $request
     * @param  array                     $fields List of field names to copy from request.
     * @return void
     */
    protected function fillFromRequest($model, Request $request, array $fields)
    {
        foreach ($fields as $field) {
            $model->{$field} = $request->get($field);
        }
    }
}
