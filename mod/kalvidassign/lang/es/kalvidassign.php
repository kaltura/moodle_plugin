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
 * Kaltura video assignment language file - Spanish.
 *
 * @package    mod_kalvidassign
 * @author     Remote-Learner.net Inc
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @copyright  (C) 2014 Remote Learner.net Inc http://www.remote-learner.net
 */

$string['activity_not_migrated'] = 'Esta actividad aún no se ha migrado para usar la nueva instancia de Kaltura.';
$string['modulenameplural'] = 'Tareas de vídeo de Kaltura';
$string['modulename'] = 'Tarea de vídeo de Kaltura';
$string['modulename_help'] = 'La tarea de Kaltura Media le permite a un profesor crear tareas que requieren que los estudiantes carguen y envíen videos de Kaltura. Los profesores pueden calificar las entregas de los estudiantes y proporcionar comentarios.';
$string['name'] = 'Nombre';
$string['availabledate'] = 'Disponible desde';
$string['duedate'] = 'Fecha de vencimiento';
$string['preventlate'] = 'Impedir envíos tardíos';
$string['allowdeleting'] = 'Permitir reenvío';
$string['allowdeleting_help'] = "Si esta opción está habilitada, los estudiantes pueden reemplazar los videos enviados. La posibilidad de realizar envíos después de la fecha de vencimiento se controla mediante la configuración 'Impedir envíos tardíos'";
$string['emailteachers'] = 'Notificaciones por correo electrónico a los profesores';
$string['emailteachers_help'] = 'Cuando está habilitado, los profesores recibirán una notificación por correo electrónico cuando los estudiantes agreguen o actualicen una tarea. Solo se notificará a los profesores que puedan calificar la tarea. Por ejemplo, si el curso usa grupos separados, los profesores con acceso restringido solo a ciertos grupos, no recibirán notificación de estudiantes de otros grupos.';
$string['invalidid'] = 'ID inválido';
$string['invalid_launch_parameters'] = 'Parámetros de inicio no válidos';
$string['pluginadministration'] = 'Tarea de vídeo de Kaltura';
$string['addvideo'] = 'Agregar envío de vídeos';
$string['submitvideo'] = 'Enviar vídeo';
$string['replacevideo'] = 'Reemplazar vídeo';
$string['previewvideo'] = 'Vista previa';
$string['gradesubmission'] = 'Calificar envíos';
$string['numberofsubmissions'] = 'Número de envíos: {$a}';
$string['assignmentexpired'] = 'Envío cancelado. La fecha de vencimiento de la tarea ha expirado.';
$string['notallowedtoreplacemedia'] = 'No está permitido reemplazar los envíos ya realizados.';
$string['assignmentsubmitted'] = 'Enhorabuena, su tarea ha sido enviada.';
$string['emptyentryid'] = 'La tarea de video no se envió correctamente. Intente enviarla de nuevo.';
$string['deleteallsubmissions'] = 'Eliminar todos los videos enviados.';
$string['fullname'] = 'Nombre completo';
$string['submissioncomment'] = 'Comentario';
$string['timemodified'] = 'Último cambio (envío)';
$string['grademodified'] = 'Último cambio (nota)';
$string['finalgrade'] = 'Nota final';
$string['status'] = 'Estado';
$string['optionalsettings'] = 'Configuración opcional';
$string['savepref'] = 'Guardar preferencias';
$string['all'] = 'Todos';
$string['reqgrading'] = 'Calificación requerida';
$string['submitted'] = 'Enviado';
$string['pagesize'] = 'Envíos mostrados por página';
$string['pagesize_help'] = 'Establezca el número de tareas que se mostrarán por página.';
$string['show'] = 'Mostrar';
$string['show_help'] = "Si el filtro está configurado como 'Todos', se mostrarán todos los envíos de los estudiantes, incluso si el estudiante no ha enviado nada. Si se establece en 'Requiere calificación', sólo se mostrarán los envíos que no hayan sido calificados o los envíos que hayan sido actualizados por el estudiante después de haber sido calificados. Si se establece en 'Enviado', sólo se mostrarán los envíos de los estudiantes que hayan enviado una tarea de vídeo.";
$string['quickgrade'] = 'Permitir calificación rápida';
$string['quickgrade_help'] = "Cuando está habilitado, se pueden calificar varias tareas desde la misma página. Agregue notas y comentarios, luego haga clic en el botón 'Guardar todos mis comentarios' para guardar todos los cambios para esa página.";
$string['invalidperpage'] = 'Introduzca un número mayor que cero.';
$string['savefeedback'] = 'Guardar comentarios.';
$string['submission'] = 'Envío';
$string['grades'] = 'Notas';
$string['feedback'] = 'Comentarios';
$string['singlesubmissionheader'] = 'Calificación de envíos';
$string['singlegrade'] = 'Añadir texto de ayuda';
$string['singlegrade_help'] = 'Añadir texto de ayuda';
$string['late'] = '{$a} tarde';
$string['early'] = '{$a} temprano';
$string['lastgrade'] = 'Última nota';
$string['savedchanges'] = 'Cambio guardado';
$string['save'] = 'Guardar cambios';
$string['cancel'] = 'Cerrar';
$string['checkconversionstatus'] = 'Verificar el estado de conversión del vídeo';
$string['pluginname'] = 'Tarea de vídeo de Kaltura';
$string['video_converting'] = 'El video aún se está convirtiendo. Verifique el estado del video más tarde.';
$string['emailteachermail'] = '{$a->username} actualizó el envío de la tarea.
Para \'{$a->assignment}\' el {$a->timeupdated}

Está disponible aquí:

    {$a->url}';
$string['emailteachermailhtml'] = '{$a->username} actualizó el envío de la tarea.
Para <i>\'{$a->assignment}\' el {$a->timeupdated}</i><br /><br />
Está <a href="{$a->url}">disponible en el sitio web</a>.';
$string['messageprovider:kalvidassign_updates'] = 'Notificaciones de tareas vídeo de Kaltura';
$string['video_preview_header'] = 'Vista previa del envío';
$string['kalvidassign:gradesubmission'] = 'Calificar vídeos enviados';
$string['kalvidassign:addinstance'] = 'Añadir una tarea de vídeo de Kaltura';
$string['kalvidassign:submit'] = 'Enviar videos';
$string['grade_video_not_cache'] = 'Es posible que este video aún esté en proceso de conversión...';
$string['noenrolledstudents'] = 'No hay alumnos matriculados en el curso';
$string['group_filter'] = 'Filtro de grupo';
$string['use_screen_recorder'] = 'Grabar pantalla';
$string['use_kcw'] = 'Cargar vídeos o capturar desde la cámara web';
$string['scr_loading'] = 'Cargando...';
$string['reviewvideo'] = 'Revisión del envío';
$string['kalvidassign:screenrecorder'] = 'Captura de pantalla';
$string['checkingforjava'] = 'Comprobando Java';
$string['javanotenabled'] = 'Java no pudo ser detectado. Por favor, asegúrese de tener instalada y activada la última versión de Java; luego inténtelo de nuevo.';
$string['cannotdisplaythumbnail'] = 'No se puede mostrar la miniatura';
$string['noassignments'] = 'No se ha encontrado ninguna tarea de vídeo de Kaltura en el curso';
$string['nosubmission'] = 'No hay envío';
$string['nosubmissions'] = 'No hay envíos';
$string['viewsubmission'] = 'Mostrar envíos';
$string['failedtoinsertsubmission'] = 'Error al insertar el registro de entrega.';
$string['video_thumbnail'] = 'Miniatura de vídeo';
$string['feedbackfromteacher'] = 'Comentarios del profesor';
$string['currentgrade'] = 'Calificación actual en el libro de calificaciones';
$string['eventgrade_submissions_page_viewed'] = 'Se ha mostrado la página de calificación de envíos';
$string['eventsingle_submission_page_viewed'] = 'Se ha mostrado la página de un envío individual';
$string['eventgrades_updated'] = 'Se han actualizado las calificaciones de las tareas';
$string['eventassignment_submitted'] = 'Tarea enviada';
$string['eventassignment_details_viewed'] = 'Se han mostrado los detalles de la tarea';
$string['nosubmissionsforgrading'] = 'No hay envíos para calificar';
$string['privacy:metadata:emailteachersexplanation'] = 'Los mensajes se envían a los profesores a través del sistema de mensajería.';
$string['privacy:metadata:kalvidassign_submission'] = 'Envíos de tareas de vídeo de Kaltura';
$string['privacy:metadata:kalvidassign_submission:userid'] = 'ID de usuario de Moodle';
$string['privacy:metadata:kalvidassign_submission:entryid'] = 'ID de entrada de Kaltura';
$string['privacy:metadata:kalvidassign_submission:source'] = 'La URL de origen del vídeo';
$string['privacy:metadata:kalvidassign_submission:grade'] = 'Calificación del envío';
$string['privacy:metadata:kalvidassign_submission:submissioncomment'] = 'Comentario del profesor para el envío';
$string['privacy:metadata:kalvidassign_submission:teacher'] = 'ID de usuario de Moodle del profesor que calificó el envío';
$string['privacy:metadata:kalvidassign_submission:mailed'] = 'Si se ha enviado por correo electrónico al profesor la notificación de entrega de la tarea';
$string['privacy:metadata:kalvidassign_submission:timemarked'] = 'Hora en que se calificó el envío de la tarea';
$string['privacy:metadata:kalvidassign_submission:metadata'] = 'Almacena un objeto de metadatos serializados codificado en base 64';
$string['privacy:metadata:kalvidassign_submission:timecreated'] = 'Hora de creación del registro de envío';
$string['privacy:metadata:kalvidassign_submission:timemodified'] = 'Hora de modificación del registro de envío';
$string['privacy:metadata:kalvidassignfilter'] = 'Preferencia de filtro de los envíos de tareas.';
$string['privacy:metadata:kalvidassigngroupfilter'] = 'Preferencia de filtro de grupo de los envíos de tareas.';
$string['privacy:metadata:kalvidassignperpage'] = 'Número de envíos de tareas mostrados por página.';
$string['privacy:metadata:kalvidassignquickgrade'] = 'Preferencia de calificación rápida para los envíos de tareas.';
$string['privacy:markedsubmissionspath'] = 'envíos calificados';
$string['privacy:submissionpath'] = 'envíos';
$string['completionsubmit'] = 'Realizar un envío';
$string['completiondetail:submit'] = 'Realizar un envío';
$string['addsubmission'] = 'Añadir envío';
$string['calendardue'] = '{$a} tiene fecha de entrega';
$string['kalvidassign_deprecated'] = 'Nota: Esta es una actividad heredada. Por favor, utilice en su lugar la entrega de medios de Kaltura en la Tarea de Moodle.';
