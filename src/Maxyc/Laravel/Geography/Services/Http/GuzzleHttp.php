<?php
declare(strict_types=1);
/**
 * Guzzle implementation of HttpInterface.
 */

namespace Maxyc\Laravel\Geography\Services\Http;

use Maxyc\Laravel\Geography\Geography;
use GuzzleHttp\ClientInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Class GuzzleHttp
 *
 * @package Maxyc\Laravel\Geography\Services\Http
 */
class GuzzleHttp extends Geography implements HttpInterface {

	/**
	 * Client holder.
	 *
	 * @var ClientInterface
	 */
	protected ClientInterface $client;

	/**
	 * Constructor.
	 */
	public function __construct(ClientInterface $client)
	{
		$this->client = $client;
	}

	/**
	 * {@inheritdoc}
	 */
	public function client(): ClientInterface
	{
		return $this->client;
	}

	/**
	 * {@inheritdoc}
	 *
	 * @param ResponseInterface $response
	 */
	public function result(ResponseInterface $response): ?array
	{
		if($response->getStatusCode() === 200)
		{
			$body = (string) $response->getBody();
			if($body !== '')
			{
				$result = json_decode($body, true);
				if(is_array($result) && count($result) > 0)
				{
					return $result;
				}
			}
		}

		return null;
	}

}

/* End of file GuzzleHttp.php */
