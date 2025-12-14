<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="API Ecoparques Cali - Sistema de Reservas",
 *     description="API RESTful para la gestión de reservas en ecoparques de Santiago de Cali. 
 *                  Sistema completo de administración de usuarios, roles, permisos, ecoparques, 
 *                  horarios, reservas, pagos y auditoría.",
 *     @OA\Contact(
 *         email="soporte@ecoparquescali.gov.co",
 *         name="Soporte Técnico Ecoparques"
 *     ),
 *     @OA\License(
 *         name="Proprietary",
 *         url="https://ecoparquescali.gov.co/license"
 *     )
 * )
 *
 * @OA\Server(
 *     url="http://localhost/api/v1",
 *     description="Servidor de Desarrollo Local"
 * )
 *
 * @OA\Server(
 *     url="https://api.ecoparquescali.gov.co/api/v1",
 *     description="Servidor de Producción"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Autenticación mediante Laravel Sanctum. Incluir token en header: Authorization: Bearer {token}"
 * )
 *
 * @OA\Tag(
 *     name="Autenticación",
 *     description="Endpoints para login, logout y gestión de tokens"
 * )
 *
 * @OA\Tag(
 *     name="Usuarios",
 *     description="Gestión de usuarios del sistema"
 * )
 *
 * @OA\Tag(
 *     name="Roles y Permisos",
 *     description="Control de acceso basado en roles (RBAC)"
 * )
 *
 * @OA\Tag(
 *     name="Ecoparques",
 *     description="Gestión de ecoparques y sus configuraciones"
 * )
 *
 * @OA\Tag(
 *     name="Reservas",
 *     description="Creación, consulta y gestión de reservas"
 * )
 *
 * @OA\Tag(
 *     name="Horarios",
 *     description="Gestión de horarios de ingreso por ecoparque"
 * )
 *
 * @OA\Tag(
 *     name="Personas",
 *     description="Registro y consulta de personas visitantes"
 * )
 *
 * @OA\Tag(
 *     name="Pagos",
 *     description="Procesamiento de pagos mediante TuCompra"
 * )
 *
 * @OA\Tag(
 *     name="Reportes",
 *     description="Generación de reportes y estadísticas"
 * )
 *
 * @OA\Tag(
 *     name="Auditoría",
 *     description="Logs de auditoría y trazabilidad de operaciones"
 * )
 *
 * @OA\Tag(
 *     name="Aplicaciones",
 *     description="Gestión de aplicaciones del ecosistema"
 * )
 *
 * @OA\Tag(
 *     name="OpenData",
 *     description="Datos abiertos públicos sin autenticación"
 * )
 */
class OpenApiController extends Controller
{
    // Este controlador solo contiene anotaciones para la documentación
}
