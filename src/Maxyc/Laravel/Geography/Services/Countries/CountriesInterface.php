<?php
declare(strict_types=1);
/**
 * Interface of Countries service.
 */

namespace Maxyc\Laravel\Geography\Services\Countries;

/**
 * Interface CountriesInterface
 *
 * @package Maxyc\Laravel\Geography\Services\Countries
 */
interface CountriesInterface {

	/**
	 * Get list of all available countries.
	 *
	 * @return array|null
	 */
	public function all(): ?array;

	/**
	 * Get all countries for select input.
	 *
	 * @return array
	 */
	public function allSelect(): array;

	/**
	 * Get particular country data.
	 *
	 * @param string $key
	 *
	 * @return array|null
	 */
	public function get(string $key): ?array;

}

/* End of file CountriesInterface.php */
