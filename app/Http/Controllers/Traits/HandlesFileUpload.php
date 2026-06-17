<?php

namespace SisArchivos\Http\Controllers\Traits;

use Illuminate\Support\Facades\Input;

trait HandlesFileUpload
{
    /**
     * Handle file upload for a given model instance.
     *
     * @param  mixed   $model       The Eloquent model to attach the file to.
     * @param  string  $field       The input field name (default: 'archivo').
     * @param  string  $destination Subdirectory under public/archivos/.
     * @return void
     */
    protected function handleFileUpload($model, $field = 'archivo', $destination = 'personerias')
    {
        if (Input::hasFile($field)) {
            $file = Input::file($field);
            $file->move(public_path() . '/archivos/' . $destination, $file->getClientOriginalName());
            $model->archivo = $file->getClientOriginalName();
        }
    }
}
