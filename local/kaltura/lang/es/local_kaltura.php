<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Kaltura language file - Spanish.
 *
 * @package    local_kaltura
 * @author     Remote-Learner.net Inc
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @copyright  (C) 2014 Remote Learner.net Inc http://www.remote-learner.net
 */

$string['admin_secret'] = 'Admin secret';
$string['admin_secret_desc'] = 'Introduzca el admin secret de su cuenta.';
$string['cancelbtn'] = 'Cancelar';
$string['categories_created'] = 'Número de categorías creadas:';
$string['data'] = 'Data (JSON)';
$string['delete_logs'] = 'Purgar todos los logs';
$string['download_logs_title'] = 'Descargar logs';
$string['download_log_range'] = 'Descargar los logs posteriores a la fecha indicada';
$string['endpoint'] = 'Punto final';
$string['entries_migrated'] = 'Número de entradas migradas:';
$string['insertbtn'] = 'Embeber vídeo';
$string['invalid_url'] = 'URL inválida';
$string['kaf_configuration_hdr'] = 'Configuración del KAF';
$string['kaf_uri'] = 'KAF URI';
$string['kaf_uri_desc'] = 'Escriba la URI del servidor de su instancia de KAF.';
$string['kaltura_course_reports'] = 'Informes de los vídeos de Kaltura en el curso';
$string['kaltura:download_trace_logs'] = 'Descargar logs de rastreo de Kaltura';
$string['kaltura:migrate_data'] = 'Migrar datos de Kaltura';
$string['migration_cannot_connect'] = 'Error conectando con Kaltura.';
$string['migration_complete_redirect'] = 'La migración se ha completado.';
$string['migration_has_stopped'] = 'Debido a la gran cantidad de datos, sólo se ha completado una parte de la migración. Se ha guardado la última ubicación conocida y puede continuar con la migración de sus datos.';
$string['migration_header'] = 'Migración de datos';
$string['migration_kaf_url_not_set'] = 'El URI del KAF no se ha configurado. Por favor, introduzca una URI del KAF antes de iniciar la migración';
$string['migration_not_started'] = 'Haga clic en el botón de inicio/continuación para iniciar la migración.';
$string['migration_notice'] = 'Es necesario migrar los datos de su cuenta para poder utilizarlos con esta versión de los plug-ins. Vaya a la sección <a href="{$a}">Página de migración</a> para iniciar el proceso.';
$string['migration_root_category_not_set'] = 'No se puede determinar el id de la categoría raíz.';
$string['migration_profile_id_not_set'] = 'No se ha podido determinar el identificador del perfil de metadatos.';
$string['migration_select_a_category'] = 'Seleccione una categoría KAF a la que migrar';
$string['migration_start_continue'] = 'Iniciar / Continuar';
$string['migration_start_over_redirect'] = 'Se han reiniciado las estadísticas de migración y la última ubicación conocida.';
$string['migration_start_time'] = 'La migración se inició originalmente en:';
$string['missing_required_info'] = 'Advertencia: el Partner ID o el Admin secret están vacíos. Los plug-ins de Kaltura no funcionarán.';
$string['module'] = 'Módulo';
$string['no_records'] = 'No se han devuelto registros.';
$string['original_kafcategory'] = 'La categoría KAF seleccionada para la migración.';
$string['partner_id'] = 'Partner id';
$string['partner_id_desc'] = 'Introduzca el partner id de su cuenta.';
$string['pluginname'] = 'Kaltura package libraries';
$string['preview'] = 'Vista previa';
$string['records_deleted'] = 'Se han eliminado todos los registros de Kaltura.';
$string['request'] = 'Solicitud/Respuesta';
$string['server_uri'] = 'URI del servidor';
$string['server_uri_desc'] = 'Escriba el URI del servidor al que desea conectarse. De lo contrario, introduzca la configuración por defecto (Esta configuración se utiliza para fines de migración).';
$string['startover'] = 'Reiniciar la migración';
$string['time'] = 'Hora';
$string['trace_log'] = 'Habilitar el registro de trazas';
$string['trace_log_desc'] = 'Si se activa, todas las solicitudes y respuestas hacia y desde Kaltura se registrarán. Estos registros pueden ser utilizados por el soporte de Kaltura para diagnosticar cualquier problema encontrado. Activar esta opción puede afectar al rendimiento de Moodle. Puede descargar un archivo CSV de los registros desde <a href="{$a}">aquí</a>.';
$string['browse_and_embed'] = 'Buscar e insertar';
$string['enable_submission'] = 'Permitir los envíos';
$string['enable_submission_desc'] = 'Si se activa, cualquier medio enviado a través del flujo de envío de vídeos de Kaltura se clonará con un nombre de usuario diferente para evitar su edición y eliminación.';
$string['privacy:metadata:courseid'] = 'El ID del curso desde el que el usuario está accediendo al LTI de la plataforma';
$string['privacy:metadata:courseidnumber'] = 'El número de identificación del curso al que el usuario está accediendo al LTI de la plataforma';
$string['privacy:metadata:coursefullname'] = 'El nombre completo del curso al que el usuario está accediendo al LTI de la plataforma';
$string['privacy:metadata:courseshortname'] = 'El nombre corto del curso al que el usuario está accediendo al LTI de la plataforma';
$string['privacy:metadata:email'] = 'La dirección de correo electrónico del usuario que accede al LTI de la plataforma';
$string['privacy:metadata:externalpurpose'] = 'El LTI de la plataforma proporciona información y contexto del usuario al proveedor de la herramienta LTI.';
$string['privacy:metadata:firstname'] = 'El nombre del usuario que accede al LTI de la plataforma';
$string['privacy:metadata:fullname'] = 'El nombre completo del usuario que accede al LTI de la plataforma';
$string['privacy:metadata:lastname'] = 'El apellido del usuario que accede al LTI de la plataforma';
$string['privacy:metadata:role'] = 'El rol en el curso para el usuario que accede al LTI de la plataforma';
$string['privacy:metadata:userid'] = 'El ID del usuario que accede al LTI de la plataforma';
$string['privacy:metadata:useridnumber'] = 'El número de identificación del usuario que accede al LTI de la plataforma';
$string['privacy:metadata:username'] = 'El nombre de usuario del usuario que accede al LTI de la plataforma';
$string['privacy:metadata:editor'] = 'El editor del usuario que accede al LTI de la plataforma';
$string['privacy:metadata:module'] = 'El nombre del módulo al que accede el usuario al LTI de la plataforma';
$string['privacy:metadata:source'] = 'La URL de origen de la entrada de medios del usuario que accede al LTI de la plataforma';
$string['privacy:metadata:custompublishdata'] = 'Los cursos en los que está inscrito el usuario y los roles LTI que tiene en el curso';
$string['lti_version'] = 'Versión de LTI';
$string['lti_version_desc'] = 'Elija con qué versión de LTI funciona la cuenta';
$string['lti1p1'] = 'LTI 1.1';
$string['lti1p3'] = 'LTI 1.3';
$string['public_keyset_url'] = 'URL del conjunto de claves públicas';
$string['public_keyset_desc'] = 'URL del conjunto de claves públicas';
$string['launch_url'] = 'URL de lanzamiento';
$string['launch_url_desc'] = 'URL de lanzamiento';
$string['client_id'] = 'ID de cliente';
$string['client_id_desc'] = 'ID de cliente';
$string['redirection_uris'] = 'URIs de redirección';
$string['redirection_uris_desc'] = 'URIs de redirección';
$string['guest_support'] = 'Soporte para invitados';
$string['guest_support_desc'] = 'Si está habilitado, se utiliza la capacidad de Moodle para identificar a los invitados y usuarios no conectados, y se les proporciona el rol LTI de "Invitado".';
