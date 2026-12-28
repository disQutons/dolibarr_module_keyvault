-- Copyright (C) 2025		François Brichart			
--
-- This program is free software: you can redistribute it and/or modify
-- it under the terms of the GNU General Public License as published by
-- the Free Software Foundation, either version 3 of the License, or
-- (at your option) any later version.
--
-- This program is distributed in the hope that it will be useful,
-- but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
-- GNU General Public Laicense for more details.
--
-- You should have received a copy of the GNU General Public License
-- along with this program.  If not, see https://www.gnu.org/licenses/.


CREATE TABLE llx_keyvault_key(
	-- BEGIN MODULEBUILDER FIELDS
	rowid integer AUTO_INCREMENT PRIMARY KEY NOT NULL, 
	ref varchar(128) NOT NULL, 
	label varchar(128) NOT NULL, 
	login varchar(128), 
	email varchar(255), 
	pass varchar(128), 
	url varchar(255), 
	fk_soc integer, 
	rights_user varchar(255), 
	rights_group varchar(255), 
	fk_categ varchar(255), 
	note_public text, 
	note_private text, 
	date_creation datetime NOT NULL, 
	tms timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, 
	fk_user_creat integer NOT NULL, 
	fk_user_modif integer, 
	last_main_doc varchar(255), 
	import_key varchar(14), 
	model_pdf varchar(255), 
	status integer NOT NULL
	-- END MODULEBUILDER FIELDS
) ENGINE=innodb;

-- Mise à jour des installations existantes (1.4) : ajout du champ email.
-- L'erreur « colonne déjà existante » est ignorée par Dolibarr à la réactivation du module.
ALTER TABLE llx_keyvault_key ADD COLUMN email varchar(255) AFTER login;
