<?php

namespace App\Controllers;

use App\Models\AsignacionModel;
use App\Models\AlumnoModel;
use App\Models\CursoModel;
use CodeIgniter\Controller;

class AsignacionController extends Controller
{
    protected $asignacionModel;
    protected $alumnoModel;
    protected $cursoModel;

    public function __construct()
    {
        $this->asignacionModel = new AsignacionModel();
        $this->alumnoModel    = new AlumnoModel();
        $this->cursoModel     = new CursoModel();
    }

    public function index()
    {
        $alumnoModel = new \App\Models\AlumnoModel();
        $cursoModel  = new \App\Models\CursoModel();

        $asignaciones = $this->asignacionModel->findAll();

        foreach ($asignaciones as &$asig) {
            $alumno = $alumnoModel->find($asig['alumno']);
            $curso  = $cursoModel->find($asig['curso']);

            $asig['nombre_alumno'] = $alumno['nombre'] . ' ' . $alumno['apellido'];
            $asig['nombre_curso']  = $curso['nombre'];
        }

        $data = [
            'asignaciones' => $asignaciones,
            'alumnos'      => $alumnoModel->findAll(),
            'cursos'       => $cursoModel->findAll(),
        ];

        return view('asignaciones/index', $data);
    }

    public function create()
    {
        $asignacion = $this->request->getPost('asignacion');

        if (!$asignacion) {
            return redirect()->back()->with('error', 'No se recibió la asignación.');
        }

        list($alumno, $curso) = explode("|", $asignacion);

        $existe = $this->asignacionModel
            ->where('alumno', $alumno)
            ->where('curso', $curso)
            ->first();

        $datos = [
            'alumno'           => $alumno,
            'curso'            => $curso,
            'fecha_asignacion' => date('Y-m-d H:i:s'),
        ];

        if (!$existe) {
            $this->asignacionModel->save($datos);
        }

        return redirect()->to(site_url('alumnos'));
    }

    public function delete($id)
    {
        $this->asignacionModel->delete($id);
        return redirect()->to(site_url('asignaciones'));
    }
}
