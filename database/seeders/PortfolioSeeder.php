<?php

namespace Database\Seeders;

use App\Models\Perfil;
use App\Models\Categoria;
use App\Models\Tecnologia;
use App\Models\Experiencia;
use App\Models\Proyecto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $driver = DB::getDriverName();

        // Limpieza de tablas desactivando claves foráneas dinámicamente
        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        } elseif ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS = 0;');
        }

        DB::table('proyecto_tecnologia')->truncate();
        DB::table('experiencia_tecnologia')->truncate();
        DB::table('proyectos')->truncate();
        DB::table('experiencias')->truncate();
        DB::table('tecnologias')->truncate();
        DB::table('categorias')->truncate();
        DB::table('perfil')->truncate();
        DB::table('mensajes_de_contacto')->truncate();

        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        } elseif ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS = 1;');
        }

        // Datos del Perfil
        Perfil::create([
            'Nombre' => 'Luis Cortez',
            'Titulo' => 'Full Stack Engineer | Especialista en Microservicios & Desarrollo Web',
            'BadgeDisponibilidad' => 'Disponible para nuevos retos',
            'Descripcion' => '4+ años de experiencia verificada construyendo sistemas escalables. Especializado en el desarrollo de soluciones integrales, microservicios ágiles y arquitecturas basadas en eventos.',
            'FotoRuta' => 'https://i.imgur.com/gINazIe.png',
            'GithubURL' => 'https://github.com/Ludancy',
            'LinkedinURL' => 'https://linkedin.com/in/tu-usuario'
        ]);

        // Categorías
        $catFullStack = Categoria::create(['NombreCategoria' => 'Full Stack']);
        $catBackend = Categoria::create(['NombreCategoria' => 'Backend']);
        $catFrontend = Categoria::create(['NombreCategoria' => 'Frontend']);

        // Tecnologías
        // Backend
        $go = Tecnologia::create(['Nombre' => 'Go (Gin/Echo)', 'ClaseIcono' => 'devicon-go-plain', 'Categoria' => 'Backend']);
        $python = Tecnologia::create(['Nombre' => 'Python (FastAPI/Flask)', 'ClaseIcono' => 'devicon-python-plain', 'Categoria' => 'Backend']);
        $node = Tecnologia::create(['Nombre' => 'Node.js', 'ClaseIcono' => 'devicon-nodejs-plain', 'Categoria' => 'Backend']);
        $laravel = Tecnologia::create(['Nombre' => 'PHP (Laravel)', 'ClaseIcono' => 'devicon-laravel-plain', 'Categoria' => 'Backend']);

        // Frontend
        $angular = Tecnologia::create(['Nombre' => 'Angular', 'ClaseIcono' => 'devicon-angularjs-plain', 'Categoria' => 'Frontend']);
        $react = Tecnologia::create(['Nombre' => 'React', 'ClaseIcono' => 'devicon-react-original', 'Categoria' => 'Frontend']);
        $wordpress = Tecnologia::create(['Nombre' => 'WordPress', 'ClaseIcono' => 'devicon-wordpress-plain', 'Categoria' => 'Frontend']);
        $responsivo = Tecnologia::create(['Nombre' => 'Diseño responsivo', 'ClaseIcono' => 'devicon-css3-plain', 'Categoria' => 'Frontend']);

        // Databases
        $postgresql = Tecnologia::create(['Nombre' => 'PostgreSQL', 'ClaseIcono' => 'devicon-postgresql-plain', 'Categoria' => 'Databases']);
        $mysql = Tecnologia::create(['Nombre' => 'MySQL', 'ClaseIcono' => 'devicon-mysql-plain', 'Categoria' => 'Databases']);
        $mongodb = Tecnologia::create(['Nombre' => 'MongoDB', 'ClaseIcono' => 'devicon-mongodb-plain', 'Categoria' => 'Databases']);
        $neo4j = Tecnologia::create(['Nombre' => 'Neo4j', 'ClaseIcono' => 'devicon-neo4j-plain', 'Categoria' => 'Databases']);

        // Especialidades
        $tcp = Tecnologia::create(['Nombre' => 'Sockets TCP', 'ClaseIcono' => 'devicon-custom-tcp', 'Categoria' => 'Especialidades']);
        $ia = Tecnologia::create(['Nombre' => 'Integración de IA', 'ClaseIcono' => 'devicon-custom-ia', 'Categoria' => 'Especialidades']);
        $graphql = Tecnologia::create(['Nombre' => 'APIs GraphQL', 'ClaseIcono' => 'devicon-graphql-plain', 'Categoria' => 'Especialidades']);
        $rest = Tecnologia::create(['Nombre' => 'APIs REST', 'ClaseIcono' => 'devicon-custom-rest', 'Categoria' => 'Especialidades']);

        // Otros
        $osm = Tecnologia::create(['Nombre' => 'OpenStreetMap', 'ClaseIcono' => 'devicon-google-plain', 'Categoria' => 'Otros']);

        // Experiencias Laborales
        $emqu = Experiencia::create([
            'NombreEmpresa' => 'EmQu Technologies',
            'RolGeneral' => 'Ingeniero de Software',
            'FechaInicio' => '2022-01-15',
            'FechaFin' => null,
            'Descripcion' => 'Ingeniero de Software enfocado en el desarrollo de la arquitectura backend, optimización de flujos operativos y diseño de microservicios distribuidos.'
        ]);

        $emqu->tecnologias()->attach([
            $python->IdTecnologia,
            $mongodb->IdTecnologia,
            $neo4j->IdTecnologia,
            $rest->IdTecnologia
        ]);

        // Proyectos de EmQu
        $qportal = Proyecto::create([
            'Titulo' => 'QPortal (Inteligencia Operativa)',
            'Descripcion' => 'Desarrollo de la arquitectura backend para una plataforma de inteligencia operativa dedicada al procesamiento y análisis de telemetría de flotas en tiempo real.',
            'ImagenURL' => '/assets/qportal.png',
            'Icono' => '📊',
            'RolEnProyecto' => 'Desarrollador Backend',
            'FechaCreacion' => '2022-06-10',
            'URL_EnVivo' => null,
            'URL_GitHub' => null,
            'IdCategoria' => $catBackend->IdCategoria,
            'IdExperiencia' => $emqu->IdExperiencia
        ]);
        $qportal->tecnologias()->attach([
            $python->IdTecnologia,
            $mongodb->IdTecnologia,
            $neo4j->IdTecnologia
        ]);

        $quaccess = Proyecto::create([
            'Titulo' => 'QUaccess (Gestión de Accesos e Identidad)',
            'Descripcion' => 'Desarrollo de la arquitectura backend de un sistema centralizado de administración de identidades y accesos (IAM) con soporte para múltiples roles y permisos jerárquicos.',
            'ImagenURL' => '/assets/quaccess.png',
            'Icono' => '🔐',
            'RolEnProyecto' => 'Desarrollador Backend',
            'FechaCreacion' => '2022-10-12',
            'URL_EnVivo' => null,
            'URL_GitHub' => null,
            'IdCategoria' => $catBackend->IdCategoria,
            'IdExperiencia' => $emqu->IdExperiencia
        ]);
        $quaccess->tecnologias()->attach([
            $go->IdTecnologia,
            $postgresql->IdTecnologia,
            $tcp->IdTecnologia
        ]);

        $workhive = Proyecto::create([
            'Titulo' => 'WorkHive (Gestión de Fuerza Laboral)',
            'Descripcion' => 'Diseño de servicios distribuidos y flujos en tiempo real para optimizar la coordinación y asignación operativa de personal en campo.',
            'ImagenURL' => '/assets/workhive.png',
            'Icono' => '🐝',
            'RolEnProyecto' => 'Desarrollador Backend',
            'FechaCreacion' => '2023-04-05',
            'URL_EnVivo' => null,
            'URL_GitHub' => null,
            'IdCategoria' => $catBackend->IdCategoria,
            'IdExperiencia' => $emqu->IdExperiencia
        ]);
        $workhive->tecnologias()->attach([
            $node->IdTecnologia,
            $mongodb->IdTecnologia,
            $rest->IdTecnologia
        ]);

        // Proyectos destacados (Standalones)
        $llanito = Proyecto::create([
            'Titulo' => 'Llanito Express',
            'Descripcion' => 'Aplicación web de transporte bajo demanda que gestiona asignaciones automáticas de conductores y rastreo cartográfico.',
            'ImagenURL' => 'https://i.imgur.com/ju6lhXC.png',
            'Icono' => '🚗',
            'RolEnProyecto' => 'Full Stack Developer',
            'FechaCreacion' => '2023-03-15',
            'URL_EnVivo' => 'https://ride-sharing-six-kappa.vercel.app/',
            'URL_GitHub' => 'https://github.com/Ludancy/ride-sharing',
            'IdCategoria' => $catFullStack->IdCategoria,
            'IdExperiencia' => null
        ]);
        $llanito->tecnologias()->attach([
            $angular->IdTecnologia,
            $laravel->IdTecnologia,
            $osm->IdTecnologia
        ]);

        $transcripia = Proyecto::create([
            'Titulo' => 'TranscripIA',
            'Descripcion' => 'Aplicación web de transcripción y síntesis de audio impulsada por algoritmos de Inteligencia Artificial.',
            'ImagenURL' => 'https://i.imgur.com/fxyzY3M.png',
            'Icono' => '🎙️',
            'RolEnProyecto' => 'Backend & AI Engineer',
            'FechaCreacion' => '2024-01-20',
            'URL_EnVivo' => null,
            'URL_GitHub' => 'https://github.com/Ludancy/transcripia',
            'IdCategoria' => $catBackend->IdCategoria,
            'IdExperiencia' => null
        ]);
        $transcripia->tecnologias()->attach([
            $python->IdTecnologia,
            $ia->IdTecnologia,
            $postgresql->IdTecnologia
        ]);

        $socketsc = Proyecto::create([
            'Titulo' => 'SocketSC',
            'Descripcion' => 'Servidor de sockets TCP de baja latencia desarrollado para canalizar tráfico masivo de telemetría e IoT.',
            'ImagenURL' => 'https://i.imgur.com/Hu0aLEx.png',
            'Icono' => '🔌',
            'RolEnProyecto' => 'Core Developer',
            'FechaCreacion' => '2023-11-05',
            'URL_EnVivo' => null,
            'URL_GitHub' => 'https://github.com/Ludancy/AdministradorRemoto',
            'IdCategoria' => $catBackend->IdCategoria,
            'IdExperiencia' => null
        ]);
        $socketsc->tecnologias()->attach([
            $go->IdTecnologia,
            $tcp->IdTecnologia
        ]);

        $inmijobs = Proyecto::create([
            'Titulo' => 'Inmijobs',
            'Descripcion' => 'Bolsa de empleo enfocada en la inserción laboral y georreferenciación de perfiles profesionales migrantes.',
            'ImagenURL' => 'https://i.imgur.com/5MkoW0l.png',
            'Icono' => '💼',
            'RolEnProyecto' => 'Lead Full Stack',
            'FechaCreacion' => '2024-04-01',
            'URL_EnVivo' => 'https://inmijobs-profile.vercel.app/',
            'URL_GitHub' => 'https://github.com/Ludancy/inmijobs-profile',
            'IdCategoria' => $catFullStack->IdCategoria,
            'IdExperiencia' => null
        ]);
        $inmijobs->tecnologias()->attach([
            $react->IdTecnologia,
            $node->IdTecnologia,
            $postgresql->IdTecnologia
        ]);
    }
}
