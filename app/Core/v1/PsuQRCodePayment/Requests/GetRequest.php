<?php

namespace App\Core\v1\PsuQRCodePayment\Requests;

use App\Core\v1\PsuQRCodePayment\Contracts\IRequest;
use App\Core\v1\PsuQRCodePayment\Responses\UrmoResponse;
use GuzzleHttp\Client;
use Illuminate\Contracts\Support\Arrayable;

class GetRequest implements IRequest
{
    protected string $url;
    protected Arrayable $headers;
    protected array $query;
    public function __construct(string $url, Arrayable $headers, array $query = [])
    {
        $this->url = $url;
        $this->headers = $headers;
        $this->query = $query;
    }
    public function send(Client $client)
    {
        info($client->getConfig('base_uri').$this->url);
        return $client->get($this->url, [
            'headers' => $this->headers->toArray(),
            'query' => $this->query,
        ]);
        
       
    }
}
