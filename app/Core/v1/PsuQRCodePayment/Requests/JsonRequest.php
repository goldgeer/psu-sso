<?php

namespace App\Core\v1\PsuQRCodePayment\Requests;

use App\Core\v1\PsuQRCodePayment\Contracts\IRequest;
use GuzzleHttp\Client;
use Illuminate\Contracts\Support\Arrayable;

class JsonRequest implements IRequest
{
    protected string $url;
    protected array $data;
    protected array $query;
    protected Arrayable $headers;
    public function __construct(string $url, Arrayable $data, Arrayable $headers, array $query = [])
    {
        $this->url = $url;
        $this->data = $data->toArray();
        $this->headers = $headers;
        $this->query = $query;
    }

    public function send(Client $client)
    {
        info($client->getConfig('base_uri').$this->url);
        return $client->post($this->url, [
            'json' => $this->data,
            'headers' => $this->headers->toArray(),
            'query' => $this->query,
        ]);
        
    }

    public function dd()
    {
        dd($this->data, $this->headers, $this->url);
    }

}
