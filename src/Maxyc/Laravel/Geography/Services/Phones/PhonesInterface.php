<?php
declare(strict_types=1);
/**
 * Interface of Phones service.
 */

namespace Maxyc\Laravel\Geography\Services\Phones;

/**
 * Interface PhonesInterface
 *
 * @package Maxyc\Laravel\Geography\Services\Phones
 */
interface PhonesInterface {

	/**
	 * Get list of countries phone codes.
	 *
	 * @return array|null
	 */
	public function codes(): ?array;

	/**
	 * Get phone code of a country.
	 *
	 * @param string $country Country code
	 *
	 * @return string|null
	 */
	public function code(string $country): ?string;

}

/* End of file PhonesInterface.php */
