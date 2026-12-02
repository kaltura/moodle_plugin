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
 * Kaltura video assignment language file - Catalan.
 *
 * @package    mod_kalvidassign
 * @author     Remote-Learner.net Inc
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @copyright  (C) 2014 Remote Learner.net Inc http://www.remote-learner.net
 */

$string['activity_not_migrated'] = 'Aquesta activitat encara no s\'ha migrat per usar la nova instància de Kaltura.';
$string['modulenameplural'] = 'Tasques de vídeo de Kaltura';
$string['modulename'] = 'Tasca de vídeo de Kaltura';
$string['modulename_help'] = 'La tasca de vídeo de Kaltura permet a un professor crear tasques que demanen als estudiants que pengin i tramitin vídeos de Kaltura. Els professors poden qualificar les trameses dels estudiants i proporcionar comentaris.';
$string['name'] = 'Nom';
$string['availabledate'] = 'Disponible des de';
$string['duedate'] = 'Data de lliurament';
$string['preventlate'] = 'Impedeix les trameses tardanes';
$string['allowdeleting'] = 'Permet la retramesa';
$string['allowdeleting_help'] = 'Si s\'activa, els estudiants poden substituir els vídeos tramesos. La possibilitat de trametre després de la data de lliurament es controla amb el paràmetre \'Impedeix les trameses tardanes\'';
$string['emailteachers'] = 'Alertes per correu electrònic als professors';
$string['emailteachers_help'] = 'Si s\'activa, els professors reben una notificació per correu electrònic cada vegada que els estudiants afegeixen o actualitzen una tramesa de tasca. Només els professors capaços de qualificar la tasca concreta reben la notificació. Així, per exemple, si el curs utilitza grups separats, els professors restringits a determinats grups no rebran notificació sobre els estudiants d\'altres grups.';
$string['invalidid'] = 'Identificador no vàlid';
$string['invalid_launch_parameters'] = 'Paràmetres de llançament no vàlids';
$string['pluginadministration'] = 'Tasca de vídeo de Kaltura';
$string['addvideo'] = 'Afegeix una tramesa multimèdia';
$string['submitvideo'] = 'Tramet el multimèdia';
$string['replacevideo'] = 'Substitueix el multimèdia';
$string['previewvideo'] = 'Previsualització';
$string['gradesubmission'] = 'Qualifica les trameses';
$string['numberofsubmissions'] = 'Nombre de trameses: {$a}';
$string['assignmentexpired'] = 'Tramesa cancel·lada. La data de lliurament de la tasca ha passat.';
$string['notallowedtoreplacemedia'] = 'No teniu permís per substituir el multimèdia.';
$string['assignmentsubmitted'] = 'La vostra tasca s\'ha tramès correctament';
$string['emptyentryid'] = 'La tasca de vídeo no s\'ha tramès correctament. Torneu-ho a intentar.';
$string['deleteallsubmissions'] = 'Esborra totes les trameses de vídeo';
$string['fullname'] = 'Nom';
$string['submissioncomment'] = 'Comentari';
$string['timemodified'] = 'Darrera modificació (tramesa)';
$string['grademodified'] = 'Darrera modificació (qualificació)';
$string['finalgrade'] = 'Qualificació final';
$string['status'] = 'Estat';
$string['optionalsettings'] = 'Paràmetres opcionals';
$string['savepref'] = 'Desa les preferències';
$string['all'] = 'Totes';
$string['reqgrading'] = 'Requereix qualificació';
$string['submitted'] = 'Tramès';
$string['pagesize'] = 'Trameses mostrades per pàgina';
$string['pagesize_help'] = 'Definiu el nombre de tasques que es mostraran per pàgina';
$string['show'] = 'Mostra';
$string['show_help'] = "Si el filtre és 'Totes', es mostraran totes les trameses dels estudiants, fins i tot si l'estudiant no ha tramès res. Si es defineix 'Requereix qualificació', només es mostraran les trameses que no s'hagin qualificat o les que l'estudiant hagi actualitzat després de ser qualificades. Si es defineix 'Tramès', només es mostraran els estudiants que hagin tramès una tasca de vídeo.";
$string['quickgrade'] = 'Permet la qualificació ràpida';
$string['quickgrade_help'] = 'Si s\'activa, es poden qualificar diverses tasques en una sola pàgina. Afegiu qualificacions i comentaris i feu clic al botó "Desa tots els meus comentaris" per desar tots els canvis d\'aquesta pàgina.';
$string['invalidperpage'] = 'Introduïu un nombre més gran que zero';
$string['savefeedback'] = 'Desa els comentaris';
$string['submission'] = 'Tramesa';
$string['grades'] = 'Qualificacions';
$string['feedback'] = 'Comentaris';
$string['singlesubmissionheader'] = 'Qualificació de la tramesa';
$string['singlegrade'] = 'Afegeix text d\'ajuda';
$string['singlegrade_help'] = 'Afegeix text d\'ajuda';
$string['late'] = '{$a} de retard';
$string['early'] = '{$a} d\'avançament';
$string['lastgrade'] = 'Darrera qualificació';
$string['savedchanges'] = 'Canvis desats';
$string['save'] = 'Desa els canvis';
$string['cancel'] = 'Tanca';
$string['checkconversionstatus'] = 'Comprova l\'estat de conversió del vídeo';
$string['pluginname'] = 'Tasca de vídeo de Kaltura';
$string['video_converting'] = 'El vídeo s\'està convertint. Comproveu l\'estat del vídeo més tard.';
$string['emailteachermail'] = '{$a->username} ha actualitzat la seva tramesa de tasca
per a \'{$a->assignment}\' el {$a->timeupdated}

Està disponible aquí:

    {$a->url}';
$string['emailteachermailhtml'] = '{$a->username} ha actualitzat la seva tramesa de tasca
per a <i>\'{$a->assignment}\' el {$a->timeupdated}</i><br /><br />
Està <a href="{$a->url}">disponible al lloc web</a>.';
$string['messageprovider:kalvidassign_updates'] = 'Notificacions de tasques de vídeo de Kaltura';
$string['video_preview_header'] = 'Previsualització de la tramesa';
$string['kalvidassign:gradesubmission'] = 'Qualifica les trameses de vídeo';
$string['kalvidassign:addinstance'] = 'Afegeix una tasca de vídeo de Kaltura';
$string['kalvidassign:submit'] = 'Tramet vídeos';
$string['grade_video_not_cache'] = 'És possible que aquest vídeo encara s\'estigui convertint...';
$string['noenrolledstudents'] = 'No hi ha estudiants matriculats al curs';
$string['group_filter'] = 'Filtre de grup';
$string['use_screen_recorder'] = 'Enregistra la pantalla';
$string['use_kcw'] = 'Puja multimèdia o enregistra des de la càmera web';
$string['scr_loading'] = 'S\'està carregant...';
$string['reviewvideo'] = 'Revisa la tramesa';
$string['kalvidassign:screenrecorder'] = 'Enregistrador de pantalla';
$string['checkingforjava'] = 'S\'està comprovant Java';
$string['javanotenabled'] = 'No s\'ha detectat Java. Assegureu-vos de tenir instal·lada i activada la darrera versió de Java i torneu-ho a intentar.';
$string['cannotdisplaythumbnail'] = 'No es pot mostrar la miniatura';
$string['noassignments'] = 'No s\'ha trobat cap tasca de vídeo de Kaltura al curs';
$string['nosubmission'] = 'Sense tramesa';
$string['nosubmissions'] = 'Sense trameses';
$string['viewsubmission'] = 'Visualitza la tramesa';
$string['failedtoinsertsubmission'] = 'Ha fallat la inserció del registre de tramesa.';
$string['video_thumbnail'] = 'Miniatura del vídeo';
$string['feedbackfromteacher'] = 'Comentaris del professor';
$string['currentgrade'] = 'Qualificació actual al llibre de qualificacions';
$string['eventgrade_submissions_page_viewed'] = 'S\'ha visualitzat la pàgina de qualificació de trameses';
$string['eventsingle_submission_page_viewed'] = 'S\'ha visualitzat la pàgina de tramesa individual';
$string['eventgrades_updated'] = 'S\'han actualitzat les qualificacions de la tasca';
$string['eventassignment_submitted'] = 'Tasca tramesa';
$string['eventassignment_details_viewed'] = 'S\'han visualitzat els detalls de la tasca';
$string['nosubmissionsforgrading'] = 'No hi ha trameses disponibles per qualificar';
$string['privacy:metadata:emailteachersexplanation'] = 'Els missatges s\'envien als professors a través del sistema de missatgeria.';
$string['privacy:metadata:kalvidassign_submission'] = 'Trameses de tasques de vídeo de Kaltura';
$string['privacy:metadata:kalvidassign_submission:userid'] = 'Identificador d\'usuari de Moodle';
$string['privacy:metadata:kalvidassign_submission:entryid'] = 'Identificador d\'entrada de Kaltura';
$string['privacy:metadata:kalvidassign_submission:source'] = 'L\'URL d\'origen de l\'entrada multimèdia';
$string['privacy:metadata:kalvidassign_submission:grade'] = 'Puntuació de qualificació de la tramesa';
$string['privacy:metadata:kalvidassign_submission:submissioncomment'] = 'Comentari del professor sobre la tramesa';
$string['privacy:metadata:kalvidassign_submission:teacher'] = 'Identificador d\'usuari de Moodle del professor que ha avaluat la tramesa';
$string['privacy:metadata:kalvidassign_submission:mailed'] = 'Si s\'ha enviat al professor la notificació de tramesa per correu electrònic';
$string['privacy:metadata:kalvidassign_submission:timemarked'] = 'Hora en què s\'ha avaluat la tramesa de la tasca';
$string['privacy:metadata:kalvidassign_submission:metadata'] = 'Emmagatzema un objecte de metadades serialitzat codificat en base 64';
$string['privacy:metadata:kalvidassign_submission:timecreated'] = 'Hora de creació del registre de tramesa';
$string['privacy:metadata:kalvidassign_submission:timemodified'] = 'Hora de modificació de la tramesa de la tasca';
$string['privacy:metadata:kalvidassignfilter'] = 'Preferència de filtre de les trameses de tasques.';
$string['privacy:metadata:kalvidassigngroupfilter'] = 'Preferència de filtre de grup de les trameses de tasques.';
$string['privacy:metadata:kalvidassignperpage'] = 'Nombre de trameses de tasques mostrades per pàgina.';
$string['privacy:metadata:kalvidassignquickgrade'] = 'Preferència de qualificació ràpida per a les trameses de tasques.';
$string['privacy:markedsubmissionspath'] = 'trameses qualificades';
$string['privacy:submissionpath'] = 'tramesa';
$string['completionsubmit'] = 'Fer una tramesa';
$string['completiondetail:submit'] = 'Fer una tramesa';
$string['addsubmission'] = 'Afegeix una tramesa';
$string['calendardue'] = '{$a} és el termini';
$string['kalvidassign_deprecated'] = 'Nota: Aquesta és una activitat obsoleta. Utilitzeu la tramesa de multimèdia de Kaltura a la Tasca de Moodle.';
