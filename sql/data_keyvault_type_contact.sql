-- Copyright (C) 2025		François Brichart			<francois@disqutons.fr>
--
-- This program is free software: you can redistribute it and/or modify
-- it under the terms of the GNU General Public License as published by
-- the Free Software Foundation, either version 3 of the License, or
-- (at your option) any later version.
--
-- This program is distributed in the hope that it will be useful,
-- but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
-- GNU General Public License for more details.
--
-- You should have received a copy of the GNU General Public License
-- along with this program.  If not, see https://www.gnu.org/licenses/.

-- Types de contact par défaut pour les clés (élément 'key', onglet Contacts de la fiche clé).
-- Ils sont modifiables dans Configuration > Dictionnaires > Types de contacts/adresses.
-- L'index unique (element, source, code) du cœur évite les doublons à chaque réactivation :
-- l'erreur « enregistrement déjà existant » est ignorée par Dolibarr.
-- Libellés traduits par les clés TypeContact_key_<source>_<code> de langs/*/keyvault.lang.

INSERT INTO llx_c_type_contact (element, source, code, libelle, active, module, position) VALUES ('key', 'internal', 'RESPONSIBLE', 'Responsable de la clé', 1, 'keyvault', 10);
INSERT INTO llx_c_type_contact (element, source, code, libelle, active, module, position) VALUES ('key', 'internal', 'USER', 'Utilisateur de la clé', 1, 'keyvault', 20);
INSERT INTO llx_c_type_contact (element, source, code, libelle, active, module, position) VALUES ('key', 'external', 'SUPPORT', 'Contact support du service', 1, 'keyvault', 30);
INSERT INTO llx_c_type_contact (element, source, code, libelle, active, module, position) VALUES ('key', 'external', 'OWNER', 'Titulaire du compte', 1, 'keyvault', 40);
