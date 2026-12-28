<?php
/* Copyright (C) 2025		François Brichart			<francois@disqutons.fr>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * \file    lib/keyvault_key.lib.php
 * \ingroup keyvault
 * \brief   Library files with common functions for Key
 */

require_once DOL_DOCUMENT_ROOT.'/core/lib/security.lib.php';

/**
 * Prepare array of tabs for Key
 *
 * @param	Key	$object					Key
 * @return 	array<array{string,string,string}>	Array of tabs
 */
function keyPrepareHead($object)
{
	global $db, $langs, $conf;

	$langs->load("keyvault@keyvault");

	$showtabofpagecontact = 1;
	$showtabofpagenote = 1;
	$showtabofpagedocument = 1;
	$showtabofpageagenda = 1;

	$h = 0;
	$head = array();

	$head[$h][0] = dol_buildpath("/keyvault/key_card.php", 1).'?id='.$object->id;
	$head[$h][1] = $langs->trans("Key");
	$head[$h][2] = 'card';
	$h++;

	if ($showtabofpagecontact) {
		// Contacts internes (utilisateurs) et externes (contacts de tiers) liés à la clé
		$nbContact = 0;
		foreach (array('internal', 'external') as $source) {
			$tmpcontacts = $object->liste_contact(-1, $source);
			if (is_array($tmpcontacts)) {
				$nbContact += count($tmpcontacts);
			}
		}
		$head[$h][0] = dol_buildpath("/keyvault/key_contact.php", 1).'?id='.$object->id;
		$head[$h][1] = $langs->trans("ContactsAddresses");
		if ($nbContact > 0) {
			$head[$h][1] .= '<span class="badge marginleftonlyshort">'.$nbContact.'</span>';
		}
		$head[$h][2] = 'contact';
		$h++;
	}

	if ($showtabofpagenote) {
		if (isset($object->fields['note_public']) || isset($object->fields['note_private'])) {
			$nbNote = 0;
			if (!empty($object->note_private)) {
				$nbNote++;
			}
			if (!empty($object->note_public)) {
				$nbNote++;
			}
			$head[$h][0] = dol_buildpath('/keyvault/key_note.php', 1).'?id='.$object->id;
			$head[$h][1] = $langs->trans('Notes');
			if ($nbNote > 0) {
				$head[$h][1] .= (!getDolGlobalInt('MAIN_OPTIMIZEFORTEXTBROWSER') ? '<span class="badge marginleftonlyshort">'.$nbNote.'</span>' : '');
			}
			$head[$h][2] = 'note';
			$h++;
		}
	}

	if ($showtabofpagedocument) {
		require_once DOL_DOCUMENT_ROOT.'/core/lib/files.lib.php';
		require_once DOL_DOCUMENT_ROOT.'/core/class/link.class.php';
		$upload_dir = $conf->keyvault->dir_output."/key/".dol_sanitizeFileName($object->ref);
		$nbFiles = count(dol_dir_list($upload_dir, 'files', 0, '', '(\.meta|_preview.*\.png)$'));
		$nbLinks = Link::count($db, $object->element, $object->id);
		$head[$h][0] = dol_buildpath("/keyvault/key_document.php", 1).'?id='.$object->id;
		$head[$h][1] = $langs->trans('Documents');
		if (($nbFiles + $nbLinks) > 0) {
			$head[$h][1] .= '<span class="badge marginleftonlyshort">'.($nbFiles + $nbLinks).'</span>';
		}
		$head[$h][2] = 'document';
		$h++;
	}

	if ($showtabofpageagenda) {
		$head[$h][0] = dol_buildpath("/keyvault/key_agenda.php", 1).'?id='.$object->id;
		$head[$h][1] = $langs->trans("Events");
		$head[$h][2] = 'agenda';
		$h++;
	}

	// Show more tabs from modules
	// Entries must be declared in modules descriptor with line
	//$this->tabs = array(
	//	'entity:+tabname:Title:@keyvault:/keyvault/mypage.php?id=__ID__'
	//); // to add new tab
	//$this->tabs = array(
	//	'entity:-tabname:Title:@keyvault:/keyvault/mypage.php?id=__ID__'
	//); // to remove a tab
	complete_head_from_modules($conf, $langs, $object, $head, $h, 'key@keyvault');

	complete_head_from_modules($conf, $langs, $object, $head, $h, 'key@keyvault', 'remove');

	return $head;
}

/**
 * Retourne le seed utilisé pour chiffrer/déchiffrer les données sensibles de KeyVault.
 * Si un seed personnalisé est défini dans le setup du module (KEYVAULT_ENCRYPT_SEED), il est utilisé.
 * Sinon, on retombe sur le comportement par défaut de Dolibarr (identifiant unique de l'instance).
 *
 * @return string Seed à utiliser
 */
function keyvaultGetEncryptionSeed()
{
	global $conf;

	$seed = getDolGlobalString('KEYVAULT_ENCRYPT_SEED');
	if (!empty($seed)) {
		return $seed;
	}

	return !empty($conf->file->instance_unique_id) ? $conf->file->instance_unique_id : '';
}

/**
 * Rechiffre toutes les clés existantes avec un nouveau seed. Appelée quand l'admin change
 * KEYVAULT_ENCRYPT_SEED dans le setup du module, afin de ne pas perdre l'accès aux mots de passe
 * déjà enregistrés avec l'ancien seed.
 *
 * @param string $oldSeed Ancien seed (chaîne vide = comportement par défaut de Dolibarr)
 * @param string $newSeed Nouveau seed (chaîne vide = comportement par défaut de Dolibarr)
 * @return int Nombre de clés rechiffrées, ou -1 en cas d'erreur
 */
function keyvaultReencryptAllKeys($oldSeed, $newSeed)
{
	global $db;

	$oldKey = empty($oldSeed) ? '' : bin2hex(hash_pbkdf2('sha256', $oldSeed, 'keyvault_salt', 100000, 32, true));
	$newKey = empty($newSeed) ? '' : bin2hex(hash_pbkdf2('sha256', $newSeed, 'keyvault_salt', 100000, 32, true));

	$reencryptedCount = 0;
	$db->begin();

	$sql = "SELECT rowid, pass FROM ".MAIN_DB_PREFIX."keyvault_key WHERE pass IS NOT NULL AND pass != ''";
	$result = $db->query($sql);

	if (!$result) {
		dol_syslog("Erreur lors de la sélection des clés pour rechiffrement", LOG_ERR);
		$db->rollback();
		return -1;
	}

	while ($obj = $db->fetch_object($result)) {
		$plain = dolDecrypt($obj->pass, $oldKey);
		$newEncrypted = dolEncrypt($plain, $newKey);

		if ($newEncrypted === $plain || strpos($newEncrypted, 'dolcrypt:') !== 0) {
			dol_syslog("Erreur lors du rechiffrement de la clé ID ".$obj->rowid.": extension openssl indisponible", LOG_ERR);
			$db->rollback();
			return -1;
		}

		$updateSql = "UPDATE ".MAIN_DB_PREFIX."keyvault_key SET pass = '".$db->escape($newEncrypted)."' WHERE rowid = ".((int) $obj->rowid);
		if (!$db->query($updateSql)) {
			dol_syslog("Erreur lors de la mise à jour de la clé ID ".$obj->rowid." pendant le rechiffrement", LOG_ERR);
			$db->rollback();
			return -1;
		}
		$reencryptedCount++;
	}

	$db->commit();
	return $reencryptedCount;
}

/**
 * Dérive une clé de chiffrement (PBKDF2-SHA256, 100000 itérations) à partir du seed KeyVault, au lieu
 * d'utiliser directement ce seed comme clé AES. Cela limite le risque lié à une faible entropie du seed
 *
 * @return string Clé dérivée, encodée en hexadécimal, à transmettre à dolEncrypt()/dolDecrypt()
 */
function keyvaultGetEncryptionKey()
{
	$seed = keyvaultGetEncryptionSeed();
	if ($seed === '') {
		return '';
	}

	return bin2hex(hash_pbkdf2('sha256', $seed, 'keyvault_salt', 100000, 32, true));
}

/**
 * Chiffre une valeur sensible de KeyVault.
 *
 * @param string $value Valeur en clair
 * @return string|false Valeur chiffrée, ou false si le chiffrement n'a pas pu être appliqué
 */
function keyvaultEncrypt($value)
{
	if ($value === '' || $value === null) {
		return '';
	}

	$encrypted = dolEncrypt($value, keyvaultGetEncryptionKey());

	if ($encrypted === $value || strpos($encrypted, 'dolcrypt:') !== 0) {
		return false;
	}

	return $encrypted;
}

/**
 * Déchiffre une valeur sensible de KeyVault, en utilisant le même seed que keyvaultEncrypt().
 *
 * @param string $value Valeur chiffrée
 * @return string Valeur en clair
 */
function keyvaultDecrypt($value)
{
	if (empty($value)) {
		return $value;
	}

	return dolDecrypt($value, keyvaultGetEncryptionKey());
}

/**
 * Crypte tous les champs sensibles non cryptés dans la table des clés
 *
 * @return int Nombre de champs cryptés, ou -1 en cas d'erreur
 */
function encryptAllKeys()
{
    global $db;

    $encryptedCount = 0;
    $db->begin();

    // Sélectionner tous les enregistrements
    $sql = "SELECT rowid, pass FROM " . MAIN_DB_PREFIX . "keyvault_key";
    $result = $db->query($sql);

    if ($result) {
        while ($obj = $db->fetch_object($result)) {
            $rowid = $obj->rowid;
            $fieldsToUpdate = [];

            // Cryptage du mot de passe
            if (!empty($obj->pass) && !isFieldEncrypted($obj->pass)) {
                // keyvaultEncrypt() renvoie false si le chiffrement n'a pas pu être appliqué.
                // On refuse alors l'opération plutôt que de laisser le mot de passe en clair.
                $encryptedPass = keyvaultEncrypt($obj->pass);
                if ($encryptedPass === false) {
                    dol_syslog("Erreur lors du chiffrement de la clé ID ".$rowid.": extension openssl indisponible", LOG_ERR);
                    $db->rollback();
                    return -1;
                }
                $fieldsToUpdate['pass'] = $encryptedPass;
                $encryptedCount++;
            }

            // Mise à jour en base
            if (!empty($fieldsToUpdate)) {
                $updateSql = "UPDATE " . MAIN_DB_PREFIX . "keyvault_key SET ";
                $updates = [];
                foreach ($fieldsToUpdate as $field => $value) {
                    $updates[] = "$field = '" . $db->escape($value) . "'";
                }
                $updateSql .= implode(', ', $updates);
                $updateSql .= " WHERE rowid = " . (int)$rowid;

                if (!$db->query($updateSql)) {
                    dol_syslog("Erreur lors de la mise à jour des champs cryptés pour la clé ID " . $rowid, LOG_ERR);
                    $db->rollback();
                    return -1;
                }
            }
        }
    } else {
        dol_syslog("Erreur lors de la sélection des clés pour cryptage", LOG_ERR);
        $db->rollback();
        return -1;
    }

    $db->commit();
    return $encryptedCount;
}

/**
 * Vérifie si un champ semble déjà crypté
 *
 * @param string $value Valeur du champ
 * @return bool True si le champ semble crypté
 */
function isFieldEncrypted($value)
{
    return strpos((string) $value, 'dolcrypt:') === 0;
}

