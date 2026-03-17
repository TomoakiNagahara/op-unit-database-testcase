<?php
/**	op-unit-database-testcase:/Connect.php
 *
 * @created    2025-12-02
 * @package    op-unit-database
 * @subpackage testcase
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
$io = OP()->Unit()->Database()->Connect( include(__DIR__.'/config.php') );
D($io);
