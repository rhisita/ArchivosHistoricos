<?php

namespace SisArchivos\Http\Controllers;

use Illuminate\Http\Request;
use SisArchivos\Http\Requests;
use SisArchivos\Personeria;

use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Input;
use SisArchivos\Http\Requests\PersoneriaFormRequest;
use SisArchivos\Http\Controllers\Traits\HandlesFileUpload;
use SisArchivos\Http\Controllers\Traits\FillsModelFromRequest;
use DB;

use Carbon\Carbon;
use Response;
use Illuminate\Support\Collection;

class PersoneriaController extends Controller
{
    use HandlesFileUpload, FillsModelFromRequest;

    /**
     * Fields that are filled from the request on store/update.
     */
    protected $fillableFields = [
        'hoja_ruta',
        'nombre',
        'fecha_creacion',
        'representante_legal',
        'institucion_solicitante',
        'domicilio',
    ];

    public function __construct()
    {

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $personeria = Personeria::where('estado', '=', '1')
            ->orderBy('idpersoneria', 'desc')
            ->paginate(4);

        return view('archivos.personeria.index', compact('personeria'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('archivos.personeria.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \SisArchivos\Http\Requests\PersoneriaFormRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PersoneriaFormRequest $request)
    {
        $this->validate($request, ['archivo' => 'mimes:jpeg,png,pdf,docx,doc|max:10240']);

        $personeria = new Personeria;
        $this->fillFromRequest($personeria, $request, $this->fillableFields);
        $personeria->estado = '1';

        $this->handleFileUpload($personeria, 'archivo', 'personerias');

        $personeria->save();
        return Redirect::to('archivos/personeria');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return view("archivos.personeria.show", ["personeria" => Personeria::findOrFail($id)]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $personeria = Personeria::findOrFail($id);
        return view("archivos.personeria.edit", ["personeria" => $personeria]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \SisArchivos\Http\Requests\PersoneriaFormRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PersoneriaFormRequest $request, $id)
    {
        $this->validate($request, ['archivo' => 'mimes:jpeg,png,pdf,docx,doc|max:10240']);

        $personeria = Personeria::findOrFail($id);
        $this->fillFromRequest($personeria, $request, $this->fillableFields);

        $this->handleFileUpload($personeria, 'archivo', 'personerias');

        $personeria->update();
        return Redirect::to('archivos/personeria');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $personeria = Personeria::findOrFail($id);
        $personeria->estado = '0';
        $personeria->update();

        return Redirect::to('archivos/personeria');
    }

    public function downloadFile()
    {
        $personeria = DB::table('personeria')->get();
        return view('archivos/personeria.index', compact('personeria'));
    }
}
