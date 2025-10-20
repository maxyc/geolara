<?php
declare(strict_types=1);
/**
 * Geonames implementation of CountriesInterface.
 */

namespace Maxyc\Laravel\Geography\Services\Countries;

use Maxyc\Laravel\Geography\Geography;
use Maxyc\Laravel\Geography\Services\Http\HttpInterface;
use Throwable;

/**
 * Class GeonamesCountries
 *
 * @package Maxyc\Laravel\Geography\Services\Countries
 */
class GeonamesCountries extends Geography implements CountriesInterface {

	use \Maxyc\Laravel\Geography\CacheTrait;
	use \Maxyc\Laravel\Geography\SelectableTrait;

	/**
	 * Http service holder.
	 *
	 * @var HttpInterface
	 */
	protected HttpInterface $http;

	/**
	 * URL holder.
	 *
	 * @var string
	 */
	protected string $url = 'http://api.geonames.org/';

	/**
	 * Params holder.
	 *
	 * @var string
	 */
	protected string $params = '';

	/**
	 * Constructor.
	 */
	public function __construct(HttpInterface $http)
	{
		$this->http = $http;
		$this->params = 'username=' . (string) config('geography.providers.Geonames.username', '') . '&lang=' . (string) \App::getLocale();
	}

	/**
	 * {@inheritdoc}
	 */
	public function all(): ?array
	{
		$countries = $this->getCache('countries_' . (string) \App::getLocale());

		if( ! $countries)
		{
			try
			{
				$response = $this->http->client()->get($this->url . 'countryInfoJSON?' . $this->params);
				$result = $this->http->result($response);

				if($result && array_key_exists('geonames', $result))
				{
					$result = $result['geonames'];
					$countries = array();

					$keyColumn = config('geography.providers.Geonames.services.countries.key', null) ?? 'countryCode';

					foreach($result as $country)
					{
						if(is_array($country) && isset($country[$keyColumn]))
						{
							$countries[$country[$keyColumn]] = $country;
						}
					}

					$this->setCache('countries_' . (string) \App::getLocale(), $countries);

					return $countries;
				}
			}
			catch(Throwable $exception)
			{
				\Log::error($exception->getMessage());
			}
		}

		return $countries;
	}

	/**
	 * {@inheritdoc}
	 */
	public function allSelect(): array
	{
		$countries = $this->getCache('countries_select_' . (string) \App::getLocale());

		if( ! $countries)
		{
			$countries = $this->prepareSelect($this->all(), 'Geonames', 'countries');

			$this->setCache('countries_select_' . (string) \App::getLocale(), $countries);
		}

		return $countries ?? array();
	}

	/**
	 * {@inheritdoc}
	 *
	 * @param string $key
	 */
	public function get(string $key): ?array
	{
		$countries = $this->all();

		if(is_array($countries) && array_key_exists($key, $countries))
		{
			return $countries[$key];
		}

		return null;
	}

}

/* End of file GeonamesCountries.php */
