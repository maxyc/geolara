<?php
declare(strict_types=1);
/**
 * Interface of Location service.
 */

namespace Maxyc\Laravel\Geography\Services\Location;

/**
 * Interface LocationInterface
 *
 * @package Maxyc\Laravel\Geography\Services\Location
 */
interface LocationInterface {

	/**
	 * Get my location.
	 *
	 * @return array|null
	 */
	public function my(): ?array;

	/**
	 * Get visitor IP.
	 *
	 * @return string
	 */
	public function ip(): string;

	/**
	 * Query the API.
	 *
	 * @return array|null
	 */
	public function query(): ?array;

}

/* End of file LocationInterface.php */
