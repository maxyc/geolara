<?php
declare(strict_types=1);
/**
 * SelectableTrait allow to prepare data for selects.
 */

namespace Maxyc\Laravel\Geography;

/**
 * Class SelectableTrait
 *
 * @package Maxyc\Laravel\Geography
 */
trait SelectableTrait {

	/**
	 * Prepare data for select.
	 *
	 * @param array|null $data
	 * @param string $provider
	 * @param string $service
	 *
	 * @return array
	 */
	public function prepareSelect(?array $data, string $provider, string $service): array
	{
		$countries = array();

		if(is_array($data) && count($data) > 0)
		{
			foreach($data as $item)
			{
				$key = config('geography.providers.' . $provider . '.services.' . $service . '.key', null) ?? '';
				$title = config('geography.providers.' . $provider . '.services.' . $service . '.title', null) ?? '';

				if($key !== '' && $title !== '' && is_array($item) && isset($item[$key], $item[$title]))
				{
					$countries[$item[$key]] = $item[$title];
				}
			}
		}

		return $countries;
	}

}

/* End of file SelectableTrait.php */
