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
 * Kaltura language file - Catalan.
 *
 * @package    local_kaltura
 * @author     Remote-Learner.net Inc
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @copyright  (C) 2014 Remote Learner.net Inc http://www.remote-learner.net
 */

$string['admin_secret'] = 'Secret d\'administrador';
$string['admin_secret_desc'] = 'Introduïu el secret d\'administrador del vostre compte.';
$string['cancelbtn'] = 'Cancel·la';
$string['categories_created'] = 'Nombre de categories creades:';
$string['data'] = 'Dades (JSON)';
$string['delete_logs'] = 'Esborra tots els registres';
$string['download_logs_title'] = 'Baixa els registres';
$string['download_log_range'] = 'Baixa els registres més nous que la data seleccionada';
$string['endpoint'] = 'Punt final';
$string['entries_migrated'] = 'Nombre d\'entrades migrades:';
$string['insertbtn'] = 'Insereix un multimèdia';
$string['invalid_url'] = 'URL no vàlida';
$string['kaf_configuration_hdr'] = 'Configuració del KAF';
$string['kaf_uri'] = 'URI del KAF';
$string['kaf_uri_desc'] = 'Escriviu l\'URI del servidor de la vostra instància KAF.';
$string['kaltura_course_reports'] = 'Informes de multimèdia del curs Kaltura';
$string['kaltura:download_trace_logs'] = 'Baixa els registres de traça de Kaltura';
$string['kaltura:migrate_data'] = 'Migra dades de Kaltura';
$string['migration_cannot_connect'] = 'Error en connectar amb Kaltura.';
$string['migration_complete_redirect'] = 'La migració s\'ha completat.';
$string['migration_has_stopped'] = 'A causa del gran volum de dades, només s\'ha completat una part de la migració. S\'ha desat la darrera ubicació coneguda i podeu continuar la migració de les vostres dades.';
$string['migration_header'] = 'Migració de dades';
$string['migration_kaf_url_not_set'] = 'L\'URI del KAF no està definit. Introduïu un URI del KAF abans d\'iniciar la migració.';
$string['migration_not_started'] = 'Feu clic al botó Inicia/Continua per iniciar la migració.';
$string['migration_notice'] = 'Cal migrar les dades del vostre compte per poder-les utilitzar amb aquesta versió dels connectors. Aneu a la <a href="{$a}">pàgina de migració</a> per iniciar el procés.';
$string['migration_root_category_not_set'] = 'No es pot determinar l\'identificador de la categoria arrel.';
$string['migration_profile_id_not_set'] = 'No s\'ha pogut determinar l\'identificador del perfil de metadades.';
$string['migration_select_a_category'] = 'Seleccioneu una categoria KAF a la qual migrar';
$string['migration_start_continue'] = 'Inicia / Continua';
$string['migration_start_over_redirect'] = 'Les estadístiques de migració i la darrera ubicació coneguda s\'han reiniciat.';
$string['migration_start_time'] = 'La migració es va iniciar originalment el:';
$string['missing_required_info'] = 'Avís: l\'identificador de soci o el secret d\'administrador és buit. Els connectors de Kaltura no funcionaran.';
$string['module'] = 'Mòdul';
$string['no_records'] = 'No s\'han retornat registres.';
$string['original_kafcategory'] = 'La categoria KAF seleccionada per a la migració.';
$string['partner_id'] = 'Identificador de soci';
$string['partner_id_desc'] = 'Introduïu l\'identificador de soci del vostre compte.';
$string['pluginname'] = 'Biblioteques del paquet Kaltura';
$string['preview'] = 'Previsualització';
$string['records_deleted'] = 'S\'han esborrat tots els registres de Kaltura.';
$string['request'] = 'Sol·licitud/Resposta';
$string['server_uri'] = 'URI del servidor';
$string['server_uri_desc'] = 'Escriviu l\'URI del servidor al qual us voleu connectar. Si no, simplement escriviu la configuració per defecte (Aquesta configuració s\'utilitza amb fins de migració).';
$string['startover'] = 'Reinicia la migració';
$string['time'] = 'Hora';
$string['trace_log'] = 'Activa el registre de traça';
$string['trace_log_desc'] = 'Si s\'activa, es registraran totes les sol·licituds i respostes cap a Kaltura i des d\'aquesta. Aquests registres poden ser utilitzats pel suport de Kaltura per diagnosticar qualsevol problema. Activar aquesta configuració pot afectar el rendiment de Moodle. Podeu baixar un fitxer CSV dels registres des d\'<a href="{$a}">aquí</a>.';
$string['browse_and_embed'] = 'Cerca i insereix';
$string['enable_submission'] = 'Clona les trameses';
$string['enable_submission_desc'] = 'Si s\'activa, qualsevol multimèdia tramès mitjançant el flux de tramesa de vídeo de Kaltura es clonarà amb un nom d\'usuari diferent per evitar l\'edició i l\'eliminació.';
$string['privacy:metadata:courseid'] = 'L\'identificador del curs des del qual l\'usuari accedeix al consumidor LTI';
$string['privacy:metadata:courseidnumber'] = 'El número d\'identificació del curs des del qual l\'usuari accedeix al consumidor LTI';
$string['privacy:metadata:coursefullname'] = 'El nom complet del curs des del qual l\'usuari accedeix al consumidor LTI';
$string['privacy:metadata:courseshortname'] = 'El nom abreujat del curs des del qual l\'usuari accedeix al consumidor LTI';
$string['privacy:metadata:email'] = 'L\'adreça electrònica de l\'usuari que accedeix al consumidor LTI';
$string['privacy:metadata:externalpurpose'] = 'El consumidor LTI proporciona informació de l\'usuari i context al proveïdor d\'eines LTI.';
$string['privacy:metadata:firstname'] = 'El nom de l\'usuari que accedeix al consumidor LTI';
$string['privacy:metadata:fullname'] = 'El nom complet de l\'usuari que accedeix al consumidor LTI';
$string['privacy:metadata:lastname'] = 'El cognom de l\'usuari que accedeix al consumidor LTI';
$string['privacy:metadata:role'] = 'El rol en el curs de l\'usuari que accedeix al consumidor LTI';
$string['privacy:metadata:userid'] = 'L\'identificador de l\'usuari que accedeix al consumidor LTI';
$string['privacy:metadata:useridnumber'] = 'El número d\'identificació de l\'usuari que accedeix al consumidor LTI';
$string['privacy:metadata:username'] = 'El nom d\'usuari de l\'usuari que accedeix al consumidor LTI';
$string['privacy:metadata:editor'] = 'L\'editor de l\'usuari que accedeix al consumidor LTI';
$string['privacy:metadata:module'] = 'El nom del mòdul des del qual l\'usuari accedeix al consumidor LTI';
$string['privacy:metadata:source'] = 'L\'URL d\'origen de l\'entrada multimèdia de l\'usuari que accedeix al consumidor LTI';
$string['privacy:metadata:custompublishdata'] = 'Els cursos en els quals l\'usuari està matriculat i els rols LTI que té al curs';
$string['lti_version'] = 'Versió de LTI';
$string['lti_version_desc'] = 'Trieu amb quina versió de LTI funciona el compte';
$string['lti1p1'] = 'LTI 1.1';
$string['lti1p3'] = 'LTI 1.3';
$string['public_keyset_url'] = 'URL del conjunt de claus públiques';
$string['public_keyset_desc'] = 'URL del conjunt de claus públiques';
$string['launch_url'] = 'URL de llançament';
$string['launch_url_desc'] = 'URL de llançament';
$string['client_id'] = 'Identificador de client';
$string['client_id_desc'] = 'Identificador de client';
$string['redirection_uris'] = 'URI de redirecció';
$string['redirection_uris_desc'] = 'URI de redirecció';
$string['guest_support'] = 'Suport per a convidats';
$string['guest_support_desc'] = 'Si s\'activa, s\'utilitza la capacitat de Moodle per identificar convidats i usuaris no connectats, i se\'ls assigna el rol LTI de «Convidat».';
