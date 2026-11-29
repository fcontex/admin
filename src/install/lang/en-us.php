<?php
/***
 * 安装向导语言包（English）
*/
return array
(
	'title' => 'Installer',
	'welcome' => 'Welcome to {name} Installer',
	'slogan' => 'Built for a different interface · Reborn in the AI development era',
	'lang_title' => 'Choose Installation Language',
	'lang_tip' => 'The admin panel uses this language by default after installation. Each user can change it in their profile.',
	'license_title' => 'License Agreement',
	'license_text' => 'FContex Admin is released under the MIT License. Copyright (c) 2012-2026 Alan.<br />
		The full license text is included in the release package:<br />
		<a href="../LICENSE.txt" target="_blank">LICENSE.txt</a><br /><br />
		<strong>MIT License</strong><br /><br />
		Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the &quot;Software&quot;), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:<br /><br />
		The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.<br /><br />
		THE SOFTWARE IS PROVIDED &quot;AS IS&quot;, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.<br /><br />',
	'agree' => 'I have read and accept the license terms',
	'db_title' => 'MySQL Database',
	'db_base' => 'Database name:',
	'db_host' => 'Database host:',
	'db_user' => 'Database user:',
	'db_pass' => 'Database password:',
	'db_pfix' => 'Table prefix:',
	'db_base_tips' => 'Create the database manually first:<br />[Charset] utf8mb4,<br />[Collation] utf8mb4_general_ci.',
	'admin_title' => 'Administrator Account',
	'us_name' => 'Username:',
	'us_pass' => 'Password:',
	'us_pass2' => 'Confirm password:',
	'install_button' => 'Install',
	'err_db_base' => 'Error: please enter the database name.',
	'err_db_host' => 'Error: please enter the database host.',
	'err_db_user' => 'Error: please enter the database user.',
	'err_db_pass' => 'Error: please enter the database password.',
	'err_db_pfix' => 'Error: please enter the table prefix.',
	'err_us_name' => 'Error: please enter the administrator username.',
	'err_us_pass' => 'Error: please enter the administrator password.',
	'err_us_pass2' => 'Error: please confirm the administrator password.',
	'err_pass_diff' => 'Error: the passwords do not match.',
	'installing' => 'Installing, please wait...',
	'timeout' => 'Request timed out.',
	'invalid_response' => 'Invalid server response.',
	'back' => 'Back',
	'finish' => 'Finish',
	'err_pfix' => 'Installation failed: the table prefix may only contain letters, numbers and underscores.',
	'err_connect' => 'Installation failed: unable to connect to the database. Please check the connection settings.',
	'err_sql' => 'Installation failed while executing SQL:',
	'err_sql_help' => 'Please check:<br />1. The database connection settings;<br />2. Whether database [{base}] exists and uses utf8mb4;<br />3. Whether tables with the same name already exist (try another prefix).',
	'success' => 'Installation completed. <span style="color:#f00;">Please verify that the [install] directory has been removed.</span>'
);
?>
