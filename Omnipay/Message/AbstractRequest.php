<?php

namespace Omnipay\C4SPay\Message;

use Omnipay\Common\Message\AbstractRequest as OmnipayAbstractRequest;

abstract class AbstractRequest extends OmnipayAbstractRequest
{
    use \Omnipay\C4SPay\Traits\Parametrable;

    protected string $graphqlEndpoint = 'https://api.c4.skin/graphql/api';

    protected function graphqlRequest(string $query, array $variables = []): array
    {
        $accessToken = $this->getAccessToken();

        $body = json_encode(array_filter([
            'query' => $query,
            'variables' => $variables ?: null,
        ]));

        $httpResponse = $this->httpClient->request(
            'POST',
            $this->graphqlEndpoint,
            [
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $accessToken,
            ],
            $body,
        );

        return json_decode((string) $httpResponse->getBody(), true) ?? [];
    }

    protected function getAccessToken(): string
    {
        $httpResponse = $this->httpClient->request(
            'POST',
            $this->graphqlEndpoint,
            [
                'Content-Type' => 'application/json',
                'X-Partner-Token' => $this->getPartnerToken(),
            ],
            json_encode([
                'query' => 'mutation { auth_token { accessToken } }',
            ]),
        );

        $data = json_decode((string) $httpResponse->getBody(), true) ?? [];

        if (isset($data['errors'])) {
            throw new \Omnipay\Common\Exception\InvalidRequestException(
                'C4S auth failed: ' . ($data['errors'][0]['message'] ?? 'Unknown error')
            );
        }

        return $data['data']['auth_token']['accessToken']
            ?? throw new \Omnipay\Common\Exception\InvalidRequestException('C4S auth: no access token returned');
    }
}
