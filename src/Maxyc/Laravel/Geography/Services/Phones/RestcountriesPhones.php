<?php
declare(strict_types=1);
/**
 * Restcountries implementation of PhonesInterface.
 */

namespace Maxyc\Laravel\Geography\Services\Phones;

use Maxyc\Laravel\Geography\Geography;
use Maxyc\Laravel\Geography\Services\Http\HttpInterface;
use Maxyc\Laravel\Geography\Services\Countries\CountriesInterface;
use Throwable;

/**
 * Class RestcountriesPhones
 *
 * @package Maxyc\Laravel\Geography\Services\Phones
 */
class RestcountriesPhones extends Geography implements PhonesInterface {

	use \Maxyc\Laravel\Geography\CacheTrait;
	use \Maxyc\Laravel\Geography\SelectableTrait;

	/**
	 * Http service holder.
	 *
	 * @var HttpInterface
	 */
	protected HttpInterface $http;

	/**
	 * Countries service holder.
	 *
	 * @var CountriesInterface
	 */
	protected CountriesInterface $countries;

	/**
	 * URL holder.
	 *
	 * @var string
	 */
	protected string $url = 'http://restcountries.eu/rest/v1';

	/**
	 * Constructor.
	 */
	public function __construct(
		HttpInterface $http,
		CountriesInterface $countries
	)
	{
		$this->http = $http;
		$this->countries = $countries;
	}

	/**
	 * {@inheritdoc}
	 */
	public function codes(): ?array
	{
		$codes = $this->getCache('phone_codes');

		if( ! $codes)
		{
			try
			{
				$codes = array();
				$countries = $this->countries->all();

				if(!empty($countries))
				{
					$response = $this->http->client()->get($this->url);
					$result   = $this->http->result($response);

					if($result)
					{
						foreach($result as $country)
						{
							if(is_array($country) && array_key_exists('alpha2Code', $country) && array_key_exists($country['alpha2Code'], $countries))
							{
								if(isset($country['callingCodes'][0]) && ! empty($country['callingCodes'][0]))
								{
									$codes[$country['alpha2Code']] = '+' . $country['callingCodes'][0];
								}
							}
						}
					}
				}

				if(empty($codes))
					$codes = null;
			}
			catch(Throwable $exception)
			{
				\Log::error($exception->getMessage());
			}
		}

		return $codes;
	}

	/**
	 * {@inheritdoc}
	 *
	 * @param string $country Country code
	 */
	public function code(string $country): ?string
	{
		$codes = $this->codes();

		if($codes)
		{
			if(array_key_exists($country, $codes))
			{
				return $codes[$country];
			}
		}

		return null;
	}

}

/* End of file RestcountriesPhones.php */
