<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Models\Experiencia;
use App\Models\Proyecto;
use App\Models\Tecnologia;
use App\Models\MensajeDeContacto;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function getProfile()
    {
        $perfil = Perfil::first();

        if (!$perfil) {
            return response()->json([
                'message' => 'Perfil no encontrado'
            ], 404);
        }

        return response()->json([
            'name' => $perfil->Nombre,
            'title' => $perfil->Titulo,
            'badge' => $perfil->BadgeDisponibilidad,
            'description' => $perfil->Descripcion,
            'avatar_url' => $perfil->FotoRuta,
            'social_links' => [
                'github' => $perfil->GithubURL,
                'linkedin' => $perfil->LinkedinURL,
            ]
        ]);
    }

    public function getExperiences()
    {
        $experiencias = Experiencia::with(['proyectos.tecnologias'])
            ->orderBy('FechaInicio', 'desc')
            ->get();

        $data = $experiencias->map(function ($exp) {
            $inicioAnio = $exp->FechaInicio ? $exp->FechaInicio->format('Y') : '';
            $finAnio = $exp->FechaFin ? $exp->FechaFin->format('Y') : 'Presente';
            $period = $inicioAnio . ' - ' . $finAnio;

            $achievements = $exp->proyectos->map(function ($proy) {
                return [
                    'title' => $proy->Titulo,
                    'role' => $proy->RolEnProyecto,
                    'stack' => $proy->tecnologias->pluck('Nombre')->toArray(),
                    'description' => $proy->Descripcion,
                    'icon' => $proy->Icono,
                ];
            });

            return [
                'id' => 'exp-' . $exp->IdExperiencia,
                'company' => $exp->NombreEmpresa,
                'role' => $exp->RolGeneral,
                'period' => $period,
                'achievements' => $achievements,
            ];
        });

        return response()->json($data);
    }

    public function getProjects()
    {
        $proyectos = Proyecto::whereNull('IdExperiencia')
            ->with('tecnologias')
            ->orderBy('FechaCreacion', 'desc')
            ->get();

        $data = $proyectos->map(function ($proy) {
            return [
                'id' => 'proj-' . $proy->IdProyecto,
                'title' => $proy->Titulo,
                'description' => $proy->Descripcion,
                'image_url' => $proy->ImagenURL,
                'tags' => $proy->tecnologias->pluck('Nombre')->toArray(),
                'repo_url' => $proy->URL_GitHub,
                'live_url' => $proy->URL_EnVivo,
            ];
        });

        return response()->json($data);
    }

    public function getSkills()
    {
        $tecnologias = Tecnologia::all();
        $grouped = $tecnologias->groupBy('Categoria');

        $data = [
            'Backend' => isset($grouped['Backend']) ? $grouped['Backend']->pluck('Nombre')->toArray() : [],
            'Frontend' => isset($grouped['Frontend']) ? $grouped['Frontend']->pluck('Nombre')->toArray() : [],
            'Databases' => isset($grouped['Databases']) ? $grouped['Databases']->pluck('Nombre')->toArray() : [],
            'Specialties' => isset($grouped['Especialidades']) ? $grouped['Especialidades']->pluck('Nombre')->toArray() : [],
        ];

        if (isset($grouped['Otros'])) {
            $data['Other'] = $grouped['Otros']->pluck('Nombre')->toArray();
        }

        return response()->json($data);
    }

    public function postContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'message' => 'required|string',
        ]);

        $mensaje = MensajeDeContacto::create([
            'NombreRemitente' => $validated['name'],
            'CorreoRemitente' => $validated['email'],
            'TextoMensaje' => $validated['message'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Mensaje recibido correctamente.',
            'data' => [
                'id' => $mensaje->IdMensaje,
                'name' => $mensaje->NombreRemitente,
                'email' => $mensaje->CorreoRemitente,
                'timestamp' => now()->toDateTimeString(), 
            ]
        ], 201);
    }
}
