<?php
declare(strict_types=1);
/**
 * Service Provider of Laravel Geography package.
 */

namespace Maxyc\Laravel\Geography;

use Illuminate\Support\ServiceProvider as IlluminateServiceProvider;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\ClientInterface as GuzzleClientInterface;
use Maxyc\Laravel\Geography\Services\Countries\CountriesInterface;
use Maxyc\Laravel\Geography\Services\Countries\GeonamesCountries;
use Maxyc\Laravel\Geography\Services\Http\GuzzleHttp;
use Maxyc\Laravel\Geography\Services\Http\HttpInterface;
use Maxyc\Laravel\Geography\Services\Location\IpapiLocation;
use Maxyc\Laravel\Geography\Services\Location\LocationInterface;
use Maxyc\Laravel\Geography\Services\Location\TelizeLocation;
use Maxyc\Laravel\Geography\Services\Phones\PhonesInterface;
use Maxyc\Laravel\Geography\Services\Phones\RestcountriesPhones;

class ServiceProvider extends IlluminateServiceProvider {

	/**
	 * Bootstrap the application services.
	 *
	 * @return void
	 */
	public function boot(): void
	{
		$this->publishes([
			__DIR__ . '/config.php' => config_path('geography.php')
		]);
	}

	/**
	 * Register service provider.
	 *
	 * @return void
	 */
	public function register(): void
	{
		$this->mergeConfigFrom(__DIR__ . '/config.php', 'geography');

		// Http
		switch(config('geography.services.http.implementation', 'Guzzle'))
		{
			case 'Guzzle':

				$this->app->bind(HttpInterface::class, GuzzleHttp::class);
				$this->app->bind(GuzzleClientInterface::class, GuzzleClient::class);

			break;
		}

		$this->app->bind('http', HttpInterface::class);

		// Countries
		switch(config('geography.services.countries.implementation', 'Geonames'))
		{
			case 'Geonames':

				$this->app->bind(CountriesInterface::class, GeonamesCountries::class);

			break;
		}

		$this->app->bind('countries', CountriesInterface::class);

		// Location
		switch(config('geography.services.location.implementation', 'Telize'))
		{
			case 'Telize':

				$this->app->bind(LocationInterface::class, TelizeLocation::class);

			break;

			case 'Ipapi':

				$this->app->bind(LocationInterface::class, IpapiLocation::class);

			break;
		}

		$this->app->bind('location', LocationInterface::class);

		// Phones
		switch(config('geography.services.phones.implementation', 'Restcountries'))
		{
			case 'Restcountries':

				$this->app->bind(PhonesInterface::class, RestcountriesPhones::class);

			break;
		}

		$this->app->bind('phones', PhonesInterface::class);
	}

}

/* End of file ServiceProvider.php */
