<?php
declare(strict_types=1);
/**
 * CacheTrait allow to cache and get cached data.
 */

namespace Maxyc\Laravel\Geography;

use Illuminate\Support\Facades\Cache;

/**
 * Class CacheTrait
 *
 * @package Maxyc\Laravel\Geography
 */
trait CacheTrait {

	/**
	 * Get cached data.
	 *
	 * @param string $index
	 *
	 * @return array|null
	 */
	public function getCache(string $index): ?array
	{
		if(Cache::has($index))
		{
			$value = unserialize((string) Cache::get($index));
			return is_array($value) ? $value : null;
		}

		return null;
	}

	/**
	 * Cache the data.
	 *
	 * @param string $index
	 * @param array $data
	 * @param int|false $period Hours
	 *
	 * @return bool
	 */
	public function setCache(string $index, array $data, int|false $period = false): bool
	{
		if( ! $this->getCache($index))
		{
			$data = serialize($data);

			if( ! $period)
			{
				Cache::forever($index, $data);
			}
		}

		return false;
	}

}

/* End of file CacheTrait.php */
