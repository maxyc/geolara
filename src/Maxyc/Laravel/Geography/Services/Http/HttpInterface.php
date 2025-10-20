<?php
declare(strict_types=1);
/**
 * Interface of Http service.
 */

namespace Maxyc\Laravel\Geography\Services\Http;

use GuzzleHttp\ClientInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Interface HttpInterface
 *
 * @package Maxyc\Laravel\Geography\Services\Http
 */
interface HttpInterface {

	/**
	 * Access HTTP client.
	 *
	 * @return ClientInterface
	 */
	public function client(): ClientInterface;

	/**
	 * Prepare response result.
	 *
	 * @param ResponseInterface $response
	 *
	 * @return array|null
	 */
	public function result(ResponseInterface $response): ?array;

}

/* End of file HttpInterface.php */
