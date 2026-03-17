<?php
/**	op-unit-database-testcase:/config.php
 *
 * @created    2025-12-02
 * @package    op-unit-database-testcase
 * @copyright  Tomoaki Nagahara
 */

/**	Declare strict type
 *
 */
declare(strict_types=1);

/**	Namespace
 *
 */
namespace OP;

//	...
return [
	'driver'  => 'mysql',
	'host'    => 'localhost',
	'port'    =>  null,
	'user'    => 'testcase',
	'password'=> 'testcase',
	'database'=> 'testcase',
	'charset' => 'utf8',
];
