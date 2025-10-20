<?php
declare(strict_types=1);
/**
 * CookieTrait allow to cache and get cached data.
 */

namespace Maxyc\Laravel\Geography;

use Illuminate\Support\Facades\Cookie;

/**
 * Class CookieTrait
 *
 * @package Maxyc\Laravel\Geography
 */
trait CookieTrait {

	/**
	 * Get data from the cookie.
	 *
	 * @param string $index
	 *
	 * @return array|null
	 */
	public function getCookie(string $index): ?array
	{
		if(Cookie::has($index))
		{
			$value = unserialize((string) Cookie::get($index));
			return is_array($value) ? $value : null;
		}

		return null;
	}

	/**
	 * Store data in the cookie.
	 *
	 * @param string $index
	 * @param array $data
	 * @param int|false $period Hours
	 *
	 * @return bool
	 */
	public function setCookie(string $index, array $data, int|false $period = false): bool
	{
		if( ! $this->getCookie($index))
		{
			$data = serialize($data);

			if( ! $period)
			{
				Cookie::forever($index, $data);
			}
		}

		return false;
	}

}

/* End of file CookieTrait.php */
