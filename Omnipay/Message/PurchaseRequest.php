<?php

namespace Omnipay\C4SPay\Message;

class PurchaseRequest extends AbstractRequest
{
    public function getData(): array
    {
        $this->validate('transactionId');

        $transactionId = $this->getTransactionId();

        if (!preg_match('/^\d{12}$/', $transactionId)) {
            throw new \Omnipay\Common\Exception\InvalidRequestException(
                'C4S: invalid transactionId format'
            );
        }

        $externalUserId = $this->getUserId();
        if (empty($externalUserId)) {
            $externalUserId = $transactionId;
        }

        return [
            'externalUserId' => (string) $externalUserId,
            'customId' => $transactionId,
        ];
    }

    public function sendData($data)
    {
        $query = <<<'GRAPHQL'
mutation($externalUserId: String!, $customId: String!) {
    widget_token(externalUserId: $externalUserId, customId: $customId) {
        token
        expiresAt
    }
}
GRAPHQL;

        $response = $this->graphqlRequest($query, $data);

        if (isset($response['errors'])) {
            $errorMsg = $response['errors'][0]['message'] ?? 'Unknown error';
            $errorCategory = $response['errors'][0]['extensions']['category'] ?? '';

            return $this->response = new PurchaseResponse($this, [
                'success' => false,
                'error' => $errorMsg,
                'errorCategory' => $errorCategory,
            ]);
        }

        $token = $response['data']['widget_token']['token'] ?? null;

        if (empty($token)) {
            return $this->response = new PurchaseResponse($this, [
                'success' => false,
                'error' => 'C4S API returned empty widget token',
            ]);
        }

        return $this->response = new PurchaseResponse($this, [
            'success' => true,
            'token' => $token,
            'expiresAt' => $response['data']['widget_token']['expiresAt'] ?? null,
            'redirectUrl' => 'https://widget.c4.skin?token=' . urlencode($token),
        ]);
    }
}
