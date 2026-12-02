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
 * Kaltura video assignment language file - French.
 *
 * @package    mod_kalvidassign
 * @author     Remote-Learner.net Inc
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @copyright  (C) 2014 Remote Learner.net Inc http://www.remote-learner.net
 */

$string['activity_not_migrated'] = 'Cette activité n\'a pas encore été migrée pour utiliser la nouvelle instance Kaltura.';
$string['modulenameplural'] = 'Devoirs médias Kaltura';
$string['modulename'] = 'Devoir média Kaltura';
$string['modulename_help'] = 'Le devoir média Kaltura permet à un enseignant de créer des devoirs qui demandent aux étudiants de téléverser et de soumettre des vidéos Kaltura. Les enseignants peuvent noter les soumissions des étudiants et fournir des commentaires.';
$string['name'] = 'Nom';
$string['availabledate'] = 'Disponible à partir de';
$string['duedate'] = 'Date d\'échéance';
$string['preventlate'] = 'Empêcher les soumissions tardives';
$string['allowdeleting'] = 'Autoriser la resoumission';
$string['allowdeleting_help'] = 'Si activé, les étudiants peuvent remplacer les vidéos soumises. La possibilité de soumettre après la date d\'échéance est contrôlée par le paramètre \'Empêcher les soumissions tardives\'';
$string['emailteachers'] = 'Alertes par e-mail aux enseignants';
$string['emailteachers_help'] = 'Si activé, les enseignants reçoivent une notification par e-mail chaque fois que les étudiants ajoutent ou mettent à jour une soumission de devoir. Seuls les enseignants capables de noter le devoir concerné sont notifiés. Ainsi, par exemple, si le cours utilise des groupes séparés, les enseignants restreints à des groupes particuliers ne recevront pas de notification concernant les étudiants d\'autres groupes.';
$string['invalidid'] = 'Identifiant invalide';
$string['invalid_launch_parameters'] = 'Paramètres de lancement invalides';
$string['pluginadministration'] = 'Devoir média Kaltura';
$string['addvideo'] = 'Ajouter une soumission multimédia';
$string['submitvideo'] = 'Soumettre le média';
$string['replacevideo'] = 'Remplacer le média';
$string['previewvideo'] = 'Aperçu';
$string['gradesubmission'] = 'Noter les soumissions';
$string['numberofsubmissions'] = 'Nombre de soumissions : {$a}';
$string['assignmentexpired'] = 'Soumission annulée. La date d\'échéance du devoir est dépassée.';
$string['notallowedtoreplacemedia'] = 'Vous n\'êtes pas autorisé à remplacer le média.';
$string['assignmentsubmitted'] = 'Félicitations, votre devoir a été soumis';
$string['emptyentryid'] = 'Le devoir vidéo n\'a pas été soumis correctement. Veuillez réessayer de le soumettre.';
$string['deleteallsubmissions'] = 'Supprimer toutes les soumissions vidéo';
$string['fullname'] = 'Nom';
$string['submissioncomment'] = 'Commentaire';
$string['timemodified'] = 'Dernière modification (soumission)';
$string['grademodified'] = 'Dernière modification (note)';
$string['finalgrade'] = 'Note finale';
$string['status'] = 'Statut';
$string['optionalsettings'] = 'Paramètres optionnels';
$string['savepref'] = 'Enregistrer les préférences';
$string['all'] = 'Tous';
$string['reqgrading'] = 'Nécessite une notation';
$string['submitted'] = 'Soumis';
$string['pagesize'] = 'Soumissions affichées par page';
$string['pagesize_help'] = 'Définir le nombre de devoirs à afficher par page';
$string['show'] = 'Afficher';
$string['show_help'] = "Si le filtre est réglé sur 'Tous', toutes les soumissions des étudiants seront affichées, même si l'étudiant n'a rien soumis. Si réglé sur 'Nécessite une notation', seules les soumissions non notées ou mises à jour par l'étudiant après la notation seront affichées. Si réglé sur 'Soumis', seuls les étudiants ayant soumis un devoir vidéo seront affichés.";
$string['quickgrade'] = 'Autoriser la notation rapide';
$string['quickgrade_help'] = 'Si activé, plusieurs devoirs peuvent être notés sur une seule page. Ajoutez des notes et des commentaires, puis cliquez sur le bouton "Enregistrer tous mes commentaires" pour sauvegarder toutes les modifications pour cette page.';
$string['invalidperpage'] = 'Saisissez un nombre supérieur à zéro';
$string['savefeedback'] = 'Enregistrer les commentaires';
$string['submission'] = 'Soumission';
$string['grades'] = 'Notes';
$string['feedback'] = 'Commentaires';
$string['singlesubmissionheader'] = 'Notation de la soumission';
$string['singlegrade'] = 'Ajouter un texte d\'aide';
$string['singlegrade_help'] = 'Ajouter un texte d\'aide';
$string['late'] = '{$a} en retard';
$string['early'] = '{$a} en avance';
$string['lastgrade'] = 'Dernière note';
$string['savedchanges'] = 'Modifications enregistrées';
$string['save'] = 'Enregistrer les modifications';
$string['cancel'] = 'Fermer';
$string['checkconversionstatus'] = 'Vérifier le statut de conversion de la vidéo';
$string['pluginname'] = 'Devoir média Kaltura';
$string['video_converting'] = 'La vidéo est encore en cours de conversion. Veuillez vérifier le statut de la vidéo ultérieurement.';
$string['emailteachermail'] = '{$a->username} a mis à jour sa soumission de devoir
pour \'{$a->assignment}\' le {$a->timeupdated}

Elle est disponible ici :

    {$a->url}';
$string['emailteachermailhtml'] = '{$a->username} a mis à jour sa soumission de devoir
pour <i>\'{$a->assignment}\' le {$a->timeupdated}</i><br /><br />
Elle est <a href="{$a->url}">disponible sur le site web</a>.';
$string['messageprovider:kalvidassign_updates'] = 'Notifications de devoirs médias Kaltura';
$string['video_preview_header'] = 'Aperçu de la soumission';
$string['kalvidassign:gradesubmission'] = 'Noter les soumissions vidéo';
$string['kalvidassign:addinstance'] = 'Ajouter un devoir média Kaltura';
$string['kalvidassign:submit'] = 'Soumettre des vidéos';
$string['grade_video_not_cache'] = 'Cette vidéo est peut-être encore en cours de conversion...';
$string['noenrolledstudents'] = 'Aucun étudiant n\'est inscrit dans le cours';
$string['group_filter'] = 'Filtre de groupe';
$string['use_screen_recorder'] = 'Enregistrer l\'écran';
$string['use_kcw'] = 'Téléverser un média ou enregistrer depuis la webcam';
$string['scr_loading'] = 'Chargement...';
$string['reviewvideo'] = 'Réviser la soumission';
$string['kalvidassign:screenrecorder'] = 'Enregistreur d\'écran';
$string['checkingforjava'] = 'Vérification de Java';
$string['javanotenabled'] = 'Java n\'a pas pu être détecté. Assurez-vous d\'avoir la dernière version de Java installée et activée, puis réessayez.';
$string['cannotdisplaythumbnail'] = 'Impossible d\'afficher la miniature';
$string['noassignments'] = 'Aucun devoir vidéo Kaltura trouvé dans le cours';
$string['nosubmission'] = 'Aucune soumission';
$string['nosubmissions'] = 'Aucune soumission';
$string['viewsubmission'] = 'Voir la soumission';
$string['failedtoinsertsubmission'] = 'Échec de l\'insertion de l\'enregistrement de soumission.';
$string['video_thumbnail'] = 'Miniature de la vidéo';
$string['feedbackfromteacher'] = 'Commentaires de l\'enseignant';
$string['currentgrade'] = 'Note actuelle dans le carnet de notes';
$string['eventgrade_submissions_page_viewed'] = 'Page de notation des soumissions consultée';
$string['eventsingle_submission_page_viewed'] = 'Page de soumission individuelle consultée';
$string['eventgrades_updated'] = 'Notes du devoir mises à jour';
$string['eventassignment_submitted'] = 'Devoir soumis';
$string['eventassignment_details_viewed'] = 'Détails du devoir consultés';
$string['nosubmissionsforgrading'] = 'Aucune soumission disponible pour la notation';
$string['privacy:metadata:emailteachersexplanation'] = 'Les messages sont envoyés aux enseignants via le système de messagerie.';
$string['privacy:metadata:kalvidassign_submission'] = 'Soumissions de devoirs vidéo Kaltura';
$string['privacy:metadata:kalvidassign_submission:userid'] = 'Identifiant utilisateur Moodle';
$string['privacy:metadata:kalvidassign_submission:entryid'] = 'Identifiant d\'entrée Kaltura';
$string['privacy:metadata:kalvidassign_submission:source'] = 'L\'URL source de l\'entrée multimédia';
$string['privacy:metadata:kalvidassign_submission:grade'] = 'Note de la soumission';
$string['privacy:metadata:kalvidassign_submission:submissioncomment'] = 'Commentaire de l\'enseignant sur la soumission';
$string['privacy:metadata:kalvidassign_submission:teacher'] = 'Identifiant utilisateur Moodle de l\'enseignant ayant évalué la soumission';
$string['privacy:metadata:kalvidassign_submission:mailed'] = 'Si la notification de soumission du devoir a été envoyée par e-mail à l\'enseignant';
$string['privacy:metadata:kalvidassign_submission:timemarked'] = 'Heure à laquelle la soumission du devoir a été évaluée';
$string['privacy:metadata:kalvidassign_submission:metadata'] = 'Stocke un objet de métadonnées sérialisé encodé en base 64';
$string['privacy:metadata:kalvidassign_submission:timecreated'] = 'Heure de création de l\'enregistrement de soumission';
$string['privacy:metadata:kalvidassign_submission:timemodified'] = 'Heure de modification de la soumission du devoir';
$string['privacy:metadata:kalvidassignfilter'] = 'Préférence de filtre des soumissions de devoirs.';
$string['privacy:metadata:kalvidassigngroupfilter'] = 'Préférence de filtre de groupe des soumissions de devoirs.';
$string['privacy:metadata:kalvidassignperpage'] = 'Nombre de soumissions de devoirs affichées par page.';
$string['privacy:metadata:kalvidassignquickgrade'] = 'Préférence de notation rapide pour les soumissions de devoirs.';
$string['privacy:markedsubmissionspath'] = 'soumissions notées';
$string['privacy:submissionpath'] = 'soumission';
$string['completionsubmit'] = 'Effectuer une soumission';
$string['completiondetail:submit'] = 'Effectuer une soumission';
$string['addsubmission'] = 'Ajouter une soumission';
$string['calendardue'] = '{$a} est dû';
$string['kalvidassign_deprecated'] = 'Remarque : il s\'agit d\'une activité héritée. Veuillez utiliser à la place la soumission de médias Kaltura dans le Devoir Moodle.';
