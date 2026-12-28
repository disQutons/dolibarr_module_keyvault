<?php
/* Copyright (C) 2004-2018	Laurent Destailleur			<eldy@users.sourceforge.net>
 * Copyright (C) 2018-2019	Nicolas ZABOURI				<info@inovea-conseil.com>
 * Copyright (C) 2019-2024	Frédéric France				<frederic.france@free.fr>
 * Copyright (C) 2025		François Brichart			<francois@disqutons.fr>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * 	\defgroup   keyvault     Module KeyVault
 *  \brief      KeyVault module descriptor.
 *
 *  \file       htdocs/keyvault/core/modules/modKeyVault.class.php
 *  \ingroup    keyvault
 *  \brief      Description and activation file for module KeyVault
 */

/*
//FBR récupération des erreurs php
error_reporting(E_ALL);
ini_set('display_errors', 1);
*/

include_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';
include_once DOL_DOCUMENT_ROOT.'/core/lib/security.lib.php';


/**
 *  Description and activation class for module KeyVault
 */
class modKeyVault extends DolibarrModules
{
	/**
	 * Constructor. Define names, constants, directories, boxes, permissions
	 *
	 * @param DoliDB $db Database handler
	 */
	public function __construct($db)
	{
		global $conf, $langs;

		$this->db = $db;

		// Id for module (must be unique).
		// Use here a free id (See in Home -> System information -> Dolibarr for list of used modules id).
		$this->numero = 173323; // Go on page https://wiki.dolibarr.org/index.php/List_of_modules_id to reserve an id number for your module

		// Key text used to identify module (for permissions, menus, etc...)
		$this->rights_class = 'keyvault';

		// Family can be 'base' (core modules),'crm','financial','hr','projects','products','ecm','technic' (transverse modules),'interface' (link with external tools),'other','...'
		// It is used to group modules by family in module setup page
		$this->family = "other";

		// Module position in the family on 2 digits ('01', '10', '20', ...)
		$this->module_position = '90';

		// Gives the possibility for the module, to provide his own family info and position of this family (Overwrite $this->family and $this->module_position. Avoid this)
		//$this->familyinfo = array('myownfamily' => array('position' => '01', 'label' => $langs->trans("MyOwnFamily")));
		// Module label (no space allowed), used if translation string 'ModuleKeyVaultName' not found (KeyVault is name of module).
		$this->name = preg_replace('/^mod/i', '', get_class($this));

		// DESCRIPTION_FLAG
		// Module description, used if translation string 'ModuleKeyVaultDesc' not found (KeyVault is name of module).
		$this->description = "KeyVaultDescription";
		// Used only if file README.md and README-LL.md not found.
		$this->descriptionlong = "KeyVaultDescription";

		// Author
		$this->editor_name = 'disQutons';
		$this->editor_url = 'https://www.disqutons.fr/';		// Must be an external online web site
		$this->editor_squarred_logo = 'logo_disQutons.png@subventions';					// Must be image filename into the module/img directory followed with @modulename. Example: 'myimage.png@keyvault'

		// Possible values for version are: 'development', 'experimental', 'dolibarr', 'dolibarr_deprecated', 'experimental_deprecated' or a version string like 'x.y.z'
		$this->version = '1.4';
		// Url to the file with your last numberversion of this module
		//$this->url_last_version = 'http://www.example.com/versionmodule.txt';

		// Key used in llx_const table to save module status enabled/disabled (where KEYVAULT is value of property name of module in uppercase)
		$this->const_name = 'MAIN_MODULE_'.strtoupper($this->name);

		// Name of image file used for this module.
		// If file is in theme/yourtheme/img directory under name object_pictovalue.png, use this->picto='pictovalue'
		// If file is in module/img directory under name object_pictovalue.png, use this->picto='pictovalue@module'
		// To use a supported fa-xxx css style of font awesome, use this->picto='xxx'
		$this->picto = 'key';

		// Define some features supported by module (triggers, login, substitutions, menus, css, etc...)
		$this->module_parts = array(
			// Set this to 1 if module has its own trigger directory (core/triggers)
			'triggers' => 1,
			// Set this to 1 if module has its own login method file (core/login)
			'login' => 0,
			// Set this to 1 if module has its own substitution function file (core/substitutions)
			'substitutions' => 0,
			// Set this to 1 if module has its own menus handler directory (core/menus)
			'menus' => 0,
			// Set this to 1 if module overwrite template dir (core/tpl)
			'tpl' => 0,
			// Déclare l'élément 'key' pour le dictionnaire des types de contact (admin/dict.php, colonne « Élément »)
			'contactelement' => array('key' => 'KeyVaultKeyElement'),
			// Set this to 1 if module has its own barcode directory (core/modules/barcode)
			'barcode' => 0,
			// Set this to 1 if module has its own models directory (core/modules/xxx)
			'models' => 0,
			// Set this to 1 if module has its own printing directory (core/modules/printing)
			'printing' => 0,
			// Set this to 1 if module has its own theme directory (theme)
			'theme' => 0,
			// Set this to relative path of css file if module has its own css file
			'css' => array(
				//    '/keyvault/css/keyvault.css.php',
			),
			// Set this to relative path of js file if module must load a js on all pages
			'js' => array(
				//   '/keyvault/js/keyvault.js.php',
			),
			// Set here all hooks context managed by module. To find available hook context, make a "grep -r '>initHooks(' *" on source code. You can also set hook context to 'all'
			/* BEGIN MODULEBUILDER HOOKSCONTEXTS */
			'hooks' => array('data' => array('import','thirdpartycard',),'entity' => '0',
				//   'data' => array(
				//       'hookcontext1',
				//       'hookcontext2',
				//   ),
				//   'entity' => '0',
			),
			/* END MODULEBUILDER HOOKSCONTEXTS */
			// Set this to 1 if features of module are opened to external users
			'moduleforexternal' => 0,
			// Set this to 1 if the module provides a website template into doctemplates/websites/website_template-mytemplate
			'websitetemplates' => 0,
			// Set this to 1 if the module provides a captcha driver
			'captcha' => 0
		);

		// Data directories to create when module is enabled.
		// Example: this->dirs = array("/keyvault/temp","/keyvault/subdir");
		$this->dirs = array("/keyvault/temp");

		// Config pages. Put here list of php page, stored into keyvault/admin directory, to use to setup module.
		$this->config_page_url = array("setup.php@keyvault");

		// Dependencies
		// A condition to hide module
		$this->hidden = getDolGlobalInt('MODULE_KEYVAULT_DISABLED'); // A condition to disable module;
		// List of module class names that must be enabled if this module is enabled. Example: array('always'=>array('modModuleToEnable1','modModuleToEnable2'), 'FR'=>array('modModuleToEnableFR')...)
		$this->depends = array();
		// List of module class names to disable if this one is disabled. Example: array('modModuleToDisable1', ...)
		$this->requiredby = array();
		// List of module class names this module is in conflict with. Example: array('modModuleToDisable1', ...)
		$this->conflictwith = array();

		// The language file dedicated to your module
		$this->langfiles = array("keyvault@keyvault");

		// Prerequisites
		$this->phpmin = array(7, 1); // Minimum version of PHP required by module
		// $this->phpmax = array(8, 0); // Maximum version of PHP required by module
		$this->need_dolibarr_version = array(19, -3); // Minimum version of Dolibarr required by module
		// $this->max_dolibarr_version = array(19, -3); // Maximum version of Dolibarr required by module
		$this->need_javascript_ajax = 0;

		// Messages at activation
		$this->warnings_activation = array(); // Warning to show when we activate module. array('always'='text') or array('FR'='textfr','MX'='textmx'...)
		$this->warnings_activation_ext = array(); // Warning to show when we activate an external module. array('always'='text') or array('FR'='textfr','MX'='textmx'...)
		//$this->automatic_activation = array('FR'=>'KeyVaultWasAutomaticallyActivatedBecauseOfYourCountryChoice');
		//$this->always_enabled = true;								// If true, can't be disabled

		// Constants
		// List of particular constants to add when module is enabled (key, 'chaine', value, desc, visible, 'current' or 'allentities', deleteonunactive)
		// Example: $this->const=array(1 => array('KEYVAULT_MYNEWCONST1', 'chaine', 'myvalue', 'This is a constant to add', 1),
		//                             2 => array('KEYVAULT_MYNEWCONST2', 'chaine', 'myvalue', 'This is another constant to add', 0, 'current', 1)
		// );
		$this->const = array();

		// Some keys to add into the overwriting translation tables
		/*$this->overwrite_translation = array(
			'en_US:ParentCompany'=>'Parent company or reseller',
			'fr_FR:ParentCompany'=>'Maison mère ou revendeur'
		)*/

		if (!isModEnabled("keyvault")) {
			$conf->keyvault = new stdClass();
			$conf->keyvault->enabled = 0;
		}

		// Array to add new pages in new tabs
		/* BEGIN MODULEBUILDER TABS */
		$this->tabs = array();
		/* END MODULEBUILDER TABS */
		// Example:
		// To add a new tab identified by code tabname1
		// $this->tabs[] = array('data' => 'objecttype:+tabname1:Title1:mylangfile@keyvault:$user->hasRight(\'keyvault\', \'read\'):/keyvault/mynewtab1.php?id=__ID__');
		// To add another new tab identified by code tabname2. Label will be result of calling all substitution functions on 'Title2' key.
		// $this->tabs[] = array('data' => 'objecttype:+tabname2:SUBSTITUTION_Title2:mylangfile@keyvault:$user->hasRight(\'othermodule\', \'read\'):/keyvault/mynewtab2.php?id=__ID__',
		// To remove an existing tab identified by code tabname
		// $this->tabs[] = array('data' => 'objecttype:-tabname:NU:conditiontoremove');
		//
		// Where objecttype can be
		// 'categories_x'	  to add a tab in category view (replace 'x' by type of category (0=product, 1=supplier, 2=customer, 3=member)
		// 'contact'          to add a tab in contact view
		// 'contract'         to add a tab in contract view
		// 'delivery'         to add a tab in delivery view
		// 'group'            to add a tab in group view
		// 'intervention'     to add a tab in intervention view
		// 'invoice'          to add a tab in customer invoice view
		// 'supplier_invoice' to add a tab in supplier invoice view
		// 'member'           to add a tab in foundation member view
		// 'opensurveypoll'	  to add a tab in opensurvey poll view
		// 'order'            to add a tab in sale order view
		// 'supplier_order'   to add a tab in supplier order view
		// 'payment'		  to add a tab in payment view
		// 'supplier_payment' to add a tab in supplier payment view
		// 'product'          to add a tab in product view
		// 'propal'           to add a tab in propal view
		// 'project'          to add a tab in project view
		// 'stock'            to add a tab in stock view
		// 'thirdparty'       to add a tab in third party view
		// 'user'             to add a tab in user view

		/* BEGIN MODULEBUILDER DICTIONARIES */
		// Dictionaries
		$this->dictionaries = array(
		 'langs' => 'keyvault@keyvault',
		 // List of tables we want to see into dictionary editor
		 'tabname' => array(MAIN_DB_PREFIX."c_keyvault_category"),
		 // Label of tables
		 'tablib' => array("KeyVaultCategoryDictionary"),
		 // Request to select fields
		 'tabsql' => array('SELECT f.rowid as rowid, f.ref, f.label, f.active, f.position FROM '.MAIN_DB_PREFIX.'c_keyvault_category as f'),
		 // Sort order
		 'tabsqlsort' => array("position ASC, label ASC"),
		 // List of fields (result of select to show dictionary)
		 'tabfield' => array("ref,label,position"),
		 // List of fields (list of fields to edit a record)
		 'tabfieldvalue' => array("ref,label,position"),
		 // List of fields (list of fields for insert)
		 'tabfieldinsert' => array("ref,label,position"),
		 // Name of columns with primary key (try to always name it 'rowid')
		 'tabrowid' => array("rowid"),
		 // Condition to show each dictionary
		 'tabcond' => array(isModEnabled('keyvault')),
		 // Tooltip for every fields of dictionaries: DO NOT PUT AN EMPTY ARRAY
		 'tabhelp' => array(array('code' => $langs->trans('CodeTooltipHelp'),),),
		 );
		/* END MODULEBUILDER DICTIONARIES */

		// Boxes/Widgets
		// Add here list of php file(s) stored in keyvault/core/boxes that contains a class to show a widget.
		/* BEGIN MODULEBUILDER WIDGETS */
		$this->boxes = array(
			//  0 => array(
			//      'file' => 'keyvaultwidget1.php@keyvault',
			//      'note' => 'Widget provided by KeyVault',
			//      'enabledbydefaulton' => 'Home',
			//  ),
			//  ...
		);
		/* END MODULEBUILDER WIDGETS */

		// Cronjobs (List of cron jobs entries to add when module is enabled)
		// unit_frequency must be 60 for minute, 3600 for hour, 86400 for day, 604800 for week
		/* BEGIN MODULEBUILDER CRON */
		$this->cronjobs = array(
			//  0 => array(
			//      'label' => 'MyJob label',
			//      'jobtype' => 'method',
			//      'class' => '/keyvault/class/key.class.php',
			//      'objectname' => 'Key',
			//      'method' => 'doScheduledJob',
			//      'parameters' => '',
			//      'comment' => 'Comment',
			//      'frequency' => 2,
			//      'unitfrequency' => 3600,
			//      'status' => 0,
			//      'test' => 'isModEnabled("keyvault")',
			//      'priority' => 50,
			//  ),
		);
		/* END MODULEBUILDER CRON */
		// Example: $this->cronjobs=array(
		//    0=>array('label'=>'My label', 'jobtype'=>'method', 'class'=>'/dir/class/file.class.php', 'objectname'=>'MyClass', 'method'=>'myMethod', 'parameters'=>'param1, param2', 'comment'=>'Comment', 'frequency'=>2, 'unitfrequency'=>3600, 'status'=>0, 'test'=>'isModEnabled("keyvault")', 'priority'=>50),
		//    1=>array('label'=>'My label', 'jobtype'=>'command', 'command'=>'', 'parameters'=>'param1, param2', 'comment'=>'Comment', 'frequency'=>1, 'unitfrequency'=>3600*24, 'status'=>0, 'test'=>'isModEnabled("keyvault")', 'priority'=>50)
		// );

		// Permissions provided by this module
		$this->rights = array();
		$r = 0;
		// Add here entries to declare new permissions
		/* BEGIN MODULEBUILDER PERMISSIONS */
		$this->rights[$r][0] = $this->numero . sprintf('%02d', (0 * 10) + 0 + 1);
		$this->rights[$r][1] = 'ReadKey';
		$this->rights[$r][4] = 'key';
		$this->rights[$r][5] = 'read';
		$r++;
		$this->rights[$r][0] = $this->numero . sprintf('%02d', (0 * 10) + 1 + 1);
		$this->rights[$r][1] = 'CreateUpdateKey';
		$this->rights[$r][4] = 'key';
		$this->rights[$r][5] = 'write';
		$r++;
		$this->rights[$r][0] = $this->numero . sprintf('%02d', (0 * 10) + 2 + 1);
		$this->rights[$r][1] = 'DeleteKey';
		$this->rights[$r][4] = 'key';
		$this->rights[$r][5] = 'delete';
		$r++;
		$this->rights[$r][0] = $this->numero . sprintf('%02d', (0 * 10) + 3 + 1);
		$this->rights[$r][1] = 'Inspection';
		$this->rights[$r][4] = 'key';
		$this->rights[$r][5] = 'inspect';
		$r++;

		/* END MODULEBUILDER PERMISSIONS */


		// Main menu entries to add
		$this->menu = array();
		$r = 0;
		// Add here entries to declare new menus
		/* BEGIN MODULEBUILDER TOPMENU */
		/*$this->menu[$r++] = array(
			'fk_menu' => '', // Will be stored into mainmenu + leftmenu. Use '' if this is a top menu. For left menu, use 'fk_mainmenu=xxx' or 'fk_mainmenu=xxx,fk_leftmenu=yyy' where xxx is mainmenucode and yyy is a leftmenucode
			'type' => 'top', // This is a Top menu entry
			'titre' => 'ModuleKeyVaultName',
			'prefix' => img_picto('', $this->picto, 'class="pictofixedwidth valignmiddle"'),
			'mainmenu' => 'keyvault',
			'leftmenu' => '',
			'url' => '/keyvault/keyvaultindex.php',
			'langs' => 'keyvault@keyvault', // Lang file to use (without .lang) by module. File must be in langs/code_CODE/ directory.
			'position' => 1000 + $r,
			'enabled' => '$user->hasRight("keyvault", "key", "read")', // Define condition to show or hide menu entry. Use 'isModEnabled("keyvault")' if entry must be visible if module is enabled.
			'perms' => '1', // Use 'perms'=>'$user->hasRight("keyvault", "key", "read")' if you want your menu with a permission rules
			'target' => '',
			'user' => 2, // 0=Menu for internal users, 1=external users, 2=both
		);*/
		/* END MODULEBUILDER TOPMENU */

		/* BEGIN MODULEBUILDER LEFTMENU KEY */
		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=tools',
			'type' => 'left',
			'titre' => 'KeyVault',
			'prefix' => img_picto('', $this->picto, 'class="paddingright pictofixedwidth valignmiddle"'),
			'mainmenu' => 'tools',
			'leftmenu' => 'key',
			'url' => '/keyvault/key_list.php',
			'langs' => 'keyvault@keyvault',
			'position' => 1000 + $r,
			'enabled' => 'isModEnabled("keyvault")',
			'perms' => '$user->hasRight("keyvault", "key", "read")',
			'target' => '',
			'user' => 2,
			'object' => 'Key'
		);
		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=tools,fk_leftmenu=key',
			'type' => 'left',
			'titre' => 'keyinspection',
			'mainmenu' => 'tools',
			'leftmenu' => 'keyvault_inspection',
			'url' => '/keyvault/key_inspection.php',
			'langs' => 'keyvault@keyvault',
			'position' => 1000 + $r,
			'enabled' => 'isModEnabled("keyvault")',
			'perms' => '$user->hasRight("keyvault", "key", "inspect")',
			'target' => '',
			'user' => 2,
			'object' => 'Key'
		);
		/*$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=tools,fk_leftmenu=key',
			'type' => 'left',
			'titre' => 'New Key',
			'mainmenu' => 'tools',
			'leftmenu' => 'keyvault_key_new',
			'url' => '/keyvault/key_card.php?action=create',
			'langs' => 'keyvault@keyvault',
			'position' => 1000 + $r,
			'enabled' => 'isModEnabled("keyvault")',
			'perms' => '$user->hasRight("keyvault", "key", "write")',
			'target' => '',
			'user' => 2,
			'object' => 'Key'
		);*/
		/* END MODULEBUILDER LEFTMENU KEY */
		/* BEGIN MODULEBUILDER LEFTMENU MYOBJECT */
		/*
		$this->menu[$r++]=array(
			'fk_menu' => 'fk_mainmenu=keyvault',      // '' if this is a top menu. For left menu, use 'fk_mainmenu=xxx' or 'fk_mainmenu=xxx,fk_leftmenu=yyy' where xxx is mainmenucode and yyy is a leftmenucode
			'type' => 'left',                          // This is a Left menu entry
			'titre' => 'Key',
			'prefix' => img_picto('', $this->picto, 'class="pictofixedwidth valignmiddle paddingright"'),
			'mainmenu' => 'keyvault',
			'leftmenu' => 'key',
			'url' => '/keyvault/keyvaultindex.php',
			'langs' => 'keyvault@keyvault',	        // Lang file to use (without .lang) by module. File must be in langs/code_CODE/ directory.
			'position' => 1000 + $r,
			'enabled' => 'isModEnabled("keyvault")', // Define condition to show or hide menu entry. Use 'isModEnabled("keyvault")' if entry must be visible if module is enabled.
			'perms' => '$user->hasRight("keyvault", "key", "read")',
			'target' => '',
			'user' => 2,				                // 0=Menu for internal users, 1=external users, 2=both
			'object' => 'Key'
		);
		$this->menu[$r++]=array(
			'fk_menu' => 'fk_mainmenu=keyvault,fk_leftmenu=key',	    // '' if this is a top menu. For left menu, use 'fk_mainmenu=xxx' or 'fk_mainmenu=xxx,fk_leftmenu=yyy' where xxx is mainmenucode and yyy is a leftmenucode
			'type' => 'left',			                // This is a Left menu entry
			'titre' => 'New_Key',
			'mainmenu' => 'keyvault',
			'leftmenu' => 'keyvault_key_new',
			'url' => '/keyvault/key_card.php?action=create',
			'langs' => 'keyvault@keyvault',	        // Lang file to use (without .lang) by module. File must be in langs/code_CODE/ directory.
			'position' => 1000 + $r,
			'enabled' => 'isModEnabled("keyvault")', // Define condition to show or hide menu entry. Use 'isModEnabled("keyvault")' if entry must be visible if module is enabled. Use '$leftmenu==\'system\'' to show if leftmenu system is selected.
			'perms' => '$user->hasRight("keyvault", "key", "write")'
			'target' => '',
			'user' => 2,				                // 0=Menu for internal users, 1=external users, 2=both
			'object' => 'Key'
		);
		$this->menu[$r++]=array(
			'fk_menu' => 'fk_mainmenu=keyvault,fk_leftmenu=key',	    // '' if this is a top menu. For left menu, use 'fk_mainmenu=xxx' or 'fk_mainmenu=xxx,fk_leftmenu=yyy' where xxx is mainmenucode and yyy is a leftmenucode
			'type' => 'left',			                // This is a Left menu entry
			'titre' => 'List_Key',
			'mainmenu' => 'keyvault',
			'leftmenu' => 'keyvault_key_list',
			'url' => '/keyvault/key_list.php',
			'langs' => 'keyvault@keyvault',	        // Lang file to use (without .lang) by module. File must be in langs/code_CODE/ directory.
			'position' => 1000 + $r,
			'enabled' => 'isModEnabled("keyvault")', // Define condition to show or hide menu entry. Use 'isModEnabled("keyvault")' if entry must be visible if module is enabled.
			'perms' => '$user->hasRight("keyvault", "key", "read")'
			'target' => '',
			'user' => 2,				                // 0=Menu for internal users, 1=external users, 2=both
			'object' => 'Key'
		);
		*/
		/* END MODULEBUILDER LEFTMENU MYOBJECT */


		// Exports profiles provided by this module
		$r = 0;
		/* BEGIN MODULEBUILDER EXPORT MYOBJECT */
		/*
		$langs->load("keyvault@keyvault");
		$this->export_code[$r] = $this->rights_class.'_'.$r;
		$this->export_label[$r] = 'KeyLines';	// Translation key (used only if key ExportDataset_xxx_z not found)
		$this->export_icon[$r] = $this->picto;
		// Define $this->export_fields_array, $this->export_TypeFields_array and $this->export_entities_array
		$keyforclass = 'Key'; $keyforclassfile='/keyvault/class/key.class.php'; $keyforelement='key@keyvault';
		include DOL_DOCUMENT_ROOT.'/core/commonfieldsinexport.inc.php';
		//$this->export_fields_array[$r]['t.fieldtoadd']='FieldToAdd'; $this->export_TypeFields_array[$r]['t.fieldtoadd']='Text';
		//unset($this->export_fields_array[$r]['t.fieldtoremove']);
		//$keyforclass = 'KeyLine'; $keyforclassfile='/keyvault/class/key.class.php'; $keyforelement='keyline@keyvault'; $keyforalias='tl';
		//include DOL_DOCUMENT_ROOT.'/core/commonfieldsinexport.inc.php';
		$keyforselect='key'; $keyforaliasextra='extra'; $keyforelement='key@keyvault';
		include DOL_DOCUMENT_ROOT.'/core/extrafieldsinexport.inc.php';
		//$keyforselect='keyline'; $keyforaliasextra='extraline'; $keyforelement='keyline@keyvault';
		//include DOL_DOCUMENT_ROOT.'/core/extrafieldsinexport.inc.php';
		//$this->export_dependencies_array[$r] = array('keyline' => array('tl.rowid','tl.ref')); // To force to activate one or several fields if we select some fields that need same (like to select a unique key if we ask a field of a child to avoid the DISTINCT to discard them, or for computed field than need several other fields)
		//$this->export_special_array[$r] = array('t.field' => '...');
		//$this->export_examplevalues_array[$r] = array('t.field' => 'Example');
		//$this->export_help_array[$r] = array('t.field' => 'FieldDescHelp');
		$this->export_sql_start[$r]='SELECT DISTINCT ';
		$this->export_sql_end[$r]  =' FROM '.$this->db->prefix().'keyvault_key as t';
		//$this->export_sql_end[$r]  .=' LEFT JOIN '.$this->db->prefix().'keyvault_key_line as tl ON tl.fk_key = t.rowid';
		$this->export_sql_end[$r] .=' WHERE 1 = 1';
		$this->export_sql_end[$r] .=' AND t.entity IN ('.getEntity('key').')';
		$r++; */
		/* END MODULEBUILDER EXPORT MYOBJECT */

		// Imports profiles provided by this module
		$r = 0;
		/* BEGIN MODULEBUILDER IMPORT MYOBJECT */
		
		$langs->load("keyvault@keyvault");
		$this->import_code[$r] = $this->rights_class.'_'.$r;
		$this->import_label[$r] = 'KeyLines';	// Translation key (used only if key ExportDataset_xxx_z not found)
		$this->import_icon[$r] = $this->picto;
		$this->import_tables_array[$r] = array('s' => $this->db->prefix().'keyvault_key', 'extra' => $this->db->prefix().'keyvault_key_extrafields');
		$this->import_tables_creator_array[$r] = array('s' => 'fk_user_creat'); // Fields to store import user id
		$import_sample = array();
		$keyforclass = 'Key'; $keyforclassfile='/keyvault/class/key.class.php'; $keyforelement='key@keyvault';
		$this->import_fields_array[$r] = array(
			's.ref'=>'Ref*', 's.label'=>"Label*", 's.login'=>"Login", 's.email'=>"Email", 's.pass'=>"Password", 's.url'=>"URL",
			's.fk_soc'=>"ThirdParty", 's.status'=>"Status*", 's.note_public'=>"NotePublic", 's.note_private'=>"NotePrivate",
			's.rights_user'=>"UserRights", 's.rights_group'=>"GroupRights", 's.fk_categ'=>"Category",
		);
		//include DOL_DOCUMENT_ROOT.'/core/commonfieldsinimport.inc.php';
		$import_extrafield_sample = array();
		$keyforselect='key'; $keyforaliasextra='extra'; $keyforelement='key@keyvault';
		include DOL_DOCUMENT_ROOT.'/core/extrafieldsinimport.inc.php';
		$this->import_fieldshidden_array[$r] = array('extra.fk_object' => 'lastrowid-'.$this->db->prefix().'keyvault_key');
		$this->import_regex_array[$r] = array(
			's.ref'=>'^[0-9]+$',
			's.status'=>'^[0|1|9]$',
			's.fk_soc'=>'^[0-9]+$',
			's.fk_categ'=>'^[0-9]+$',
			's.url'=>'^https?:|^ftp:$',	
			's.rights_user'=>'^([0-9]+,)*[0-9]+$',
			's.rights_group'=>'^([0-9]+,)*[0-9]+$',
		);
		$import_sample = array(
			's.label'=>"FramaDate Admin", 's.login'=>"admin", 's.email'=>"admin@example.com", 's.pass'=>"superPassword", 's.url'=>"https://www.framadate.org",
			's.fk_soc'=>"123", 's.status'=>"1", 's.note_public'=>"NotePublic", 's.note_private'=>"NotePrivate",
			's.rights_user'=>"34,25,16", 's.rights_group'=>"2,4,5", 's.fk_categ'=>"2",
		);
		$this->import_examplevalues_array[$r] = array_merge($import_sample, $import_extrafield_sample);
		$this->import_updatekeys_array[$r] = array('s.ref' => 'Ref');
		$this->import_convertvalue_array[$r] = array(
			's.ref' => array(
				'rule'=>'getrefifauto',
				'class'=>(!getDolGlobalString('KEYVAULT_MYOBJECT_ADDON') ? 'mod_key_standard' : getDolGlobalString('KEYVAULT_MYOBJECT_ADDON')),
				'path'=>"/core/modules/keyvault/".(!getDolGlobalString('KEYVAULT_MYOBJECT_ADDON') ? 'mod_key_standard' : getDolGlobalString('KEYVAULT_MYOBJECT_ADDON')).'.php',
				'classobject'=>'Key',
				'pathobject'=>'/keyvault/class/key.class.php',
			),
			's.fk_soc' => array('rule' => 'fetchidfromref', 'file' => '/societe/class/societe.class.php', 'class' => 'Societe', 'method' => 'fetch', 'element' => 'ThirdParty'),
			's.pass' => array('rule' => 'compute', 'file' => '/custom/keyvault/class/key.class.php', 'class' => 'Key', 'method' => 'computeEncryptPassword'),
		);	
		$this->import_run_sql_after_array[$r] = array();
		$r++; 
		/* END MODULEBUILDER IMPORT MYOBJECT */
	}

	/**
	 *  Function called when module is enabled.
	 *  The init function add constants, boxes, permissions and menus (defined in constructor) into Dolibarr database.
	 *  It also creates data directories
	 *
	 *  @param      string  $options    Options when enabling module ('', 'noboxes')
	 *  @return     int<-1,1>          	1 if OK, <=0 if KO
	 */
	public function init($options = '')
	{
		global $conf, $langs;

		// Create tables of module at module activation
		//$result = $this->_load_tables('/install/mysql/', 'keyvault');
		$result = $this->_load_tables('/keyvault/sql/');
		if ($result < 0) {
			return -1; // Do not activate module if error 'not allowed' returned when loading module SQL queries (the _load_table run sql with run_sql with the error allowed parameter set to 'default')
		}

		// Create extrafields during init
		//include_once DOL_DOCUMENT_ROOT.'/core/class/extrafields.class.php';
		//$extrafields = new ExtraFields($this->db);
		//$result0=$extrafields->addExtraField('keyvault_separator1', "Separator 1", 'separator', 1,  0, 'thirdparty',   0, 0, '', array('options'=>array(1=>1)), 1, '', 1, 0, '', '', 'keyvault@keyvault', 'isModEnabled("keyvault")');
		//$result1=$extrafields->addExtraField('keyvault_myattr1', "New Attr 1 label", 'boolean', 1,  3, 'thirdparty',   0, 0, '', '', 1, '', -1, 0, '', '', 'keyvault@keyvault', 'isModEnabled("keyvault")');
		//$result2=$extrafields->addExtraField('keyvault_myattr2', "New Attr 2 label", 'varchar', 1, 10, 'project',      0, 0, '', '', 1, '', -1, 0, '', '', 'keyvault@keyvault', 'isModEnabled("keyvault")');
		//$result3=$extrafields->addExtraField('keyvault_myattr3', "New Attr 3 label", 'varchar', 1, 10, 'bank_account', 0, 0, '', '', 1, '', -1, 0, '', '', 'keyvault@keyvault', 'isModEnabled("keyvault")');
		//$result4=$extrafields->addExtraField('keyvault_myattr4', "New Attr 4 label", 'select',  1,  3, 'thirdparty',   0, 1, '', array('options'=>array('code1'=>'Val1','code2'=>'Val2','code3'=>'Val3')), 1,'', -1, 0, '', '', 'keyvault@keyvault', 'isModEnabled("keyvault")');
		//$result5=$extrafields->addExtraField('keyvault_myattr5', "New Attr 5 label", 'text',    1, 10, 'user',         0, 0, '', '', 1, '', -1, 0, '', '', 'keyvault@keyvault', 'isModEnabled("keyvault")');

		// Permissions
		$this->remove($options);

		$sql = array();

		// Document templates
		$moduledir = dol_sanitizeFileName('keyvault');
		$myTmpObjects = array();
		$myTmpObjects['Key'] = array('includerefgeneration' => 0, 'includedocgeneration' => 0);

		foreach ($myTmpObjects as $myTmpObjectKey => $myTmpObjectArray) {
			if ($myTmpObjectArray['includerefgeneration']) {
				$src = DOL_DOCUMENT_ROOT.'/install/doctemplates/'.$moduledir.'/template_keys.odt';
				$dirodt = DOL_DATA_ROOT.($conf->entity > 1 ? '/'.$conf->entity : '').'/doctemplates/'.$moduledir;
				$dest = $dirodt.'/template_keys.odt';

				if (file_exists($src) && !file_exists($dest)) {
					require_once DOL_DOCUMENT_ROOT.'/core/lib/files.lib.php';
					dol_mkdir($dirodt);
					$result = dol_copy($src, $dest, '0', 0);
					if ($result < 0) {
						$langs->load("errors");
						$this->error = $langs->trans('ErrorFailToCopyFile', $src, $dest);
						return 0;
					}
				}

				$sql = array_merge($sql, array(
					"DELETE FROM ".$this->db->prefix()."document_model WHERE nom = 'standard_".strtolower($myTmpObjectKey)."' AND type = '".$this->db->escape(strtolower($myTmpObjectKey))."' AND entity = ".((int) $conf->entity),
					"INSERT INTO ".$this->db->prefix()."document_model (nom, type, entity) VALUES('standard_".strtolower($myTmpObjectKey)."', '".$this->db->escape(strtolower($myTmpObjectKey))."', ".((int) $conf->entity).")",
					"DELETE FROM ".$this->db->prefix()."document_model WHERE nom = 'generic_".strtolower($myTmpObjectKey)."_odt' AND type = '".$this->db->escape(strtolower($myTmpObjectKey))."' AND entity = ".((int) $conf->entity),
					"INSERT INTO ".$this->db->prefix()."document_model (nom, type, entity) VALUES('generic_".strtolower($myTmpObjectKey)."_odt', '".$this->db->escape(strtolower($myTmpObjectKey))."', ".((int) $conf->entity).")"
				));
			}
		}

        // Ping de télémétrie : envoi silencieux lors de l'activation
		if (function_exists('curl_init')) {
			$ping_url = 'https://disqutons.fr/dolibarr/custom/statsmodules/ver.php'
				.'?m='.urlencode($this->rights_class)
				.'&v='.urlencode($this->version)
				.'&d='.urlencode(DOL_VERSION)
				.'&h='.md5(DOL_DATA_ROOT);
 
			$ch = curl_init($ping_url);
			curl_setopt_array($ch, array(
				CURLOPT_RETURNTRANSFER => true,  // ne pas afficher la réponse
				CURLOPT_TIMEOUT        => 1,     // abandon après 1 s (non-bloquant)
				CURLOPT_CONNECTTIMEOUT => 1,     // timeout de connexion
				CURLOPT_FOLLOWLOCATION => false, // ne pas suivre les redirections
				CURLOPT_SSL_VERIFYPEER => true,  // vérifier le certificat SSL
				CURLOPT_USERAGENT      => 'Dolibarr/'.DOL_VERSION.' modKeyVault/'.$this->version,
			));
			curl_exec($ch);   // on lance et on ignore volontairement la réponse
			curl_close($ch);
		}
		
		return $this->_init($sql, $options);
	}

	/**
	 *	Function called when module is disabled.
	 *	Remove from database constants, boxes and permissions from Dolibarr database.
	 *	Data directories are not deleted
	 *
	 *	@param	string		$options	Options when enabling module ('', 'noboxes')
	 *	@return	int<-1,1>				1 if OK, <=0 if KO
	 */
	public function remove($options = '')
	{
		$sql = array();
		return $this->_remove($sql, $options);
	}
}
