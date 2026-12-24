# Fonctionnement

Chaque correctif est un hook de SuiteCRM qui appelle une classe testée sans SuiteCRM :
`after_entry_point` (une fois SuiteCRM chargé, avant qu'il traite la requête) pour les deux
premiers, `after_save` (après l'enregistrement d'une fiche) pour le dernier.

## Fichiers

| Fichier | Rôle |
|---|---|
| `legacy/Extension/application/Ext/LogicHooks/upstream-fixes.php` | déclare les hooks, dans l'ordre |
| `legacy/include/upstream-fixes/EmptyEntryPoint.php` | correctif du changement de mot de passe |
| `legacy/include/upstream-fixes/PostedSettings.php` | correctif des réglages d'administration |
| `legacy/Extension/modules/{Calls,Meetings}/Ext/LogicHooks/upstream-fixes.php` | déclarent le hook des appels et des réunions |
| `legacy/include/upstream-fixes/ApiParticipant.php` | correctif du calendrier |
| `tests/` | un test par correctif |

## Changement de mot de passe (`EmptyEntryPoint`)

Le formulaire de changement de mot de passe (`modules/Users/Changenewpassword.tpl`) envoie
toujours un champ `entryPoint`, vide en dehors du lien « mot de passe oublié ». SuiteCRM
refuse alors la requête (« Aucune action avec ce nom »). Un `entryPoint` vide signifie
« pas de point d'entrée » : il est retiré de la requête avant que SuiteCRM la lise.

**À retirer** quand une version de SuiteCRM n'envoie plus de champ vide.

## Réglages d'administration (`PostedSettings`)

Depuis SuiteCRM 8, `Administration::saveConfig()` lit `$_GET` (SuiteCRM 7 lisait `$_POST`),
alors que les formulaires d'administration envoient leurs valeurs en `POST`. Le correctif
recopie dans `$_GET` les réglages postés de ces catégories (`system_…`, `notify_…`,
`proxy_…`…), avant que SuiteCRM traite la requête.

Il se limite à ce qu'il corrige : un `POST` vers un module dont les pages de réglages
appellent `saveConfig()`, et seulement les réglages que l'adresse ne porte pas déjà. Qui
peut enregistrer reste vérifié par SuiteCRM dans ces pages (administrateurs seulement).

**À retirer** quand une version de SuiteCRM lit de nouveau `$_POST`.

## Calendrier et API (`ApiParticipant`)

Le calendrier montre les participants d'un appel ou d'une réunion, pas son responsable. Le
formulaire de SuiteCRM ajoute son auteur aux participants ; l'API V8 l'oublie, et n'autorise
que les administrateurs à relier une fiche à un utilisateur. Le correctif fait ce que fait le
formulaire (`set_accept_status`), dans un seul cas : une **nouvelle** fiche, créée **par
l'API**, attribuée à **la personne connectée**. Personne d'autre ne peut être ajouté ainsi.

**À retirer** quand l'API d'une version de SuiteCRM ajoute elle-même l'auteur.

## Données en base

Aucune donnée propre : le second correctif permet à SuiteCRM d'écrire ses propres réglages dans
la table `config`, le troisième ajoute une ligne de participant (`calls_users`,
`meetings_users`) comme le fait le formulaire.

## Installation et désinstallation

Pas de script. Installée d'office par suitecrm-core sur une nouvelle instance, puis traitée
comme les autres extensions dans le Chargeur de module.

## Points d'attention

- SuiteCRM appelle ces hooks avec des arguments `null` : leurs méthodes acceptent `mixed`. Un
  type plus strict arrêterait SuiteCRM à chaque requête.
- Compatible avec SuiteCRM 8.10 **seulement** : chaque correctif vise un bug d'une version
  précise (voir [Développement](developpement.md#nouvelle-version-de-suitecrm)).
